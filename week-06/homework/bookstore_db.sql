/*
 * Student Name: Le Thu Phuong
 * Student ID: 23070512
 * Assignment: Homework 06 - Online Bookstore Database
 * Date: 2026-12-06
 * Target: MySQL 8.0.16+ / MariaDB 10.4+ (InnoDB)
 * WARNING: This script replaces the existing bookstore_db database.
 * All records are fictional demonstration data, not real customer accounts.
 *
 * Normalization (3NF):
 * 1NF: Each column holds a single value; authors and categories are not
 *      stored as comma-separated lists. Junction tables model these sets.
 * 2NF: Composite keys in book_authors and book_categories identify each
 *      pair; neither junction stores attributes dependent on only one key.
 *      An order line is identified by its ID and unique (order_id, book_id).
 * 3NF: Publisher, author, category and customer details are stored in
 *      their own tables, rather than repeated in books or orders.
 *      A parent category is represented by a self-referencing foreign key.
 *      An order shipping address and order item unit price are historical
 *      transaction facts, independent of current customer addresses/prices.
 *      The subtotal is a generated column, not independently stored input.
 *      The order total_amount is a deliberately stored transaction total
 *      required by the assignment (a controlled summary/denormalization).
 *      It must be recalculated from order items if they are edited.
 *      The normalized core avoids transitive dependencies; the required
 *      derived totals are explicitly documented rather than claimed to be
 *      independent normalized facts. Seed totals match all seeded lines.
 */

DROP DATABASE IF EXISTS bookstore_db;
CREATE DATABASE bookstore_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE bookstore_db;
SET NAMES utf8mb4;

-- Create independent tables before dependent tables.

