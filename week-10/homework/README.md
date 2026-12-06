# Homework 10 - Contact Manager

- Student: Le Thu Phuong
- Student ID: 23070512
- Course: INS3064 - Multimedia Design and Web Development
- Application: Circle.

## Overview

A PHP and MySQL contact directory with Create, Read, Update and Delete operations, name/email search, sortable columns, session flash messages and responsive styling. All sample contacts are fictional.

## Files

| File | Purpose |
|---|---|
| `contact_manager/setup.sql` | Database, contacts table and seven sample inserts |
| `contact_manager/config.php` | PDO connection constants and singleton |
| `contact_manager/index.php` | Contact list, statistics, search and sorting |
| `contact_manager/add.php` | Create contact |
| `contact_manager/edit.php` | Update contact |
| `contact_manager/delete.php` | GET confirmation and POST deletion |
| `contact_manager/common.php` | Shared layout, session, validation and helpers |
| `contact_manager/form.php` | Reusable add/edit form |
| `contact_manager/style.css` | Shared responsive CSS |

## Setup and run

1. Start Apache and MySQL in XAMPP.
2. Open `http://localhost/phpmyadmin/` and import `contact_manager/setup.sql` from the server-level Import tab. The script creates `contact_manager` and inserts seven sample contacts. It does not drop existing data; duplicate seed email addresses are skipped.
3. Check the constants in `contact_manager/config.php`. Defaults: localhost, database contact_manager, root, empty password (local XAMPP only). Adjust locally if necessary; do not publish real passwords.
4. Open `http://localhost/INS3064-23070512/week-10/homework/contact_manager/`.

## Implementation notes

- PDO prepared statements are used for every application query. Sort identifiers and directions come exclusively from a fixed allowlist.
- Name and valid unique email are required in the application. The database email column remains nullable as specified in the assignment. Phone and notes are optional. Groups are validated against five allowed values.
- Search uses bound LIKE parameters with literal wildcard escaping, and preserves the query after submission.
- The database unique constraint also protects against concurrent duplicate inserts.
- User-controlled HTML output is escaped with `htmlspecialchars()`. POST actions use a session CSRF token. Delete is never performed on GET.
- Success/error/warning flash messages are stored in the session and consumed once; validation messages stay beside the relevant field.

## Testing checklist (complete after running on XAMPP)

- [ ] Seven sample contacts appear in a fresh database.
- [ ] Search by name and email, clear search, and sort in both directions.
- [ ] Add a valid contact and see the success message once.
- [ ] Reject missing name, invalid email and duplicate email; retain form input.
- [ ] Edit a contact without changing its unique email; reject another contact's email.
- [ ] Open a nonexistent ID; check the not-found page.
- [ ] Open delete confirmation and cancel; record is unchanged.
- [ ] Confirm deletion and check the list and one-time flash.
- [ ] Test output escaping, invalid CSRF, and mobile layout.

## Learning objectives

Practice PDO, SQL CRUD, prepared statements, server-side validation, reusable PHP templates, session state and responsive CSS.

## Demo Video

Pending.

## Assignment reference

https://hieutachi.github.io/VNU_IS_Ebook_INS3064/homework/session-10/homework.html

[Back to Week 10](../README.md)
