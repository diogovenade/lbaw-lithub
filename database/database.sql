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

CREATE TABLE "order" (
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
   card_number TEXT NOT NULL,
   id_user INTEGER REFERENCES users(id) ON UPDATE CASCADE ON DELETE CASCADE,
   id_country INTEGER REFERENCES country(id) ON UPDATE CASCADE,
   id_payment INTEGER REFERENCES payment(id) ON UPDATE CASCADE
);

CREATE TABLE notification (
   id SERIAL PRIMARY KEY,
   is_order_notification BOOLEAN NOT NULL,
   date TIMESTAMP WITH TIME ZONE NOT NULL,
   id_user INTEGER REFERENCES users(id) ON UPDATE CASCADE ON DELETE CASCADE,
   id_order INTEGER REFERENCES "order"(id) ON UPDATE CASCADE ON DELETE CASCADE,
   id_book INTEGER REFERENCES book(id) ON UPDATE CASCADE ON DELETE CASCADE
);

CREATE TABLE package (
   id SERIAL PRIMARY KEY,
   quantity INTEGER NOT NULL DEFAULT 1 CHECK (quantity > 0),
   book_price NUMERIC NOT NULL,
   id_book INTEGER REFERENCES book(id) ON UPDATE CASCADE ON DELETE CASCADE,
   id_order INTEGER REFERENCES "order"(id) ON UPDATE CASCADE ON DELETE CASCADE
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
