-----------------------------------------
-- Drop old schema
-----------------------------------------

DROP TABLE IF EXISTS order_book CASCADE;
DROP TABLE IF EXISTS cart_item CASCADE;
DROP TABLE IF EXISTS notification CASCADE;
DROP TABLE IF EXISTS review CASCADE;
DROP TABLE IF EXISTS orders CASCADE;
DROP TABLE IF EXISTS authorship CASCADE;
DROP TABLE IF EXISTS categorization CASCADE;
DROP TABLE IF EXISTS wish_list CASCADE;
DROP TABLE IF EXISTS book CASCADE;
DROP TABLE IF EXISTS payment CASCADE;
DROP TABLE IF EXISTS country CASCADE;
DROP TABLE IF EXISTS discount CASCADE;
DROP TABLE IF EXISTS author CASCADE;
DROP TABLE IF EXISTS publisher CASCADE;
DROP TABLE IF EXISTS category CASCADE;
DROP TABLE IF EXISTS users CASCADE;

DROP TYPE IF EXISTS language;
DROP TYPE IF EXISTS binding;
DROP TYPE IF EXISTS payment_type;
DROP TYPE IF EXISTS status;

-----------------------------------------
-- Enums
-----------------------------------------

CREATE TYPE status AS ENUM ('Pending', 'Confirmed', 'Shipped', 'Delivered', 'Cancelled');

CREATE TYPE language AS ENUM ('English', 'Portuguese', 'French', 'Spanish', 'German');

CREATE TYPE binding AS ENUM ('Hard cover', 'Soft cover', 'Saddle stitching', 'Spiral binding', 'Wire binding');

CREATE TYPE payment_type AS ENUM ('Transfer', 'Card', 'MBWay');
-----------------------------------------
-- Tables
-----------------------------------------

CREATE TABLE users (
   id SERIAL PRIMARY KEY,
   email TEXT NOT NULL CONSTRAINT user_email_uk UNIQUE,
   name TEXT NOT NULL,
   password TEXT NOT NULL,
   profile_picture TEXT DEFAULT 'default_pp', -- change to actual picture
   address TEXT,
   is_admin BOOLEAN NOT NULL DEFAULT FALSE,
   is_blocked BOOLEAN NOT NULL DEFAULT FALSE,
   unblock_appeal TEXT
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
   profile_picture TEXT DEFAULT 'defaultPP'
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
   payment_type payment_type NOT NULL,
   iban TEXT,
   account_id TEXT,
   swift TEXT,
   card_number TEXT,
   phone TEXT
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
   id_publisher INTEGER REFERENCES publisher(id) ON UPDATE CASCADE,
   id_discount INTEGER REFERENCES discount(id) ON UPDATE CASCADE
);

CREATE TABLE review (
   id SERIAL PRIMARY KEY,
   comment TEXT,
   date TIMESTAMP WITH TIME ZONE NOT NULL,
   rating INTEGER NOT NULL CHECK (rating >= 1 AND rating <= 5),
   id_book INTEGER REFERENCES book(id) ON UPDATE CASCADE ON DELETE CASCADE,
   id_user INTEGER REFERENCES users(id) ON UPDATE CASCADE ON DELETE CASCADE
);

CREATE TABLE cart_item (
   id SERIAL PRIMARY KEY,
   quantity INTEGER NOT NULL DEFAULT 1 CHECK (quantity > 0),
   id_user INTEGER REFERENCES users(id) ON UPDATE CASCADE ON DELETE CASCADE,
   id_book INTEGER REFERENCES book(id) ON UPDATE CASCADE ON DELETE CASCADE
);

