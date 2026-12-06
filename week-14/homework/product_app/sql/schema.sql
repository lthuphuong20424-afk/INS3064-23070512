-- Le Thu Phuong | 23070512 | Homework 14 | 2026-12-06
CREATE DATABASE IF NOT EXISTS product_app_hw14 CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE product_app_hw14;
CREATE TABLE IF NOT EXISTS categories (
 id INT AUTO_INCREMENT PRIMARY KEY,
 name VARCHAR(100) NOT NULL,
 description TEXT,
 created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
CREATE TABLE IF NOT EXISTS products (
 id INT AUTO_INCREMENT PRIMARY KEY,
 name VARCHAR(200) NOT NULL,
 description TEXT,
 price DECIMAL(10,2) NOT NULL CHECK (price > 0),
 category_id INT,
 image VARCHAR(255),
 created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
 updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
 CONSTRAINT fk_product_category FOREIGN KEY (category_id) REFERENCES categories(id) ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
-- Seed only when both tables are empty; do not overwrite existing records.
SET @seed_demo = ((SELECT COUNT(*) FROM categories)=0 AND (SELECT COUNT(*) FROM products)=0);
INSERT INTO categories (id,name,description) SELECT s.id,s.name,s.description FROM (
 SELECT 1 AS id,'Lighting' AS name,'Warm lighting for everyday spaces.' AS description UNION ALL
 SELECT 2,'Desk & Office','Thoughtful essentials for a productive desk.' UNION ALL
 SELECT 3,'Home Decor','Simple objects for a calm home.' UNION ALL
 SELECT 4,'Accessories','Useful everyday accessories.' UNION ALL
 SELECT 5,'Kitchen','Objects for daily rituals.'
) s WHERE @seed_demo = 1;
INSERT INTO products (id,name,description,price,category_id,image) SELECT s.id,s.name,s.description,s.price,s.category_id,s.image FROM (
 SELECT 1 AS id,'Arc desk lamp' AS name,'A thoughtfully designed everyday essential for the Forma collection.' AS description,690000.00 AS price,1 AS category_id,'sample-1.png' AS image
 UNION ALL SELECT 2,'Canvas notebook','A thoughtfully designed everyday essential for the Forma collection.',129000.00,2,'sample-2.png'
 UNION ALL SELECT 3,'Pebble ceramic vase','A thoughtfully designed everyday essential for the Forma collection.',260000.00,3,'sample-3.png'
 UNION ALL SELECT 4,'Everyday canvas tote','A thoughtfully designed everyday essential for the Forma collection.',179000.00,4,'sample-4.png'
 UNION ALL SELECT 5,'Stoneware coffee mug','A thoughtfully designed everyday essential for the Forma collection.',159000.00,5,'sample-5.png'
 UNION ALL SELECT 6,'Linen table runner','A thoughtfully designed everyday essential for the Forma collection.',239000.00,5,'sample-6.png'
 UNION ALL SELECT 7,'Orbit pendant light','A thoughtfully designed everyday essential for the Forma collection.',1250000.00,1,'sample-7.png'
 UNION ALL SELECT 8,'Grid desk organizer','A thoughtfully designed everyday essential for the Forma collection.',349000.00,2,'sample-8.png'
 UNION ALL SELECT 9,'Dune ceramic bowl','A thoughtfully designed everyday essential for the Forma collection.',189000.00,5,'sample-9.png'
 UNION ALL SELECT 10,'Oak picture frame','A thoughtfully designed everyday essential for the Forma collection.',299000.00,3,'sample-10.png'
 UNION ALL SELECT 11,'Travel pouch','A thoughtfully designed everyday essential for the Forma collection.',199000.00,4,'sample-11.png'
 UNION ALL SELECT 12,'Studio reading lamp','A thoughtfully designed everyday essential for the Forma collection.',890000.00,1,'sample-12.png'
 UNION ALL SELECT 13,'Weekly planner','A thoughtfully designed everyday essential for the Forma collection.',149000.00,2,'sample-13.png'
 UNION ALL SELECT 14,'Cloud cushion','A thoughtfully designed everyday essential for the Forma collection.',329000.00,3,'sample-14.png'
) s WHERE @seed_demo = 1;

-- Authentication schema required by Homework 14. Expiry is stored server-side.
CREATE TABLE IF NOT EXISTS users (
 id INT AUTO_INCREMENT PRIMARY KEY,
 username VARCHAR(50) NOT NULL UNIQUE,
 email VARCHAR(100) NOT NULL UNIQUE,
 password VARCHAR(255) NOT NULL,
 remember_token VARCHAR(255) DEFAULT NULL UNIQUE,
 remember_expires_at DATETIME DEFAULT NULL,
 created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
