<?php
session_start();
date_default_timezone_set('Asia/Manila'); // ADD THIS LINE

// DATABASE CONFIGURATION
$host = 'localhost';
$dbname = 'skywind_db';
$username = 'root';
$password = '';

echo "<h1>Debug: Database Connection Test</h1>";

try {
    $db = new PDO("mysql:host=$host;dbname=$dbname", $username, $password);
    $db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    echo "<p style='color: green;'>✓ Database connection SUCCESS</p>";
    
    // Check if skywinddata table exists
    $tables = $db->query("SHOW TABLES LIKE 'skywinddata'")->fetchAll();
    if (count($tables) > 0) {
        echo "<p style='color: green;'>✓ skywinddata table exists</p>";
        
        // Check table structure
        echo "<h3>Table Structure:</h3>";
        $structure = $db->query("DESCRIBE skywinddata")->fetchAll();
        echo "<table border='1'>";
        echo "<tr><th>Field</th><th>Type</th><th>Null</th><th>Key</th><th>Default</th><th>Extra</th></tr>";
        foreach ($structure as $column) {
            echo "<tr>";
            echo "<td>" . $column['Field'] . "</td>";
            echo "<td>" . $column['Type'] . "</td>";
            echo "<td>" . $column['Null'] . "</td>";
            echo "<td>" . $column['Key'] . "</td>";
            echo "<td>" . $column['Default'] . "</td>";
            echo "<td>" . $column['Extra'] . "</td>";
            echo "</tr>";
        }
        echo "</table>";
        
        // Check if data exists
        $count = $db->query("SELECT COUNT(*) as total FROM skywinddata")->fetch();
        echo "<p>Total records in skywinddata: " . $count['total'] . "</p>";
        
        if ($count['total'] > 0) {
            echo "<h3>Sample Data:</h3>";
            $data = $db->query("SELECT * FROM skywinddata LIMIT 5")->fetchAll();
            echo "<table border='1'>";
            if (!empty($data)) {
                echo "<tr>";
                foreach (array_keys($data[0]) as $column) {
                    echo "<th>" . $column . "</th>";
                }
                echo "</tr>";
                foreach ($data as $row) {
                    echo "<tr>";
                    foreach ($row as $value) {
                        echo "<td>" . htmlspecialchars($value) . "</td>";
                    }
                    echo "</tr>";
                }
            }
            echo "</table>";
        } else {
            echo "<p style='color: orange;'>Table exists but has no data</p>";
        }
        
    } else {
        echo "<p style='color: red;'>✗ skywinddata table does NOT exist</p>";
        
        // Show available tables
        $all_tables = $db->query("SHOW TABLES")->fetchAll();
        echo "<h3>Available tables in database:</h3>";
        echo "<ul>";
        foreach ($all_tables as $table) {
            echo "<li>" . $table[0] . "</li>";
        }
        echo "</ul>";
    }
    
} catch (PDOException $e) {
    echo "<p style='color: red;'>✗ Database connection FAILED: " . $e->getMessage() . "</p>";
}
?>