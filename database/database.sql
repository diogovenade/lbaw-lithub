-----------------------------------------
-- Drop old schema
-----------------------------------------

DROP SCHEMA IF EXISTS lbaw2446 CASCADE;
CREATE SCHEMA lbaw2446;
SET search_path TO lbaw2446;

-----------------------------------------
-- Enums
-----------------------------------------

CREATE TYPE status AS ENUM ('Pending', 'Shipped', 'Delivered', 'Cancelled');

CREATE TYPE language AS ENUM ('English', 'Portuguese', 'French', 'Spanish', 'German');

CREATE TYPE binding AS ENUM ('Hard cover', 'Soft cover', 'Saddle stitching', 'Spiral binding', 'Wire binding');

CREATE TYPE payment_type AS ENUM ('Transfer', 'Card', 'MBWay', 'PayPal');
-----------------------------------------
-- Tables
-----------------------------------------

CREATE TABLE users (
   id SERIAL PRIMARY KEY,
   email TEXT NOT NULL CONSTRAINT user_email_uk UNIQUE,
   name TEXT NOT NULL,
   password TEXT NOT NULL,
   profile_picture TEXT,
   address TEXT,
   is_admin BOOLEAN NOT NULL DEFAULT FALSE,
   is_blocked BOOLEAN NOT NULL DEFAULT FALSE,
   unblock_appeal TEXT,
   remember_token VARCHAR
);

CREATE TABLE category (
   id SERIAL PRIMARY KEY,
   name TEXT NOT NULL CONSTRAINT category_name_uk UNIQUE
);

CREATE TABLE publisher (
   id SERIAL PRIMARY KEY,
   name TEXT NOT NULL CONSTRAINT publisher_name_uk UNIQUE
);

CREATE TABLE author (
   id SERIAL PRIMARY KEY,
   name TEXT NOT NULL,
   biography TEXT,
   picture TEXT DEFAULT 'defaultPP'
);

CREATE TABLE discount (
   id SERIAL PRIMARY KEY,
   start_date DATE NOT NULL,
   end_date DATE NOT NULL,
   percentage NUMERIC NOT NULL CHECK (percentage > 0 AND percentage < 100)
);

CREATE TABLE country (
   id SERIAL PRIMARY KEY,
   name TEXT NOT NULL,
   phone_prefix TEXT NOT NULL
);

CREATE TABLE payment (
   id SERIAL PRIMARY KEY,
   transaction_id TEXT NOT NULL
);

CREATE TABLE book (
   id SERIAL PRIMARY KEY,
   isbn BIGINT NOT NULL CONSTRAINT book_isbn_uk UNIQUE,
   title TEXT NOT NULL,
   synopsis TEXT NOT NULL DEFAULT '',
   price NUMERIC NOT NULL CHECK (price > 0),
   stock INTEGER NOT NULL CHECK (stock >= 0),
   pub_date DATE NOT NULL,
   width NUMERIC NOT NULL CHECK (width > 0),
   height NUMERIC NOT NULL CHECK (height > 0),
   thickness NUMERIC NOT NULL CHECK (thickness > 0),
   binding binding NOT NULL,
   language language NOT NULL,
   publisher_id INTEGER REFERENCES publisher(id) ON UPDATE CASCADE,
   discount_id INTEGER REFERENCES discount(id) ON UPDATE CASCADE,
   is_sold BOOLEAN NOT NULL DEFAULT TRUE,
   cover TEXT
);

CREATE TABLE review (
   id SERIAL PRIMARY KEY,
   comment TEXT,
   date TIMESTAMP WITH TIME ZONE NOT NULL,
   rating INTEGER NOT NULL CHECK (rating >= 1 AND rating <= 5),
   book_id INTEGER REFERENCES book(id) ON UPDATE CASCADE ON DELETE CASCADE,
   user_id INTEGER REFERENCES users(id) ON UPDATE CASCADE ON DELETE CASCADE
);

CREATE TABLE cart_item (
   id SERIAL PRIMARY KEY,
   quantity INTEGER NOT NULL DEFAULT 1 CHECK (quantity > 0),
   user_id INTEGER REFERENCES users(id) ON UPDATE CASCADE ON DELETE CASCADE,
   book_id INTEGER REFERENCES book(id) ON UPDATE CASCADE ON DELETE CASCADE
);

CREATE TABLE orders (
   id SERIAL PRIMARY KEY,
   status status NOT NULL DEFAULT 'Pending',
   created_at TIMESTAMP WITH TIME ZONE NOT NULL,
   updated_at TIMESTAMP WITH TIME ZONE,
   shipping_date TIMESTAMP WITH TIME ZONE CHECK (shipping_date > created_at),
   delivery_date TIMESTAMP WITH TIME ZONE CHECK (delivery_date > shipping_date),
   address TEXT NOT NULL,
   zip_code TEXT NOT NULL,
   nif TEXT,
   phone TEXT NOT NULL,
   amount NUMERIC NOT NULL CHECK (amount > 0),
   user_id INTEGER REFERENCES users(id) ON UPDATE CASCADE ON DELETE CASCADE,
   country_id INTEGER REFERENCES country(id) ON UPDATE CASCADE,
   payment_id INTEGER REFERENCES payment(id) ON UPDATE CASCADE
);

CREATE TABLE notification (
   id SERIAL PRIMARY KEY,
   is_order_notification BOOLEAN NOT NULL,
   date TIMESTAMP WITH TIME ZONE NOT NULL,
   is_read BOOLEAN NOT NULL DEFAULT FALSE,
   notification_message TEXT NOT NULL,
   user_id INTEGER REFERENCES users(id) ON UPDATE CASCADE ON DELETE CASCADE,
   order_id INTEGER REFERENCES orders(id) ON UPDATE CASCADE ON DELETE CASCADE,
   book_id INTEGER REFERENCES book(id) ON UPDATE CASCADE ON DELETE CASCADE
);

CREATE TABLE order_book (
   id SERIAL PRIMARY KEY,
   quantity INTEGER NOT NULL DEFAULT 1 CHECK (quantity > 0),
   book_price NUMERIC NOT NULL,
   book_id INTEGER REFERENCES book(id) ON UPDATE CASCADE ON DELETE CASCADE,
   order_id INTEGER REFERENCES orders(id) ON UPDATE CASCADE ON DELETE CASCADE
);

CREATE TABLE wish_list (
   user_id INTEGER REFERENCES users(id) ON UPDATE CASCADE ON DELETE CASCADE,
   book_id INTEGER REFERENCES book(id) ON UPDATE CASCADE ON DELETE CASCADE,
   PRIMARY KEY (user_id, book_id)
);

CREATE TABLE categorization (
   book_id INTEGER REFERENCES book(id) ON UPDATE CASCADE ON DELETE CASCADE,
   category_id INTEGER REFERENCES category(id) ON UPDATE CASCADE ON DELETE CASCADE,
   PRIMARY KEY (book_id, category_id)
);

CREATE TABLE authorship (
   book_id INTEGER REFERENCES book(id) ON UPDATE CASCADE ON DELETE CASCADE,
   author_id INTEGER REFERENCES author(id) ON UPDATE CASCADE ON DELETE CASCADE,
   PRIMARY KEY (book_id, author_id)
);


-----------------------------------------
-- Indices
-----------------------------------------

CREATE INDEX user_order ON orders USING hash (user_id);
CREATE INDEX user_notification ON notification USING hash (user_id);

-- Add column to book to store computed ts_vector. 
ALTER TABLE book 
ADD COLUMN tsvector TSVECTOR; 
--Create a function to automatically update ts_vector. 
CREATE OR REPLACE FUNCTION book_search_update() 
RETURNS TRIGGER AS $$ 
BEGIN 
   IF TG_OP = 'INSERT' THEN 
      NEW.tsvector := setweight(to_tsvector('english', COALESCE(NEW.title, '')), 'A') || 
                      setweight(to_tsvector('english', COALESCE(NEW.isbn::text, '')), 'A') || 
                      setweight(to_tsvector('english', COALESCE(NEW.synopsis, '')), 'C'); 
   ELSIF TG_OP = 'UPDATE' THEN 
      IF (NEW.title <> OLD.title OR NEW.synopsis <> OLD.synopsis OR NEW.isbn::text <> OLD.isbn::text) THEN 
         NEW.tsvector := setweight(to_tsvector('english', COALESCE(NEW.title, '')), 'A') || 
                         setweight(to_tsvector('english', COALESCE(NEW.isbn::text, '')), 'A') || 
                         setweight(to_tsvector('english', COALESCE(NEW.synopsis, '')), 'C');
      END IF; 
   END IF; 
   RETURN NEW; 
