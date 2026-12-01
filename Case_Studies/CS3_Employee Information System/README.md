# Employee Information System

A simple PHP and MySQL employee management application for creating, viewing, editing, and deleting employee records.

## Features

- Employee directory with a table view
- Add a new employee
- View employee details
- Edit employee information
- Delete an employee with confirmation
- Server-side form validation
- Prepared statements for database queries

## Requirements

- XAMPP or another Apache/MySQL/PHP environment
- PHP 8.0 or newer
- MySQL or MariaDB
- PHP PDO MySQL extension

## Database Setup

1. Start Apache and MySQL in XAMPP.
2. Open phpMyAdmin at `http://localhost/phpmyadmin`.
3. Create a database named `employee_db`.
4. Run the following SQL:

```sql
CREATE TABLE employees (
    id INT UNSIGNED NOT NULL AUTO_INCREMENT,
    employee_number VARCHAR(30) NOT NULL,
    full_name VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL,
    department VARCHAR(100) NOT NULL,
    shift_number TINYINT UNSIGNED NOT NULL,
    PRIMARY KEY (id)
);
```

The database settings are in `config.php`:

```php
$dbHost = '127.0.0.1';
$dbName = 'employee_db';
$dbUser = 'root';
$dbPass = '';
```

Update these values if your MySQL configuration is different.

## Installation

1. Copy this project folder into XAMPP's `htdocs` directory.
2. Create the database and `employees` table described above.
3. Open `http://localhost/Case Study/Case Study 3_Employee Information System/index.php` in a browser.

## Project Structure

| File | Purpose |
|---|---|
| `index.php` | Lists all employees |
| `create.php` | Adds a new employee |
| `view.php` | Displays one employee's details |
| `edit.php` | Updates an employee record |
| `delete.php` | Confirms and deletes an employee |
| `config.php` | Database connection and input validation |
| `style.css` | Application styles |