CREATE TABLE orders (
   id SERIAL PRIMARY KEY,
   status status NOT NULL DEFAULT 'Pending',
   ordered_date TIMESTAMP WITH TIME ZONE NOT NULL,
   shipping_date TIMESTAMP WITH TIME ZONE CHECK (shipping_date > ordered_date),
   delivery_date TIMESTAMP WITH TIME ZONE CHECK (delivery_date > shipping_date),
   address TEXT NOT NULL,
   zip_code TEXT NOT NULL,
   nif TEXT,
   phone TEXT NOT NULL,
   amount NUMERIC NOT NULL CHECK (amount > 0),
   id_user INTEGER REFERENCES users(id) ON UPDATE CASCADE ON DELETE CASCADE,
   id_country INTEGER REFERENCES country(id) ON UPDATE CASCADE,
   id_payment INTEGER REFERENCES payment(id) ON UPDATE CASCADE
);

CREATE TABLE notification (
   id SERIAL PRIMARY KEY,
   is_order_notification BOOLEAN NOT NULL,
   date TIMESTAMP WITH TIME ZONE NOT NULL,
   id_user INTEGER REFERENCES users(id) ON UPDATE CASCADE ON DELETE CASCADE,
   id_order INTEGER REFERENCES orders(id) ON UPDATE CASCADE ON DELETE CASCADE,
   id_book INTEGER REFERENCES book(id) ON UPDATE CASCADE ON DELETE CASCADE
);

CREATE TABLE order_book (
   id SERIAL PRIMARY KEY,
   quantity INTEGER NOT NULL DEFAULT 1 CHECK (quantity > 0),
   book_price NUMERIC NOT NULL,
   id_book INTEGER REFERENCES book(id) ON UPDATE CASCADE ON DELETE CASCADE,
   id_order INTEGER REFERENCES orders(id) ON UPDATE CASCADE ON DELETE CASCADE
);

CREATE TABLE wish_list (
   id_user INTEGER REFERENCES users(id) ON UPDATE CASCADE ON DELETE CASCADE,
   id_book INTEGER REFERENCES book(id) ON UPDATE CASCADE ON DELETE CASCADE,
   PRIMARY KEY (id_user, id_book)
);

CREATE TABLE categorization (
   id_book INTEGER REFERENCES book(id) ON UPDATE CASCADE ON DELETE CASCADE,
   id_category INTEGER REFERENCES category(id) ON UPDATE CASCADE ON DELETE CASCADE,
   PRIMARY KEY (id_book, id_category)
);

CREATE TABLE authorship (
   id_book INTEGER REFERENCES book(id) ON UPDATE CASCADE ON DELETE CASCADE,
   id_author INTEGER REFERENCES author(id) ON UPDATE CASCADE ON DELETE CASCADE,
   PRIMARY KEY (id_book, id_author)
);


-----------------------------------------
-- Indices
-----------------------------------------

CREATE INDEX user_order ON orders USING hash (id_user);
CREATE INDEX user_notification ON notification USING hash (id_user);

-- Add column to book to store computed ts_vector. 
ALTER TABLE book 
ADD COLUMN tsvector TSVECTOR; 
--Create a function to automatically update ts_vector. 
CREATE FUNCTION book_search_update() 
RETURNS TRIGGER AS $$ 
BEGIN 
   IF TG_OP = 'INSERT' THEN 
      NEW.tsvector =( setweight(to_tsvector('english',NEW.title), 'A') || setweight(to_tsvector('english',NEW.synopsis), 'C')); 
   END IF; 
   
   IF TG_OP = 'UPDATE' THEN 
      IF (NEW.title <> OLD.title OR NEW.synopsis <> OLD.synopsis) THEN 
         NEW.tsvector =( setweight(to_tsvector('english',NEW.title), 'A') || setweight(to_tsvector('english',NEW.synopsis), 'C'));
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



-----------------------------------------
-- Triggers
-----------------------------------------

