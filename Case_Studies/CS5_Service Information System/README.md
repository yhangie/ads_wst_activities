# Service Information System

A simple PHP and MySQL CRUD application for managing service records.

## Features

- List all services
- View service details
- Add a new service
- Edit an existing service
- Delete a service
- Server-side validation for service names, categories, fees, and available slots

## Requirements

- XAMPP or another Apache/PHP/MySQL environment
- PHP 8.0 or newer
- MySQL or MariaDB
- PHP PDO MySQL extension

## Setup

1. Start Apache and MySQL in XAMPP.
2. Copy this project folder into `C:\xampp2\htdocs`.
3. Open phpMyAdmin and create a database named `service_db`.
4. Run the following SQL:

```sql
CREATE TABLE services (
    id INT UNSIGNED NOT NULL AUTO_INCREMENT,
    service_name VARCHAR(100) NOT NULL,
    category VARCHAR(50) NOT NULL,
    fee DECIMAL(10,2) NOT NULL,
    available_slots INT UNSIGNED NOT NULL,
    PRIMARY KEY (id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
```

5. Update the database credentials in `config.php` if needed.
6. Open `http://localhost/Case%20Study/Case%20Study%205_Service%20Information%20System/index.php`.

## Database Configuration

The default settings in `config.php` are:

- Host: `127.0.0.1`
- Database: `service_db`
- Username: `root`
- Password: empty
- Character set: `utf8mb4`
