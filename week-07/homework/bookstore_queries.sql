/*
 * Student Name: Le Thu Phuong
 * Student ID: 23070512
 * Assignment: Homework 07 - Advanced Bookstore SQL Queries
 * Date: 2026-12-06
 * Target: MySQL 8.0+
 * Prerequisite: Homework 06 bookstore_db.sql (original seed data).
 * Monetary amounts are in VND.
 * Reporting convention: only delivered orders count as sales/revenue/spending.
 * Query 2 includes all order lines; Query 5 counts all placed orders.
 * Query 10 counts delivered orders by order_date (not delivery date, which
 * is unavailable in this schema). No base-table data is modified.
 * Query 9 creates/replaces a view, so this script is safe to run again.
 * Expected outputs use the original Homework 06 seed data and year 2026.
 */

USE bookstore_db;

-- Query 1: Books with Authors
-- List every book and its ISBN, with one row for each associated author.
SELECT b.title AS book_title,
       b.isbn,
       a.name AS author_name
FROM books AS b
LEFT JOIN book_authors AS ba ON ba.book_id = b.id
LEFT JOIN authors AS a ON a.id = ba.author_id
ORDER BY b.id, a.id;

/* Expected Output
 * +--------------------------------+---------------+-----------------+
 * | book_title                     | isbn          | author_name     |
 * +--------------------------------+---------------+-----------------+
 * | Introduction to PHP            | 9786049990014 | Nguyen Minh Anh |
 * | Modern Web Development         | 9786049990021 | Nguyen Minh Anh |
 * | Modern Web Development         | 9786049990021 | Tran Quoc Huy   |
 * | Database Design Essentials     | 9786049990038 | Tran Quoc Huy   |
 * | Database Design Essentials     | 9786049990038 | Pham Duc Long   |
 * | Business Analytics in Practice | 9786049990045 | Le Thu Ha       |
 * | Business Analytics in Practice | 9786049990045 | Pham Duc Long   |
 * | Management Information Systems | 9786049990052 | Le Thu Ha       |
 * | The Lantern by the River       | 9786049990069 | Do Mai Linh     |
 * | Python for Data Science        | 9786049990076 | Nguyen Minh Anh |
 * | Python for Data Science        | 9786049990076 | Pham Duc Long   |
 * | Cybersecurity Fundamentals     | 9786049990083 | Hoang Thanh Nam |
 * | Designing Better Interfaces    | 9786049990090 | Vu Ngoc Lan     |
 * | Introduction to SQL            | 9786049990106 | Nguyen Minh Anh |
 * | Introduction to SQL            | 9786049990106 | Tran Quoc Huy   |
 * | Digital Business Strategy      | 9786049990113 | Le Thu Ha       |
 * | Stories from the Highlands     | 9786049990120 | Do Mai Linh     |
 * +--------------------------------+---------------+-----------------+
 * (17 rows)
 */

-- Query 2: Order Details
-- Show all order lines, including cancelled and incomplete orders, newest first. Line total is quantity multiplied by the historical unit price.
SELECT o.id AS order_id,
       c.name AS customer_name,
       o.order_date,
       b.title AS book_title,
       oi.quantity,
       oi.quantity * oi.unit_price AS line_total
FROM orders AS o
JOIN customers AS c ON c.id = o.customer_id
JOIN order_items AS oi ON oi.order_id = o.id
JOIN books AS b ON b.id = oi.book_id
ORDER BY o.order_date DESC, o.id DESC, oi.id;

