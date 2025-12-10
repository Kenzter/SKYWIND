<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
header("Content-Type: application/json");

// Log everything for debugging
file_put_contents('debug.log', date('Y-m-d H:i:s') . " - Request started\n", FILE_APPEND);

require_once "config.php";

$raw = file_get_contents("php://input");
file_put_contents('debug.log', "Raw input: " . $raw . "\n", FILE_APPEND);

$data = json_decode($raw, true);

if (!$data) {
    $error = json_last_error_msg();
    file_put_contents('debug.log', "JSON decode error: " . $error . "\n", FILE_APPEND);
    echo json_encode(["status" => "error", "message" => "Invalid JSON: " . $error]);
    exit;
}

file_put_contents('debug.log', "Decoded data: " . print_r($data, true) . "\n", FILE_APPEND);

$required = ['name','email','contact', 'address', 'service','units','aircontype','date_time'];

foreach ($required as $field) {
    if (empty($data[$field])) {
        file_put_contents('debug.log', "Missing field: $field\n", FILE_APPEND);
        echo json_encode([
            "status" => "error",
            "message" => "Missing field: $field"
        ]);
        exit;
    }
}

// Check double booking
try {
    $stmt = $pdo->prepare("SELECT COUNT(*) FROM skywinddata WHERE date_time = ?");
    $stmt->execute([$data["date_time"]]);
    
    if ($stmt->fetchColumn() > 0) {
        file_put_contents('debug.log', "Time slot already booked\n", FILE_APPEND);
        echo json_encode([
            "status" => "error",
            "message" => "Time slot already booked"
        ]);
        exit;
    }
} catch(PDOException $e) {
    file_put_contents('debug.log', "DB check error: " . $e->getMessage() . "\n", FILE_APPEND);
    echo json_encode([
        "status" => "error",
        "message" => "Database error: " . $e->getMessage()
    ]);
    exit;
}

// Convert datetime format
$dateTime = date('Y-m-d H:i:s', strtotime($data["date_time"]));
file_put_contents('debug.log', "Converted datetime: " . $dateTime . "\n", FILE_APPEND);

// Insert booking
try {
    $stmt = $pdo->prepare("
        INSERT INTO skywinddata
        (name, email, contact, address, service, units, aircontype, date_time, note)
        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)
    ");
    
    $result = $stmt->execute([
        $data["name"],
        $data["email"],
        $data["contact"],
        $data["address"],
        $data["service"],
        $data["units"],
        $data["aircontype"],
        $dateTime,
        $data["note"] ?? ''
    ]);
    
    file_put_contents('debug.log', "Insert result: " . ($result ? "SUCCESS" : "FAILED") . "\n", FILE_APPEND);
    file_put_contents('debug.log', "Rows affected: " . $stmt->rowCount() . "\n", FILE_APPEND);
    
    echo json_encode([
        "status" => "success",
        "message" => "Booking saved successfully"
    ]);
} catch(PDOException $e) {
    file_put_contents('debug.log', "Insert error: " . $e->getMessage() . "\n", FILE_APPEND);
    echo json_encode([
        "status" => "error",
        "message" => "Database insert failed: " . $e->getMessage()
    ]);
}
?>