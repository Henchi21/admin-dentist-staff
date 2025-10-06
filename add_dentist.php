<?php
require 'db_connect.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $firstName = $_POST['firstName'] ?? '';
    $lastName = $_POST['lastName'] ?? '';
    $email = $_POST['email'] ?? '';
    $dob = $_POST['dob'] ?? '';
    $age = $_POST['age'] ?? '';
    $license = $_POST['license'] ?? '';
    $specializations = isset($_POST['specialization']) ? implode(', ', $_POST['specialization']) : '';
    $availability = $_POST['availability'] ?? '';

    $stmt = $conn->prepare("INSERT INTO dentists (first_name, last_name, email, dob, age, license_no, specialization, availability) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("ssssisss", $firstName, $lastName, $email, $dob, $age, $license, $specializations, $availability);

    if ($stmt->execute()) {
        echo json_encode(['success' => true]);
    } else {
        echo json_encode(['success' => false, 'error' => $stmt->error]);
    }
    $stmt->close();
    $conn->close();
} else {
    echo json_encode(['success' => false, 'error' => 'Invalid request']);
}
?>