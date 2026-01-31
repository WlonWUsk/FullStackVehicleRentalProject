# Vehicle Rental Management System

A simple PHP + MySQL web application for renting vehicles.

## Features

### User Features
- Sign up / Login
- View available vehicles
- Search vehicles (by keyword, type, max price)
- Book vehicles with availability check
- View my bookings

### Admin Features
- All user features
- Add new vehicles
- Edit vehicles
- Delete vehicles
- View all bookings
- Delete bookings

### Security Features
- SQL Injection Prevention (Prepared Statements)
- XSS Prevention (htmlspecialchars)

### Ajax Feature
- Auto-check available dates when booking

## Files Structure

```
vehicle_rental/
├── config/
│   └── db.php              (Database connection)
├── public/
│   ├── index.php           (Home - view vehicles)
│   ├── login.php           (User login)
│   ├── signup.php          (User registration)
│   ├── logout.php          (Logout)
│   ├── search.php          (Search vehicles)
│   ├── book.php            (Book vehicle - with Ajax)
│   ├── my_bookings.php     (User's bookings)
│   ├── add.php             (Admin - add vehicle)
│   ├── edit.php            (Admin - edit vehicle)
│   ├── delete.php          (Admin - delete vehicle)
│   ├── bookings.php        (Admin - all bookings)
│   ├── delete_booking.php  (Admin - delete booking)
│   └── check_availability.php (Ajax endpoint)
├── includes/
│   ├── header.php          (Common header)
│   └── footer.php          (Common footer)
├── assets/
│   └── css/
│       └── style.css       (Stylesheet)
├── database.sql            (Database structure)
└── README.md
```

## Setup Instructions

1. Import `database.sql` into your MySQL database using phpMyAdmin

2. Edit `config/db.php` with your database credentials:
   ```php
   $host = "localhost";
   $user = "your_username";
   $pass = "your_password";
   $dbname = "your_database";
   ```

3. Upload all files to your server

4. Open `public/index.php` in browser

## Login Credentials

**Admin Account:**
- Email: admin@admin.com
- Password: admin123

**User Account:**
- Create your own using Sign Up page

## Technologies Used

- PHP (mysqli)
- MySQL
- HTML/CSS
- JavaScript (Fetch API for Ajax)