END 
$$ LANGUAGE plpgsql; 

-- Create a trigger before insert or update on book. 
CREATE TRIGGER book_search_update 
BEFORE INSERT OR UPDATE ON book 
FOR EACH ROW 
EXECUTE PROCEDURE book_search_update();



-- Add column to author to store computed ts_vector. 
ALTER TABLE author 
ADD COLUMN tsvector TSVECTOR; 
--Create a function to automatically update ts_vector. 
CREATE FUNCTION author_search_update() 
RETURNS TRIGGER AS $$ 
BEGIN 
   IF TG_OP = 'INSERT' THEN 
      NEW.tsvector =( setweight(to_tsvector('english',NEW.name), 'A')); 
   END IF; 
   
   IF TG_OP = 'UPDATE' THEN 
      IF (NEW.name <> OLD.name) THEN 
         NEW.tsvector =( setweight(to_tsvector('english',NEW.name), 'A')); 
      END IF; 
   END IF; 
   RETURN NEW; 
END; 
$$ LANGUAGE plpgsql; 

-- Create a trigger before insert or update on book. 
CREATE TRIGGER author_search_update
BEFORE INSERT OR UPDATE ON author 
FOR EACH ROW 
EXECUTE PROCEDURE author_search_update();


-- Add column to users to store computed ts_vector. 
ALTER TABLE users 
ADD COLUMN tsvector TSVECTOR; 
--Create a function to automatically update ts_vector. 
CREATE FUNCTION users_search_update()
RETURNS TRIGGER AS $$ 
BEGIN 
   IF TG_OP = 'INSERT' THEN 
      NEW.tsvector =( setweight(to_tsvector('english',NEW.name), 'A') || setweight(to_tsvector('english',NEW.email), 'B')); 
   END IF; 
   
   IF TG_OP = 'UPDATE' THEN 
      IF (NEW.name <> OLD.name OR NEW.email <> OLD.email) THEN 
         NEW.tsvector =( setweight(to_tsvector('english',NEW.name), 'A') || setweight(to_tsvector('english',NEW.email), 'B'));
      END IF; 
   END IF; 
   RETURN NEW; 
END 
$$ LANGUAGE plpgsql; 

-- Create a trigger before insert or update on book. 
CREATE TRIGGER users_search_update 
BEFORE INSERT OR UPDATE ON users 
FOR EACH ROW 
EXECUTE PROCEDURE users_search_update();



-----------------------------------------
-- Triggers
-----------------------------------------

CREATE OR REPLACE FUNCTION check_user_has_received_book()
RETURNS TRIGGER AS $$
BEGIN
   IF NOT EXISTS (
      SELECT 1 
      FROM orders o
      JOIN order_book ob ON o.id = ob.order_id
      WHERE o.user_id = NEW.user_id
      AND ob.book_id = NEW.book_id
      AND o.status = 'Delivered'
   ) THEN
      RAISE EXCEPTION 'User can only review books they have purchased and received';
   END IF;
   RETURN NEW;
END;
$$ LANGUAGE plpgsql;

CREATE TRIGGER trg_check_user_has_received_book
BEFORE INSERT ON review
FOR EACH ROW
EXECUTE FUNCTION check_user_has_received_book();


CREATE OR REPLACE FUNCTION check_stock_for_cart_item()
RETURNS TRIGGER AS $$
BEGIN
   IF EXISTS (
      SELECT 1 FROM book
      WHERE id = NEW.book_id AND stock <= 0
   ) THEN
      RAISE EXCEPTION 'Book must have stock greater than 0 to be added to cart';
   END IF;
   RETURN NEW;
END;
$$ LANGUAGE plpgsql;

CREATE TRIGGER trg_check_stock_for_cart_item
BEFORE INSERT ON cart_item
FOR EACH ROW
EXECUTE FUNCTION check_stock_for_cart_item();



CREATE OR REPLACE FUNCTION prevent_duplicate_reviews()
RETURNS TRIGGER AS $$
BEGIN
    IF EXISTS (
        SELECT 1 FROM review
        WHERE user_id = NEW.user_id AND book_id = NEW.book_id
    ) THEN
        RAISE EXCEPTION 'User has already reviewed this book.';
    END IF;
    RETURN NEW;
END;
$$ LANGUAGE plpgsql;

CREATE TRIGGER trg_prevent_duplicate_reviews
BEFORE INSERT ON review
FOR EACH ROW
EXECUTE FUNCTION prevent_duplicate_reviews();


CREATE OR REPLACE FUNCTION create_wishlist_notification()
RETURNS TRIGGER AS $$
BEGIN
    IF NEW.stock > 0 AND OLD.stock = 0 THEN
        INSERT INTO notification (is_order_notification, date, notification_message, user_id, book_id)
        SELECT FALSE, NOW(), 'The book "' || NEW.title || '" is back in stock!', user_id, NEW.id
        FROM wish_list
        WHERE book_id = NEW.id;
    END IF;
    RETURN NEW;
END;
$$ LANGUAGE plpgsql;

CREATE TRIGGER trg_create_order_notification
AFTER UPDATE OF stock ON book
FOR EACH ROW
WHEN (OLD.stock = 0 AND NEW.stock > 0)
EXECUTE FUNCTION create_wishlist_notification();


CREATE OR REPLACE FUNCTION create_order_notification()
RETURNS TRIGGER AS $$
BEGIN
   INSERT INTO notification (is_order_notification, date, notification_message, user_id, order_id)
   VALUES (TRUE, NOW(), 'Order ' || NEW.id || ' has been ' || NEW.status || '.', NEW.user_id, NEW.id);
   RETURN NEW;
END;
$$ LANGUAGE plpgsql;

CREATE TRIGGER trg_create_order_notification
AFTER UPDATE OF status ON orders
FOR EACH ROW
WHEN (OLD.status IS DISTINCT FROM NEW.status)
EXECUTE FUNCTION create_order_notification();

CREATE OR REPLACE FUNCTION create_discount_notification()
RETURNS TRIGGER AS $$
BEGIN
    IF NEW.discount_id IS NOT NULL AND (OLD.discount_id IS DISTINCT FROM NEW.discount_id) THEN
        INSERT INTO notification (user_id, is_order_notification, date, notification_message, book_id)
        SELECT user_id, FALSE, NOW(), 
               'The book "' || NEW.title || '" has a ' || d.percentage || '% discount!', NEW.id
        FROM wish_list
        JOIN discount d ON d.id = NEW.discount_id
        WHERE book_id = NEW.id;
    END IF;
    RETURN NEW;
END;
$$ LANGUAGE plpgsql;

CREATE TRIGGER trg_create_discount_notification
AFTER UPDATE OF discount_id ON book
FOR EACH ROW
WHEN (OLD.discount_id IS DISTINCT FROM NEW.discount_id AND NEW.discount_id IS NOT NULL)
EXECUTE FUNCTION create_discount_notification();





CREATE OR REPLACE FUNCTION create_cart_notification()
RETURNS TRIGGER AS $$
BEGIN
    IF NEW.stock = 0 AND OLD.stock > 0 THEN
        INSERT INTO notification (is_order_notification, date, notification_message, user_id, book_id)
        SELECT FALSE, NOW(), 'Sorry! The book "' || NEW.title || '" has gone out of stock. We had to remove from your cart, but we added it to your wishlist!', user_id, NEW.id
        FROM cart_item
        WHERE book_id = NEW.id;

        INSERT INTO wish_list (user_id, book_id)
        SELECT user_id, NEW.id
        FROM cart_item
        WHERE book_id = NEW.id
        ON CONFLICT DO NOTHING;

        DELETE FROM cart_item
        WHERE book_id = NEW.id;
    END IF;
    RETURN NEW;
