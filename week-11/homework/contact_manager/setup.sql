-- Name: Le Thu Phuong | Student ID: 23070512
-- Assignment: Homework 11 - Contact Manager MVC (same schema as Homework 10) | Date: 2026-12-06
-- Creates the schema and seeds fictional contacts. Existing contacts are preserved.
CREATE DATABASE IF NOT EXISTS contact_manager
    CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE contact_manager;

CREATE TABLE IF NOT EXISTS contacts (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(150) UNIQUE,
    phone VARCHAR(20),
    group_name VARCHAR(50) DEFAULT 'General',
    notes TEXT,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Duplicate seed email addresses are skipped when this setup is run again.
INSERT IGNORE INTO contacts (name, email, phone, group_name, notes) VALUES ('Nguyen Minh Anh', 'minhanh@example.com', '0901000101', 'Friends', 'University study group.');
INSERT IGNORE INTO contacts (name, email, phone, group_name, notes) VALUES ('Tran Gia Huy', 'giahuy@example.com', '0901000102', 'Work', 'Project teammate.');
INSERT IGNORE INTO contacts (name, email, phone, group_name, notes) VALUES ('Le Ngoc Mai', 'ngocmai@example.com', '0901000103', 'Family', 'Family contact.');
INSERT IGNORE INTO contacts (name, email, phone, group_name, notes) VALUES ('Pham Bao Linh', 'baolinh@example.com', '0901000104', 'Friends', 'Design club member.');
INSERT IGNORE INTO contacts (name, email, phone, group_name, notes) VALUES ('Do Quang Minh', 'quangminh@example.com', '0901000105', 'Work', 'Technical collaboration.');
INSERT IGNORE INTO contacts (name, email, phone, group_name, notes) VALUES ('Vu Thao Nhi', 'thaonhi@example.com', '0901000106', 'General', 'Met at a workshop.');
INSERT IGNORE INTO contacts (name, email, phone, group_name, notes) VALUES ('Hoang Duc Nam', 'ducnam@example.com', '0901000107', 'Other', 'Community contact.');
