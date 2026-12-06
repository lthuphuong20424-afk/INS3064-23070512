# Homework 15 — Inherited Security Checklist

The following is the Homework 14 audit retained for continuity. Its original test results apply to Homework 14, not a new full audit of Homework 15. See the AJAX-specific changes below.

# Homework 14 — Security Audit & Hardening

**Student:** Le Thu Phuong | **Student ID:** 23070512 | **Course:** INS3064 | **Date:** 2026-12-06

**Scope:** The Homework 13 Forma MVC product management application. Checked boxes describe implemented controls, not a claim that the application is vulnerability-free. MySQL integration and the local browser checks remain to be completed.

## 1. CSRF Protection
- [x] Token generated per session using `bin2hex(random_bytes(32))` in `product_app/app/core/Csrf.php`.
- [x] Token embedded in all state-changing forms via `csrf_field()` in `app/helpers.php`: login, register, logout, profile email, password, product/category create/edit, and both delete confirmations.
- [x] Every POST is validated using `hash_equals()` at the start of `app/core/Router.php`, before authentication or controller dispatch. Missing, malformed or incorrect tokens return HTTP 403, not a redirect.
- [x] Session regeneration on login replaces the old token. The read-only GET search/filter form deliberately has no token to avoid putting secrets in the URL.

## 2. XSS Prevention
- [x] Dynamic output is escaped with the shared `e()` helper (`htmlspecialchars((string)$v, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8')`). Field errors, flash messages, values, titles, URLs, alt text and database fields use this helper. Unescaped conditional expressions output only fixed HTML attributes or fixed labels, not user data.
- [x] Files audited (relative to `app/views/`): `layout.php`, `error.php`, `confirm.php`, `auth/login.php`, `auth/register.php`, `user/profile.php`, `user/change-password.php`, `categories/index.php`, `categories/create.php`, `categories/edit.php`, `categories/form.php`, `products/index.php`, `products/create.php`, `products/edit.php`, `products/form.php`, `products/show.php`.
- [x] Image paths are restricted to known filename patterns in `image_url()`. The preview script uses DOM APIs, not `innerHTML`, and is now external.

## 3. SQL Injection Prevention
- [x] All runtime database queries use PDO prepared statements; values use bound parameters. `ProductModel` now uses fixed SQL predicates for search and category filtering instead of composing SQL fragments. Pagination limits and offsets use `PDO::PARAM_INT`.
- [x] `PDO::ATTR_EMULATE_PREPARES => false` in `app/core/Database.php`.
- [x] Models reviewed: `CategoryModel.php` (list/find/create/update/delete), `ProductModel.php` (count/page/find/create/update/delete), `UserModel.php` (account lookup/create/update and remember-token operations). `Model.php` provides the connection only. `UserModel::one()` receives fixed SQL literals from its own methods.
- [ ] Execute actual queries, search/filter combinations and CRUD on the target MySQL/MariaDB installation. The test environment has no PDO MySQL driver.

## 4. Security Headers
- [x] `X-Content-Type-Options: nosniff`
- [x] `X-Frame-Options: DENY`
- [x] `X-XSS-Protection: 1; mode=block` (required by the assignment; legacy header, not a substitute for escaping/CSP).
- [x] `Referrer-Policy: strict-origin-when-cross-origin`
- [x] `Content-Security-Policy`: self-only scripts, self/inline styles, self/blob images, no objects or framing, same-origin form actions and base URLs. No CDN is needed by this application, so the policy is stricter than the example. Blob images are necessary for the local upload preview.
- [x] All front-controller responses receive these headers in `Security::headers()` from `public/index.php`, including redirects, 403 and 404 responses. Apache separately controls direct static requests and protected directories.
- [ ] Verify headers and the upload preview in the target browser's DevTools Network/Console tabs.

## 5. Rate Limiting
- [x] Maximum five failed logins per IP within a rolling 900-second window. The fifth failure and subsequent attempts return HTTP 429 with `Retry-After` and a remaining-time message.
- [x] `app/core/RateLimiter.php` uses a SHA-256 filename derived from server `REMOTE_ADDR` and a JSON timestamp array in `storage/ratelimit/`. File locking covers the credential check and update, so changing sessions does not reset the limit. Client-supplied forwarding headers are not trusted.
- [x] Expired timestamps are discarded when that IP is checked. Successful login clears that IP's counter. Storage errors fail closed; Apache denies access to the storage directory.
- Note: one file per IP can remain on disk; production deployment should schedule safe stale-file cleanup or use a shared rate-limit store. Shared NAT users share a limit by design.

