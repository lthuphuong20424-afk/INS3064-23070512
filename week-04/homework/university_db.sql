-- =============================================================
-- Student Name : Le Thu Phuong
-- Student ID   : 23070512
-- Assignment   : INS3064 - Homework 04 - University Database
-- Date         : 2026-12-06
-- Purpose      : Create and seed a university course registration system.
-- WARNING      : Re-running this script deletes university_db and its data.
-- =============================================================

-- Recreate the database so the script produces the same result on every run.
DROP DATABASE IF EXISTS university_db;
CREATE DATABASE university_db
    CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE university_db;

-- Drop child tables before their parent tables (explicit idempotent DDL).
DROP TABLE IF EXISTS enrollments;
DROP TABLE IF EXISTS courses;
DROP TABLE IF EXISTS students;
DROP TABLE IF EXISTS instructors;
DROP TABLE IF EXISTS semesters;
DROP TABLE IF EXISTS departments;

-- 1. Departments: one department can have many students, instructors and courses.
CREATE TABLE departments (
    id          INT AUTO_INCREMENT PRIMARY KEY, -- Unique department identifier.
    name        VARCHAR(100) NOT NULL UNIQUE,   -- Each department name is unique.
    code        VARCHAR(10) NOT NULL UNIQUE,    -- Short, unique department code.
    description TEXT,                          -- Optional department description.
    created_at  DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- 2. Semesters: academic periods during which students enroll in courses.
CREATE TABLE semesters (
    id         INT AUTO_INCREMENT PRIMARY KEY,
    name       VARCHAR(40) NOT NULL UNIQUE, -- E.g. Fall 2024.
    start_date DATE NOT NULL,
    end_date   DATE NOT NULL,
    -- A semester must end after it starts.
    CONSTRAINT chk_semester_dates CHECK (end_date > start_date)
) ENGINE=InnoDB;

-- 3. Instructors: each instructor belongs to one academic department.
CREATE TABLE instructors (
    id            INT AUTO_INCREMENT PRIMARY KEY,
    full_name     VARCHAR(100) NOT NULL,
    email         VARCHAR(150) NOT NULL UNIQUE, -- One email per instructor.
    department_id INT NOT NULL,
    hire_date     DATE NOT NULL,
    -- Prevent deletion of a department while it still has instructors.
    CONSTRAINT fk_instructors_department FOREIGN KEY (department_id)
        REFERENCES departments(id) ON DELETE RESTRICT ON UPDATE CASCADE
) ENGINE=InnoDB;

-- 4. Students: each student has a major represented by a department.
CREATE TABLE students (
    id              INT AUTO_INCREMENT PRIMARY KEY,
    student_code    VARCHAR(20) NOT NULL UNIQUE, -- Unique university student code.
    full_name       VARCHAR(100) NOT NULL,
    email           VARCHAR(150) NOT NULL UNIQUE,
    date_of_birth   DATE NOT NULL,
    gender          ENUM('Male','Female','Other') NOT NULL,
    department_id   INT NOT NULL,
    enrollment_date DATE NOT NULL,
    -- Cumulative GPA snapshot from the wider academic record; not calculated
    -- from the small selection of enrollments in this demonstration database.
    gpa             DECIMAL(3,2) DEFAULT NULL,
    created_at      DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT chk_student_gpa CHECK (gpa BETWEEN 0.00 AND 4.00),
    CONSTRAINT fk_students_department FOREIGN KEY (department_id)
        REFERENCES departments(id) ON DELETE RESTRICT ON UPDATE CASCADE
) ENGINE=InnoDB;

-- 5. Courses: each course has one owning department and one instructor.
CREATE TABLE courses (
    id            INT AUTO_INCREMENT PRIMARY KEY,
    course_code   VARCHAR(20) NOT NULL UNIQUE,
    name          VARCHAR(150) NOT NULL,
    description   TEXT,
    credits       INT NOT NULL DEFAULT 3,
    department_id INT NOT NULL,
    instructor_id INT NOT NULL,
    -- Credits must be positive; the upper bound is a demo business rule.
    CONSTRAINT chk_course_credits CHECK (credits BETWEEN 1 AND 6),
    CONSTRAINT fk_courses_department FOREIGN KEY (department_id)
        REFERENCES departments(id) ON DELETE RESTRICT ON UPDATE CASCADE,
    CONSTRAINT fk_courses_instructor FOREIGN KEY (instructor_id)
        REFERENCES instructors(id) ON DELETE RESTRICT ON UPDATE CASCADE
) ENGINE=InnoDB;

-- 6. Enrollments: resolves the many-to-many relationship between students
-- and courses and identifies the semester of each registration.
CREATE TABLE enrollments (
    id              INT AUTO_INCREMENT PRIMARY KEY,
    student_id      INT NOT NULL,
    course_id       INT NOT NULL,
    semester_id     INT NOT NULL,
    enrollment_date DATE NOT NULL,
    grade           DECIMAL(3,2) DEFAULT NULL, -- NULL means not graded yet.
    created_at      DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    -- A student may retake a course in another semester, but not twice in one.
    CONSTRAINT uq_enrollment UNIQUE (student_id, course_id, semester_id),
    CONSTRAINT chk_enrollment_grade CHECK (grade BETWEEN 0.00 AND 4.00),
    -- Remove dependent registrations when a student or course is deleted.
    CONSTRAINT fk_enrollments_student FOREIGN KEY (student_id)
        REFERENCES students(id) ON DELETE CASCADE ON UPDATE CASCADE,
    CONSTRAINT fk_enrollments_course FOREIGN KEY (course_id)
        REFERENCES courses(id) ON DELETE CASCADE ON UPDATE CASCADE,
    -- Preserve semester history while enrollment records exist.
    CONSTRAINT fk_enrollments_semester FOREIGN KEY (semester_id)
        REFERENCES semesters(id) ON DELETE RESTRICT ON UPDATE CASCADE
) ENGINE=InnoDB;

-- =============================================================
-- Sample data: fictional people and example.edu email addresses.
-- Explicit IDs keep the foreign-key references deterministic on every run.
-- =============================================================
START TRANSACTION;

INSERT INTO departments (id, name, code, description) VALUES
(1, 'Information Technology', 'IT', 'Programming, software engineering and networks.'),
(2, 'Management Information Systems', 'MIS', 'Information systems and business analytics.'),
(3, 'Business Administration', 'BA', 'Management and business operations.'),
(4, 'Accounting and Finance', 'AF', 'Accounting, financial analysis and reporting.'),
(5, 'English Language', 'EL', 'Academic and professional English.'),
(6, 'Mathematics', 'MATH', 'Mathematics and applied statistics.');

INSERT INTO semesters (id, name, start_date, end_date) VALUES
(1, 'Fall 2024',   '2024-09-05', '2024-12-28'),
(2, 'Spring 2025', '2025-01-13', '2025-05-24'),
(3, 'Fall 2025',   '2025-09-05', '2025-12-27'),
(4, 'Spring 2026', '2026-01-12', '2026-05-23'),
(5, 'Fall 2026',   '2026-09-07', '2026-12-26');

INSERT INTO instructors (id, full_name, email, department_id, hire_date) VALUES
(1, 'Nguyen Minh Duc', 'duc.nguyen@example.edu', 1, '2018-08-01'),
(2, 'Tran Thu Ha', 'ha.tran@example.edu', 2, '2019-09-01'),
(3, 'Le Hoang Nam', 'nam.le@example.edu', 1, '2020-07-15'),
(4, 'Pham Ngoc Lan', 'lan.pham@example.edu', 3, '2017-08-20'),
(5, 'Do Thanh Tung', 'tung.do@example.edu', 4, '2021-09-01'),
(6, 'Vu Mai Anh', 'anh.vu@example.edu', 5, '2019-08-12'),
(7, 'Bui Quang Huy', 'huy.bui@example.edu', 6, '2022-08-01');

INSERT INTO students (id, student_code, full_name, email, date_of_birth, gender, department_id, enrollment_date, gpa) VALUES
(1, 'SV24001', 'Nguyen Thuy Linh', 'sv24001@example.edu', '2005-03-12', 'Female', 2, '2024-09-05', 3.65),
(2, 'SV24002', 'Tran Minh Khang', 'sv24002@example.edu', '2005-07-22', 'Male', 1, '2024-09-05', 3.20),
(3, 'SV24003', 'Le Bao Ngoc', 'sv24003@example.edu', '2005-11-09', 'Female', 2, '2024-09-05', 3.85),
(4, 'SV24004', 'Pham Gia Huy', 'sv24004@example.edu', '2005-05-18', 'Male', 3, '2024-09-05', 2.75),
(5, 'SV24005', 'Hoang Mai Phuong', 'sv24005@example.edu', '2005-08-30', 'Female', 4, '2024-09-05', 3.10),
(6, 'SV24006', 'Do Minh Anh', 'sv24006@example.edu', '2005-02-14', 'Female', 5, '2024-09-05', 3.45),
(7, 'SV25001', 'Vu Quoc Bao', 'sv25001@example.edu', '2006-06-07', 'Male', 1, '2025-09-05', 2.40),
(8, 'SV25002', 'Bui Khanh Vy', 'sv25002@example.edu', '2006-10-21', 'Female', 2, '2025-09-05', 3.90),
(9, 'SV25003', 'Dang Tuan Kiet', 'sv25003@example.edu', '2006-12-04', 'Male', 3, '2025-09-05', 2.95),
(10, 'SV26001', 'Nguyen Ha My', 'sv26001@example.edu', '2007-04-16', 'Female', 6, '2026-09-07', NULL);

INSERT INTO courses (id, course_code, name, description, credits, department_id, instructor_id) VALUES
(1, 'IT101', 'Introduction to Programming', 'Programming fundamentals.', 3, 1, 1),
(2, 'INS3064', 'Multimedia Design and Web Development', 'PHP, HTML and MySQL fundamentals.', 3, 2, 2),
(3, 'IT202', 'Database Management Systems', 'Relational schema design and SQL.', 4, 1, 3),
(4, 'MIS201', 'Management Information Systems', 'Business information systems.', 3, 2, 2),
(5, 'BA101', 'Principles of Management', 'Management principles and practice.', 3, 3, 4),
(6, 'AF101', 'Financial Accounting', 'Financial statements and accounting principles.', 3, 4, 5),
(7, 'EL101', 'Academic English', 'Academic reading and writing.', 2, 5, 6),
(8, 'MATH101', 'Applied Statistics', 'Descriptive and inferential statistics.', 3, 6, 7),
(9, 'IT303', 'Software Engineering', 'Software development life cycle.', 3, 1, 1),
(10, 'MIS302', 'Business Analytics', 'Data analysis for business decisions.', 3, 2, 2);

-- Includes multiple semesters, cross-department study, a retake and NULL grades.
-- Student 10 and course 10 have no enrollment records for LEFT JOIN practice.
INSERT INTO enrollments (id, student_id, course_id, semester_id, enrollment_date, grade) VALUES
(1, 1, 1, 1, '2024-09-05', 3.50),
(2, 1, 7, 1, '2024-09-05', 3.70),
(3, 2, 1, 1, '2024-09-05', 3.20),
(4, 3, 4, 1, '2024-09-05', 3.90),
(5, 4, 5, 1, '2024-09-05', 2.80),
(6, 5, 6, 1, '2024-09-05', 3.10),
(7, 6, 7, 1, '2024-09-05', 3.60),
(8, 1, 3, 2, '2025-01-13', 3.80),
(9, 2, 3, 2, '2025-01-13', 3.00),
(10, 3, 8, 2, '2025-01-13', 4.00),
(11, 4, 8, 2, '2025-01-13', 2.40),
(12, 5, 8, 2, '2025-01-13', 3.20),
(13, 6, 5, 2, '2025-01-13', 3.30),
(14, 1, 4, 3, '2025-09-05', 3.70),
(15, 2, 9, 3, '2025-09-05', 3.40),
(16, 7, 1, 3, '2025-09-05', 1.50),
(17, 8, 4, 3, '2025-09-05', 3.90),
(18, 9, 5, 3, '2025-09-05', 2.90),
(19, 7, 1, 4, '2026-01-12', 2.80),
(20, 8, 3, 4, '2026-01-12', 3.80),
(21, 9, 7, 4, '2026-01-12', 3.00),
(22, 1, 2, 5, '2026-09-07', NULL),
(23, 3, 2, 5, '2026-09-07', NULL),
(24, 8, 2, 5, '2026-09-07', NULL);

COMMIT;

-- Verification: uncomment and run any of the following queries in phpMyAdmin.
-- SHOW TABLES;
-- SELECT COUNT(*) AS total_enrollments FROM enrollments;
-- SELECT s.full_name, c.name AS course_name, sem.name AS semester, e.grade
-- FROM enrollments e
-- JOIN students s ON e.student_id = s.id
-- JOIN courses c ON e.course_id = c.id
-- JOIN semesters sem ON e.semester_id = sem.id;
