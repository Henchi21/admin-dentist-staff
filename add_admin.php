<?php
session_start();
header('Content-Type: application/json');
require_once 'db_connection.php';

// Only allow if logged in and is a super admin (add your own check here)
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    echo json_encode(['success' => false, 'error' => 'Unauthorized']);
    exit;
}

// Get POST data
$first_name = trim($_POST['first_name'] ?? '');
$last_name = trim($_POST['last_name'] ?? '');
$username = trim($_POST['username'] ?? '');
$email = trim($_POST['email'] ?? '');
$phone = trim($_POST['phone'] ?? '');
$password = $_POST['password'] ?? '';
$sex = $_POST['sex'] ?? '';
$date_of_birth = $_POST['date_of_birth'] ?? '';
$position = $_POST['position'] ?? '';

if (!$first_name || !$last_name || !$username || !$email || !$password || !$sex || !$date_of_birth) {
    echo json_encode(['success' => false, 'error' => 'All fields are required.']);
    exit;
}

// Hash password
$hashed_password = password_hash($password, PASSWORD_DEFAULT);

// Insert into users
$fullname = $first_name . ' ' . $last_name;
$stmt = $conn->prepare("INSERT INTO users (fullname, username, email, phone, password, sex, role, date_of_birth) VALUES (?, ?, ?, ?, ?, ?, 'admin', ?)");
$stmt->bind_param("sssssss", $fullname, $username, $email, $phone, $hashed_password, $sex, $date_of_birth);

if ($stmt->execute()) {
    $user_id = $stmt->insert_id;
    $stmt->close();

    // Insert into admins
    $stmt2 = $conn->prepare("INSERT INTO admins (user_id, position, date_of_birth, phone) VALUES (?, ?, ?, ?)");
    $stmt2->bind_param("isss", $user_id, $position, $date_of_birth, $phone);
    if ($stmt2->execute()) {
        echo json_encode(['success' => true]);
    } else {
        echo json_encode(['success' => false, 'error' => 'Failed to insert into admins.']);
    }
    $stmt2->close();
} else {
    echo json_encode(['success' => false, 'error' => 'Failed to insert into users.']);
}
$conn->close();
?>