END;
$$ LANGUAGE plpgsql;

CREATE TRIGGER trg_create_cart_notification
AFTER UPDATE OF stock ON book
FOR EACH ROW
WHEN (OLD.stock > 0 AND NEW.stock = 0)
EXECUTE FUNCTION create_cart_notification();


-----------------------------------------
-- Transactions
-----------------------------------------

CREATE OR REPLACE FUNCTION delete_user(user_id INT) RETURNS VOID AS
$BODY$
BEGIN
   SET TRANSACTION ISOLATION LEVEL SERIALIZABLE;

   UPDATE review
   SET user_id = NULL
   WHERE user_id = user_id;

   DELETE FROM users
   WHERE id = user_id;

END;
$BODY$
LANGUAGE plpgsql;

CREATE OR REPLACE FUNCTION checkout(
    user_id INT, 
    address TEXT, 
    zip_code TEXT, 
    phone TEXT, 
    payment_id INT
) RETURNS VOID AS
$BODY$
DECLARE
    book_id INT;
    quantity INT;
    total_amount NUMERIC := 0;
    order_id INT;
    book_price NUMERIC;
    book_name TEXT;
BEGIN
    SET TRANSACTION ISOLATION LEVEL SERIALIZABLE;

    FOR book_id, quantity, book_price IN 
        SELECT ci.book_id, ci.quantity, 
               COALESCE(b.price * (1 - d.percentage / 100), b.price) AS price_with_discount
        FROM cart_item ci 
        JOIN book b ON ci.book_id = b.id 
        LEFT JOIN discount d ON b.discount_id = d.id
        WHERE ci.user_id = user_id
    LOOP
        SELECT b.title INTO book_name
        FROM book b
        WHERE b.id = book_id;

        IF (SELECT stock FROM book WHERE id = book_id) < quantity THEN
            RAISE EXCEPTION 'Not enough stock for book "%"', book_name;
        END IF;

        total_amount := total_amount + (book_price * quantity);
    END LOOP;

    INSERT INTO orders (status, created_at, updated_at, address, zip_code, phone, amount, user_id, payment_id)
    VALUES ('Pending', NOW(), NULL, address, zip_code, phone, total_amount, user_id, payment_id)
    RETURNING id INTO order_id;

    FOR book_id, quantity IN 
        SELECT ci.book_id, ci.quantity 
        FROM cart_item ci 
        WHERE ci.user_id = user_id
    LOOP
        book_price := (SELECT COALESCE(b.price * (1 - d.percentage / 100), b.price)
                       FROM book b 
                       LEFT JOIN discount d ON b.discount_id = d.id
                       WHERE b.id = book_id);

        INSERT INTO order_book (order_id, book_id, quantity, book_price)
        VALUES (order_id, book_id, quantity, book_price);

        UPDATE book SET stock = stock - quantity WHERE id = book_id;
    END LOOP;

    DELETE FROM cart_item WHERE user_id = user_id;
    
END;
$BODY$
LANGUAGE plpgsql;

CREATE OR REPLACE FUNCTION get_purchase_history(user_id INT)
RETURNS TABLE (
    order_id INT,
    created_at TIMESTAMPTZ,
    status TEXT,
    amount NUMERIC,
    book_title TEXT,
    quantity INT,
    book_price NUMERIC
) AS
$BODY$
BEGIN
    RETURN QUERY
    SELECT o.id AS order_id, o.created_at, o.status::TEXT, o.amount, b.title AS book_title, ob.quantity, ob.book_price
    FROM orders o
    JOIN order_book ob ON o.id = ob.order_id
    JOIN book b ON ob.book_id = b.id
    WHERE o.user_id = user_id
    ORDER BY o.created_at DESC;
END;
$BODY$
LANGUAGE plpgsql;

-----------------------------------------
-- Insert sample data for users (20 entries)
-----------------------------------------
INSERT INTO users (email, name, password, profile_picture, address, is_admin, is_blocked, unblock_appeal)

VALUES 
('john.doe@example.com', 'John Doe', '$2y$10$DTmMQ6Zjtp.cJZktyGkls.79zRPblMJT7PUv61Or1mJwivsu2mGqu', NULL, '123 Main St, Anytown', FALSE, FALSE, NULL),
('jane.smith@example.com', 'Jane Smith', '$2y$10$DTmMQ6Zjtp.cJZktyGkls.79zRPblMJT7PUv61Or1mJwivsu2mGqu', NULL, '456 Elm St, Somewhere', TRUE, FALSE, NULL),
('alice.jones@example.com', 'Alice Jones', '$2y$10$DTmMQ6Zjtp.cJZktyGkls.79zRPblMJT7PUv61Or1mJwivsu2mGqu', NULL, '789 Maple Ave, Hometown', FALSE, TRUE, 'Request to unblock'),
('michael.brown@example.com', 'Michael Brown', '$2y$10$DTmMQ6Zjtp.cJZktyGkls.79zRPblMJT7PUv61Or1mJwivsu2mGqu', NULL, '101 Pine Rd, Citytown', FALSE, FALSE, NULL),
('susan.williams@example.com', 'Susan Williams', '$2y$10$DTmMQ6Zjtp.cJZktyGkls.79zRPblMJT7PUv61Or1mJwivsu2mGqu', NULL, '202 Birch St, Villagetown', FALSE, FALSE, NULL),
('david.martin@example.com', 'David Martin', '$2y$10$DTmMQ6Zjtp.cJZktyGkls.79zRPblMJT7PUv61Or1mJwivsu2mGqu', NULL, '789 Oak St, Smalltown', TRUE, FALSE, NULL),
('julia.white@example.com', 'Julia White', '$2y$10$DTmMQ6Zjtp.cJZktyGkls.79zRPblMJT7PUv61Or1mJwivsu2mGqu', NULL, '654 Ash St, Middletown', FALSE, FALSE, NULL),
('thomas.miller@example.com', 'Thomas Miller', '$2y$10$DTmMQ6Zjtp.cJZktyGkls.79zRPblMJT7PUv61Or1mJwivsu2mGqu', NULL, '210 Poplar St, Oldtown', FALSE, TRUE, 'Appealing unblock'),
('emma.garcia@example.com', 'Emma Garcia', '$2y$10$DTmMQ6Zjtp.cJZktyGkls.79zRPblMJT7PUv61Or1mJwivsu2mGqu', NULL, '333 Maple Rd, Newcity', FALSE, FALSE, NULL),
('robert.jones@example.com', 'Robert Jones', '$2y$10$DTmMQ6Zjtp.cJZktyGkls.79zRPblMJT7PUv61Or1mJwivsu2mGqu', NULL, '100 Spruce Ave, Newtown', FALSE, FALSE, NULL),
('linda.moore@example.com', 'Linda Moore', '$2y$10$DTmMQ6Zjtp.cJZktyGkls.79zRPblMJT7PUv61Or1mJwivsu2mGqu', NULL, '101 Elm St, Citytown', FALSE, FALSE, NULL),
('james.johnson@example.com', 'James Johnson', '$2y$10$DTmMQ6Zjtp.cJZktyGkls.79zRPblMJT7PUv61Or1mJwivsu2mGqu', NULL, '505 Pine St, Capital City', FALSE, FALSE, NULL),
('patricia.brown@example.com', 'Patricia Brown', '$2y$10$DTmMQ6Zjtp.cJZktyGkls.79zRPblMJT7PUv61Or1mJwivsu2mGqu', NULL, '234 Cedar Ave, Smalltown', TRUE, FALSE, NULL),
('william.lee@example.com', 'William Lee', '$2y$10$DTmMQ6Zjtp.cJZktyGkls.79zRPblMJT7PUv61Or1mJwivsu2mGqu', NULL, '789 Walnut St, Anytown', FALSE, TRUE, 'Request to review account'),
('jessica.davis@example.com', 'Jessica Davis', '$2y$10$DTmMQ6Zjtp.cJZktyGkls.79zRPblMJT7PUv61Or1mJwivsu2mGqu', NULL, '567 Chestnut Rd, Bigcity', FALSE, FALSE, NULL),
('brian.wilson@example.com', 'Brian Wilson', '$2y$10$DTmMQ6Zjtp.cJZktyGkls.79zRPblMJT7PUv61Or1mJwivsu2mGqu', NULL, '88 Oak St, Somecity', FALSE, FALSE, NULL),
('nancy.smith@example.com', 'Nancy Smith', '$2y$10$DTmMQ6Zjtp.cJZktyGkls.79zRPblMJT7PUv61Or1mJwivsu2mGqu', NULL, '777 Birch Ave, Villagetown', FALSE, TRUE, 'Error unblock appeal'),
('laura.evans@example.com', 'Laura Evans', '$2y$10$DTmMQ6Zjtp.cJZktyGkls.79zRPblMJT7PUv61Or1mJwivsu2mGqu', NULL, '456 Maple St, Citycenter', FALSE, FALSE, NULL),
('ryan.hall@example.com', 'Ryan Hall', '$2y$10$DTmMQ6Zjtp.cJZktyGkls.79zRPblMJT7PUv61Or1mJwivsu2mGqu', NULL, '33 Elm Rd, Urbantown', FALSE, FALSE, NULL),
('george.harris@example.com', 'George Harris', '$2y$10$DTmMQ6Zjtp.cJZktyGkls.79zRPblMJT7PUv61Or1mJwivsu2mGqu', NULL, '303 Cedar St, Bigcity', FALSE, FALSE, NULL);

