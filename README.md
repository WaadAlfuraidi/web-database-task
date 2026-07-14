# User Management Web Application

A simple web application developed using HTML, CSS, JavaScript, PHP, and MySQL.

The application allows users to enter their name and age, store the submitted data in a MySQL database, display all records in a table, and toggle the status value between 0 and 1.

## Features

- Add a user's name and age.
- Store submitted data in a MySQL database.
- Display all stored records in a table.
- Toggle the status value between 0 and 1.
- Update the status immediately on the webpage.
- Simple and responsive user interface.

## Technologies Used

- HTML
- CSS
- JavaScript
- PHP
- MySQL
- XAMPP
- phpMyAdmin

## Project Structure

```text
web-task/
├── index.php
├── db.php
├── insert.php
├── toggle.php
├── style.css
├── database.sql
├── project.png
└── README.md
```

## Database Structure

The project uses a database named:

```text
web_task
```

The database contains a table named:

```text
users
```

The table includes the following columns:

| Column | Type | Description |
|---|---|---|
| id | INT | Unique record ID |
| name | VARCHAR | User's name |
| age | INT | User's age |
| status | TINYINT | Status value: 0 or 1 |
| created_at | TIMESTAMP | Record creation date |

## How to Run the Project

### 1. Install XAMPP

Download and install XAMPP.

### 2. Start the Required Services

Open XAMPP Control Panel and start:

- Apache
- MySQL

### 3. Copy the Project Folder

Copy the project folder into:

```text
C:\xampp\htdocs
```

The final path should be:

```text
C:\xampp\htdocs\web-task
```

### 4. Create the Database

Open phpMyAdmin using:

```text
http://localhost/phpmyadmin
```

Select the SQL tab and run the code inside the `database.sql` file.

This will create:

- Database: `web_task`
- Table: `users`

### 5. Check the Database Connection

The database connection settings are available in the `db.php` file:

```php
$host = 'localhost';
$dbname = 'web_task';
$username = 'root';
$password = '';
```

### 6. Open the Website

Open the following URL in the browser:

```text
http://localhost/web-task
```

## How the Application Works

1. The user enters a name and age.
2. The user clicks the Submit button.
3. PHP stores the data in the MySQL database.
4. The records are displayed in a table.
5. Each record includes a Toggle button.
6. Clicking the Toggle button changes the status from 0 to 1 or from 1 to 0.
7. The updated status appears immediately on the webpage.

## Project Screenshot

![User Management System](project.png)

## Author

Developed by Waad as part of the Web and Applications training task.