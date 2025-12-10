<?php
session_start();
date_default_timezone_set('Asia/Manila'); // ADD THIS LINE

// SECURITY CHECK: Ensure user is logged in
if (!isset($_SESSION['logged_in']) || $_SESSION['logged_in'] !== true) {
    header("Location: main.php");
    exit();
}

require_once 'db.php';

$user_data = [];
$error_message = '';

try {
    $database = new Database();
    $db = $database->getConnection();
    
    $user_id = $_SESSION['user_id'];
    
    $query = "SELECT name, email, address, contact FROM users WHERE id = :id";
    $stmt = $db->prepare($query);
    $stmt->bindParam(':id', $user_id, PDO::PARAM_INT);
    $stmt->execute();
    
    if ($stmt->rowCount() == 1) {
        $user_data = $stmt->fetch(PDO::FETCH_ASSOC);
    } else {
        $error_message = "User data not found.";
    }
    
} catch (PDOException $e) {
    $error_message = "Database error: " . $e->getMessage();
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Personal Profile</title>
    <link rel="stylesheet" href="personal.css">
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

<div class="personal-container">
    <div class="profilebox">
        <div class="welcome-section">
            <h1>PERSONAL PROFILE</h1>
            <p class="welcome-text">Hello, 
                <span class="highlight">
                    <?php echo htmlspecialchars($_SESSION['user_name'] ?? 'User'); ?>
                </span>!
            </p>
        </div>
        
        <?php if (!empty($error_message)): ?>
            <div class="error-message">
                <?php echo htmlspecialchars($error_message); ?>
            </div>
        <?php endif; ?>
        
        <?php if (!empty($user_data)): ?>
        <div class="profile-content">
            <div class="profile-card">
                <h2>Account Information</h2>
                <div class="info-grid">

                    <div class="info-item">
                        <div class="info-label">Full Name</div>
                        <div class="info-value"><?php echo htmlspecialchars($user_data['name']); ?></div>
                    </div>

                    <div class="info-item">
                        <div class="info-label">Email Address</div>
                        <div class="info-value"><?php echo htmlspecialchars($user_data['email']); ?></div>
                    </div>

                    <div class="info-item">
                        <div class="info-label">Contact Number</div>
                        <div class="info-value"><?php echo htmlspecialchars($user_data['contact']); ?></div>
                    </div>

                    <div class="info-item">
                        <div class="info-label">Address</div>
                        <div class="info-value"><?php echo htmlspecialchars($user_data['address']); ?></div>
                    </div>

                </div>
            </div>
            

            <div class="stats-section">
                <h3>Account Statistics</h3>
                <div class="stats-grid">

                    <div class="stat-card">
                        <h4>Last Login</h4>
                        <p>
                            <?php 
                            if (isset($_SESSION['login_time'])) {
                                echo date('M d, Y h:i A', $_SESSION['login_time']);
                            } else {
                                echo 'Today';
                            }
                            ?>
                        </p>
                    </div>


                    <div class="stat-card">
                        <h4>Account Status</h4>
                        <p class="status-active">Active</p>
                    </div>

                </div>
            </div>
        </div>

        <?php else: ?>
        <div class="no-data">
            <h3>No Profile Data Found</h3>
            <p>Your profile information could not be loaded.</p>
        </div>
        <?php endif; ?>

    </div>
</div>

</body>
</html>
