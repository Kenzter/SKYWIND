<?php
session_start();
date_default_timezone_set('Asia/Manila'); 

// Check if user is logged in, redirect to login if not
if (!isset($_SESSION['logged_in']) || $_SESSION['logged_in'] !== true) {
    header("Location: main.php");
    exit();
}

// Get user information from session
$user_email = $_SESSION['user_email'] ?? 'User';
$user_name = $_SESSION['user_name'] ?? ''; 
?>

<!DOCTYPE html>
<html>
<head>
    <title>Home Page (admin)</title>
    <link rel="stylesheet" href="home.css">
</head>

<body>
  <div class="loader">
    <img src="logo.png" alt="Loading Logo">
  </div>
  
<header>
    <img class="logo" src="logo.png">

    <nav class="navbar">
        <ul>
            <li><a href="home.php">HOME</a></li>
            <li><a href="schedule.php">SCHEDULE</a></li>
            <li><a href="request.php">REQUEST</a></li>
            <li><a href="personal.php">PERSONAL</a></li>
            <li><a href="logout.php">LOG OUT</a></li>
        </ul>
    </nav>
</header>

<div class="home">
    <div class="homebox">
        <h1>HOME PAGE</h1>
<p>Hello, Admin <?php echo htmlspecialchars($user_name ?: $user_email); ?>! 
We're glad to have you back. <br> Check now our Client Schedule and Requests!</p>
        <div class="user-info">
            <p><strong>Email:</strong> <?php echo htmlspecialchars($user_email); ?></p>
            <p><strong>Login Time:</strong> <?php echo date('Y-m-d H:i:s'); ?></p>
        </div>
    </div>
</div>

</body>
</html>