CREATE OR REPLACE FUNCTION check_user_has_received_book()
RETURNS TRIGGER AS $$
BEGIN
   IF NOT EXISTS (
      SELECT 1 
      FROM orders o
      JOIN order_book ob ON o.id = ob.id_order
      WHERE o.id_user = NEW.id_user
      AND ob.id_book = NEW.id_book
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
      WHERE id = NEW.id_book AND stock <= 0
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
        WHERE id_user = NEW.id_user AND id_book = NEW.id_book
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




CREATE OR REPLACE FUNCTION create_order_notification()
RETURNS TRIGGER AS $$
BEGIN
   INSERT INTO notification (is_order_notification, date, id_user, id_order)
   VALUES (TRUE, NOW(), NEW.id_user, NEW.id);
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
    IF NEW.id_discount IS NOT NULL AND (OLD.id_discount IS DISTINCT FROM NEW.id_discount) THEN
        INSERT INTO notification (id_user, is_order_notification, date, id_book)
        SELECT id_user, FALSE, NOW(), NEW.id 
        FROM wish_list
        WHERE id_book = NEW.id;
    END IF;
    RETURN NEW;
END;
$$ LANGUAGE plpgsql;

CREATE TRIGGER trg_create_discount_notification
AFTER UPDATE OF id_discount ON book
FOR EACH ROW
WHEN (OLD.id_discount IS DISTINCT FROM NEW.id_discount AND NEW.id_discount IS NOT NULL)
EXECUTE FUNCTION create_discount_notification();



-----------------------------------------
-- Transactions
-----------------------------------------

CREATE OR REPLACE FUNCTION delete_user(user_id INT) RETURNS VOID AS
$BODY$
BEGIN
   SET TRANSACTION ISOLATION LEVEL SERIALIZABLE;

   UPDATE review
   SET id_user = NULL
   WHERE id_user = user_id;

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
        SELECT ci.id_book, ci.quantity, 
               COALESCE(b.price * (1 - d.percentage / 100), b.price) AS price_with_discount
        FROM cart_item ci 
        JOIN book b ON ci.id_book = b.id 
        LEFT JOIN discount d ON b.id_discount = d.id
        WHERE ci.id_user = user_id
    LOOP
        SELECT b.title INTO book_name
        FROM book b
        WHERE b.id = book_id;

        IF (SELECT stock FROM book WHERE id = book_id) < quantity THEN
            RAISE EXCEPTION 'Not enough stock for book "%"', book_name;
        END IF;

        total_amount := total_amount + (book_price * quantity);
    END LOOP;

    INSERT INTO orders (status, ordered_date, address, zip_code, phone, amount, id_user, id_payment)
    VALUES ('Pending', NOW(), address, zip_code, phone, total_amount, user_id, payment_id)
    RETURNING id INTO order_id;

    FOR book_id, quantity IN 
        SELECT ci.id_book, ci.quantity 
        FROM cart_item ci 
        WHERE ci.id_user = user_id
    LOOP
        book_price := (SELECT COALESCE(b.price * (1 - d.percentage / 100), b.price)
                       FROM book b 
                       LEFT JOIN discount d ON b.id_discount = d.id
                       WHERE b.id = book_id);

        INSERT INTO order_book (id_order, id_book, quantity, book_price)
        VALUES (order_id, book_id, quantity, book_price);

        UPDATE book SET stock = stock - quantity WHERE id = book_id;
    END LOOP;

    DELETE FROM cart_item WHERE id_user = user_id;
    
END;
$BODY$
LANGUAGE plpgsql;

CREATE OR REPLACE FUNCTION get_purchase_history(user_id INT)
RETURNS TABLE (
    order_id INT,
    ordered_date TIMESTAMPTZ,
    status TEXT,
    amount NUMERIC,
    book_title TEXT,
    quantity INT,
    book_price NUMERIC
) AS
$BODY$
BEGIN
    RETURN QUERY
    SELECT o.id AS order_id, o.ordered_date, o.status::TEXT, o.amount, b.title AS book_title, ob.quantity, ob.book_price
    FROM orders o
    JOIN order_book ob ON o.id = ob.id_order
    JOIN book b ON ob.id_book = b.id
    WHERE o.id_user = user_id
    ORDER BY o.ordered_date DESC;
END;
$BODY$
LANGUAGE plpgsql;
