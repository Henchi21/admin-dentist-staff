<?php
// Database configuration
define('DB_SERVER', 'localhost');
define('DB_USERNAME', 'root'); // <-- CHANGE THIS
define('DB_PASSWORD', ''); // <-- CHANGE THIS
define('DB_NAME', 'clinic_db');       // <-- CHANGE THIS

// Attempt to connect to MySQL database
$conn = new mysqli(DB_SERVER, DB_USERNAME, DB_PASSWORD, DB_NAME);

// Check connection
if ($conn->connect_error) {
    // For production, you might want to log this error instead of echoing it
    header('Content-Type: application/json');
    http_response_code(500);
    echo json_encode(['status' => 'error', 'message' => 'Database connection failed: ' . $conn->connect_error]);
    exit();
}

// Set charset to utf8mb4
$conn->set_charset("utf8mb4");
?>