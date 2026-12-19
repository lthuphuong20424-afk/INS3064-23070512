# Homework 05 - University SQL Queries

## Student Information

- Full Name: Le Thu Phuong
- Student ID: 23070512
- Course: INS3064 - Multimedia Design and Web Development
- Week: 05

## Overview

This assignment demonstrates ten SQL query techniques using the University Course Registration System created in Homework 04. Each query includes a description and a complete expected-output table based on the original seed data.

## Files

| File | Description |
|---|---|
| `university_queries.sql` | Ten read-only SQL queries with comments and expected outputs |
| `README.md` | Assignment documentation |
| [Homework 04 database](../../week-04/homework/university_db.sql) | Required database schema and sample data |

## Query Summary

| Query | SQL technique | Expected rows |
|---|---|---:|
| 01 | Basic SELECT | 5 |
| 02 | WHERE with comparison | 6 |
| 03 | WHERE with AND/OR | 6 |
| 04 | ORDER BY | 10 |
| 05 | LIMIT | 3 |
| 06 | LIKE | 1 |
| 07 | COUNT / SUM | 1 |
| 08 | GROUP BY + HAVING | 2 |
| 09 | Two-table JOIN | 10 |
| 10 | Multi-table JOIN | 24 |

Expected results assume the original Homework 04 dataset. The GPA and enrollment grades use a 4.00 scale. NULL grades represent ungraded enrollments.

## How to Run

1. Start Apache and MySQL in XAMPP.
2. Open `http://localhost/phpmyadmin/`.
3. Make sure `university_db` from Homework 04 exists. If it does not, import the linked Homework 04 SQL file first.
4. Select `university_db` and open the SQL tab.
5. Copy and execute one query at a time from `university_queries.sql`, or import the entire file to run all ten queries.
6. Compare the results with the expected-output comment below each query.

**Warning:** Homework 04 recreates the database and deletes its existing data if imported again. Back up any changes before re-importing it. Homework 05 itself does not modify any data.

## Testing Checklist

- [ ] Verify that the original six tables and 62 seed records exist.
- [ ] Execute all ten queries without errors in MySQL or MariaDB.
- [ ] Compare actual rows and values with the expected-output comments.
- [ ] Check the three highest graded enrollments (IDs 10, 4 and 17).
- [ ] Verify that the full enrollment result contains 24 rows, including three NULL grades.

## Learning Objectives

- Retrieve, filter and sort records using SQL.
- Apply wildcard searches and result limits.
- Calculate aggregate values and filter grouped results.
- Join related tables using foreign keys.
- Document query purpose and expected results clearly.
## Demo Video

[Watch Homework 05 - University SQL Queries](https://youtu.be/1zNbXZUjRz4)

## Assignment Reference

https://hieutachi.github.io/VNU_IS_Ebook_INS3064/homework/session-05/homework.html

[Back to Week 05](../README.md)
