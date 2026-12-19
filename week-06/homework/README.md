# Homework 06 - Online Bookstore Database

- **Student Name:** Le Thu Phuong
- **Student ID:** 23070512
- **Course:** INS3064 - Multimedia Design and Web Development

## Overview

Design a relational database for an online bookstore using MySQL/MariaDB. The assignment demonstrates entity relationships, junction tables, normalization, integrity constraints and realistic sample data.

## Files

| File | Description |
|---|---|
| [bookstore_db.sql](bookstore_db.sql) | Complete schema, normalization comments and sample data |
| [bookstore_erd.md](bookstore_erd.md) | Text-based ERD, attributes, keys and cardinalities |
| README.md | Setup and assignment documentation |

## Sample Data

All names, email addresses, books and transactions are illustrative. Prices are in VND. Password hashes are synthetic and not intended for login.

| Table | Rows |
|---|---:|
| `authors` | 8 |
| `publishers` | 5 |
| `categories` | 8 |
| `books` | 12 |
| `book_authors` | 17 |
| `book_categories` | 22 |
| `customers` | 7 |
| `orders` | 8 |
| `order_items` | 20 |
| `reviews` | 10 |
| **Total** | **117** |

## How to Run

1. Start Apache and MySQL in XAMPP.
2. Open http://localhost/phpmyadmin/.
3. Back up any existing `bookstore_db` before importing. The SQL script drops and recreates that database.
4. On the server-level Import tab, select `bookstore_db.sql` and import it as UTF-8 SQL.
5. Select `bookstore_db` and run `SHOW TABLES;`. Confirm that all ten tables exist.
6. Browse the tables and verify the sample row counts above.

Compatible target: MySQL 8.0.16+ or MariaDB 10.4+.

## Verification

Run the following query to identify inconsistent order totals. Expected result: zero rows.

```sql
SELECT o.id, o.total_amount, COALESCE(SUM(i.subtotal), 0) AS calculated_total
FROM orders AS o
LEFT JOIN order_items AS i ON i.order_id = o.id
GROUP BY o.id, o.total_amount
HAVING o.total_amount <> COALESCE(SUM(i.subtotal), 0);
```

The SQL seed data includes books with multiple authors/categories, repeat customers, unsold books, customers without orders, an unused publisher, an author without a book, and multiple order statuses. Revenue queries should normally exclude cancelled orders and specify which other statuses count as revenue. The stored order total is a transaction snapshot; recalculate it if order lines change.

## Learning Objectives

- Model one-to-many and many-to-many relationships.
- Apply primary keys, foreign keys and integrity constraints.
- Explain 1NF, 2NF and 3NF and document required derived values.
- Populate related tables in dependency order.
- Prepare a consistent database for Homework 07.

## Demo Video

[Watch Homework 06 - Online Bookstore Database](https://youtu.be/w0d1paGMrjc)
## Assignment Reference

https://hieutachi.github.io/VNU_IS_Ebook_INS3064/homework/session-06/homework.html

[Back to Week 06](../README.md)