/* Expected Output
 * +----------+-----------------+---------------------+--------------------------------+----------+------------+
 * | order_id | customer_name   | order_date          | book_title                     | quantity | line_total |
 * +----------+-----------------+---------------------+--------------------------------+----------+------------+
 * | 8        | Hoang Thuy Linh | 2026-02-12 15:15:00 | Database Design Essentials     | 2        | 440000.00  |
 * | 8        | Hoang Thuy Linh | 2026-02-12 15:15:00 | Designing Better Interfaces    | 1        | 240000.00  |
 * | 8        | Hoang Thuy Linh | 2026-02-12 15:15:00 | Introduction to SQL            | 1        | 195000.00  |
 * | 7        | Tran Thi Bich   | 2026-02-01 13:00:00 | Digital Business Strategy      | 1        | 310000.00  |
 * | 7        | Tran Thi Bich   | 2026-02-01 13:00:00 | Python for Data Science        | 1        | 295000.00  |
 * | 6        | Do Quang Hieu   | 2025-10-08 11:00:00 | Introduction to PHP            | 1        | 180000.00  |
 * | 6        | Do Quang Hieu   | 2025-10-08 11:00:00 | The Lantern by the River       | 2        | 290000.00  |
 * | 5        | Pham Ngoc Mai   | 2025-07-20 16:40:00 | Designing Better Interfaces    | 1        | 240000.00  |
 * | 5        | Pham Ngoc Mai   | 2025-07-20 16:40:00 | Management Information Systems | 1        | 280000.00  |
 * | 4        | Le Hoang Minh   | 2025-06-18 08:30:00 | Modern Web Development         | 1        | 250000.00  |
 * | 4        | Le Hoang Minh   | 2025-06-18 08:30:00 | Business Analytics in Practice | 2        | 640000.00  |
 * | 4        | Le Hoang Minh   | 2025-06-18 08:30:00 | Cybersecurity Fundamentals     | 1        | 260000.00  |
 * | 3        | Nguyen Van An   | 2025-04-10 14:20:00 | Python for Data Science        | 1        | 295000.00  |
 * | 3        | Nguyen Van An   | 2025-04-10 14:20:00 | Introduction to SQL            | 2        | 390000.00  |
 * | 2        | Tran Thi Bich   | 2025-03-04 10:15:00 | Database Design Essentials     | 1        | 220000.00  |
 * | 2        | Tran Thi Bich   | 2025-03-04 10:15:00 | Management Information Systems | 1        | 280000.00  |
 * | 2        | Tran Thi Bich   | 2025-03-04 10:15:00 | The Lantern by the River       | 1        | 145000.00  |
 * | 1        | Nguyen Van An   | 2025-03-01 09:30:00 | Introduction to PHP            | 1        | 180000.00  |
 * | 1        | Nguyen Van An   | 2025-03-01 09:30:00 | Modern Web Development         | 2        | 500000.00  |
 * | 1        | Nguyen Van An   | 2025-03-01 09:30:00 | Introduction to SQL            | 1        | 195000.00  |
 * +----------+-----------------+---------------------+--------------------------------+----------+------------+
 * (20 rows)
 */

-- Query 3: Books with Publisher and Categories
-- List every book with its publisher and all assigned category names in one row.
SELECT b.title AS book_title,
       p.name AS publisher_name,
       GROUP_CONCAT(DISTINCT c.name ORDER BY c.name SEPARATOR ', ') AS category_names
FROM books AS b
JOIN publishers AS p ON p.id = b.publisher_id
LEFT JOIN book_categories AS bc ON bc.book_id = b.id
LEFT JOIN categories AS c ON c.id = bc.category_id
GROUP BY b.id, b.title, p.name
ORDER BY b.id;

/* Expected Output
 * +--------------------------------+--------------------------+---------------------------------+
 * | book_title                     | publisher_name           | category_names                  |
 * +--------------------------------+--------------------------+---------------------------------+
 * | Introduction to PHP            | Lotus Learning Press     | Education, Programming          |
 * | Modern Web Development         | Lotus Learning Press     | Design, Programming, Technology |
 * | Database Design Essentials     | Saigon Academic Press    | Education, Technology           |
 * | Business Analytics in Practice | Saigon Academic Press    | Business, Data Science          |
 * | Management Information Systems | Red River Books          | Business, Education             |
 * | The Lantern by the River       | Red River Books          | Fiction                         |
 * | Python for Data Science        | Lotus Learning Press     | Data Science, Programming       |
 * | Cybersecurity Fundamentals     | Green Horizon Publishing | Cybersecurity, Technology       |
 * | Designing Better Interfaces    | Green Horizon Publishing | Design, Education               |
 * | Introduction to SQL            | Saigon Academic Press    | Education, Programming          |
 * | Digital Business Strategy      | Red River Books          | Business                        |
 * | Stories from the Highlands     | Green Horizon Publishing | Fiction                         |
 * +--------------------------------+--------------------------+---------------------------------+
 * (12 rows)
 */

