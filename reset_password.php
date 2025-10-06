<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);
session_start();

$conn = new mysqli('localhost', 'root', '', 'clinic_db');
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$token = $_GET['token'] ?? '';
$email = '';

if ($token) {
    // Fetch user using recovery_token
    $stmt = $conn->prepare("SELECT email FROM users WHERE recovery_token = ?");
    $stmt->bind_param("s", $token);
    $stmt->execute();
    $stmt->bind_result($email);
    $stmt->fetch();
    $stmt->close();
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $newPassword = $_POST['new_password'];
    $confirm = $_POST['confirm_password'];

    if ($newPassword !== $confirm) {
        echo "Passwords do not match!";
    } elseif (!$token || !$email) {
        echo "Invalid or expired token.";
    } else {
        $hashed = password_hash($newPassword, PASSWORD_DEFAULT);
        $stmt = $conn->prepare("UPDATE users SET password=?, recovery_token=NULL WHERE email=?");
        $stmt->bind_param("ss", $hashed, $email);
        if ($stmt->execute()) {
            echo "<script>alert('Password updated. You can now login.'); window.location.href = 'login.php';</script>";
        } else {
            echo "Error updating password.";
        }
        $stmt->close();
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Umipig Dental Clinic</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="home.css">
</head>
<body>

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
        <a href="home.php" class="active">Home</a>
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


<!DOCTYPE html>
<html>
<head>
    <title>Reset Password</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="recovery_page.css" />
</head>
<body>

<h2>Reset Your Password</h2>

<?php if ($email): ?>
    <form method="POST">
        <label>New Password:</label><br>
        <input type="password" name="new_password" required><br><br>

        <label>Confirm Password:</label><br>
        <input type="password" name="confirm_password" required><br><br>

        <button type="submit">Update Password</button>
    </form>
<?php else: ?>
    <p>Invalid or expired link.</p>
<?php endif; ?>

</body>
</html>
