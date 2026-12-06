# Homework 14 — Forma | Security Hardened

**Student:** Le Thu Phuong · **ID:** 23070512 · **Course:** INS3064

This application extends the official Homework 13 MVC application while preserving product/category CRUD, image upload, search, filters, pagination, registration, login, profile, password changes and remember-me authentication.

## Setup (XAMPP)

1. Extract into `C:\xampp\htdocs\INS3064-23070512\week-14\homework\` with the `product_app/` folder intact.
2. Start Apache and MySQL. PHP 8+ with PDO MySQL and Fileinfo is required. Apache must support `.htaccess` (`AllowOverride All` or equivalent for the directives used).
3. Import `product_app/sql/schema.sql` in phpMyAdmin. It creates the separate `product_app_hw14` database with five sample categories, fourteen products and an empty users table. Existing Homework 12/13 databases are untouched. Reimport does not overwrite existing rows.
4. Check `config/database.php` (localhost, root, empty password for default XAMPP). Ensure PHP can write to `public/uploads/` and `storage/ratelimit/`. Preserve hidden files including `.htaccess` and `.gitkeep`.
5. Open http://localhost/INS3064-23070512/week-14/homework/product_app/public/index.php
6. Register a new account and sign in. Accounts from Homework 13 are not copied. No default password is provided.

## Security architecture

- `app/core/Csrf.php`: session token, constant-time validation, HTTP 403 rejection.
- `app/core/Security.php`: five required response headers, stricter CSP and no-store caching.
- `app/core/RateLimiter.php`: per-IP file-based sliding window, five failures in 15 minutes, HTTP 429 and retry time, successful reset.
- `app/core/Auth.php`: integrates rate limiter, session timeout, secure cookie flags and remember-token revocation/rotation.
- `app/core/Router.php`: checks every POST for CSRF before dispatch; protects all catalog and account routes.
- `app/helpers.php`: escaping helper and centralized form token.
- `app/models/`: native PDO prepared statements; fixed query text and bound filters/pagination.
- `app/core/ImageUpload.php`: extension, actual size, MIME and image checks; random filename.
- `public/uploads/.htaccess` and `storage/.htaccess`: restrict direct access and script execution.
- `public/js/image-preview.js`: external preview script compatible with CSP. `blob:` is allowed only for images.

Full audit and test status: [SECURITY_CHECKLIST.md](../SECURITY_CHECKLIST.md).

## Manual verification on XAMPP

| Test | Expected result |
| --- | --- |
| Register, log in and create a product with a valid PNG | Success; product is listed and image displayed |
| Edit a create-product form using DevTools and remove the hidden `csrf` input, then submit | HTTP 403; no new product |
| Enter `<script>alert('xss')</script>` as a product name | Visible literal text; no execution |
| Search for `O'Reilly` and combine search with a category | No SQL error; correct matching results |
| Inspect the index.php response in DevTools Network | All five required security headers |
| Select a valid image in the product form | Preview works; no CSP script error |
| Submit wrong credentials five times | Fifth response 429; further attempts blocked, even in an incognito window on the same IP |
| Retry after the remaining time has expired; sign in correctly | Login succeeds, counter cleared |
| Upload an invalid image or one over 2 MB | Friendly validation error |
| Open a rate-limit JSON file or internal config in the browser | 403 Forbidden |
| Delete a category containing products | Products remain as Uncategorized |
| Test login, logout, remember-me, profile and password change | Existing Homework 13 functions remain available |

Test the rate-limit lockout last to avoid interrupting other demonstrations. Do not disable protections in the submitted source. For local HTTP, Secure cookie flags are intentionally off; HTTPS enables them. A 30-minute idle timeout and 12-hour absolute session lifetime require fresh authentication when an active session expires. Remember Me supports a return with no active session and a valid token.

## Verification scope

34 PHP files passed syntax checks. 45 HTTP authentication/security checks passed with temporary model doubles; 16 independent Apache/upload checks passed; one XSS rendering check passed. PDO MySQL is not installed in the test environment, so actual database integration and browser checks must be completed on XAMPP. This is a classroom project, not a production security certification.

## Demo Video

Pending — add the viewable Homework 14 demo URL before submission.