-- Query 4: Sales by Book
-- Calculate units sold and revenue for each book from delivered orders only. Keep unsold books with zero totals.
SELECT b.title AS book_title,
       COALESCE(SUM(CASE WHEN o.status = 'delivered' THEN oi.quantity ELSE 0 END), 0) AS total_quantity_sold,
       COALESCE(SUM(CASE WHEN o.status = 'delivered' THEN oi.quantity * oi.unit_price ELSE 0 END), 0) AS total_revenue
FROM books AS b
LEFT JOIN order_items AS oi ON oi.book_id = b.id
LEFT JOIN orders AS o ON o.id = oi.order_id
GROUP BY b.id, b.title
ORDER BY total_revenue DESC, b.id;

/* Expected Output
 * +--------------------------------+---------------------+---------------+
 * | book_title                     | total_quantity_sold | total_revenue |
 * +--------------------------------+---------------------+---------------+
 * | Modern Web Development         | 3                   | 750000.00     |
 * | Business Analytics in Practice | 2                   | 640000.00     |
 * | Introduction to SQL            | 3                   | 585000.00     |
 * | Python for Data Science        | 1                   | 295000.00     |
 * | Management Information Systems | 1                   | 280000.00     |
 * | Cybersecurity Fundamentals     | 1                   | 260000.00     |
 * | Database Design Essentials     | 1                   | 220000.00     |
 * | Introduction to PHP            | 1                   | 180000.00     |
 * | The Lantern by the River       | 1                   | 145000.00     |
 * | Designing Better Interfaces    | 0                   | 0.00          |
 * | Digital Business Strategy      | 0                   | 0.00          |
 * | Stories from the Highlands     | 0                   | 0.00          |
 * +--------------------------------+---------------------+---------------+
 * (12 rows)
 */

-- Query 5: Customer Order Summary
-- Count all orders placed by each customer, and sum spending on delivered orders only. Include customers with zero orders.
SELECT c.name AS customer_name,
       COUNT(o.id) AS order_count,
       COALESCE(SUM(CASE WHEN o.status = 'delivered' THEN o.total_amount ELSE 0 END), 0) AS total_amount_spent
FROM customers AS c
LEFT JOIN orders AS o ON o.customer_id = c.id
GROUP BY c.id, c.name
ORDER BY c.id;

/* Expected Output
 * +-----------------+-------------+--------------------+
 * | customer_name   | order_count | total_amount_spent |
 * +-----------------+-------------+--------------------+
 * | Nguyen Van An   | 2           | 1560000.00         |
 * | Tran Thi Bich   | 2           | 645000.00          |
 * | Le Hoang Minh   | 1           | 1150000.00         |
 * | Pham Ngoc Mai   | 1           | 0.00               |
 * | Do Quang Hieu   | 1           | 0.00               |
 * | Hoang Thuy Linh | 1           | 0.00               |
 * | Vu Duc Kien     | 0           | 0.00               |
 * +-----------------+-------------+--------------------+
 * (7 rows)
 */

-- Query 6: Books Above Average Price
-- Use a scalar subquery to find books whose catalog price exceeds the average catalog price.
SELECT b.title AS book_title,
       b.price
FROM books AS b
WHERE b.price > (SELECT AVG(price) FROM books)
ORDER BY b.price DESC, b.id;

/* Expected Output
 * +--------------------------------+-----------+
 * | book_title                     | price     |
 * +--------------------------------+-----------+
 * | Business Analytics in Practice | 320000.00 |
 * | Digital Business Strategy      | 310000.00 |
 * | Python for Data Science        | 295000.00 |
 * | Management Information Systems | 280000.00 |
 * | Cybersecurity Fundamentals     | 260000.00 |
 * | Modern Web Development         | 250000.00 |
 * | Designing Better Interfaces    | 240000.00 |
 * +--------------------------------+-----------+
 * (7 rows)
 */

