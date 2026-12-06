-- =============================================================
-- Student Name : Le Thu Phuong
-- Student ID   : 23070512
-- Assignment   : INS3064 - Homework 05 - University SQL Queries
-- Date         : 2026-12-06
-- Database     : university_db (Homework 04)
-- Purpose      : Practice ten core SQL query techniques.
-- Note         : Expected outputs are based on the original Homework 04 seed data.
--                This script is read-only and does not change database records.
-- =============================================================

USE university_db;

/*
 * Query 1: All Semesters
 * Description: Retrieves every column from the semesters table to review the academic
 *              periods.
 * Expected Output: All five semesters, ordered by ID.
 */
SELECT *
FROM semesters
ORDER BY id;

/*
 * +----+-------------+------------+------------+
 * | id | name        | start_date | end_date   |
 * +----+-------------+------------+------------+
 * | 1  | Fall 2024   | 2024-09-05 | 2024-12-28 |
 * | 2  | Spring 2025 | 2025-01-13 | 2025-05-24 |
 * | 3  | Fall 2025   | 2025-09-05 | 2025-12-27 |
 * | 4  | Spring 2026 | 2026-01-12 | 2026-05-23 |
 * | 5  | Fall 2026   | 2026-09-07 | 2026-12-26 |
 * +----+-------------+------------+------------+
 * (5 rows)
 */

/*
 * Query 2: Students with GPA Above 3.00
 * Description: Filters students whose cumulative GPA is greater than 3.00 to identify
 *              strong academic performance.
 * Expected Output: Student code, full name and GPA for qualifying students.
 */
SELECT student_code, full_name, gpa
FROM students
WHERE gpa > 3.00
ORDER BY student_code;

/*
 * +--------------+------------------+------+
 * | student_code | full_name        | gpa  |
 * +--------------+------------------+------+
 * | SV24001      | Nguyen Thuy Linh | 3.65 |
 * | SV24002      | Tran Minh Khang  | 3.20 |
 * | SV24003      | Le Bao Ngoc      | 3.85 |
 * | SV24005      | Hoang Mai Phuong | 3.10 |
 * | SV24006      | Do Minh Anh      | 3.45 |
 * | SV25002      | Bui Khanh Vy     | 3.90 |
 * +--------------+------------------+------+
 * (6 rows)
 */

/*
 * Query 3: IT or MIS Courses with At Least Three Credits
 * Description: Combines OR and AND conditions to find courses in the IT or MIS
 *              departments with at least three credits. Department IDs 1 and 2
 *              correspond to IT and MIS in Homework 04.
 * Expected Output: Course code, course name, department ID and credits for matching
 *                  courses.
 */
SELECT course_code, name AS course_name, department_id, credits
FROM courses
WHERE (department_id = 1 OR department_id = 2)
  AND credits >= 3
ORDER BY course_code;

/*
 * +-------------+---------------------------------------+---------------+---------+
 * | course_code | course_name                           | department_id | credits |
 * +-------------+---------------------------------------+---------------+---------+
 * | INS3064     | Multimedia Design and Web Development | 2             | 3       |
 * | IT101       | Introduction to Programming           | 1             | 3       |
 * | IT202       | Database Management Systems           | 1             | 4       |
 * | IT303       | Software Engineering                  | 1             | 3       |
 * | MIS201      | Management Information Systems        | 2             | 3       |
 * | MIS302      | Business Analytics                    | 2             | 3       |
 * +-------------+---------------------------------------+---------------+---------+
 * (6 rows)
 */

/*
 * Query 4: Students Ordered by Full Name
 * Description: Sorts student records alphabetically by their stored full names, then by
 *              student code to break ties.
 * Expected Output: All students in ascending full-name order.
 */
SELECT student_code, full_name
FROM students
ORDER BY full_name ASC, student_code ASC;

