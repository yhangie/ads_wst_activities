# Equipment Information System

A simple PHP and MySQL CRUD application for managing equipment inventory.

## Features

- View all equipment records in a table
- Create, view, edit, and delete equipment records
- Validate equipment names, brands, storage locations, and quantities
- Use prepared statements for database operations

## Requirements

- XAMPP (Apache and MySQL)
- PHP 8.0 or newer
- PDO MySQL extension
- PHP `mbstring` extension

## Database Setup

1. Start Apache and MySQL in XAMPP.
2. Open `phpMyAdmin` and create a database named `equipment_db`.
3. Run the following SQL in the new database:

```sql
CREATE TABLE equipment (
    id INT UNSIGNED NOT NULL AUTO_INCREMENT,
    equipment_name VARCHAR(150) NOT NULL,
    brand VARCHAR(100) NOT NULL,
    storage_location VARCHAR(50) NOT NULL,
    quantity INT UNSIGNED NOT NULL DEFAULT 0,
    PRIMARY KEY (id)
);
```

The default database connection settings are in `config.php`:

```php
Host: 127.0.0.1
Database: equipment_db
Username: root
Password: (empty)
```

Update `config.php` if your MySQL credentials or database host differ.

## Running the Application

Place this project inside the XAMPP web root, for example:

```text
C:\xampp2\htdocs\Case Study\Case Study 1_Equipment Information System
```

Open the application in a browser:

```text
http://localhost/Case%20Study/Case%20Study%201_Equipment%20Information%20System/index.php
```

## Project Files

- `index.php` - Lists equipment records
- `create.php` - Adds a new equipment record
- `view.php` - Displays equipment details
- `edit.php` - Updates an existing record
- `delete.php` - Confirms and deletes a record
- `config.php` - Database connection and shared validation
- `style.css` - Application styles
