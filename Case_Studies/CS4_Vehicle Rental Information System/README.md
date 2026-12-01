# Vehicle Rental Information System

A simple PHP and MySQL CRUD application for managing vehicle rental records.

## Features

- View all rental records
- Add a new rental
- View rental details
- Edit existing rentals
- Delete rentals with a confirmation page
- Server-side validation for customer, vehicle plate, and rental dates

## Requirements

- XAMPP or another Apache, PHP, and MySQL environment
- PHP 8.0 or newer
- MySQL or MariaDB

## Database Setup

1. Start Apache and MySQL from the XAMPP control panel.
2. Open phpMyAdmin at `http://localhost/phpmyadmin`.
3. Create a database named `vehicle_rental_db`.
4. Run the following SQL:

```sql
CREATE TABLE rentals (
    id INT UNSIGNED NOT NULL AUTO_INCREMENT,
    customer_name VARCHAR(100) NOT NULL,
    vehicle_plate VARCHAR(20) NOT NULL,
    rental_start DATE NOT NULL,
    return_date DATE NOT NULL,
    PRIMARY KEY (id)
);
```

The default database settings in `config.php` are:

- Host: `127.0.0.1`
- Database: `vehicle_rental_db`
- User: `root`
- Password: empty

Update `config.php` if your MySQL credentials differ.

## Running the Application

Place this project folder inside your XAMPP `htdocs` directory, then open:

```text
http://localhost/Case%20Study/Case%20Study%204_Vehicle%20Rental%20Information%20System/index.php
```

## Project Files

- `index.php` - Lists rental records
- `create.php` - Creates a rental record
- `view.php` - Displays rental details
- `edit.php` - Updates a rental record
- `delete.php` - Confirms and deletes a rental record
- `config.php` - Database connection and shared validation helpers
- `style.css` - Application styles
