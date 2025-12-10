<?php
session_start();
date_default_timezone_set('Asia/Manila'); 

if (!isset($_SESSION['logged_in']) || $_SESSION['logged_in'] !== true) {
    header("Location: main.php");
    exit();
}

$host = 'localhost';
$dbname = 'skywind_db';
$username = 'root';
$password = '';

$db = null;
$error_message = '';
$success_message = '';

try {
    $db = new PDO("mysql:host=$host;dbname=$dbname", $username, $password);
    $db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $db->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    die("Database connection failed: " . $e->getMessage());
}

// DEBUG: Check if POST is being received
error_log("POST data: " . print_r($_POST, true));

// HANDLE COMPLETE ACTION
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['complete_id'])) {
    $complete_id = $_POST['complete_id'];
    
    // DEBUG: Show what value is being received
    error_log("Attempting to delete with contact: " . $complete_id);
    
    try {
        // First, check if the record exists
        $check_query = "SELECT COUNT(*) as count FROM schedules WHERE contact = :contact";
        $check_stmt = $db->prepare($check_query);
        $check_stmt->bindParam(':contact', $complete_id);
        $check_stmt->execute();
        $result = $check_stmt->fetch();
        
        error_log("Found " . $result['count'] . " records with contact: " . $complete_id);
        
        // Delete from schedules table
        $delete_query = "DELETE FROM schedules WHERE contact = :contact";
        $stmt = $db->prepare($delete_query);
        $stmt->bindParam(':contact', $complete_id);
        
        if ($stmt->execute()) {
            $rows_deleted = $stmt->rowCount();
            error_log("Rows deleted: " . $rows_deleted);
            
            if ($rows_deleted > 0) {
                $success_message = "Service request from contact #{$complete_id} has been marked as completed and removed.";
            } else {
                $error_message = "No scheduled request found with contact #{$complete_id}. The record may not exist.";
            }
        } else {
            $error_message = "Failed to execute delete query.";
        }
    } catch (PDOException $e) {
        $error_message = "Failed to complete request: " . $e->getMessage();
        error_log("Delete error: " . $e->getMessage());
    }
}

// FETCH SCHEDULED REQUESTS
$scheduled_requests = [];
try {
    $stmt = $db->query("SELECT name, email, contact, service, units, aircontype, date_time, address, note FROM schedules ORDER BY date_time DESC");
    $scheduled_requests = $stmt->fetchAll();
    
    // DEBUG: Show what's in the table
    error_log("Total records in schedules: " . count($scheduled_requests));
} catch (PDOException $e) {
    $error_message = "Failed to fetch scheduled requests: " . $e->getMessage();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Schedule Page</title>
    <link rel="stylesheet" href="schedule.css">
    <style>
        .debug-info {
            background: #f0f0f0;
            padding: 10px;
            margin: 10px 0;
            border: 1px solid #ccc;
        }
    </style>
</head>
  <div class="loader">
    <img src="logo.png" alt="Loading Logo">
  </div>
  
<body>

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

<div class="schedule">
    <div class="schedulebox">
        <div class="skywindsched">
            <h2>SCHEDULED REQUESTS</h2>
            
            <!-- DEBUG INFO (remove this after testing) -->
            <?php if (isset($_POST['complete_id'])): ?>
            <div class="debug-info">
                <strong>Debug Info:</strong><br>
                Received complete_id: <?= htmlspecialchars($_POST['complete_id']) ?><br>
                <?php if (isset($rows_deleted)): ?>
                    Rows deleted: <?= $rows_deleted ?><br>
                <?php endif; ?>
                Total records: <?= count($scheduled_requests) ?>
            </div>
            <?php endif; ?>
            
            <?php if (isset($_SESSION['request_message'])): ?>
                <div class="message-box success-message">
                    <?= htmlspecialchars($_SESSION['request_message']) ?>
                </div>
                <?php unset($_SESSION['request_message']); ?>
            <?php endif; ?>

            <?php if (!empty($success_message)): ?>
                <div class="message-box success-message">
                    <?= htmlspecialchars($success_message) ?>
                </div>
            <?php endif; ?>

            <?php if (!empty($error_message)): ?>
                <div class="message-box error-message">
                    <strong>Error:</strong> <?= htmlspecialchars($error_message) ?>
                </div>
            <?php endif; ?>

            <?php if (empty($scheduled_requests)): ?>
                <div class="no-request">
                    <p>No scheduled requests found.</p>
                    <p>Accepted requests will appear here.</p>
                </div>
            <?php else: ?>
                <table class="schedule-table">
                    <thead>
                        <tr>
                            <th>Name</th>
                            <th>Email</th>
                            <th>Contact</th>
                            <th>Address</th>
                            <th>Service</th>
                            <th>Units</th>
                            <th>Type</th>
                            <th>Date</th>
                            <th>Note</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($scheduled_requests as $scheduled): ?>
                            <tr>
                                <td><?= htmlspecialchars($scheduled['name']) ?></td>
                                <td><?= htmlspecialchars($scheduled['email']) ?></td>
                                <td><?= htmlspecialchars($scheduled['contact']) ?></td>
                                <td><?= htmlspecialchars($scheduled['address']) ?></td>
                                <td><?= htmlspecialchars($scheduled['service']) ?></td>
                                <td><?= htmlspecialchars($scheduled['units']) ?></td>
                                <td><?= htmlspecialchars($scheduled['aircontype']) ?></td>
                                <td><?= htmlspecialchars($scheduled['date_time']) ?></td>
                                <td><?= htmlspecialchars($scheduled['note']) ?></td>
                                <td>
                                    <form method="POST" class="action-form" onsubmit="return confirm('Are you sure you want to mark this service as completed?');">
                                        <input type="hidden" name="complete_id" value="<?= htmlspecialchars($scheduled['contact']) ?>">
                                        <button type="submit" class="complete-btn">Complete</button>
                                    </form>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            <?php endif; ?>
        </div>
    </div>
</div>

</body>
</html>