-----------------------------------------
-- Insert sample data for category (10 entries)
-----------------------------------------
INSERT INTO category (name)
VALUES 
('Science Fiction'),
('Fantasy'),
('Mystery'),
('Romance'),
('Horror'),
('Self-help'),
('Biography'),
('History'),
('Children’s Literature'),
('Graphic Novels');

-----------------------------------------
-- Insert sample data for publisher (5 entries)
-----------------------------------------
INSERT INTO publisher (name)
VALUES 
('Penguin Random House'),
('HarperCollins'),
('Simon & Schuster'),
('Macmillan Publishers'),
('Hachette Book Group');

-----------------------------------------
-- Insert sample data for author (20 entries)
-----------------------------------------
INSERT INTO author (name, biography, picture)
VALUES 
('Isaac Asimov', 'Famous science fiction author, known for works like Foundation.', '1.jpg'),
('J.K. Rowling', 'Author of the Harry Potter series.', '2.jpg'),
('George Orwell', 'Known for dystopian novels such as 1984 and Animal Farm.', '3.jpg'),
('Agatha Christie', 'The Queen of Mystery, creator of Hercule Poirot.', '4.jpg'),
('J.R.R. Tolkien', 'Fantasy author, known for The Lord of the Rings.', '5.jpg'),
('Stephen King', 'Master of horror with novels like It and The Shining.', '6.jpg'),
('Harper Lee', 'Author of To Kill a Mockingbird.', '7.jpg'),
('Ernest Hemingway', 'Famous for works like The Old Man and the Sea.', '8.jpg'),
('Jane Austen', 'Author known for novels like Pride and Prejudice.', '9.jpg'),
('Mark Twain', 'Known for The Adventures of Tom Sawyer and Huckleberry Finn.', '10.jpg'),
('Charles Dickens', 'Notable works include A Tale of Two Cities and Oliver Twist.', '11.jpg'),
('Virginia Woolf', 'Known for Mrs. Dalloway and A Room of One’s Own.', '12.jpg'),
('F. Scott Fitzgerald', 'Author of The Great Gatsby.', '13.jpg'),
('Emily Brontë', 'Author of Wuthering Heights.', '14.jpg'),
('Leo Tolstoy', 'Known for epic novels like War and Peace.', '15.jpg'),
('Gabriel Garcia Marquez', 'Known for One Hundred Years of Solitude.', '16.jpg'),
('H.G. Wells', 'Pioneer of science fiction with works like The War of the Worlds.', '17.jpg'),
('Mary Shelley', 'Author of Frankenstein, one of the earliest sci-fi novels.', '18.jpg'),
('Arthur Conan Doyle', 'Creator of Sherlock Holmes.', '19.jpg'),
('J.D. Salinger', 'Author of The Catcher in the Rye.', '20.jpg');

-----------------------------------------
-- Insert sample data for country (10 entries)
-----------------------------------------
INSERT INTO country (name, phone_prefix)
VALUES 
('United States', '+1'),
('United Kingdom', '+44'),
('Canada', '+1'),
('Australia', '+61'),
('France', '+33'),
('Germany', '+49'),
('Spain', '+34'),
('Italy', '+39'),
('Japan', '+81'),
('Brazil', '+55');

-----------------------------------------
-- Insert sample data for discount (5 entries)
-----------------------------------------
INSERT INTO discount (start_date, end_date, percentage)
VALUES
('2024-01-01', '2024-01-31', 10.00),  -- 10% discount in January 2024
('2024-02-01', '2024-02-14', 15.00),  -- 15% discount for Valentine's Day
('2024-03-01', '2024-03-31', 20.00),  -- 20% discount in March 2024
('2024-04-01', '2024-04-30', 25.00),  -- 25% discount in April 2024
('2024-05-01', '2024-05-15', 5.00),    -- 5% discount for early May 2024
('2024-12-01', '2024-12-31', 70.00);    -- 5% discount for early May 2024

