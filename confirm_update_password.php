<?php
session_start();

$servername = "localhost";
$dbusername = "root";
$dbpassword = "";
$dbname = "clinic_db";
$conn = new mysqli($servername, $dbusername, $dbpassword, $dbname);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$token = $_GET['token'] ?? '';

if (!$token) {
    $message = "Invalid or missing token.";
} else {
    // Find user with this token
    $stmt = $conn->prepare("SELECT id, new_password_hash FROM users WHERE update_token = ?");
    $stmt->bind_param("s", $token);
    $stmt->execute();
    $stmt->bind_result($userId, $newHash);
    $found = $stmt->fetch();
    $stmt->close();

    if ($found && $newHash) {
        // Update password and clear token/hash
        $update = $conn->prepare("UPDATE users SET password = ?, update_token = NULL, new_password_hash = NULL WHERE id = ?");
        $update->bind_param("si", $newHash, $userId);
        if ($update->execute()) {
            $message = "✅ Password updated! You can now login with your new password.";
        } else {
            $message = "Error updating password.";
        }
        $update->close();
    } else {
        $message = "Invalid or expired token.";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Password Change Confirmation</title>
    <style>
        body { font-family: Arial, sans-serif; background: #f5f5f5; padding: 40px; }
        .container { background: #fff; padding: 30px; border-radius: 8px; max-width: 400px; margin: 60px auto; box-shadow: 0 2px 8px rgba(0,0,0,0.1);}
        .msg { font-size: 18px; color: #333; text-align: center; }
        a { color: #4285f4; text-decoration: none; }
    </style>
</head>
<body>
    <div class="container">
        <div class="msg"><?php echo htmlspecialchars($message); ?></div>
        <br>
        <a href="login.php">Go to Login</a>
    </div>
</body>
</html>