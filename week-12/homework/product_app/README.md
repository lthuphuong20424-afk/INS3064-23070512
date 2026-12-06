# Forma — Product Management System

**INS3064 – Homework 12** | Le Thu Phuong | Student ID: 23070512

Forma is a PHP MVC catalog manager with category and product CRUD, image uploads, search, category filtering and pagination (10 products per page).

## Requirements

- XAMPP with PHP 8.0+, Apache, MySQL/MariaDB, PDO MySQL and Fileinfo.
- Enable Apache `.htaccess` overrides (`AllowOverride All`) for the project directory. For deployment, use `public/` as the document root; the local XAMPP folder layout is for coursework.
- PHP `file_uploads=On`, `upload_max_filesize=2M` or higher and `post_max_size=8M` or higher. The application independently limits files to 2 MiB (2,097,152 bytes).

## Setup and run

1. Keep the `product_app/` folder inside `C:\xampp\htdocs\INS3064-23070512\week-12\homework\`.
2. Start Apache and MySQL in XAMPP.
3. Open `http://localhost/phpmyadmin/` and import [`sql/schema.sql`](sql/schema.sql). The script creates the `product_app` database and seeds five categories and fourteen fictional products only when both tables are empty. It does not drop existing tables or overwrite existing data.
4. Check [`config/database.php`](config/database.php). Default credentials are `localhost`, database `product_app`, user `root`, and an empty password. Adjust for your local environment; do not commit personal passwords.
5. Ensure `public/uploads/` exists and is writable by PHP.
6. Open `http://localhost/INS3064-23070512/week-12/homework/product_app/public/index.php`.

## Architecture

- `public/index.php`: front controller and namespace-based autoloading.
- `app/core/`: Database singleton, Router, and independent ImageUpload utility.
- `app/models/`: abstract Model and PDO prepared statements in CategoryModel/ProductModel.
- `app/controllers/`: validation, CRUD, file management, pagination, flash and redirects.
- `app/views/`: escaped HTML templates with shared layout and forms.
- `public/css/style.css`: responsive custom CSS, no external dependencies.
- `public/uploads/`: bundled sample illustrations plus runtime images; uploaded files are ignored by Git.
- `sql/schema.sql`: InnoDB/utf8mb4 schema and sample data.

## Business rules and security

- Deleting a category sets associated product category IDs to NULL; products remain visible as Uncategorized.
- Price must be positive and fit DECIMAL(10,2). Descriptions are limited to 5,000 characters. Category and product names are required.
- Uploaded images are optional; JPEG, PNG and GIF are accepted only after checking the actual file size, extension, Fileinfo MIME and image metadata. Generated filenames use random bytes. Editing without an image retains the existing one. Replacing/deleting a product removes its previous runtime upload; bundled illustrations are kept.
- All data queries use PDO prepared statements. Search and category filters are combined, and LIMIT/OFFSET are bound as integers.
- Output is escaped using htmlspecialchars. POST requests use CSRF protection and successful mutations redirect with session flash messages. GET delete only displays confirmation.
- No user authentication in this assignment. Do not deploy the coursework app publicly without authentication and further hardening.

## Test checklist

| Test | Expected result |
|---|---|
| Fresh import | 5 categories and 14 products |
| Product list page 1 / 2 | 10 / 4 products |
| Search `lamp` and choose Lighting | 2 products |
| Search for nonexistent product | Empty state |
| Add category, edit category | Changes persist, flash displayed |
| Add product with valid JPEG/PNG/GIF | Product and image appear in list and detail |
| Upload a text file renamed `.png`, mismatched extension, or >2 MiB | Validation error; no product saved |
| Edit product without new file | Existing image retained |
| Edit product with valid new image | New image shown |
| Delete category with products | Products remain, category is Uncategorized |
| Delete product using GET, then cancel | Product remains |
| Confirm deletion using POST | Product removed, success message |
| Invalid ID | 404 page |
| Refresh after successful POST | No duplicate creation |

## Verification status

PHP syntax and independent image-upload tests were performed in a separate environment. End-to-end MySQL CRUD must be verified in XAMPP because the preparation environment has no PDO MySQL driver or MySQL server.

## Demo Video

Homework 12 demo: Pending — add the viewable video URL after recording.
