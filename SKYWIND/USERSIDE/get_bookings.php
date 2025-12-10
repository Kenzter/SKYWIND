<?php

header('Content-Type: application/json');
require_once 'config.php';

try {
    $stmt = $pdo->query("SELECT DATE_FORMAT(date_time, '%Y-%m-%d %H:%i') as datetime FROM skywinddata ORDER BY date_time");
    $skywinddata = $stmt->fetchAll(PDO::FETCH_COLUMN);
    echo json_encode($skywinddata);
} catch(PDOException $e) {
    http_response_code(500);
    echo json_encode(['error' => $e->getMessage()]);
}
?>