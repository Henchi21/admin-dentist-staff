<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require_once 'PHPMailer/src/PHPMailer.php';
require_once 'PHPMailer/src/SMTP.php';
require_once 'PHPMailer/src/Exception.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = filter_var($_POST['email'], FILTER_VALIDATE_EMAIL);

    if (!$email) {
        die("Invalid email format.");
    }

    $conn = new mysqli('localhost', 'root', '', 'clinic_db');
    if ($conn->connect_error) {
        die("Connection Failed: " . $conn->connect_error);
    }

    // Check if email exists
    $stmt = $conn->prepare("SELECT fullname FROM users WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $stmt->bind_result($fullname);
    $stmt->fetch();
    $stmt->close();

    if (empty($fullname)) {
        die("Email not found.");
    }

    $token = bin2hex(random_bytes(16)); // create token

    // Save token into recovery_token column
    $stmt = $conn->prepare("UPDATE users SET recovery_token = ? WHERE email = ?");
    $stmt->bind_param("ss", $token, $email);
    $stmt->execute();

    // Send email
    $mail = new PHPMailer(true);
    try {
        $mail->isSMTP();
        $mail->Host = 'smtp.gmail.com';
        $mail->SMTPAuth = true;
        $mail->Username = 'onixeugenio2003@gmail.com'; // your email
        $mail->Password = 'gckfonfnbqjiabhr';           // your app password
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
        $mail->Port = 587;

        $mail->setFrom('onixeugenio2003@gmail.com', 'Umipig Dental Clinic');
        $mail->addAddress($email, $fullname);

        $baseURL = "http://localhost/umipig-dental-clinic-main";
        $resetLink = "$baseURL/reset_password.php?token=$token";


        $mail->isHTML(true);
        $mail->Subject = 'Reset Your Password - Umipig Dental Clinic';
        $mail->Body = "
            Hi $fullname,<br><br>
            Please click the link below to reset your password:<br><br>
            <a href='$resetLink'>Reset Password</a><br><br>
            If you did not request this, please ignore the email.
        ";

        $mail->send();

        echo "<script>alert('Recovery link sent to your email.'); window.location.href = 'login.php';</script>";
        exit;

    } catch (Exception $e) {
        echo "Mailer Error: {$mail->ErrorInfo}";
    }
}
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Recover Account</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="recovery_page.css" />
</head>


<header>

        <div class="logo-container">
            <div class="logo-circle">
                <img src="images/UmipigDentalClinic_Logo.jpg" alt="Umipig Dental Clinic">
            </div>

            <div class="clinic-info">
                <h1>Umipig Dental Clinic</h1>
                <p>General Dentist, Orthodontist, Oral Surgeon & Cosmetic Dentist</p>
            </div>

        </div>


        <nav class="main-nav">
            <a href="home.php">Home</a>
            <a href="aboutUs.php">About Us</a>            
            <a href="contactUs.php">Contact</a>
            <a href="services.php">Services</a>
        </nav>

<div class="header-right">
    <?php if (isset($_SESSION['username'])): ?>
        <span class="welcome-text">
            Welcome, <?php echo htmlspecialchars($_SESSION['username']); ?>! &nbsp; | &nbsp;
            <a href="logout.php" class="auth-link">Logout</a>
        </span>
    <?php else: ?>
        <a href="register.php" class="auth-link">Register</a>
        <span>|</span>
        <a href="login.php" class="auth-link">Login</a>
    <?php endif; ?>
</div>
</header>
    
<body>
<div class="settings-container">
        
        <!-- Tabbed Columns Layout -->
        <div class="tabbed-layout">
            <div class="content-column">
                <!-- Account Settings Content (Default) -->
                <div id="account" class="content-section active">
                    <h2>Account Recovery</h2>


                    <!-- Admin Form -->
                    <form id="adminForm" class="recovery-form" method="POST" action="">
                        <div class="form-group">
                            <label for="email">Email</label>
                            <input type="email" name="email" id="email" placeholder="user@example.com" required>
                            <div class="user-type-toggle button">
                                <button type="submit" style="position: relative; top: 10px;">Send link</button>
                            </div>
                        </div>
                        <div>
                            Please enter your email to recover your account.<br>
                            We will send a recovery link and instructions to your email.
                        </div>
                    </form>


                </div>

            </div>
        </div>
    </div>












    <script src="contactUs.js"></script>
</body>
</html>
