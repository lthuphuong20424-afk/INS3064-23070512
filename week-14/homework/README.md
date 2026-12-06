# Week 14 — Homework: Security Audit & Hardening

**Student:** Le Thu Phuong | **Student ID:** 23070512 | **Course:** INS3064

Homework 14 hardens Forma from Homework 13 with CSRF enforcement, XSS auditing, native PDO prepared statements, security headers, IP-based login rate limiting, session expiry and secure image uploads.

## Run locally

1. Start Apache and MySQL in XAMPP.
2. Import `product_app/sql/schema.sql` into phpMyAdmin.
3. Check `product_app/config/database.php` and ensure the upload and rate-limit directories are writable.
4. Open http://localhost/INS3064-23070512/week-14/homework/product_app/public/index.php
5. Register a new account, log in and test the controls.

- [Project setup and testing](product_app/README.md)
- [Security checklist and audit findings](SECURITY_CHECKLIST.md)

## Demo Video

Pending — add the Homework 14 demo URL before submission.
