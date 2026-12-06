# Forma — Live Inventory Workspace

**Homework 15 | INS3064 | Le Thu Phuong | 23070512**

## Overview

A PHP MVC product management application enhanced with jQuery 3.7.1 and AJAX. It builds on Homework 14 and retains authentication, product and category CRUD, pagination, file upload, CSRF protection, native PDO prepared statements, output escaping, security headers, and login rate limiting.

## Setup

Requirements: XAMPP with Apache, PHP 8.0+ (PDO MySQL, fileinfo, sessions), and MySQL/MariaDB. Apache must honor the supplied `.htaccess` files. Extract `product_app/` into `C:\xampp\htdocs\INS3064-23070512\week-15\homework\`.

1. Start Apache and MySQL.
2. Import `sql/schema.sql` through phpMyAdmin. The independent database is `product_app_hw15`; the seed contains five categories and fourteen products. No existing Homework 14 data is overwritten.
3. Adjust `config/database.php` if needed. Defaults: localhost, root, empty password. Ensure `public/uploads/` and `storage/ratelimit/` are writable.
4. Open http://localhost/INS3064-23070512/week-15/homework/product_app/public/index.php
5. Register a new account, then sign in. There are no pre-created accounts.

## Features and architecture

- `public/js/app.js`: jQuery AJAX calls, 300 ms debounce, stale-response cancellation, safe DOM construction via `.text()`, pagination, modal with FormData, delete confirmation/fade-out, notifications, request spinner.
- `app/controllers/ApiController.php`: JSON responses, HTTP status codes, product list/create/delete and category list.
- `app/core/Router.php`: API dispatch, authentication guard, CSRF validation on AJAX writes. No URL rewrite is needed; routes use `index.php?route=...`.
- `app/core/ProductInput.php`: shared server validation and image upload for normal forms and AJAX. `ImageUpload.php` preserves the 2 MB limit and MIME, extension, and image checks.
- `app/views/products/index.php`: empty AJAX table body, a separate server-rendered fallback body, search/filter, pagination, modal. `_product_row.php` renders escaped server-side fallback rows.
- `app/views/layout.php`: CSRF meta tag, jQuery CDN, local app script, spinner and notification region. The CSP permits the official jQuery CDN with SRI; a bundled full jQuery 3.7.1 copy is used if the CDN fails.
- Existing HTML forms remain available when JavaScript is disabled; Edit uses the original HTML form, as the AJAX requirements specifically request list, create and delete. Category CRUD remains conventional MVC.

## JSON API

All routes require an authenticated session. API writes require the `X-CSRF-Token` header (or the existing `csrf` form field for POST). jQuery sends `X-Requested-With: XMLHttpRequest`. Responses use `application/json; charset=UTF-8`, with `success`, `data`, `message` and `errors` keys.

| Route parameter | Method | Result |
|---|---|---|
| `/api/products` | GET | Product array in `data`, 10 per page; `search`, `category_id`, `page`; pagination metadata |
| `/api/products` | POST | Multipart form: name, price, description, category_id, image; 201 and created product |
| `/api/products/{id}` | DELETE | 200 and deleted ID; POST with `_method=DELETE` also supported |
| `/api/categories` | GET | Category array in `data` |

Example URL: `index.php?route=%2Fapi%2Fproducts&search=lamp&category_id=1&page=1`.

Example response shape:

```json
{"success":true,"data":[],"message":"Products loaded.","errors":{},"pagination":{"page":1,"pages":1,"total":0,"per_page":10,"all_total":14}}
```

HTTP status codes: 200 success, 201 created, 400 invalid input, 401 unauthenticated, 403 invalid CSRF, 404 not found, 405 method not allowed, 500 unexpected server error. A login lockout still uses 429. Mutations are not automatically retried because an interrupted response may follow a committed database write; inspect the catalog before retrying.

## Security

Homework 14 safeguards remain in place. The only new external script source is `https://code.jquery.com`, and the CDN script is pinned with integrity metadata. JSON output is not HTML: jQuery renders user strings using `.text()` and restricts image URLs to safe local names. API routes reject unauthorized requests with JSON instead of redirecting. The security checklist in the parent homework folder describes inherited controls and the AJAX changes. Do not expose this local teaching application to the internet with default database credentials.

## Test on XAMPP

1. Open the Network tab in DevTools, filter by Fetch/XHR, and reload. Confirm the products and categories endpoints return JSON.
2. Type `lamp` quickly; check that a request occurs after a 300 ms pause. Clear search, change category, combine filters, and navigate to page two.
3. Add a product via the modal with a valid PNG/JPEG/GIF image. Confirm a 201 response and the new row without a full-page reload. The app clears search/category filters to reveal the newly created product.
4. Try invalid input or a text file renamed `.png`; check inline errors. Confirm a deletion and observe the row fade out. Delete the last row on a page to check page adjustment.
5. Use DevTools network throttling/offline mode to check spinner and friendly failure feedback; restore connectivity and search again.
6. Verify unauthorized API access returns 401 and an invalid/missing CSRF token on a write returns 403. Verify literal HTML in product names is rendered as text.
7. Disable JavaScript, reload and test standard listing, search, pagination, add/edit/delete forms.

## Verification performed

All 37 PHP files passed `php -l`; `app.js` passed `node --check`. Eighteen HTTP checks passed using temporary mock models with the actual PHP router, authentication, API, validation, views, and upload logic. Tests covered login, unauthorized API, JSON pagination, search/filter, empty results, categories, CSRF, validation, real multipart upload and image cleanup, escaping in fallback HTML, missing records, method restrictions and fallback list. No mock models or test data are included in the submission. The environment lacked PDO MySQL, and Chromium blocked direct access to localhost. Real SQL integration, JavaScript interactions and browser DevTools verification remain to be tested on XAMPP. These are not claimed as verified.

## Demo Video

Pending — replace with the Homework 15 demo URL before submission.
