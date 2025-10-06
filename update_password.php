<?php

session_start();
header('Content-Type: application/json');

require 'vendor/autoload.php';
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

// Database connection
$servername = "localhost";
$dbusername = "root";
$dbpassword = "";
$dbname = "clinic_db";
$conn = new mysqli($servername, $dbusername, $dbpassword, $dbname);

if ($conn->connect_error) {
    echo json_encode(['success' => false, 'error' => 'Database connection failed.']);
    exit;
}

// Get user info
$userId = $_SESSION['user_id'];
$current = $_POST['currentPassword'];
$new = $_POST['newPassword'];
$confirm = $_POST['confirmPassword'];

if ($new !== $confirm) {
    echo json_encode(['success' => false, 'error' => 'New and confirm passwords do not match.']);
    exit;
}

$stmt = $conn->prepare("SELECT password, email, username FROM users WHERE id = ?");
$stmt->bind_param("i", $userId);
$stmt->execute();
$result = $stmt->get_result();
$user = $result->fetch_assoc();

// Validate current password
if (!$user || !password_verify($current, $user['password'])) {
    echo json_encode(['success' => false, 'error' => 'Current password is incorrect.']);
    exit;
}

// Generate confirmation token and hash new password
$confirmToken = bin2hex(random_bytes(32));
$newHash = password_hash($new, PASSWORD_DEFAULT);

// Save token and new password hash
$update = $conn->prepare("UPDATE users SET update_token = ?, new_password_hash = ? WHERE id = ?");
$update->bind_param("ssi", $confirmToken, $newHash, $userId);

if ($update->execute()) {
    // Send confirmation email
    $mail = new PHPMailer(true);
    try {
        $mail->isSMTP();
        $mail->Host       = 'smtp.gmail.com';
        $mail->SMTPAuth   = true;
        $mail->Username   = 'villahennesy400@gmail.com'; // Your Gmail
        $mail->Password   = 'nuwzgpagkeswtjwx';   // Your Gmail App Password
        $mail->SMTPSecure = 'tls';
        $mail->Port       = 587;

        $mail->setFrom('villahennesy400@gmail.com', 'Umipig Dental Clinic');
        $mail->addAddress($user['email'], $user['username']);
        $mail->Subject = 'Approve Your Password Change';
        $mail->isHTML(true);
        $baseURL = "http://localhost/Umipig-Dental-Clinic-main";
        $confirmLink = "$baseURL/confirm_update_password.php?token=$confirmToken";
        $mail->Body    = "
            Hi {$user['username']},<br><br>
            Click this link to update your password:<br><br>
            <a href='$confirmLink'>Update Password</a><br><br>
            If you did not request this link you will not update your password.
        ";

        $mail->send();
        // Custom alert message for frontend
        echo json_encode(['success' => true, 'message' => 'Sucessful Change your Password.']);
    } catch (Exception $e) {
        echo json_encode(['success' => false, 'error' => 'Error sending confirmation email: ' . $mail->ErrorInfo]);
    }
} else {
    echo json_encode(['success' => false, 'error' => 'Failed to save confirmation token.']);
}
?>