# Homework 13 — Forma | Authentication & User Account Management

**Student:** Le Thu Phuong · **ID:** 23070512 · **Course:** INS3064

Extends Homework 12 with session-based authentication, persistent remember-me cookies, protected routes and account management. The original MVC catalog, category CRUD, image upload, search, filters and pagination remain available to every authenticated user.

## Setup (XAMPP)

1. Extract the package into `INS3064-23070512/week-13/homework/`. Keep the `product_app/` directory intact.
2. Start Apache and MySQL in XAMPP (PHP 8+, PDO MySQL, Fileinfo).
3. Import `product_app/sql/schema.sql` using phpMyAdmin. The script creates `product_app_hw13` with 5 categories, 14 products and an initially empty `users` table. It does not overwrite Homework 12 or the provisional Homework 13 database. Importing again does not overwrite existing records.
4. Check `product_app/config/database.php` (localhost, root, empty password by default). Change credentials if necessary.
5. Open http://localhost/INS3064-23070512/week-13/homework/product_app/public/index.php
6. Select **Create an account**, register, then sign in. No default or hard-coded user accounts are included.

## Authentication and account features

- Unique username (1–50 ASCII letters, digits, dots, underscores or hyphens) and email (up to 100 characters); password confirmation; minimum 8 characters, maximum 72 bytes for bcrypt compatibility. Passwords use `password_hash(PASSWORD_DEFAULT)` and `password_verify()`.
- Login accepts username or email, regenerates the session ID and stores `user_id` and `username` in `$_SESSION`.
- Remember Me uses `bin2hex(random_bytes(32))`; the raw token is sent in an HttpOnly, SameSite=Lax cookie, while only its SHA-256 hash is stored in the database. `remember_expires_at` is an additional field for server-side enforcement of the 30-day expiry. The token rotates on automatic login without extending the original expiry. One remembered token per user is supported. HTTPS enables the Secure flag; local HTTP intentionally disables it.
- Logout uses POST with CSRF protection, revokes the token, removes the cookies and destroys the authenticated session. A fresh anonymous session holds the one-time logout message.
- All catalog and account routes require authentication. Signed-in users cannot access the login/register screens. No separate roles are required by Homework 13.
- Profile shows username, email and registration date. Email changes are validated and checked for uniqueness. Password changes verify the current password, hash the replacement and revoke the remembered login.
- Prepared PDO statements, escaped user output, CSRF tokens, session strict mode, basic per-session login throttling, and friendly flash/validation messages. This is a local classroom application, not a complete production identity system.

## MVC architecture

- `public/index.php`: session bootstrap, autoloading and single entry point.
- `app/core/Auth.php`: authentication, session management, remember-me and logout.
- `app/core/Router.php`: route mapping, guest/authenticated guards and POST CSRF checks.
- `app/controllers/AuthController.php`: registration, login and logout.
- `app/controllers/UserController.php`: profile, email update and password change.
- `app/models/UserModel.php`: prepared statements for user persistence and token management.
- `app/views/auth/` and `app/views/user/`: authentication and account views.
- Existing product/category models, controllers, views and uploads retain Homework 12 functionality.

## Routes

All routes are relative to `public/index.php` using the `route` query parameter; no URL rewriting is necessary.

| Route | HTTP method | Access |
| --- | --- | --- |
| `/login` | GET, POST | Guest |
| `/register` | GET, POST | Guest |
| `/logout` | POST | Authenticated |
| `/profile` | GET, POST | Authenticated |
| `/change-password` | GET, POST | Authenticated |
| `/`, `/products`, `/categories` | GET | Authenticated |
| All product/category create, edit, show, store, update, delete routes | GET or POST as appropriate | Authenticated |

## Test checklist

- Register a new account; duplicate username/email and mismatched passwords must fail.
- Login with username, then with email; wrong credentials must fail. The dashboard must open after login.
- Logout and open `index.php?route=/products` directly; it must redirect to login.
- Check Remember Me, sign in, then remove only the session cookie `FORMA_HW13` in DevTools (retain `remember_me`). Reload and verify automatic login. Check the database for the hashed token and its expiry. Logout must revoke the token.
- Update the profile email. Change the password: incorrect current password and mismatched confirmation must fail. Sign out and verify the new password works.
- Test category/product CRUD, upload, search/filter and 10-products-per-page pagination in MySQL.

Verification: PHP syntax checked on all 31 PHP files; authentication flows tested over HTTP against temporary repository doubles. MySQL/PDO integration and visual browser verification must be performed on XAMPP. The production package contains only the real PDO models, not the test doubles.

## Demo Video

Pending — add the viewable video URL before submission.
