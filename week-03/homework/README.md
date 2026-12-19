
# Homework 03 - Registration and Survey

## Student Information

- Full Name: Le Thu Phuong
- Student ID: 23070512
- Course: INS3064 - Multimedia Design and Web Development
- Week: 03
- Application: Campus Connect

## Overview

Campus Connect is a multi-page registration and survey
application developed using PHP, HTML5, and CSS3.

The application demonstrates form processing, server-side
validation, session management, page redirection, and
secure output handling.

## Features

### Registration

- Full name and email address
- Password and password confirmation
- Age and gender selection
- Server-side input validation
- Inline validation messages
- Preservation of previously entered values except passwords

### Survey

- Favorite programming language
- Programming experience level
- Multiple interest selections
- Interest validation
- Session-based data storage

### Summary

- Display registration and survey information
- Personalized thank-you message
- Session-based access control
- Start Over functionality
- Session destruction and redirection

## Application Flow

Registration → Survey → Summary → Start Over

## Technologies

- PHP
- HTML5
- CSS3
- PHP Sessions
- XAMPP
- Visual Studio Code

## Files

| File | Description |
|---|---|
| register.php | Registration form and server-side validation |
| survey.php | Survey form and session processing |
| summary.php | Collected information and session reset |
| style.css | Shared responsive user interface |
| README.md | Project documentation |

## How to Run

1. Install XAMPP.
2. Place the repository inside the htdocs directory.
3. Start Apache in the XAMPP Control Panel.
4. Open the following URL in a web browser:

http://localhost/INS3064-23070512/week-03/homework/register.php

No database configuration is required.

## Validation Rules

- Full name is required.
- Email must have a valid format.
- Password must contain at least 6 characters.
- Password confirmation must match.
- Age must be between 10 and 100.
- Gender must be selected.
- At least one survey interest must be selected.

## Security

- Server-side validation using PHP.
- Session-based access control.
- Output escaping using htmlspecialchars().
- Passwords are not displayed on the summary page.
- Session data is cleared when starting over.

## Testing Checklist

- [ ] Valid registration
- [ ] Invalid email format
- [ ] Password length validation
- [ ] Password confirmation mismatch
- [ ] Invalid age
- [ ] Preservation of form values
- [ ] Survey without selected interests
- [ ] Session data transfer between pages
- [ ] Direct access without session data
- [ ] Summary information display
- [ ] Start Over functionality

## Learning Objectives

- Process HTML forms using $_POST.
- Implement server-side form validation.
- Maintain application state using $_SESSION.
- Redirect users using header().
- Escape user input using htmlspecialchars().
- Build consistent and responsive multi-page interfaces.

## Demo Video

[Watch Homework 03 - Registration and Survey](https://youtu.be/VmkG1zudz0c)

## Assignment Reference

https://hieutachi.github.io/VNU_IS_Ebook_INS3064/homework/session-03/homework.html

---

[Back to Week 03](../README.md)