-- Query 7: Best-Selling Author
-- Aggregate delivered units per author, then use a MAX subquery to return all authors tied for first place. Each co-author receives full credit for a sold copy.
WITH author_sales AS (
    SELECT a.id AS author_id,
           a.name AS author_name,
           SUM(oi.quantity) AS total_quantity_sold
    FROM authors AS a
    JOIN book_authors AS ba ON ba.author_id = a.id
    JOIN order_items AS oi ON oi.book_id = ba.book_id
    JOIN orders AS o ON o.id = oi.order_id
    WHERE o.status = 'delivered'
    GROUP BY a.id, a.name
)
SELECT author_name, total_quantity_sold
FROM author_sales
WHERE total_quantity_sold = (
    SELECT MAX(total_quantity_sold)
    FROM author_sales
)
ORDER BY author_id;

/* Expected Output
 * +-----------------+---------------------+
 * | author_name     | total_quantity_sold |
 * +-----------------+---------------------+
 * | Nguyen Minh Anh | 8                   |
 * +-----------------+---------------------+
 * (1 rows)
 */

-- Query 8: Prolific Reviewers
-- Find customers with more than two reviews rated at least three, using WHERE before grouping and HAVING after grouping.
SELECT c.name AS customer_name,
       COUNT(r.id) AS review_count
FROM customers AS c
JOIN reviews AS r ON r.customer_id = c.id
WHERE r.rating >= 3
GROUP BY c.id, c.name
HAVING COUNT(r.id) > 2
ORDER BY review_count DESC, c.id;

/* Expected Output
 * +---------------+--------------+
 * | customer_name | review_count |
 * +---------------+--------------+
 * | Nguyen Van An | 4            |
 * | Tran Thi Bich | 3            |
 * | Le Hoang Minh | 3            |
 * +---------------+--------------+
 * (3 rows)
 */

-- Query 9: Book Sales Summary View
-- Create or replace a reusable view containing sales and reviews for each book. Separate correlated aggregate subqueries avoid multiplying sales by the number of reviews.
CREATE OR REPLACE VIEW v_book_sales_summary AS
SELECT b.title AS book_title,
       b.isbn,
       p.name AS publisher_name,
       COALESCE((
           SELECT SUM(oi.quantity)
           FROM order_items AS oi
           JOIN orders AS o ON o.id = oi.order_id
           WHERE oi.book_id = b.id AND o.status = 'delivered'
       ), 0) AS total_quantity_sold,
       COALESCE((
           SELECT SUM(oi.quantity * oi.unit_price)
           FROM order_items AS oi
           JOIN orders AS o ON o.id = oi.order_id
           WHERE oi.book_id = b.id AND o.status = 'delivered'
       ), 0) AS total_revenue,
       (
           SELECT ROUND(AVG(r.rating), 2)
           FROM reviews AS r
           WHERE r.book_id = b.id
       ) AS average_review_rating,
       (
           SELECT COUNT(r.id)
           FROM reviews AS r
           WHERE r.book_id = b.id
       ) AS review_count
FROM books AS b
JOIN publishers AS p ON p.id = b.publisher_id;

-- Display the view using explicit column names.
SELECT book_title, isbn, publisher_name, total_quantity_sold,
       total_revenue, average_review_rating, review_count
FROM v_book_sales_summary
ORDER BY isbn;

