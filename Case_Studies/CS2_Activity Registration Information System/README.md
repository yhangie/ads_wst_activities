# Activity Registration Information System

A simple PHP and MySQL CRUD application for managing participant registrations for activities and events.

## Features

- View all registration records
- Add new registrations
- View registration details
- Edit existing registrations
- Delete registrations with a confirmation screen
- Server-side form validation
- PDO database access with prepared statements
- HTML output escaping to help prevent cross-site scripting

## Registration Fields

| Field | Description |
|---|---|
| Registration Number | Unique identifier entered for the participant |
| Participant Name | Name of the participant |
| Activity Name | Name of the activity or event |
| Event Period | Event date or period |
| Status | `Registered` or `Withdrawn` |

## Requirements

- XAMPP or another Apache, PHP, and MySQL/MariaDB environment
- PHP with PDO MySQL support
- MySQL or MariaDB
- A web browser

## Database Setup

1. Start Apache and MySQL from the XAMPP Control Panel.
2. Open `phpMyAdmin` at `http://localhost/phpmyadmin`.
3. Create a database named `activity_registration_db`.
4. Run the following SQL in the database:

```sql
CREATE TABLE registrations (
    id INT UNSIGNED NOT NULL AUTO_INCREMENT,
    registration_number VARCHAR(30) NOT NULL,
    participant_name VARCHAR(100) NOT NULL,
    activity_name VARCHAR(100) NOT NULL,
    event_period VARCHAR(50) NOT NULL,
    status ENUM('Registered', 'Withdrawn') NOT NULL,
    PRIMARY KEY (id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
```

Optional sample data:

```sql
INSERT INTO registrations
    (registration_number, participant_name, activity_name, event_period, status)
VALUES
    ('REG-2026-001', 'Juan Dela Cruz', 'Seminar Workshop', 'March 2026', 'Registered');
```

## Installation

1. Copy this project folder into your XAMPP `htdocs` directory, for example:

   ```text
   C:\xampp2\htdocs\Case Study\Case Study 2_Activity Registration Information System
   ```

2. Update the database settings in `config.php` if your MySQL setup differs from the defaults:

   ```php
   $dbHost = '127.0.0.1';
   $dbName = 'activity_registration_db';
   $dbUser = 'root';
   $dbPass = '';
   ```

3. Open the application in a browser:

   ```text
   http://localhost/Case%20Study/Case%20Study%202_Activity%20Registration%20Information%20System/
   ```

   Adjust the URL if the project folder is named or located differently.

## Usage

- Use **Add New Registration** to create a record.
- Use **View** to see complete registration details.
- Use **Edit** to update a record.
- Use **Delete** to confirm and permanently remove a record.

## Project Structure

```text
config.php  - Database connection and shared validation helpers
index.php   - Registration list
create.php  - Create registration form
view.php    - Registration details
edit.php    - Edit registration form
delete.php  - Delete confirmation and operation
style.css   - Application styles
```
