<?php
session_start();
header('Content-Type: application/json');

require_once 'db_connection.php';

if (!isset($_SESSION['user_id']) || !isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    echo json_encode(['success' => false, 'error' => 'Unauthorized.']);
    exit;
}

$user_id = $_SESSION['user_id'];

// Get POST data
$firstName = trim($_POST['firstName'] ?? '');
$lastName = trim($_POST['lastName'] ?? '');
$phone = trim($_POST['phone'] ?? '');
$date_of_birth = trim($_POST['date_of_birth'] ?? '');

if ($firstName === '' || $lastName === '' || $phone === '' || $date_of_birth === '') {
    echo json_encode(['success' => false, 'error' => 'All fields are required.']);
    exit;
}

// Validate phone (basic)
if (!preg_match('/^[0-9]{10,15}$/', $phone)) {
    echo json_encode(['success' => false, 'error' => 'Invalid phone number.']);
    exit;
}

// Validate date_of_birth (YYYY-MM-DD)
if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $date_of_birth)) {
    echo json_encode(['success' => false, 'error' => 'Invalid date of birth.']);
    exit;
}

$fullname = $firstName . ' ' . $lastName;

$stmt = $conn->prepare("UPDATE users SET fullname = ?, phone = ?, date_of_birth = ? WHERE id = ? AND role = 'admin'");
$stmt->bind_param('sssi', $fullname, $phone, $date_of_birth, $user_id);

if ($stmt->execute()) {
    echo json_encode(['success' => true]);
} else {
    echo json_encode(['success' => false, 'error' => 'Database error.']);
}
$stmt->close();
$conn->close(); 