## 6. File Upload Security
- [x] Extension allowlist: JPG, JPEG, PNG, GIF.
- [x] Actual size checked against 2,097,152 bytes (2 MB); `is_uploaded_file()` verifies the upload origin.
- [x] MIME validated with `finfo_file()`, compared with the extension and `getimagesize()` result. Client MIME claims are ignored.
- [x] Randomized filenames using `bin2hex(random_bytes(16))`; no user-controlled filesystem paths.
- [x] `public/uploads/.htaccess` denies all files except expected generated/bundled image filenames, disables CGI and script handlers for permitted images, and disables directory listing. This requires Apache AllowOverride support. Uploaded images are public static files by design; they are not confidential documents.
- [x] Image replacement/deletion removes only generated image files; bundled demo images are preserved.

## 7. Authentication Security
- [x] `password_hash(..., PASSWORD_DEFAULT)` and `password_verify()` in authentication/account controllers and `Auth.php`.
- [x] `session_regenerate_id(true)` on login, automatic remember-me login and password change. Strict session mode, cookie-only sessions, HttpOnly, SameSite=Lax and Secure under HTTPS.
- [x] Server-side idle timeout of 30 minutes and absolute authenticated session lifetime of 12 hours. If an active session expires, logout revokes its remember token and requires credentials again. Remember Me remains available when returning with no active session and a valid persistent cookie.
- [x] Remember-me tokens hashed in the database using SHA-256; random tokens, 30-day expiry, constant-time comparison and rotation. Logout and password changes revoke the stored token.
- [x] Authentication guard covers every product/category/account route; signed-in users cannot access guest pages. No role restrictions are added beyond the assignment.

## 8. Additional Measures
- [x] Generic public error messages; exception type only in server logs, no stack traces or credentials exposed to users.
- [x] Database settings in `config/database.php`, protected by Apache `.htaccess`; default local credentials must be changed for production.
- [x] `display_errors` disabled in bootstrap; `Cache-Control: no-store` for application responses.
- [x] All mutations are POST-only and successful actions use POST/Redirect/GET.
- [x] Runtime rate-limit JSON and user-uploaded images excluded from Git; demo illustrations included.

## Audit findings: before and after

| Homework 13 baseline | Homework 14 change | Reason |
| --- | --- | --- |
| `verify_csrf()` redirected on failure; some POSTs reached authentication first | Central `Csrf::enforce()` returns 403 before dispatch | Reject every invalid POST consistently |
| Failed attempts stored in session for 60 seconds | File-backed per-IP rolling 15-minute window with locking | Avoid session-reset bypass |
| No full set of required response headers | `Security::headers()` added to bootstrap | Defense in depth |
| Inline image preview script | Local external JS and explicit blob image allowance | Keep preview working under CSP |
| Product SQL built from fixed allowlisted fragments | Fixed SQL with bound filter values | Satisfy no SQL concatenation requirement; prior code was not shown to be injectable |
| Upload extension/MIME/image validation already existed | Explicit `finfo_file()` and stricter Apache allowlist | Preserve validation and prevent script access |
| No explicit authenticated-session time limits | Idle and absolute timeout with token revocation | Reduce exposure of abandoned sessions |
| Escaping and native prepares already existed | Reviewed and retained | No fabricated before/after vulnerability claim |

## Verification results

- PHP syntax: 34/34 files passed.
- HTTP authentication and security checks: 45/45 passed using temporary repository doubles, real PHP sessions/cookies, router and views. Tested CSRF, response headers, per-IP lockout across sessions, simulated expiry, successful reset, registration, login, remember-me, profile, password and logout.
- Apache/upload checks: 16/16 passed in an isolated Apache 2.4/PHP environment. Valid images accepted and served, spoofed/oversized files rejected; script files, double-extension scripts, config, SQL and rate-limit storage returned 403.
- XSS rendering check: passed with test strings in product name, category, search, page title and username. Static audit covered every view and every POST form.
- Pending: real PDO MySQL integration, full browser visual/DevTools check, actual XAMPP settings and OBS. The package contains real PDO models only; temporary tests did not alter the submitted source or include test endpoints.

This is a classroom security-hardening exercise, not a penetration-test certification. HTTPS, least-privilege database credentials, monitoring, storage maintenance and deployment-specific review remain necessary for a real production deployment.


## Homework 15 — AJAX security changes

- [x] API routes authenticate the session before dispatch; unauthenticated requests receive JSON 401.
- [x] POST and DELETE API requests require a valid CSRF token; invalid tokens return JSON 403.
- [x] jQuery creates DOM elements and sets user-controlled strings through `.text()`; product image URLs are restricted to local upload names.
- [x] Native prepared statements are preserved; the product model returns the inserted ID.
- [x] CSP allows the official jQuery CDN in addition to local scripts; CDN integrity is pinned.
- [x] HTML and AJAX product creation share validation and secure upload code.
- [x] HTTP checks with mock models covered API access, CSRF, validation, image upload/deletion, JSON responses, pagination and HTML escaping.
- [ ] Verify real MySQL CRUD and browser AJAX behavior on XAMPP.
