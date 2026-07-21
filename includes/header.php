<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
if (!isset($_SESSION["students"])) {
    $_SESSION["students"] = [];
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Management System</title>
    <link rel="stylesheet" href="assets/CSS/style.css">
</head>
<body>
    
    <!-- Unified Navigation Bar -->
    <nav class="navbar">
        <div class="logo">MS Solutions HR</div>
        <ul class="nav-links">
            <li><a href="index.php">Home</a></li>
            <li><a href="register.php">Register</a></li>
            <li><a href="students.php">Students</a></li>
            <li><a href="dashboard.php">Dashboard</a></li>
        </ul>
    </nav>

    <!-- This wrapper holds the page content and pushes the footer down -->
    <div class="main-content">