-----------------------------------------
-- Insert sample data for book (50 entries)
-----------------------------------------
INSERT INTO book (isbn, title, price, stock, pub_date, width, height, thickness, binding, language, publisher_id, discount_id, synopsis, cover)
VALUES 
(9780451524935, '1984', 10.99, 100, '1949-06-08', 5.5, 8.0, 1.1, 'Hard cover', 'English', 1, 6, 'A dystopian novel about a totalitarian regime that uses surveillance and propaganda to control its citizens.','9780451524935.jpg'),
(9780747532743, 'Harry Potter and the Philosophers Stone', 15.99, 200, '1997-06-26', 6.0, 9.0, 1.5, 'Soft cover', 'English', 2, 6, 'A young boy discovers he is a wizard and attends Hogwarts School of Witchcraft and Wizardry to uncover the mystery of his past.','9780747532743.jpg'),
(9780061120084, 'To Kill a Mockingbird', 7.99, 50, '1960-07-11', 5.0, 8.0, 1.2, 'Hard cover', 'English', 3, 6, 'A young girl learns about the complexities of racism and justice in the American South through her father, a lawyer defending an innocent black man.','9780061120084.jpg'),
(9780345339683, 'The Hobbit', 8.99, 75, '1937-09-21', 6.0, 9.0, 1.3, 'Soft cover', 'English', 4, NULL, 'Bilbo Baggins embarks on an adventure with dwarves to reclaim a treasure guarded by a dragon, discovering his courage along the way.','9780345339683.jpg'),
(9781501173219, 'It', 11.99, 90, '1986-09-15', 6.0, 9.0, 2.0, 'Hard cover', 'English', 5, NULL, 'A group of misfit children confronts a shape-shifting entity that terrorizes their town, discovering friendship and courage in the process.','9781501173219.jpg'),
(9780143128540, 'Pride and Prejudice', 6.99, 120, '1813-01-28', 5.5, 8.5, 1.0, 'Hard cover', 'English', 1, NULL, 'A young woman navigates societal expectations and love as she clashes with the proud Mr. Darcy in early 19th century England.','9780143128540.jpg'),
(9780399501487, 'The Catcher in the Rye', 8.99, 130, '1951-07-16', 5.0, 8.0, 1.1, 'Soft cover', 'English', 2, NULL, 'A disillusioned teenager, Holden Caulfield, recounts his experiences in New York City, struggling with identity and the phoniness of the adult world.','9780399501487.jpg'),
(9780439139601, 'Harry Potter and the Goblet of Fire', 14.99, 150, '2000-07-08', 6.2, 9.5, 2.1, 'Hard cover', 'English', 3, NULL, 'Harry Potter competes in a dangerous magical tournament while facing dark forces that threaten his world.','9780439139601.jpg'),
(9780553380163, 'The Great Gatsby', 9.99, 80, '1925-04-10', 5.2, 8.0, 1.2, 'Soft cover', 'English', 4, NULL, 'A mysterious millionaire, Jay Gatsby, attempts to rekindle a romance with Daisy Buchanan while dealing with the consequences of obsession and desire.','9780553380163.jpg'),
(9780553296983, 'Fahrenheit 451', 7.99, 95, '1953-10-19', 5.5, 8.2, 1.1, 'Hard cover', 'English', 5, NULL, 'In a future society where books are banned, fireman Guy Montag begins questioning the purpose of his role in destroying knowledge and culture.','9780553296983.jpg'),
(9780545010221, 'Harry Potter and the Deathly Hallows', 15.99, 140, '2007-07-21', 6.4, 9.3, 1.8, 'Hard cover', 'English', 1, NULL, 'Harry, Ron, and Hermione embark on a quest to defeat the Dark Lord Voldemort by destroying his Horcruxes and uncovering the mystery of the Deathly Hallows.','9780545010221.jpg'),
(9781400032716, 'Life of Pi', 10.50, 70, '2001-09-11', 5.4, 8.4, 1.2, 'Soft cover', 'English', 2, NULL, 'Pi Patel survives a shipwreck and is stranded on a lifeboat with a Bengal tiger, facing challenges of faith, survival, and the meaning of life.','9781400032716.jpg'),
(9780141182537, 'Brave New World', 8.99, 100, '1932-08-30', 5.3, 8.0, 1.1, 'Hard cover', 'English', 3, NULL, 'In a dystopian future, a society is conditioned to conform to a rigid caste system while suppressing individuality and freedom.','9780141182537.jpg'),
(9780679783268, 'Animal Farm', 6.50, 110, '1945-08-17', 5.2, 8.1, 1.0, 'Soft cover', 'English', 4, NULL, 'A group of farm animals overthrows their human owner to create an egalitarian society, but the pigs begin to mimic the tyranny they rebelled against.','9780679783268.jpg'),
(9780671027360, 'The Notebook', 9.99, 90, '1996-10-01', 5.1, 8.2, 1.0, 'Soft cover', 'English', 5, NULL, 'A romantic story about a couple who fall deeply in love, navigating lifes obstacles, and growing old together despite enduring hardships.','9780671027360.jpg'),
(9780062315008, 'Dune', 12.99, 130, '1965-08-01', 6.2, 9.2, 2.0, 'Hard cover', 'English', 1, NULL, 'Set on the desert planet Arrakis, Paul Atreides navigates political intrigue, betrayal, and war to control the spice that is vital to the universe.','9780062315008.jpg'),
(9781451673319, 'The Stand', 10.99, 60, '1978-10-03', 6.1, 9.1, 2.3, 'Hard cover', 'English', 2, NULL, 'After a global pandemic wipes out most of humanity, survivors form factions to fight over the future of the world in a battle of good versus evil.','9781451673319.jpg'),
(9780062073488, 'Good Omens', 11.50, 75, '1990-05-01', 5.8, 8.5, 1.3, 'Soft cover', 'English', 3, NULL, 'An angel and a demon team up to prevent the apocalypse, trying to stop the Antichrist, who has been misplaced at birth.','9780062073488.jpg'),
(9780553573428, 'A Game of Thrones', 14.99, 140, '1996-08-06', 6.4, 9.0, 2.1, 'Hard cover', 'English', 4, NULL, 'In the political and fantastical world of Westeros, noble families vie for the Iron Throne in a deadly game of power, betrayal, and survival.','9780553573428.jpg'),
(9780743455961, 'Angels & Demons', 9.50, 65, '2000-05-01', 5.7, 8.6, 1.2, 'Soft cover', 'English', 5, NULL, 'Harvard symbologist Robert Langdon investigates the mysterious murder of a scientist and uncovers a conspiracy involving the Illuminati and the Vatican.','9780743455961.jpg'),
(9780316769488, 'The Catcher in the Rye', 7.99, 150, '1951-07-16', 5.4, 8.0, 1.1, 'Hard cover', 'English', 1, NULL, 'A disillusioned teenager, Holden Caulfield, recounts his experiences in New York City, struggling with identity and the phoniness of the adult world.','9780316769488.jpg'),
(9780141439600, 'Jane Eyre', 8.50, 130, '1847-10-16', 5.6, 8.3, 1.2, 'Soft cover', 'English', 2, NULL, 'A young orphan named Jane Eyre becomes a governess and falls in love with the enigmatic Mr. Rochester, whose dark secret threatens their happiness.','9780141439600.jpg'),
(9780064410343, 'The Outsiders', 6.99, 200, '1967-04-24', 5.0, 8.0, 1.1, 'Soft cover', 'English', 3, NULL, 'A coming-of-age story about the Greasers, a group of working-class teenagers, as they navigate life, friendship, and rivalry with the Socs.','9780064410343.jpg'),
(9780743273565, 'The Great Gatsby', 9.99, 80, '1925-04-10', 5.4, 8.2, 1.2, 'Hard cover', 'English', 4, NULL, 'A mysterious millionaire, Jay Gatsby, tries to win back his former lover Daisy Buchanan while dealing with the moral decay of 1920s society.','9780743273565.jpg'),
(9780060850524, 'To Kill a Mockingbird', 7.99, 60, '1960-07-11', 5.1, 8.1, 1.2, 'Soft cover', 'English', 5, NULL, 'A young girl learns about the complexities of racism and justice in the American South through her father, a lawyer defending an innocent black man.','9780060850524.jpg'),
(9781451621716, 'The Road', 8.50, 55, '2006-09-26', 5.5, 8.3, 1.1, 'Hard cover', 'English', 1, NULL, 'A father and his son journey through a post-apocalyptic world, facing hardships and trying to survive while maintaining their humanity.','9781451621716.jpg'),
(9780307947335, 'The Night Circus', 10.50, 50, '2011-09-13', 6.0, 9.0, 1.4, 'Soft cover', 'English', 2, NULL, 'Two magicians compete in a mysterious circus that only opens at night, testing their magical skills and the boundaries of their bond.','9780307947335.jpg'),
(9780385490818, 'Memoirs of a Geisha', 9.50, 95, '1997-09-27', 5.8, 8.4, 1.3, 'Soft cover', 'English', 3, NULL, 'The story of a young girl from an impoverished family who is sold to a geisha house and rises to fame in 1930s Japan, navigating love, politics, and power.','9780385490818.jpg'),
(9780099549482, '1984', 8.99, 100, '1949-06-08', 5.3, 8.2, 1.1, 'Hard cover', 'English', 4, NULL, 'A dystopian novel about a totalitarian regime that uses surveillance and propaganda to control its citizens.','9780099549482.jpg'),
(9780307277671, 'The Road', 9.50, 80, '2006-09-26', 5.5, 8.4, 1.1, 'Soft cover', 'English', 5, NULL, 'A father and his son journey through a post-apocalyptic world, facing hardships and trying to survive while maintaining their humanity.','9780307277671.jpg'),
(9780143124932, 'The Alchemist', 9.99, 120, '1988-01-01', 5.7, 8.5, 1.2, 'Soft cover', 'English', 1, NULL, 'A shepherd boy named Santiago sets off on a journey to discover his personal legend and the true meaning of happiness.','9780143124932.jpg'),
(9780307474278, 'The Book Thief', 11.99, 95, '2005-03-14', 5.9, 8.6, 1.4, 'Hard cover', 'English', 2, NULL, 'During World War II, a young girl named Liesel steals books and shares them with others while living with a foster family in Nazi Germany.','9780307474278.jpg'),
(9780525565342, 'Where the Crawdads Sing', 12.99, 150, '2018-08-14', 6.1, 9.1, 1.5, 'Hard cover', 'English', 3, NULL, 'A young girl, abandoned in the swamps of North Carolina, grows up isolated and becomes a suspect in a local murder case.','9780525565342.jpg'),
(9780345803481, 'Fifty Shades of Grey', 8.99, 180, '2011-06-20', 6.0, 9.0, 1.6, 'Soft cover', 'English', 4, NULL, 'A young woman enters into a complex and intense relationship with a wealthy entrepreneur, exploring themes of power, control, and love.','9780345803481.jpg'),
(9780316015844, 'Twilight', 10.99, 160, '2005-10-05', 5.8, 8.5, 1.7, 'Hard cover', 'English', 5, NULL, 'A teenage girl falls in love with a vampire, facing the dangers of a forbidden relationship while navigating the complexities of growing up.','9780316015844.jpg'),
(9780547928227, 'The Lord of the Rings', 14.50, 95, '1954-07-29', 6.5, 9.5, 2.2, 'Hard cover', 'English', 1, NULL, 'Frodo Baggins embarks on an epic journey to destroy the One Ring, aided by a diverse group of allies, while facing the power of evil forces.','9780547928227.jpg'),
(9781451648538, 'Steve Jobs', 15.99, 60, '2011-10-24', 6.0, 9.2, 1.8, 'Hard cover', 'English', 2, NULL, 'A biography of Steve Jobs, the visionary co-founder of Apple, detailing his innovative work and the impact he had on the world of technology.','9781451648538.jpg'),
(9780345538376, 'Inferno', 9.99, 130, '2013-05-14', 5.7, 8.4, 1.5, 'Soft cover', 'English', 3, NULL, 'A symbologist, Robert Langdon, investigates clues in Dante’s Divine Comedy to prevent a catastrophic event while uncovering secrets of history and art.','9780345538376.jpg'),
(9780385474542, 'The Color Purple', 7.50, 120, '1982-03-01', 5.6, 8.3, 1.2, 'Hard cover', 'English', 4, NULL, 'The story of Celie, an African-American woman who overcomes abuse and hardship to find strength, independence, and love.','9780385474542.jpg'),
(9780679405587, 'The Godfather', 9.99, 140, '1969-03-10', 5.8, 8.5, 1.4, 'Soft cover', 'English', 5, NULL, 'The Corleone family navigates the underworld of organized crime, loyalty, and betrayal in post-World War II America.','9780679405587.jpg'),
(9780062315007, 'Dune', 12.99, 100, '1965-08-01', 6.2, 9.1, 2.0, 'Hard cover', 'English', 1, NULL, 'Set on the desert planet Arrakis, Paul Atreides navigates political intrigue, betrayal, and war to control the spice that is vital to the universe.','9780062315007.jpg'),
(9780553213119, 'Frankenstein', 7.99, 75, '1818-01-01', 5.5, 8.0, 1.1, 'Soft cover', 'English', 2, NULL, 'Victor Frankenstein creates a monstrous creature and must deal with the consequences of his scientific ambition and the creature’s desire for revenge.','9780553213119.jpg'),
(9780385537858, 'The Girl with the Dragon Tattoo', 11.50, 90, '2005-08-06', 6.0, 9.0, 1.4, 'Hard cover', 'English', 3, NULL, 'Journalist Mikael Blomkvist teams up with hacker Lisbeth Salander to investigate a decades-old disappearance, uncovering dark family secrets.','9780385537858.jpg'),
(9780060850525, 'To Kill a Mockingbird', 7.99, 100, '1960-07-11', 5.4, 8.0, 1.2, 'Hard cover', 'English', 4, NULL, 'A young girl learns about the complexities of racism and justice in the American South through her father, a lawyer defending an innocent black man.','9780060850525.jpg'),
(9780385732551, 'Looking for Alaska', 8.50, 60, '2005-03-03', 5.3, 8.3, 1.2, 'Soft cover', 'English', 5, NULL, 'A young man named Miles "Pudge" Halter attends boarding school, where he forms life-changing friendships and confronts the loss of someone close.','9780385732551.jpg'),
(9781451673312, 'The Night Circus', 11.99, 80, '2011-09-13', 6.0, 9.0, 1.2, 'Hard cover', 'English', 1, NULL, 'Two magicians compete in a mysterious circus that only opens at night, testing their magical skills and the boundaries of their bond.','9781451673312.jpg'),
(9780062851653, 'Circe', 14.99, 150, '2018-04-10', 6.0, 9.0, 1.5, 'Hard cover', 'English', 2, NULL, 'Circe, a powerful witch from Greek mythology, tells her story of love, exile, and the transformation of her own identity.','9780062851653.jpg'),
(9781524748244, 'The Seven Husbands of Evelyn Hugo', 12.99, 120, '2017-06-13', 5.5, 8.5, 1.4, 'Hard cover', 'English', 3, NULL, 'An aging Hollywood star tells the story of her life, including her seven marriages, to a young journalist who uncovers shocking truths.','9781524748244.jpg'),
(9781400079955, 'The Light We Lost', 9.99, 90, '2017-04-04', 5.6, 8.4, 1.3, 'Soft cover', 'English', 4, NULL, 'Two lovers, separated by time and circumstance, reflect on their passionate relationship and the paths their lives took after they parted ways.','9781400079955.jpg'),
(9780735210066, 'The Silent Patient', 13.99, 100, '2019-02-05', 5.7, 8.5, 1.6, 'Hard cover', 'English', 5, NULL, 'A psychotherapist tries to uncover why his patient, a famous painter, shot her husband and then stopped speaking entirely, unraveling a dark secret.','9780735210066.jpg'),
(9780747538493, 'Harry Potter and the Chamber of Secrets', 15.99, 180, '1998-07-02', 6.0, 9.0, 1.5, 'Soft cover', 'English', 1, NULL, 'Harry Potter returns to Hogwarts and faces new challenges as he investigates the mystery behind the attacks on students at the school.','9780747538493.jpg'),
(9780747542155, 'Harry Potter and the Prisoner of Azkaban', 16.99, 170, '1999-07-08', 6.1, 9.2, 1.7, 'Hard cover', 'English', 1, NULL, 'Harry uncovers the truth about his past and a fugitive who has escaped from the wizarding prison, Azkaban.','9780747542155.jpg'),
(9780747551003, 'Harry Potter and the Order of the Phoenix', 17.99, 160, '2003-06-21', 6.3, 9.5, 2.1, 'Hard cover', 'English', 1, NULL, 'Harry returns to Hogwarts and discovers a secret society aimed at fighting the Dark Lord, while dealing with the Ministry of Magic’s increasing interference.','9780747551003.jpg'),
(9780747581086, 'Harry Potter and the Half-Blood Prince', 18.99, 150, '2005-07-16', 6.4, 9.3, 2.0, 'Hard cover', 'English', 1, NULL, 'Harry learns about the secrets of Lord Voldemort’s past and his quest to find and destroy the Dark Lord’s Horcruxes.','9780747581086.jpg');