-- Independent author profiles; one author can write multiple books.
CREATE TABLE authors (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(120) NOT NULL,
    biography TEXT,
    nationality VARCHAR(80),
    birth_date DATE,
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Publisher details; unique names identify distinct publishers.
CREATE TABLE publishers (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(150) NOT NULL UNIQUE,
    address VARCHAR(255) NOT NULL,
    website VARCHAR(255),
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Genres; optional parent_id models sub-genres (deletion detaches children).
CREATE TABLE categories (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL UNIQUE,
    description TEXT,
    parent_id INT UNSIGNED DEFAULT NULL,
    CONSTRAINT fk_categories_parent FOREIGN KEY (parent_id)
        REFERENCES categories(id) ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Catalog; unique ISBN, required publisher, positive price and nonnegative stock.
CREATE TABLE books (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(200) NOT NULL,
    isbn VARCHAR(13) NOT NULL UNIQUE,
    publisher_id INT UNSIGNED NOT NULL,
    description TEXT,
    price DECIMAL(12,2) NOT NULL,
    stock INT NOT NULL DEFAULT 0,
    publication_date DATE NOT NULL,
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT chk_books_price CHECK (price > 0),
    CONSTRAINT chk_books_stock CHECK (stock >= 0),
    CONSTRAINT fk_books_publisher FOREIGN KEY (publisher_id)
        REFERENCES publishers(id) ON DELETE RESTRICT ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Book-author junction; composite PK prevents duplicate pairs; dependent links cascade.
CREATE TABLE book_authors (
    book_id INT UNSIGNED NOT NULL,
    author_id INT UNSIGNED NOT NULL,
    PRIMARY KEY (book_id, author_id),
    CONSTRAINT fk_book_authors_book FOREIGN KEY (book_id)
        REFERENCES books(id) ON DELETE CASCADE ON UPDATE CASCADE,
    CONSTRAINT fk_book_authors_author FOREIGN KEY (author_id)
        REFERENCES authors(id) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Book-category junction; composite PK prevents duplicate pairs; dependent links cascade.
CREATE TABLE book_categories (
    book_id INT UNSIGNED NOT NULL,
    category_id INT UNSIGNED NOT NULL,
    PRIMARY KEY (book_id, category_id),
    CONSTRAINT fk_book_categories_book FOREIGN KEY (book_id)
        REFERENCES books(id) ON DELETE CASCADE ON UPDATE CASCADE,
    CONSTRAINT fk_book_categories_category FOREIGN KEY (category_id)
        REFERENCES categories(id) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Customer profiles; unique email and password hash, never a plaintext password.
CREATE TABLE customers (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(120) NOT NULL,
    email VARCHAR(150) NOT NULL UNIQUE,
    password_hash VARCHAR(255) NOT NULL,
    phone VARCHAR(20),
    address VARCHAR(255) NOT NULL,
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Order header; restrict customer deletion to retain order history; total is a transaction snapshot.
CREATE TABLE orders (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    customer_id INT UNSIGNED NOT NULL,
    order_date DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    status ENUM('pending', 'processing', 'shipped', 'delivered', 'cancelled')
        NOT NULL DEFAULT 'pending',
    total_amount DECIMAL(14,2) NOT NULL DEFAULT 0.00,
    shipping_address VARCHAR(255) NOT NULL,
    CONSTRAINT chk_orders_total CHECK (total_amount >= 0),
    CONSTRAINT fk_orders_customer FOREIGN KEY (customer_id)
        REFERENCES customers(id) ON DELETE RESTRICT ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Order lines; unique book per order, positive quantity/price, generated subtotal; preserve book history.
CREATE TABLE order_items (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    order_id INT UNSIGNED NOT NULL,
    book_id INT UNSIGNED NOT NULL,
    quantity INT NOT NULL,
    unit_price DECIMAL(12,2) NOT NULL,
    subtotal DECIMAL(14,2) GENERATED ALWAYS AS (quantity * unit_price) STORED,
    CONSTRAINT uq_order_book UNIQUE (order_id, book_id),
    CONSTRAINT chk_order_items_quantity CHECK (quantity > 0),
    CONSTRAINT chk_order_items_price CHECK (unit_price > 0),
    CONSTRAINT fk_order_items_order FOREIGN KEY (order_id)
        REFERENCES orders(id) ON DELETE CASCADE ON UPDATE CASCADE,
    CONSTRAINT fk_order_items_book FOREIGN KEY (book_id)
        REFERENCES books(id) ON DELETE RESTRICT ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- One review per customer/book pair; rating range 1-5; dependent reviews cascade.
CREATE TABLE reviews (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    customer_id INT UNSIGNED NOT NULL,
    book_id INT UNSIGNED NOT NULL,
    rating TINYINT NOT NULL,
    comment TEXT,
    review_date DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT uq_customer_book_review UNIQUE (customer_id, book_id),
    CONSTRAINT chk_reviews_rating CHECK (rating BETWEEN 1 AND 5),
    CONSTRAINT fk_reviews_customer FOREIGN KEY (customer_id)
        REFERENCES customers(id) ON DELETE CASCADE ON UPDATE CASCADE,
    CONSTRAINT fk_reviews_book FOREIGN KEY (book_id)
        REFERENCES books(id) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Seed data. All monetary values are in VND; line prices are historical.
START TRANSACTION;

-- authors sample records.
INSERT INTO authors (id, name, biography, nationality, birth_date) VALUES
    (1, 'Nguyen Minh Anh', 'Writes introductory programming guides.', 'Vietnam', '1985-03-12'),
    (2, 'Tran Quoc Huy', 'Writes about software architecture.', 'Vietnam', '1982-07-21'),
    (3, 'Le Thu Ha', 'Business and management educator.', 'Vietnam', '1988-11-09'),
    (4, 'Pham Duc Long', 'Researcher in analytics and statistics.', 'Vietnam', '1980-06-18'),
    (5, 'Do Mai Linh', 'Fiction and creative writing author.', 'Vietnam', '1990-02-14'),
    (6, 'Hoang Thanh Nam', 'Cybersecurity and networking educator.', 'Vietnam', '1987-10-04'),
    (7, 'Vu Ngoc Lan', 'Writes practical design books.', 'Vietnam', '1992-08-23'),
    (8, 'Bui Gia Bao', 'New author with a forthcoming title.', 'Vietnam', '1995-05-17');

-- publishers sample records.
INSERT INTO publishers (id, name, address, website) VALUES
    (1, 'Lotus Learning Press', 'Ha Noi, Vietnam', 'https://lotus.example.com'),
    (2, 'Red River Books', 'Hai Phong, Vietnam', 'https://redriver.example.com'),
    (3, 'Saigon Academic Press', 'Ho Chi Minh City, Vietnam', 'https://saigon.example.com'),
    (4, 'Green Horizon Publishing', 'Da Nang, Vietnam', 'https://horizon.example.com'),
    (5, 'Mountain Ink Press', 'Da Lat, Vietnam', NULL);

-- categories sample records.
INSERT INTO categories (id, name, description, parent_id) VALUES
    (1, 'Technology', 'Computing and information technology', NULL),
    (2, 'Business', 'Management and commerce', NULL),
    (3, 'Fiction', 'Novels and short stories', NULL),
    (4, 'Education', 'Learning and study resources', NULL),
    (8, 'Design', 'Design and user experience', NULL);

INSERT INTO categories (id, name, description, parent_id) VALUES
    (5, 'Programming', 'Software and programming languages', 1),
    (6, 'Data Science', 'Analytics and statistics', 1),
    (7, 'Cybersecurity', 'Information security', 1);

-- books sample records.
INSERT INTO books (id, title, isbn, publisher_id, description, price, stock, publication_date) VALUES
    (1, 'Introduction to PHP', '9786049990014', 1, 'Practical PHP examples.', 180000, 25, '2024-01-15'),
    (2, 'Modern Web Development', '9786049990021', 1, 'HTML, CSS and JavaScript foundations.', 250000, 18, '2025-03-10'),
    (3, 'Database Design Essentials', '9786049990038', 3, 'Relational database design.', 220000, 12, '2024-09-05'),
    (4, 'Business Analytics in Practice', '9786049990045', 3, 'Analytics for business decisions.', 320000, 9, '2025-06-20'),
    (5, 'Management Information Systems', '9786049990052', 2, 'Information systems for managers.', 280000, 15, '2024-08-12'),
    (6, 'The Lantern by the River', '9786049990069', 2, 'A contemporary Vietnamese novel.', 145000, 30, '2023-11-01'),
    (7, 'Python for Data Science', '9786049990076', 1, 'Python and data analysis.', 295000, 7, '2025-02-14'),
    (8, 'Cybersecurity Fundamentals', '9786049990083', 4, 'Security and networking basics.', 260000, 0, '2024-10-25'),
    (9, 'Designing Better Interfaces', '9786049990090', 4, 'Practical user experience design.', 240000, 11, '2025-07-07'),
    (10, 'Introduction to SQL', '9786049990106', 3, 'SQL queries for beginners.', 195000, 21, '2024-04-16'),
    (11, 'Digital Business Strategy', '9786049990113', 2, 'E-commerce and digital transformation.', 310000, 5, '2025-09-15'),
    (12, 'Stories from the Highlands', '9786049990120', 4, 'A collection of short stories.', 160000, 14, '2026-01-20');

-- book_authors sample records.
INSERT INTO book_authors (book_id, author_id) VALUES
    (1, 1),
    (2, 1),
    (2, 2),
    (3, 2),
    (3, 4),
    (4, 3),
    (4, 4),
    (5, 3),
    (6, 5),
    (7, 4),
    (7, 1),
    (8, 6),
    (9, 7),
    (10, 2),
    (10, 1),
    (11, 3),
    (12, 5);

-- book_categories sample records.
INSERT INTO book_categories (book_id, category_id) VALUES
    (1, 5),
    (1, 4),
    (2, 5),
    (2, 1),
    (2, 8),
    (3, 1),
    (3, 4),
    (4, 2),
    (4, 6),
    (5, 2),
    (5, 4),
    (6, 3),
    (7, 5),
    (7, 6),
    (8, 7),
    (8, 1),
    (9, 8),
    (9, 4),
    (10, 5),
    (10, 4),
    (11, 2),
    (12, 3);

-- customers sample records.
INSERT INTO customers (id, name, email, password_hash, phone, address, created_at) VALUES
    (1, 'Nguyen Van An', 'customer1@example.com', '$2y$12$bnNdur0VivOQgAMzmmUg4.KkaTvZqkHBKPXvT1rHu26AZiOGYwyAy', NULL, 'Ha Noi, Vietnam', '2025-01-01 09:00:00'),
    (2, 'Tran Thi Bich', 'customer2@example.com', '$2y$12$Mgd5niBIoANg/3Gf/sNvretzk/wh2cD1mfUWuhiRP1pyGwxLG031K', NULL, 'Da Nang, Vietnam', '2025-01-01 09:00:00'),
    (3, 'Le Hoang Minh', 'customer3@example.com', '$2y$12$KBQKxhtrxwnaZLSzWIHK1.tOW0yXNx7bxY3WLG6PbED1XC9Iimcpy', NULL, 'Ho Chi Minh City, Vietnam', '2025-01-01 09:00:00'),
    (4, 'Pham Ngoc Mai', 'customer4@example.com', '$2y$12$qxP6Ercpz.9Bd7y6P//CrOpDooACThnp0QAwg/Mat9jTGhcf1Nfca', NULL, 'Hai Phong, Vietnam', '2025-01-01 09:00:00'),
    (5, 'Do Quang Hieu', 'customer5@example.com', '$2y$12$hsdtcGcWqhou.4HNOoOcT.l4Z3XPDruzbLx4F9wa8kBvOTIDlxBYK', NULL, 'Can Tho, Vietnam', '2025-01-01 09:00:00'),
    (6, 'Hoang Thuy Linh', 'customer6@example.com', '$2y$12$eWn1RqiGHeMPfWcfc1WNzebBKxUbOVlagLnhNku3AiyJFJRxPY4/W', NULL, 'Ha Noi, Vietnam', '2025-01-01 09:00:00'),
    (7, 'Vu Duc Kien', 'customer7@example.com', '$2y$12$ObWD7MiwWNw57omJQfIIhOTR6lO/JGLGpm6pb/Qt4dfu1pDCg9sDG', NULL, 'Hue, Vietnam', '2025-01-01 09:00:00');

-- orders sample records.
INSERT INTO orders (id, customer_id, order_date, status, total_amount, shipping_address) VALUES
    (1, 1, '2025-03-01 09:30:00', 'delivered', 875000, 'Ha Noi, Vietnam'),
    (2, 2, '2025-03-04 10:15:00', 'delivered', 645000, 'Da Nang, Vietnam'),
    (3, 1, '2025-04-10 14:20:00', 'delivered', 685000, 'Ha Noi, Vietnam'),
    (4, 3, '2025-06-18 08:30:00', 'delivered', 1150000, 'Ho Chi Minh City, Vietnam'),
    (5, 4, '2025-07-20 16:40:00', 'shipped', 520000, 'Hai Phong, Vietnam'),
    (6, 5, '2025-10-08 11:00:00', 'cancelled', 470000, 'Can Tho, Vietnam'),
    (7, 2, '2026-02-01 13:00:00', 'processing', 605000, 'Da Nang, Vietnam'),
    (8, 6, '2026-02-12 15:15:00', 'pending', 875000, 'Ha Noi, Vietnam');

-- order_items sample records.
INSERT INTO order_items (id, order_id, book_id, quantity, unit_price) VALUES
    (1, 1, 1, 1, 180000),
    (2, 1, 2, 2, 250000),
    (3, 1, 10, 1, 195000),
    (4, 2, 3, 1, 220000),
    (5, 2, 5, 1, 280000),
    (6, 2, 6, 1, 145000),
    (7, 3, 7, 1, 295000),
    (8, 3, 10, 2, 195000),
    (9, 4, 2, 1, 250000),
    (10, 4, 4, 2, 320000),
    (11, 4, 8, 1, 260000),
    (12, 5, 9, 1, 240000),
    (13, 5, 5, 1, 280000),
    (14, 6, 1, 1, 180000),
    (15, 6, 6, 2, 145000),
    (16, 7, 11, 1, 310000),
    (17, 7, 7, 1, 295000),
    (18, 8, 3, 2, 220000),
    (19, 8, 9, 1, 240000),
    (20, 8, 10, 1, 195000);

-- reviews sample records.
INSERT INTO reviews (id, customer_id, book_id, rating, comment, review_date) VALUES
    (1, 1, 1, 5, 'Clear explanations.', '2025-03-08 12:00:00'),
    (2, 1, 2, 4, 'Helpful examples.', '2025-03-09 12:00:00'),
    (3, 1, 10, 5, 'Excellent SQL practice.', '2025-03-10 12:00:00'),
    (4, 2, 3, 5, 'Useful database guide.', '2025-03-12 12:00:00'),
    (5, 2, 5, 4, 'Good overview.', '2025-03-13 12:00:00'),
    (6, 2, 6, 5, 'Engaging story.', '2025-03-14 12:00:00'),
    (7, 1, 7, 4, 'Practical exercises.', '2025-04-18 12:00:00'),
    (8, 3, 2, 5, 'Well organized.', '2025-06-25 12:00:00'),
    (9, 3, 4, 4, 'Useful business examples.', '2025-06-26 12:00:00'),
    (10, 3, 8, 3, 'A solid introduction.', '2025-06-27 12:00:00');

COMMIT;

-- To verify order totals, compare orders.total_amount with SUM(order_items.subtotal).
-- The seed data includes multiple statuses; cancelled totals represent original order value, not revenue.
