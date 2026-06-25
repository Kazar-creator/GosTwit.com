# Twitter Clone (Text-Only Microblogging Platform)

A responsive, text-focused social web application that emulates core Twitter functionalities, paired with administrative content moderation features.

## Core Features
* **User Authentication**: Secure user registration, password hashing, and login sessions.
* **Global Text Feed**: Fast, lightweight chronological feed for user messages (tweets).
* **Role-Based Access Control (RBAC)**: Distinct permissions for standard Users and Administrators.
* **Admin Moderation Panel**: Administrators can dynamically modify or delete any post directly from the feed to maintain community guidelines.

## Built With
* **Backend**: PHP 8.x (Vanilla / OOP)
* **Database**: MySQL
* **Frontend**: HTML5, CSS3, JavaScript / Tailwind CSS

## Database Structure Hint
The project database utilizes a `users` table with a `role` column (e.g., `user`, `admin`) linked to a `posts` table via foreign keys to track authorship and enforce deletion permissions.

## Security Implementations (Secure Coding Practices)
This project was specifically designed to implement and practice web security standards:
* **SQL Injection Prevention**: Built using PHP Data Objects (PDO) with **prepared statements** and parameterized queries for all database interactions.
* **XSS Protection**: Implemented strict input sanitization and output escaping using functions like `htmlspecialchars()` to prevent malicious scripts from executing in the feed.
* **Password Hashing**: Utilized PHP's secure `password_hash()` (using BCRYPT) and `password_verify()` for user credentials instead of storing plain text.
* **Session Security**: Secured user login states against hijacking using proper session handling.