-----------------------------------------
-- Insert sample data for payment (20 entries)
-----------------------------------------
INSERT INTO payment (transaction_id)
VALUES
('TXN1234567890'),
('TXN9876543210'),
('TXN1122334455'),
('TXN5566778899'),
('TXN9988776655'),
('TXN4433221100'),
('TXN6677889900'),
('TXN2233445566'),
('TXN3344556677'),
('TXN7788990011'),
('TXN8899001122'),
('TXN0011223344'),
('TXN4455667788'),
('TXN5566778899'),
('TXN6677889900'),
('TXN7788990011'),
('TXN8899001122'),
('TXN9900112233'),
('TXN0011223344'),
('TXN1122334455');

-----------------------------------------
-- Insert sample data for orders (20 entries)
-----------------------------------------
INSERT INTO orders (
    status, created_at, updated_at, shipping_date, delivery_date, 
    address, zip_code, nif, phone, amount, 
    user_id, country_id, payment_id
)
VALUES
('Delivered', '2023-10-01 10:30:00', NULL, NULL, NULL, '123 Elm St', '12345', '123456789', '555-1234', 50.99, 1, 1, 1),
('Delivered', '2023-10-02 09:15:00', '2023-10-03 14:00:00', NULL, NULL, '456 Maple St', '54321', NULL, '555-5678', 120.00, 2, 2, 2),
('Delivered', '2023-10-03 11:00:00', '2023-10-04 16:00:00', NULL, NULL, '789 Oak St', '67890', '987654321', '555-8765', 75.45, 3, 3, 3),
('Delivered', '2023-10-05 13:30:00', '2023-10-06 18:00:00', '2023-10-07 10:00:00', NULL, '101 Pine St', '11223', NULL, '555-4321', 55.80, 4, 4, 4),
('Delivered', '2023-10-06 15:45:00', NULL, NULL, NULL, '202 Birch St', '33445', '223344556', '555-6789', 34.20, 5, 5, 5),
('Delivered', '2023-10-07 12:00:00', NULL, NULL, NULL, '303 Cedar St', '55667', NULL, '555-9876', 99.95, 6, 6, 6),
('Delivered', '2023-10-08 09:45:00', '2023-10-09 12:30:00', NULL, NULL, '404 Aspen St', '77889', '556677889', '555-8764', 88.40, 7, 7, 7),
('Delivered', '2023-10-10 11:15:00', '2023-10-11 15:45:00', '2023-10-12 08:30:00', NULL, '505 Willow St', '99101', NULL, '555-6543', 64.30,  8, 8, 8),
('Delivered', '2023-10-11 13:50:00', '2023-10-12 17:20:00', NULL, NULL, '606 Spruce St', '11223', '334455667', '555-4321', 43.50,9, 9, 9),
('Delivered', '2023-10-13 10:00:00', '2023-10-14 14:30:00', '2023-10-15 11:45:00', NULL, '707 Fir St', '33455', NULL, '555-3210', 110.70, 10, 10, 10),
('Delivered', '2023-10-14 12:25:00', NULL, NULL, NULL, '808 Beech St', '55677', '445566778', '555-1230', 60.75, 11, 1, 11),
('Delivered', '2023-10-15 09:30:00', '2023-10-16 13:15:00', NULL, NULL, '909 Hickory St', '77899', NULL, '555-8765', 150.90, 12, 2, 12),
('Delivered', '2023-10-16 14:00:00', '2023-10-17 18:20:00', '2023-10-18 09:45:00', NULL, '1010 Walnut St', '99001', '667788990', '555-6789', 95.40,  13, 3, 13),
('Delivered', '2023-10-17 11:00:00', NULL, NULL, NULL, '1111 Magnolia St', '22112', NULL, '555-9876', 35.70,14, 4, 14),
('Delivered', '2023-10-18 16:30:00', NULL, NULL, NULL, '1212 Redwood St', '33445', '778899001', '555-6543', 125.65, 15, 5, 15),
('Delivered', '2023-10-19 08:45:00', '2023-10-20 11:20:00', NULL, NULL, '1313 Cypress St', '55667', NULL, '555-4321', 87.00, 16, 6, 16),
('Delivered', '2023-10-20 09:00:00', '2023-10-21 13:00:00', NULL, NULL, '1414 Maple St', '77899', '889900112', '555-3210', 56.45,17, 7, 17),
('Delivered', '2023-10-21 12:20:00', '2023-10-22 16:00:00', '2023-10-23 10:10:00', NULL, '1515 Oak St', '99001', NULL, '555-8764', 140.30, 18, 8, 18),
('Delivered', '2023-10-22 15:15:00', NULL, NULL, NULL, '1616 Elm St', '22334', '991122334', '555-6543', 65.50,19, 9, 19),
('Delivered', '2023-10-23 11:30:00', '2023-10-24 15:30:00', '2023-10-25 09:20:00', NULL, '1717 Pine St', '44556', NULL, '555-1234', 145.75, 20, 10, 20),
('Pending', '2023-10-24 10:00:00', NULL, NULL, NULL, '1818 Cedar St', '55667', NULL, '555-4321', 75.50, 1, 1, 1),
('Shipped', '2023-10-25 14:00:00', '2023-10-26 09:00:00', NULL, NULL, '1919 Birch St', '33445', '223344556', '555-5678', 44.90,  2, 2, 2),
('Shipped', '2023-10-26 12:30:00', '2023-10-27 13:15:00', NULL, NULL, '2020 Walnut St', '22334', NULL, '555-8765', 102.00,  3, 3, 3),
('Shipped', '2023-10-27 16:00:00', '2023-10-28 10:00:00', '2023-10-29 11:30:00', NULL, '2121 Spruce St', '55667', '556677889', '555-4321', 68.70,  4, 4, 4),
('Cancelled', '2023-10-28 08:15:00', NULL, NULL, NULL, '2222 Oak St', '11223', NULL, '555-6789', 27.40, 5, 5, 5),
('Pending', '2023-10-29 11:45:00', NULL, NULL, NULL, '2323 Maple St', '33445', '667788990', '555-9876', 89.60, 6, 6, 6),
('Shipped', '2023-10-30 09:30:00', '2023-10-31 12:15:00', NULL, NULL, '2424 Cedar St', '55667', NULL, '555-8764', 33.80,7, 7, 7),
('Shipped', '2023-10-31 13:00:00', '2023-11-01 16:20:00', '2023-11-02 09:10:00', NULL, '2525 Pine St', '11223', NULL, '555-3210', 101.20, 8, 8, 8),
('Shipped', '2023-11-01 14:30:00', NULL, NULL, NULL, '2626 Fir St', '33445', '778899001', '555-6543', 76.25, 9, 9, 9),
('Pending', '2023-11-02 10:45:00', NULL, NULL, NULL, '2727 Spruce St', '55667', NULL, '555-4321', 54.80, 10, 10, 10),
('Shipped', '2023-11-03 09:20:00', '2023-11-04 13:30:00', NULL, NULL, '2828 Oak St', '11223', '889900112', '555-5678', 92.50,11, 1, 11),
('Delivered', '2023-11-04 15:10:00', '2023-11-05 17:00:00', '2023-11-06 08:30:00', NULL, '2929 Maple St', '33445', NULL, '555-8765', 44.15,  2, 2, 12),
('Delivered', '2023-11-05 11:00:00', NULL, NULL, NULL, '3030 Walnut St', '55667', '556677889', '555-9876', 58.00, 13, 3, 13),
('Cancelled', '2023-11-06 12:45:00', NULL, NULL, NULL, '3131 Elm St', '11223', NULL, '555-3210', 18.99, 14, 4, 14),
('Shipped', '2023-11-07 14:30:00', '2023-11-08 15:00:00', NULL, NULL, '3232 Cedar St', '33445', '667788990', '555-4321', 99.95,15, 5, 15),
('Delivered', '2023-11-08 10:15:00', '2023-11-09 12:45:00', '2023-11-10 10:00:00', NULL, '3333 Pine St', '55667', NULL, '555-6789', 85.60,16, 6, 16),
('Shipped', '2023-11-09 09:45:00', '2023-11-10 11:20:00', NULL, NULL, '3434 Oak St', '11223', '889900112', '555-3210', 123.80, 17, 7, 17),
('Pending', '2023-11-10 14:00:00', NULL, NULL, NULL, '3535 Birch St', '33445', NULL, '555-8764', 32.30, 18, 8, 18),
('Cancelled', '2023-11-11 12:30:00', NULL, NULL, NULL, '3636 Spruce St', '55667', '991122334', '555-6543', 15.45, 19, 9, 19),
('Delivered', '2023-11-12 11:00:00', '2023-11-13 14:15:00', '2023-11-14 09:30:00', NULL, '3737 Maple St', '33445', NULL, '555-4321', 55.75,  20, 10, 20);



