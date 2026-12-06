# Homework 09 - Robust Calculator

- Student: Le Thu Phuong
- Student ID: 23070512
- Course: INS3064 - Multimedia Design and Web Development
- Application: Numeral

## Overview

A single-file PHP calculator that demonstrates custom exceptions, input validation, error logging, and session-based calculation history. No database or external libraries are required.

## Files

| File | Purpose |
|---|---|
| `calculator.php` | PHP logic, HTML form, responsive inline CSS, and session history |
| `.htaccess` | Denies direct HTTP access to the error log on Apache 2.4 |
| `.gitignore` | Excludes the generated log from Git |
| `README.md` | Assignment documentation |

`calculator_errors.log` is generated automatically after the first caught error. It is not part of the source submission.

## How to Run

1. Place these files in `C:\xampp\htdocs\INS3064-23070512\week-09\homework\` (keep the dotfiles).
2. Start Apache in XAMPP. MySQL is not required.
3. Open `http://localhost/INS3064-23070512/week-09/homework/calculator.php`.
4. Ensure the homework directory is writable by PHP and Apache permits `.htaccess` authorization overrides (e.g. `AllowOverride All`).
5. Trigger an error, then check the log in VS Code. A direct browser request to `calculator_errors.log` must return HTTP 403 (or otherwise be denied). Do not deploy with the log exposed; PHP's built-in development server does not enforce `.htaccess`.

## Features

- Addition, subtraction, multiplication, division, modulo, exponentiation.
- Sticky form fields, server-side validation and escaped HTML output.
- Three custom exception classes: `InvalidInputException`, `InvalidOperatorException`, `DivisionByZeroException`.
- Built-in `OverflowException` for non-finite results or integer overflow, plus a generic `Throwable` catch for unexpected failures.
- Append-only error log with timestamp, exception type, message, input and client IP.
- Green success, red error and yellow history-reset messages.
- Most-recent-first session history, Clear History and POST/Redirect/GET to prevent duplicate history entries on reload.

## Calculation Rules

Division is displayed to four decimal places. All other operations display whole numbers, as specified in the assignment. If a non-division result has a fractional part, the application rounds the displayed result and explicitly shows the unrounded value in the success notice. Integer modulo uses `%`; decimal modulo uses `fmod()`. Integer arithmetic that exceeds PHP's integer range is rejected instead of silently promoting it to a float; floating-point arithmetic must produce a finite result. Normal floating-point precision limits still apply.

## Test Cases

| Input / action | Expected result |
|---|---|
| `8 + 2` | 10 |
| `8 - 12` | -4 |
| `8 * 2` | 16 |
| `10 / 3` | 3.3333 |
| `10 % 3` | 1 |
| `2 ** 10` | 1024 |
| `1.2 + 2.3` | Display 4 and explain rounding from 3.5 |
| `abc + 5` | InvalidInputException |
| `5 & 3` (modified POST request) | InvalidOperatorException |
| `10 / 0` | DivisionByZeroException |
| `10 % 0` | DivisionByZeroException |
| `99999 ** 99999` | OverflowException |
| Reload after success | History persists without duplication |
| Clear History | Session history becomes empty |
| Open the generated log via HTTP | Access denied by Apache |

The operator dropdown intentionally contains only supported operators. Testing an invalid operator requires a modified POST request, not adding unsupported choices to the normal interface.

## Learning Objectives

- Define and throw custom PHP exceptions.
- Handle exceptions with multiple catch blocks and friendly messages.
- Detect invalid input, zero divisors, and overflow.
- Append structured error logs and restrict web access to them.
- Maintain session state and render safely escaped output.

## Demo Video

Pending.

## Assignment Reference

https://hieutachi.github.io/VNU_IS_Ebook_INS3064/homework/session-09/homework.html

[Back to Week 09](../README.md)
