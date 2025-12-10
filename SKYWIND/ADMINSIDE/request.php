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

// SMS API CONFIGURATION
$sms_api_url = 'https://www.iprogsms.com/api/v1/sms_messages';
$sms_api_token = '328597cd7ac503e191434f418d6e4ea35c541cbc'; // API token

$db = null;
$error_message = '';
$requests = [];
$message = '';

// SMS SENDING FUNCTION
function sendSMS($phone_number, $customer_name, $service_type, $date_time, $api_url, $api_token) {
     // Convert to 12-hour format
    $formatted_datetime = date('m/d/Y - g:i A', strtotime($date_time));
    $sms_message = sprintf(
         "Hi %s! This is Skywind Airconditioning Services\n\nYour appointment has been accepted!\nService: %s\nDate: %s\n\nFor your concerns, please contact us at 0926-905-5430 or in our Facebook page.",
        $customer_name, $service_type, $formatted_datetime
    );
    
    $data = [
        'api_token' => $api_token,
        'message' => $sms_message,
        'phone_number' => $phone_number,
       // 'sender_name' => 'kaprets'  // Optional: Uncomment for sending to all networks but the sender name is kaprets because this is the alternative sender by the company we are using for SMS services. For now, the sms company is under maintenance so it is only temporary. 
    ];
    
    $ch = curl_init($api_url);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_POST, true);
    curl_setopt($ch, CURLOPT_POSTFIELDS, http_build_query($data));
    curl_setopt($ch, CURLOPT_HTTPHEADER, [
        'Content-Type: application/x-www-form-urlencoded'
    ]);
    
    $response = curl_exec($ch);
    $curl_error = curl_error($ch);
    curl_close($ch);
    
    if ($curl_error) {
        return ['success' => false, 'error' => $curl_error];
    }
    
    return ['success' => true, 'response' => $response];
}

