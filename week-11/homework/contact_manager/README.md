# Homework 11 - Contact Manager MVC

**Student:** Le Thu Phuong  
**Student ID:** 23070512  
**Course:** INS3064 - Multimedia Design and Web Development  
**Application:** Circle. - Personal Contact Manager

## Overview

This assignment refactors the procedural Contact Manager from Homework 10 into an object-oriented Model-View-Controller (MVC) application. It preserves the original interface, database schema, CRUD operations, search, sorting, input validation, and session-based flash messages.

## Requirements

- PHP 7.4+ with the PDO MySQL driver (PHP 8.x recommended).
- MySQL or MariaDB and Apache (for example, XAMPP).
- The `contact_manager` database from Homework 10.

## How to Run

1. Place this `contact_manager` folder in `C:\xampp\htdocs\INS3064-23070512\week-11\homework\`.
2. Start Apache and MySQL in XAMPP.
3. If the Homework 10 database already exists, reuse it. Otherwise import `setup.sql` using phpMyAdmin. The optional setup file uses the same schema and sample records as Homework 10; it does not drop existing data.
4. Check the connection settings in `config/database.php`. The defaults are for a local XAMPP installation. Do not commit real passwords.
5. Open [the application](http://localhost/INS3064-23070512/week-11/homework/contact_manager/public/index.php).

Both Homework 10 and Homework 11 use the same database by default. Changes made in one version will therefore be visible in the other. To keep their data separate, create a separate database with the same schema and update the configuration accordingly.

## Architecture

| Component | Responsibility |
|---|---|
| `public/index.php` | Front controller, session startup, class autoloading and dispatch |
| `app/core/Database.php` | Singleton PDO connection |
| `app/core/Router.php` | Maps allowed routes and HTTP methods to controller actions |
| `app/models/Model.php` | Abstract base model with a protected PDO connection |
| `app/models/ContactModel.php` | All contact SQL queries, including search and statistics |
| `app/controllers/ContactController.php` | Request processing, validation, model calls, redirects and view selection |
| `app/views/layout.php` | Shared header, navigation, flash messages and footer |
| `app/views/contacts/` | List, create, edit and delete confirmation templates |
| `app/helpers.php` | Shared escaping, form, session and request helpers |
| `public/css/style.css` | Original Circle interface from Homework 10 |
| `config/database.php` | Database connection settings |

```mermaid
flowchart LR
    A[Browser] --> B[public/index.php]
    B --> C[Router]
    C --> D[ContactController]
    D --> E[ContactModel]
    E --> F[Database singleton / PDO]
    F --> G[(MySQL)]
    D --> H[Views and layout]
    H --> A
```

The `ContactModel` extends the abstract `Model` class. `Database::getInstance()` provides a shared connection within each request. `spl_autoload_register()` maps `App\Core`, `App\Models` and `App\Controllers` to their respective directories. The front controller does not manually include individual class files.

## Routes

All routes use `public/index.php` with the `route` query parameter. No URL rewriting is required.

| Method | URL relative to public/ | Controller method |
|---|---|---|
| GET | `index.php` or `index.php?route=/` | index() |
| GET | `index.php?route=/create` | create() |
| POST | `index.php?route=/store` | store() |
| GET | `index.php?route=/edit&id=1` | edit() |
| POST | `index.php?route=/update&id=1` | update() |
| GET | `index.php?route=/delete&id=1` | delete() (confirmation) |
| POST | `index.php?route=/delete&id=1` | delete() (confirmed removal) |

Unknown routes return HTTP 404; unsupported HTTP methods return HTTP 405. GET requests cannot modify contact records.

## Security and Validation

- PDO prepared statements for every database query; sorting uses an allow-list of SQL identifiers.
- Required name and valid, unique email; the email uniqueness check excludes the current contact during editing.
- Server-side phone, group and notes validation with sticky fields and inline errors.
- HTML escaping with `htmlspecialchars()` and CSRF tokens for all modifying forms.
- One-time session flash messages and redirects after successful actions.
- Apache `.htaccess` rules deny direct access to application/config directories and SQL/Markdown files when overrides are enabled. A production server should serve only the `public/` directory.

## Testing Checklist

- [ ] Open the list and check the total and group counts.
- [ ] Search by name and email; sort columns in both directions.
- [ ] Add a valid contact, edit it, and confirm deletion.
- [ ] Submit an empty name, invalid email, or duplicate email and verify inline errors and preserved inputs.
- [ ] Keep the same email when editing and confirm it is accepted.
- [ ] Open a missing contact ID and verify a 404 page.
- [ ] Open a delete confirmation page without submitting and verify the record is not removed.
- [ ] Verify flash messages appear once and the responsive layout works.

Development checks: PHP syntax and HTTP/controller/view integration were tested with a simulated PDO data source. Real MySQL CRUD and Apache access rules must be checked in XAMPP.

## Demo Video

Pending.

## Assignment Reference

https://hieutachi.github.io/VNU_IS_Ebook_INS3064/homework/session-11/homework.html
