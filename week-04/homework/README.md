# Homework 04 - University Database

## Student Information

- Full Name: Le Thu Phuong
- Student ID: 23070512
- Course: INS3064 - Multimedia Design and Web Development
- Week: 04

## Overview

This assignment creates a relational database for a University Course Registration System using MySQL. The SQL script recreates the database, defines six related tables, applies integrity constraints, and inserts fictional sample data.

## Files

| File | Description |
|---|---|
| `university_db.sql` | Complete database schema and sample data |
| `README.md` | Assignment documentation |

## Database Structure

| Table | Purpose | Sample records |
|---|---|---:|
| departments | Academic departments | 6 |
| instructors | Instructors and their departments | 7 |
| students | Student information and majors | 10 |
| courses | Courses, credits, departments and instructors | 10 |
| semesters | Academic periods | 5 |
| enrollments | Student-course-semester registrations and optional grades | 24 |
| **Total** | | **62** |

## Relationships and Constraints

- A department has many instructors, students and courses.
- An instructor teaches many courses in this simplified model.
- Students and courses have a many-to-many relationship through enrollments.
- A semester has many enrollments.
- Every table has an AUTO_INCREMENT primary key.
- Foreign keys specify ON DELETE and ON UPDATE actions.
- A composite UNIQUE constraint prevents duplicate registrations in the same semester.
- CHECK constraints enforce valid grades, GPA, course credits and semester dates.
- Nullable grades represent courses that have not yet been graded.
- Student GPA is an illustrative cumulative academic-record snapshot, independent of the limited enrollment sample.

## How to Run

1. Start Apache and MySQL in the XAMPP Control Panel.
2. Open `http://localhost/phpmyadmin/` in a web browser.
3. Select the server-level Import tab (do not select an existing database).
4. Choose `university_db.sql` and click Import or Go.
5. Expand `university_db` in the left sidebar and inspect the six tables.

**Warning:** The script uses `DROP DATABASE IF EXISTS university_db`. Running it again deletes existing data in that database and recreates the sample dataset. Back up any work before re-running it.

## Testing

Run the following query in the SQL tab after import:

```sql
SELECT 'departments' AS table_name, COUNT(*) AS row_count FROM departments
UNION ALL SELECT 'instructors', COUNT(*) FROM instructors
UNION ALL SELECT 'students', COUNT(*) FROM students
UNION ALL SELECT 'courses', COUNT(*) FROM courses
UNION ALL SELECT 'semesters', COUNT(*) FROM semesters
UNION ALL SELECT 'enrollments', COUNT(*) FROM enrollments;
```

Expected counts: 6, 7, 10, 10, 5 and 24, respectively.

- [ ] Import the SQL script successfully.
- [ ] Verify all six tables and their row counts.
- [ ] Inspect primary keys, foreign keys and constraints.
- [ ] Verify that duplicate enrollment combinations are rejected.
- [ ] Verify that a grade above 4.00 is rejected.
- [ ] Re-run the script on a disposable copy to verify repeatability.

## Learning Objectives

- Design a relational database with one-to-many and many-to-many relationships.
- Use CREATE DATABASE, CREATE TABLE and INSERT INTO statements.
- Apply appropriate data types and integrity constraints.
- Use a junction table to model course registration.
- Prepare a realistic dataset for SQL queries in Homework 05.

## Demo Video

[Watch Homework 04 - University Database](https://youtu.be/2MhxCr5i52M)

## Assignment Reference

https://hieutachi.github.io/VNU_IS_Ebook_INS3064/homework/session-04/homework.html

[Back to Week 04](../README.md)
