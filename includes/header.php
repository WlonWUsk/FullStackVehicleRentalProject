<?php
session_start();
require_once __DIR__ . "/../config/db.php";
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Vehicle Rental System</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
<div class="container">
    <header>
        <h1>Dev Vehicle Rentals</h1>
        <nav>
            <a href="index.php">Home</a>
            <a href="search.php">Search</a>
            
            <?php if (isset($_SESSION['user_id'])): ?>
                <!-- Logged in user -->
                <a href="my_bookings.php">My Bookings</a>
                
                <?php if ($_SESSION['role'] == 'admin'): ?>
                    <!-- Admin only links -->
                    <a href="add.php">Add Vehicle</a>
                    <a href="bookings.php">All Bookings</a>
                <?php endif; ?>
                
                <a href="logout.php">Logout (<?php echo htmlspecialchars($_SESSION['name']); ?>)</a>
            <?php else: ?>
                <!-- Not logged in -->
                <a href="login.php">Login</a>
                <a href="signup.php">Sign Up</a>
            <?php endif; ?>
        </nav>
    </header>
    <main>