/*
 * +--------------+------------------+
 * | student_code | full_name        |
 * +--------------+------------------+
 * | SV25002      | Bui Khanh Vy     |
 * | SV25003      | Dang Tuan Kiet   |
 * | SV24006      | Do Minh Anh      |
 * | SV24005      | Hoang Mai Phuong |
 * | SV24003      | Le Bao Ngoc      |
 * | SV26001      | Nguyen Ha My     |
 * | SV24001      | Nguyen Thuy Linh |
 * | SV24004      | Pham Gia Huy     |
 * | SV24002      | Tran Minh Khang  |
 * | SV25001      | Vu Quoc Bao      |
 * +--------------+------------------+
 * (10 rows)
 */

/*
 * Query 5: Top Three Graded Enrollments
 * Description: Excludes ungraded enrollments and returns the three highest grades.
 *              Enrollment ID breaks ties deterministically.
 * Expected Output: Three enrollment IDs with student ID, course ID and grade.
 */
SELECT id AS enrollment_id, student_id, course_id, grade
FROM enrollments
WHERE grade IS NOT NULL
ORDER BY grade DESC, id ASC
LIMIT 3;

/*
 * +---------------+------------+-----------+-------+
 * | enrollment_id | student_id | course_id | grade |
 * +---------------+------------+-----------+-------+
 * | 10            | 3          | 8         | 4.00  |
 * | 4             | 3          | 4         | 3.90  |
 * | 17            | 8          | 4         | 3.90  |
 * +---------------+------------+-----------+-------+
 * (3 rows)
 */

/*
 * Query 6: Courses Containing Introduction
 * Description: Uses a wildcard pattern to search for course names containing the word
 *              Introduction.
 * Expected Output: Course code and course name for each matching course.
 */
SELECT course_code, name AS course_name
FROM courses
WHERE name LIKE '%Introduction%'
ORDER BY course_code;

/*
 * +-------------+-----------------------------+
 * | course_code | course_name                 |
 * +-------------+-----------------------------+
 * | IT101       | Introduction to Programming |
 * +-------------+-----------------------------+
 * (1 row)
 */

/*
 * Query 7: Total Courses and Credits
 * Description: Uses COUNT and SUM to report the size and total credit value of the
 *              course catalog.
 * Expected Output: One row containing the number of courses and total credits.
 */
SELECT COUNT(*) AS total_courses,
       SUM(credits) AS total_credits
FROM courses;

/*
 * +---------------+---------------+
 * | total_courses | total_credits |
 * +---------------+---------------+
 * | 10            | 30            |
 * +---------------+---------------+
 * (1 row)
 */

/*
 * Query 8: Departments with More Than Two Courses
 * Description: Groups courses by department and uses HAVING to retain only departments
 *              with more than two courses.
 * Expected Output: Department code, department name and course count for qualifying
 *                  departments.
 */
SELECT d.code AS department_code,
       d.name AS department_name,
       COUNT(c.id) AS course_count
FROM departments AS d
JOIN courses AS c ON c.department_id = d.id
GROUP BY d.id, d.code, d.name
HAVING COUNT(c.id) > 2
ORDER BY d.code;

/*
 * +-----------------+--------------------------------+--------------+
 * | department_code | department_name                | course_count |
 * +-----------------+--------------------------------+--------------+
 * | IT              | Information Technology         | 3            |
 * | MIS             | Management Information Systems | 3            |
 * +-----------------+--------------------------------+--------------+
 * (2 rows)
 */

/*
 * Query 9: Courses with Instructor Names
 * Description: Joins courses and instructors through instructor_id to show who teaches
 *              each course.
 * Expected Output: Course code, course name and instructor full name for each course.
 */
SELECT c.course_code,
       c.name AS course_name,
       i.full_name AS instructor_name
FROM courses AS c
JOIN instructors AS i ON c.instructor_id = i.id
ORDER BY c.course_code;