try {
    $db = new PDO("mysql:host=$host;dbname=$dbname", $username, $password);
    $db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $db->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
    
    // HANDLE ADMIN ACTION
    if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['request_id'], $_POST['action'])) {
        $request_id = $_POST['request_id'];
        $action = $_POST['action'];
        
        // Validate contact format (basic validation)
        if (empty($request_id) || strlen($request_id) > 20) {
            $error_message = "Invalid contact number format.";
        } else {
            if ($action === 'accept') {
                try {
                    // First, get the request data
                    $select_query = "SELECT * FROM skywinddata WHERE contact = :contact";
                    $stmt = $db->prepare($select_query);
                    $stmt->bindParam(':contact', $request_id, PDO::PARAM_STR);
                    $stmt->execute();
                    $request_data = $stmt->fetch();
                    
                    if ($request_data) {
                        // Insert into schedules table
                        $insert_query = "INSERT INTO schedules (name, email, contact, service, units, aircontype, date_time, address, note) 
                                        VALUES (:name, :email, :contact, :service, :units, :aircontype, :date_time, :address, :note)";
                        $stmt2 = $db->prepare($insert_query);
                        
                        // Map the columns
                        $stmt2->bindParam(':name', $request_data['name']);
                        $stmt2->bindParam(':email', $request_data['email']);
                        $stmt2->bindParam(':contact', $request_data['contact'], PDO::PARAM_STR);
                        $stmt2->bindParam(':service', $request_data['service']);
                        $stmt2->bindParam(':units', $request_data['units']);
                        $stmt2->bindParam(':aircontype', $request_data['aircontype']);
                        $stmt2->bindParam(':date_time', $request_data['date_time']);
                        $stmt2->bindParam(':address', $request_data['address']);
                        $stmt2->bindParam(':note', $request_data['note']);
                        
                        $stmt2->execute();
                        
                        // Send SMS notification
                        $sms_result = sendSMS(
                            phone_number: $request_data['contact'],
                            customer_name: $request_data['name'],
                            service_type: $request_data['service'],
                            date_time: $request_data['date_time'],
                            api_url: $sms_api_url,
                            api_token: $sms_api_token
                        );
                        
                        // Delete from original table
                        $delete_query = "DELETE FROM skywinddata WHERE contact = :contact";
                        $stmt3 = $db->prepare($delete_query);
                        $stmt3->bindParam(':contact', $request_id, PDO::PARAM_STR);
                        $stmt3->execute();
                        
                        // Prepare success message
                        $sms_status = $sms_result['success'] ? 
                            "SMS notification sent successfully." : 
                            "Warning: SMS failed to send - " . $sms_result['error'];
                        
                        $_SESSION['request_message'] = "Request from {$request_data['name']} has been accepted and moved to schedule. {$sms_status}";
                        header("Location: schedule.php");
                        exit();
                    } else {
                        $error_message = "No request found with contact #{$request_id}.";
                    }
                    
                } catch (PDOException $e) {
                    $error_message = "Failed to accept request: " . $e->getMessage();
                }
            } else if ($action === 'reject') {
                try {
                    $delete_query = "DELETE FROM skywinddata WHERE contact = :contact";
                    $stmt = $db->prepare($delete_query);
                    $stmt->bindParam(':contact', $request_id, PDO::PARAM_STR);
                    
                    if ($stmt->execute()) {
                        $message = "Request with contact #{$request_id} has been rejected.";
                    } else {
                        $error_message = "No request found with contact #{$request_id}.";
                    }
                } catch (PDOException $e) {
                    $error_message = "Failed to reject request: " . $e->getMessage();
                }
            }
        }
    }

    // FETCH PENDING REQUESTS
    try {
        $stmt = $db->query("SELECT name, email, contact, service, units, aircontype, date_time, address, note FROM skywinddata ORDER BY date_time DESC");
        $requests = $stmt->fetchAll();
    } catch (PDOException $e) {
        $error_message = "Failed to fetch requests from skywinddata: " . $e->getMessage();
    }
    
} catch (PDOException $e) {
    $error_message = "Database connection failed: " . $e->getMessage();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Request Management</title>
    <link rel="stylesheet" href="request.css">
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

<div class="request">
    <div class="requestbox">
        <h2>USER REQUESTS</h2>

        <?php if (!empty($message)): ?>
            <div class="message-box success-message"><?= htmlspecialchars($message) ?></div>
        <?php endif; ?>
        
        <?php if (!empty($error_message)): ?>
            <div class="message-box error-message">
                <strong>Error:</strong> <?= htmlspecialchars($error_message) ?>
            </div>
        <?php endif; ?>

        <?php if (empty($requests)): ?>
            <div class="no-requests">
                <p>No pending requests found in skywinddata table.</p>
                <p>This could mean:</p>
                <ul>
                    <li>The table is empty</li>
                    <li>All requests have been processed</li>
                    <li>There's a database connection issue</li>
                </ul>
            </div>
        <?php else: ?>
            <table class="request-table">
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
                    <?php foreach ($requests as $req): ?>
                        <tr>
                            <td><?= htmlspecialchars($req['name']) ?></td>
                            <td><?= htmlspecialchars($req['email']) ?></td>
                            <td><?= htmlspecialchars($req['contact']) ?></td>
                            <td><?= htmlspecialchars($req['address']) ?></td>
                            <td><?= htmlspecialchars($req['service']) ?></td>
                            <td><?= htmlspecialchars($req['units']) ?></td>
                            <td><?= htmlspecialchars($req['aircontype']) ?></td>
                            <td><?= htmlspecialchars($req['date_time']) ?></td>
                            <td><?= htmlspecialchars($req['note']) ?></td>
                            <td>
                                <form method="POST" class="action-form">
                                    <input type="hidden" name="request_id" value="<?= htmlspecialchars($req['contact']) ?>">
                                    <button type="submit" name="action" value="accept" class="action-btn accept-btn">Accept</button>
                                    <button type="submit" name="action" value="reject" class="action-btn reject-btn">Reject</button>
                                </form>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        <?php endif; ?>

    </div>
</div>

</body>
</html>