-----------------------------------------
-- Insert sample data for order_book (20 entries)
-----------------------------------------
INSERT INTO order_book (quantity, book_price, book_id, order_id)
VALUES
(2, 19.99, 1, 1),
(1, 25.50, 2, 2),
(3, 15.00, 3, 3),
(1, 10.75, 4, 4),
(4, 8.99, 5, 5),
(2, 18.50, 6, 6),
(3, 12.00, 7, 7),
(1, 24.99, 8, 8),
(2, 17.99, 9, 9),
(5, 7.49, 10, 10),
(1, 13.50, 11, 11),
(2, 21.99, 12, 12),
(3, 9.99, 13, 13),
(1, 29.99, 14, 14),
(2, 16.99, 15, 15),
(4, 5.99, 16, 16),
(1, 19.99, 17, 17),
(2, 11.50, 18, 18),
(1, 23.75, 19, 19),
(3, 14.25, 20, 20),
(1, 12.99, 4, 21);

-----------------------------------------
-- Insert sample data for review (20 entries)
-----------------------------------------
INSERT INTO review (comment, date, rating, book_id, user_id)
VALUES 
('A masterpiece that captures the human condition.', '2023-08-12 14:23:00+00', 5, 1, 1),
('A thrilling and immersive read!', '2023-09-02 10:11:00+00', 4, 2, 2),
('Very captivating and thought-provoking.', '2023-09-12 16:34:00+00', 4, 3, 3),
('A bit slow at times, but still enjoyable.', '2023-10-01 11:22:00+00', 3, 4, 4),
('Absolutely loved it, would recommend!', '2023-10-05 08:13:00+00', 5, 5, 5),
('An intense and powerful novel.', '2023-10-12 09:45:00+00', 4, 6, 6),
('Left me thinking long after I finished.', '2023-10-14 15:55:00+00', 5, 7, 7),
('I couldn’t put it down!', '2023-10-20 18:30:00+00', 5, 8, 8),
('Found it very inspiring.', '2023-10-25 20:40:00+00', 4, 9, 9),
('Not what I expected, but good!', '2023-10-29 17:25:00+00', 3, 10, 10),
('Interesting, but not my favorite.', '2023-10-30 08:19:00+00', 3, 11, 11),
('Great storytelling and characters.', '2023-11-01 12:33:00+00', 5, 12, 12),
('Fascinating from start to finish.', '2023-11-02 11:18:00+00', 4, 13, 13),
('Challenging but worth it.', '2023-11-03 13:40:00+00', 4, 14, 14),
('A beautiful, unforgettable tale.', '2023-11-04 16:22:00+00', 5, 15, 15),
('I had mixed feelings about this one.', '2023-11-05 14:12:00+00', 3, 16, 16),
('A true classic in every sense.', '2023-11-06 12:33:00+00', 5, 17, 17),
('Not my genre, but it was decent.', '2023-11-07 10:00:00+00', 3, 18, 18),
('Absolutely fascinating and detailed.', '2023-11-08 13:45:00+00', 4, 19, 19),
('A brilliant work, worth every page.', '2023-11-09 16:18:00+00', 5, 20, 20);