/*
 * +-------------+---------------------------------------+-----------------+
 * | course_code | course_name                           | instructor_name |
 * +-------------+---------------------------------------+-----------------+
 * | AF101       | Financial Accounting                  | Do Thanh Tung   |
 * | BA101       | Principles of Management              | Pham Ngoc Lan   |
 * | EL101       | Academic English                      | Vu Mai Anh      |
 * | INS3064     | Multimedia Design and Web Development | Tran Thu Ha     |
 * | IT101       | Introduction to Programming           | Nguyen Minh Duc |
 * | IT202       | Database Management Systems           | Le Hoang Nam    |
 * | IT303       | Software Engineering                  | Nguyen Minh Duc |
 * | MATH101     | Applied Statistics                    | Bui Quang Huy   |
 * | MIS201      | Management Information Systems        | Tran Thu Ha     |
 * | MIS302      | Business Analytics                    | Tran Thu Ha     |
 * +-------------+---------------------------------------+-----------------+
 * (10 rows)
 */

/*
 * Query 10: Complete Enrollment Details
 * Description: Joins enrollments with students, courses and semesters to show the
 *              complete registration history. NULL grades indicate courses that are not
 *              yet graded.
 * Expected Output: All enrollment records with student, course, semester and grade
 *                  information.
 */
SELECT e.id AS enrollment_id,
       s.full_name AS student_name,
       c.name AS course_name,
       sem.name AS semester_name,
       e.grade
FROM enrollments AS e
JOIN students AS s ON e.student_id = s.id
JOIN courses AS c ON e.course_id = c.id
JOIN semesters AS sem ON e.semester_id = sem.id
ORDER BY e.id;

/*
 * +---------------+------------------+---------------------------------------+---------------+-------+
 * | enrollment_id | student_name     | course_name                           | semester_name | grade |
 * +---------------+------------------+---------------------------------------+---------------+-------+
 * | 1             | Nguyen Thuy Linh | Introduction to Programming           | Fall 2024     | 3.50  |
 * | 2             | Nguyen Thuy Linh | Academic English                      | Fall 2024     | 3.70  |
 * | 3             | Tran Minh Khang  | Introduction to Programming           | Fall 2024     | 3.20  |
 * | 4             | Le Bao Ngoc      | Management Information Systems        | Fall 2024     | 3.90  |
 * | 5             | Pham Gia Huy     | Principles of Management              | Fall 2024     | 2.80  |
 * | 6             | Hoang Mai Phuong | Financial Accounting                  | Fall 2024     | 3.10  |
 * | 7             | Do Minh Anh      | Academic English                      | Fall 2024     | 3.60  |
 * | 8             | Nguyen Thuy Linh | Database Management Systems           | Spring 2025   | 3.80  |
 * | 9             | Tran Minh Khang  | Database Management Systems           | Spring 2025   | 3.00  |
 * | 10            | Le Bao Ngoc      | Applied Statistics                    | Spring 2025   | 4.00  |
 * | 11            | Pham Gia Huy     | Applied Statistics                    | Spring 2025   | 2.40  |
 * | 12            | Hoang Mai Phuong | Applied Statistics                    | Spring 2025   | 3.20  |
 * | 13            | Do Minh Anh      | Principles of Management              | Spring 2025   | 3.30  |
 * | 14            | Nguyen Thuy Linh | Management Information Systems        | Fall 2025     | 3.70  |
 * | 15            | Tran Minh Khang  | Software Engineering                  | Fall 2025     | 3.40  |
 * | 16            | Vu Quoc Bao      | Introduction to Programming           | Fall 2025     | 1.50  |
 * | 17            | Bui Khanh Vy     | Management Information Systems        | Fall 2025     | 3.90  |
 * | 18            | Dang Tuan Kiet   | Principles of Management              | Fall 2025     | 2.90  |
 * | 19            | Vu Quoc Bao      | Introduction to Programming           | Spring 2026   | 2.80  |
 * | 20            | Bui Khanh Vy     | Database Management Systems           | Spring 2026   | 3.80  |
 * | 21            | Dang Tuan Kiet   | Academic English                      | Spring 2026   | 3.00  |
 * | 22            | Nguyen Thuy Linh | Multimedia Design and Web Development | Fall 2026     | NULL  |
 * | 23            | Le Bao Ngoc      | Multimedia Design and Web Development | Fall 2026     | NULL  |
 * | 24            | Bui Khanh Vy     | Multimedia Design and Web Development | Fall 2026     | NULL  |
 * +---------------+------------------+---------------------------------------+---------------+-------+
 * (24 rows)
 */