/* Expected Output
 * The CREATE statement returns no result rows; the following table is the SELECT result. Books without reviews have NULL average ratings and a zero review count.
 * +--------------------------------+---------------+--------------------------+---------------------+---------------+-----------------------+--------------+
 * | book_title                     | isbn          | publisher_name           | total_quantity_sold | total_revenue | average_review_rating | review_count |
 * +--------------------------------+---------------+--------------------------+---------------------+---------------+-----------------------+--------------+
 * | Introduction to PHP            | 9786049990014 | Lotus Learning Press     | 1                   | 180000.00     | 5.00                  | 1            |
 * | Modern Web Development         | 9786049990021 | Lotus Learning Press     | 3                   | 750000.00     | 4.50                  | 2            |
 * | Database Design Essentials     | 9786049990038 | Saigon Academic Press    | 1                   | 220000.00     | 5.00                  | 1            |
 * | Business Analytics in Practice | 9786049990045 | Saigon Academic Press    | 2                   | 640000.00     | 4.00                  | 1            |
 * | Management Information Systems | 9786049990052 | Red River Books          | 1                   | 280000.00     | 4.00                  | 1            |
 * | The Lantern by the River       | 9786049990069 | Red River Books          | 1                   | 145000.00     | 5.00                  | 1            |
 * | Python for Data Science        | 9786049990076 | Lotus Learning Press     | 1                   | 295000.00     | 4.00                  | 1            |
 * | Cybersecurity Fundamentals     | 9786049990083 | Green Horizon Publishing | 1                   | 260000.00     | 3.00                  | 1            |
 * | Designing Better Interfaces    | 9786049990090 | Green Horizon Publishing | 0                   | 0.00          | NULL                  | 0            |
 * | Introduction to SQL            | 9786049990106 | Saigon Academic Press    | 3                   | 585000.00     | 5.00                  | 1            |
 * | Digital Business Strategy      | 9786049990113 | Red River Books          | 0                   | 0.00          | NULL                  | 0            |
 * | Stories from the Highlands     | 9786049990120 | Green Horizon Publishing | 0                   | 0.00          | NULL                  | 0            |
 * +--------------------------------+---------------+--------------------------+---------------------+---------------+-----------------------+--------------+
 * (12 rows)
 */

-- Query 10: Monthly Revenue Report
-- Report all twelve months of the current calendar year, using date functions, UNION ALL, LEFT JOIN, GROUP BY and a derived table. Count delivered orders once and sum their line quantities and revenue.
SELECT m.month_number,
       m.month_name,
       COALESCE(s.order_count, 0) AS order_count,
       COALESCE(s.total_items_sold, 0) AS total_items_sold,
       COALESCE(s.total_revenue, 0) AS total_revenue
FROM (
    SELECT 1 AS month_number, 'January' AS month_name
    UNION ALL SELECT 2, 'February'
    UNION ALL SELECT 3, 'March'
    UNION ALL SELECT 4, 'April'
    UNION ALL SELECT 5, 'May'
    UNION ALL SELECT 6, 'June'
    UNION ALL SELECT 7, 'July'
    UNION ALL SELECT 8, 'August'
    UNION ALL SELECT 9, 'September'
    UNION ALL SELECT 10, 'October'
    UNION ALL SELECT 11, 'November'
    UNION ALL SELECT 12, 'December'
) AS m
LEFT JOIN (
    SELECT MONTH(o.order_date) AS month_number,
           COUNT(DISTINCT o.id) AS order_count,
           SUM(oi.quantity) AS total_items_sold,
           SUM(oi.quantity * oi.unit_price) AS total_revenue
    FROM orders AS o
    LEFT JOIN order_items AS oi ON oi.order_id = o.id
    WHERE YEAR(o.order_date) = YEAR(CURRENT_DATE)
      AND o.status = 'delivered'
    GROUP BY MONTH(o.order_date)
) AS s ON s.month_number = m.month_number
ORDER BY m.month_number;

/* Expected Output
 * Expected for calendar year 2026: both seeded 2026 orders are processing/pending, not delivered, so all twelve months have zero recognized revenue. The query automatically uses the database server current year. For comparison, 2025 delivered revenue was 3,355,000 VND.
 * +--------------+------------+-------------+------------------+---------------+
 * | month_number | month_name | order_count | total_items_sold | total_revenue |
 * +--------------+------------+-------------+------------------+---------------+
 * | 1            | January    | 0           | 0                | 0.00          |
 * | 2            | February   | 0           | 0                | 0.00          |
 * | 3            | March      | 0           | 0                | 0.00          |
 * | 4            | April      | 0           | 0                | 0.00          |
 * | 5            | May        | 0           | 0                | 0.00          |
 * | 6            | June       | 0           | 0                | 0.00          |
 * | 7            | July       | 0           | 0                | 0.00          |
 * | 8            | August     | 0           | 0                | 0.00          |
 * | 9            | September  | 0           | 0                | 0.00          |
 * | 10           | October    | 0           | 0                | 0.00          |
 * | 11           | November   | 0           | 0                | 0.00          |
 * | 12           | December   | 0           | 0                | 0.00          |
 * +--------------+------------+-------------+------------------+---------------+
 * (12 rows)
 */
