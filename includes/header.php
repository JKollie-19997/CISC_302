<?php
require_once __DIR__ . '/auth.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Tutor Appointment Booking</title>

    <!-- Google Font (optional but modern) -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

    <!-- MAIN GLOBAL STYLESHEET -->
    <link rel="stylesheet" href="/tutor-booking/assets/css/style.css">
</head>
<body>

<nav class="nav container" aria-label="Primary">
    <a class="tb-brand" href="/tutor-booking/index.php" aria-label="Tutor Booking Home">
        <span class="tb-brand__icon" aria-hidden="true">
            <i class="fa-solid fa-graduation-cap"></i>
        </span>
        <span class="tb-brand__text">Tutor Booking</span>
    </a>

    <div class="tb-nav__actions">
        <?php if (!isLoggedIn()): ?>
            <a class="btn outline" href="/tutor-booking/auth/login.php">Login</a>
            <a class="btn" href="/tutor-booking/auth/register.php">Sign Up</a>
        <?php else: ?>
            <?php if (isAdmin()): ?>
                <a class="btn" href="/tutor-booking/admin/dashboard.php">Admin</a>
            <?php else: ?>
                <a class="btn" href="/tutor-booking/dashboard.php">Dashboard</a>
            <?php endif; ?>
            <a class="btn outline" href="/tutor-booking/auth/logout.php">Logout</a>
        <?php endif; ?>
    </div>
</nav>
