========================================
📚 BOOK LIBRARY SYSTEM
Student ID: 2460882
========================================

📍 Website URL:
https://mi-linux.wlv.ac.uk/~2460882/db/list-books.php

📁 Files Included:
  db.php              - Database connection & security functions
  list-books.php      - Main page: list & search books
  add.php             - Add new books
  view.php            - View single book details
  edit.php            - Edit existing books
  delete.php          - Delete books (with confirmation)
  autocomplete.php    - AJAX search suggestions

🗄️ Database Setup:
  Database: db2460882
  Table: books
  Run this SQL in phpMyAdmin:

  CREATE TABLE IF NOT EXISTS `books` (
    `book_id` INT NOT NULL AUTO_INCREMENT PRIMARY KEY,
    `title` VARCHAR(255) NOT NULL,
    `author` VARCHAR(255) NOT NULL,
    `genre` VARCHAR(100) NOT NULL,
    `publication_year` YEAR NOT NULL,
    `description` TEXT NOT NULL,
    `price` DECIMAL(10,2) NOT NULL
  ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

✨ Features:
  - Create, Read, Update, Delete books
  - Multi-criteria search (Title, Author, Genre, Year)
  - AJAX autocomplete for search
  - Input validation
  - CSRF protection
  - SQL injection protection (prepared statements)
  - XSS protection (htmlspecialchars output escaping)
  - Responsive Bootstrap design

🔒 Security Measures:
  1. Prepared statements for all database queries
  2. htmlspecialchars() on all user output
  3. CSRF tokens on all form submissions
  4. Input validation and sanitization
  5. Session security enabled
========================================