-----------------------------------------
-- Insert sample data for authorship (50 entries)
-----------------------------------------
INSERT INTO authorship (book_id, author_id)
VALUES
(1, 1),
(1, 2),
(2, 1),
(2, 3),
(3, 4),
(3, 2),
(4, 5),
(4, 1),
(5, 3),
(5, 6),
(6, 7),
(6, 2),
(7, 8),
(7, 4),
(8, 9),
(8, 5),
(9, 10),
(9, 6),
(10, 1),
(10, 11),
(11, 12),
(11, 7),
(12, 2),
(12, 13),
(13, 14),
(13, 3),
(14, 1),
(14, 15),
(15, 16),
(15, 17),
(16, 18),
(16, 19),
(17, 20),
(17, 1),
(18, 2),
(18, 10),
(19, 20),
(19, 3),
(20, 20),
(20, 2),
(21, 20),
(21, 5),
(22, 4),
(22, 6),
(23, 17),
(23, 16),
(24, 16),
(24, 15),
(25, 3),
(25, 1),
(26, 1),
(26, 3),
(27, 3),
(27, 12),
(28, 6),
(28, 7),
(29, 8),
(29, 2),
(30, 7),
(30, 8),
(31, 9),
(31, 1),
(32, 4),
(32, 3),
(33, 4),
(33, 6),
(34, 4),
(34, 7),
(35, 5),
(35, 1),
(36, 2),
(36, 6),
(37, 17),
(37, 3),
(38, 18),
(38, 19),
(39, 10),
(39, 1),
(40, 2),
(40, 1),
(41, 2),
(41, 3),
(42, 3),
(42, 4);


-----------------------------------------
-- Insert sample data for cart_item (15 entries)
-----------------------------------------
INSERT INTO cart_item (quantity, user_id, book_id)
VALUES
(2, 1, 1),  -- User 1 has 2 copies of Book 1
(1, 2, 2),  -- User 2 has 1 copy of Book 2
(3, 1, 3),  -- User 1 has 3 copies of Book 3
(1, 3, 4),  -- User 3 has 1 copy of Book 4
(2, 2, 5),  -- User 2 has 2 copies of Book 5
(1, 4, 6),  -- User 4 has 1 copy of Book 6
(5, 5, 7),  -- User 5 has 5 copies of Book 7
(3, 3, 8),  -- User 3 has 3 copies of Book 8
(1, 2, 9),  -- User 2 has 1 copy of Book 9
(4, 1, 10), -- User 1 has 4 copies of Book 10
(2, 4, 11), -- User 4 has 2 copies of Book 11
(1, 5, 12), -- User 5 has 1 copy of Book 12
(3, 2, 13), -- User 2 has 3 copies of Book 13
(2, 3, 14), -- User 3 has 2 copies of Book 14
(1, 4, 15), -- User 4 has 1 copy of Book 15
(3, 5, 16); -- User 5 has 3 copies of Book 16

-----------------------------------------
-- Insert sample data for wish_list (60 entries)
-----------------------------------------
INSERT INTO wish_list (user_id, book_id)
VALUES
(1, 1),
(1, 2),
(1, 3),
(1, 4),
(1, 5),
(1, 6),
(1, 7),
(1, 8),
(1, 9),
(1, 10),
(2, 11),
(2, 12),
(2, 13),
(2, 14),
(2, 15),
(2, 16),
(2, 17),
(2, 18),
(2, 19),
(2, 20),
(3, 21),
(3, 22),
(3, 23),
(3, 24),
(3, 25),
(3, 26),
(3, 27),
(3, 28),
(3, 29),
(3, 30),
(4, 31),
(4, 32),
(4, 33),
(4, 34),
(4, 35),
(4, 36),
(4, 37),
(4, 38),
(4, 39),
(4, 40),
(5, 41),
(5, 42),
(5, 43),
(5, 44),
(5, 45),
(5, 46),
(5, 47),
(5, 48),
(5, 49),
(5, 50),
(6, 49),
(6, 48),
(6, 47),
(6, 46),
(6, 45),
(6, 44),
(6, 43),
(6, 42),
(6, 41),
(6, 40);

-----------------------------------------
-- Insert sample data for wish_list (100 entries)
-----------------------------------------
INSERT INTO categorization (book_id, category_id)
VALUES
(1, 1),
(1, 2),
(1, 3),
(2, 1),
(2, 2),
(2, 4),
(3, 2),
(3, 3),
(3, 5),
(4, 1),
(4, 4),
(4, 5),
(5, 2),
(5, 6),
(6, 1),
(6, 2),
(7, 3),
(7, 5),
(7, 6),
(8, 4),
(8, 5),
(8, 6),
(9, 1),
(9, 2),
(9, 3),
(10, 2),
(10, 4),
(10, 5),
(11, 1),
(11, 3),
(11, 6),
(12, 1),
(12, 2),
(12, 4),
(13, 5),
(13, 6),
(14, 1),
(14, 3),
(14, 4),
(15, 2),
(15, 3),
(15, 5),
(16, 1),
(16, 2),
(16, 6),
(17, 4),
(17, 5),
(18, 1),
(18, 2),
(19, 3),
(19, 4),
(20, 2),
(20, 5),
(21, 1),
(21, 3),
(21, 6),
(22, 1),
(22, 2),
(23, 3),
(23, 5),
(24, 7),
(24, 6),
(25, 1),
(25, 9),
(25, 3),
(26, 1),
(26, 4),
(26, 5),
(27, 2),
(27, 8),
(28, 5),
(29, 1),
(29, 3),
(30, 4),
(30, 6),
(31, 2),
(31, 3),
(31, 5),
(32, 1),
(32, 2),
(32, 6),
(33, 3),
(33, 4),
(34, 7),
(34, 2),
(35, 5),
(36, 1),
(36, 3),
(36, 6),
(37, 4),
(37, 5),
(38, 2),
(38, 3),
(39, 1),
(39, 7),
(40, 4),
(41, 5),
(42, 1),
(42, 8),
(43, 2),
(44, 9),
(45, 1),
(45, 2),
(46, 3),
(47, 4),
(48, 1),
(49, 2),
(49, 3),
(48, 5),
(47, 1),
(46, 2),
(45, 4),
(44, 5),
(43, 1),
(42, 2),
(41, 3),
(40, 5),
(39, 3);
---