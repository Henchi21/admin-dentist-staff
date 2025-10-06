<?php
session_start();
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: login.php");
    exit;
}

require_once 'db_connection.php';

$adminFirstName = '';
$adminLastName = '';
$adminEmail = '';
$adminPhone = '';
$adminAddress = '';
$adminDateOfBirth = '';
$adminAge = '';
$adminRole = 'Admin';

if (isset($_SESSION['user_id'])) {
    $user_id = $_SESSION['user_id'];
    $stmt = $conn->prepare("SELECT fullname, email, phone, address, date_of_birth, role FROM users WHERE id = ? AND role = 'admin' LIMIT 1");
    $stmt->bind_param("i", $user_id);
    $stmt->execute();
    $stmt->bind_result($fullname, $adminEmail, $adminPhone, $adminAddress, $adminDateOfBirth, $adminRole);
    $stmt->fetch();
    $stmt->close();
    // Split fullname into first and last name (simple split by first space)
    $nameParts = explode(' ', trim($fullname), 2);
    $adminFirstName = $nameParts[0] ?? '';
    $adminLastName = $nameParts[1] ?? '';
    // Compute age from Date of Birth
    if ($adminDateOfBirth) {
        $dobDate = new DateTime($adminDateOfBirth);
        $now = new DateTime();
        $adminAge = $dobDate->diff($now)->y;
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>System Settings</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="system_settings_module.css">
</head>
<body>

         <header>
        <div class="logo-container">
            <div class="logo-circle">
                <img src="images/UmipigDentalClinic_Logo.jpg" alt="Umipig Dental Clinic" />
            </div>
            <div class="clinic-info">
                <h1>Umipig Dental Clinic</h1>
                <p>General Dentist, Orthodontist, Oral Surgeon & Cosmetic Dentist</p>
            </div>
        </div>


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

    <div class="dashboard">
        <!-- Sidebar -->
        <div class="sidebar">
            <div class="menu-icon">☰</div>
            <ul class="nav-menu">
              <li class="nav-item">
                <a href="admin_dashboard.php" class="nav-link">Dashboard</a>
              </li>
              <li class="nav-item">
                <a href="appointment_module.php" class="nav-link">Appointment Management</a>
              </li>
              <li class="nav-item">
                <a href="patient_records.php" class="nav-link">Patient Records</a>
              </li>
              <li class="nav-item">
                <a href="reports.php" class ="nav-link">Reports</a><!-- no page yet -->
              </li>
              <li class="nav-item">
                <a href="documents_files_module.php" class="nav-link">Documents / Files</a>
              </li>
              <li class="nav-item">
                <a href="billing_records.php" class="nav-link">Billing Records</a><!-- no page yet -->
              </li>
              <li class="nav-item">
                <a href="calendar_module.php" class="nav-link">Calendar</a><!-- no page yet -->
              </li>
              <li class="nav-item">
                <a href="task_reminders_module.php" class="nav-link">Tasks & Reminders</a><!-- no page yet -->
              </li>
              <li class="nav-item">
                <a href="system_settings_module.php" class="nav-link">System Settings</a>                
              </li>
            </ul>
        </div>


        <!-- Main Content Area -->
        <div id="main-content" class="content-area">
            <p>Please select a module from the sidebar.</p>
        </div>
    </div>



    <h2 style="color: royalblue; font-size: 33px; margin-left: 130px; margin-top: 80px; margin-bottom: 50px;">System Settings</h2>

    <div class="settings-container">
        
        <!-- Tabbed Columns Layout -->
        <div class="tabbed-layout">
            <!-- Left Column: Category Tabs -->
            <div class="category-column">
                <button class="category-tab active" data-target="account">Account Settings</button>
                <button class="category-tab" data-target="display">Display Settings</button>
            </div>

            <!-- Right Column: Content -->
            <div class="content-column">
                <!-- Account Settings Content (Default) -->
                <div id="account" class="content-section active">
                    <h2>Account Recovery</h2>
                    <div class="user-type-toggle">
                        <button class="active" id="adminBtn">Admin</button>
                        <button id="dentistBtn">Add Dentist</button>
                        <button id="staffBtn">Add Staff</button>

                    </div>

                    <!-- Admin Section Container Start -->
                    <div class="admin-section-container">
                        <!-- Admin Form -->
                        <form id="adminForm" class="recovery-form">
                            <div class="form-group card">
                                <h3>Personal Information</h3>
                                <div style="display: flex; flex-direction: column; gap: 12px;">
                                    <div style="background: #fff; border: 1px solid #eee; border-radius: 7px; padding: 14px 18px; display: flex; align-items: center; gap: 20px;">
                                        <label for="adminFirstName" style="min-width: 120px; margin-bottom: 0;">First Name</label>
                                        <input type="text" id="adminFirstName" placeholder="Enter first name" required value="<?php echo htmlspecialchars($adminFirstName); ?>" style="flex:1;">
                                    </div>
                                    <div style="background: #fff; border: 1px solid #eee; border-radius: 7px; padding: 14px 18px; display: flex; align-items: center; gap: 20px;">
                                        <label for="adminLastName" style="min-width: 120px; margin-bottom: 0;">Last Name</label>
                                        <input type="text" id="adminLastName" placeholder="Enter last name" required value="<?php echo htmlspecialchars($adminLastName); ?>" style="flex:1;">
                                    </div>
                                    <div style="background: #fff; border: 1px solid #eee; border-radius: 7px; padding: 14px 18px; display: flex; align-items: center; gap: 20px;">
                                        <label for="adminEmail" style="min-width: 120px; margin-bottom: 0;">Email</label>
                                        <input type="email" id="adminEmail" placeholder="admin@example.com" required value="<?php echo htmlspecialchars($adminEmail); ?>" style="flex:1;">
                                    </div>
                                    <div style="background: #fff; border: 1px solid #eee; border-radius: 7px; padding: 14px 18px; display: flex; align-items: center; gap: 20px;">
                                        <label for="adminPhone" style="min-width: 120px; margin-bottom: 0;">Phone Number</label>
                                        <input type="text" id="adminPhone" placeholder="Enter phone number" required pattern="[0-9]{10,15}" value="<?php echo htmlspecialchars($adminPhone); ?>" style="flex:1;">
                                    </div>
                                    <div style="background: #fff; border: 1px solid #eee; border-radius: 7px; padding: 14px 18px; display: flex; align-items: center; gap: 20px;">
                                        <label for="adminSex" style="min-width: 120px; margin-bottom: 0;">Sex</label>
                                        <select id="adminSex" required style="flex:1;">
                                            <option value="">Select sex</option>
                                            <option value="MALE">Male</option>
                                            <option value="FEMALE">Female</option>
                                        </select>
                                    </div>
                                    <div style="background: #fff; border: 1px solid #eee; border-radius: 7px; padding: 14px 18px; display: flex; align-items: center; gap: 20px;">
                                        <label for="adminDateOfBirth" style="min-width: 120px; margin-bottom: 0;">Date of Birth</label>
                                        <input type="date" id="adminDateOfBirth" max="<?php echo date('Y-m-d'); ?>" value="<?php echo htmlspecialchars($adminDateOfBirth); ?>" style="flex:1;">
                                    </div>
                                    <div style="background: #fff; border: 1px solid #eee; border-radius: 7px; padding: 14px 18px; display: flex; align-items: center; gap: 20px;">
                                        <label for="adminAge" style="min-width: 120px; margin-bottom: 0;">Age</label>
                                        <input type="text" id="adminAge" readonly value="<?php echo htmlspecialchars($adminAge); ?>" style="flex:1;">
                                    </div>
                                    <div style="background: #fff; border: 1px solid #eee; border-radius: 7px; padding: 14px 18px; display: flex; align-items: center; gap: 20px;">
                                        <label for="adminRole" style="min-width: 120px; margin-bottom: 0;">Role</label>
                                        <input type="text" id="adminRole" value="<?php echo htmlspecialchars($adminRole); ?>" readonly style="flex:1;">
                                    </div>
                                </div>
                            </div>
                            <button type="button" id="editAdminBtn" class="btn" style="width:100%;margin-top:10px;">Edit</button>
                        </form>

                        <!-- Change Password Section -->
                        <div class="card change-password">
                            <h3>Change Password</h3>
                            <form id="passwordForm">
                                <div style="display: flex; flex-direction: column; gap: 12px;">
                                    <div style="background: #fff; border: 1px solid #eee; border-radius: 7px; padding: 14px 18px; display: flex; align-items: center; gap: 20px;">
                                        <label for="currentPassword" style="min-width: 140px; margin-bottom: 0;">Current Password</label>
                                        <input type="password" id="currentPassword" required style="flex:1;">
                                    </div>
                                    <div style="background: #fff; border: 1px solid #eee; border-radius: 7px; padding: 14px 18px; display: flex; align-items: center; gap: 20px;">
                                        <label for="newPassword" style="min-width: 140px; margin-bottom: 0;">New Password</label>
                                        <input type="password" id="newPassword" required style="flex:1;">
                                    </div>
                                    <div style="background: #fff; border: 1px solid #eee; border-radius: 7px; padding: 14px 18px; display: flex; align-items: center; gap: 20px;">
                                        <label for="confirmPassword" style="min-width: 140px; margin-bottom: 0;">Confirm Password</label>
                                        <input type="password" id="confirmPassword" required style="flex:1;">
                                    </div>
                                </div>
                                <button type="submit" class="btn" style="width:100%; margin-top:10px;">Change Password</button>
                            </form>
                        </div>
                    </div>
                    <!-- Admin Section Container End -->

                    <!-- Dentist Form -->
                    <form id="dentistForm" class="recovery-form" style="display: none;">
                        <!-- Personal Information -->
                        <div class="form-group card">
                            <h3>Personal Information</h3>
                            <div style="display: flex; flex-direction: column; gap: 12px;">
                                <div style="background: #fff; border: 1px solid #eee; border-radius: 7px; padding: 14px 18px; display: flex; align-items: center; gap: 20px;">
                                    <label for="dentistFirstName" style="min-width: 120px; margin-bottom: 0;">First Name</label>
                                    <input type="text" id="dentistFirstName" required style="flex:1;">
                                </div>
                                <div style="background: #fff; border: 1px solid #eee; border-radius: 7px; padding: 14px 18px; display: flex; align-items: center; gap: 20px;">
                                    <label for="dentistLastName" style="min-width: 120px; margin-bottom: 0;">Last Name</label>
                                    <input type="text" id="dentistLastName" required style="flex:1;">
                                </div>
                                <div style="background: #fff; border: 1px solid #eee; border-radius: 7px; padding: 14px 18px; display: flex; align-items: center; gap: 20px;">
                                    <label for="dentistEmail" style="min-width: 120px; margin-bottom: 0;">Email</label>
                                    <input type="email" id="dentistEmail" required style="flex:1;">
                                </div>
                                <div style="background: #fff; border: 1px solid #eee; border-radius: 7px; padding: 14px 18px; display: flex; align-items: center; gap: 20px;">
                                    <label for="dentistSex" style="min-width: 120px; margin-bottom: 0;">Sex</label>
                                    <select id="dentistSex" required style="flex:1;">
                                        <option value="">Select sex</option>
                                        <option value="MALE">Male</option>
                                        <option value="FEMALE">Female</option>
                                    </select>
                                </div>
                                <div style="background: #fff; border: 1px solid #eee; border-radius: 7px; padding: 14px 18px; display: flex; align-items: center; gap: 20px;">
                                    <label for="dentistDateOfBirth" style="min-width: 120px; margin-bottom: 0;">Date of Birth</label>
                                    <input type="date" id="dentistDateOfBirth" required max="<?php echo date('Y-m-d'); ?>" style="flex:1;">
                                </div>
                                <div style="background: #fff; border: 1px solid #eee; border-radius: 7px; padding: 14px 18px; display: flex; align-items: center; gap: 20px;">
                                    <label for="dentistAge" style="min-width: 120px; margin-bottom: 0;">Age</label>
                                    <input type="text" id="dentistAge" readonly style="flex:1;">
                                </div>
                            </div>
                        </div>

                        <!-- Specialization -->
                        <div class="form-group card">
                            <h3>Specialization</h3>
                            <div style="display: flex; flex-direction: column; gap: 12px;">
                                <div style="background: #fff; border: 1px solid #eee; border-radius: 7px; padding: 14px 18px; display: flex; align-items: center; gap: 16px;">
                                    <input type="checkbox" name="specialization" value="General Dentistry" style="margin-right: 10px;">
                                    <span>General Dentistry</span>
                                </div>
                                <div style="background: #fff; border: 1px solid #eee; border-radius: 7px; padding: 14px 18px; display: flex; align-items: center; gap: 16px;">
                                    <input type="checkbox" name="specialization" value="Orthodontics" style="margin-right: 10px;">
                                    <span>Orthodontics</span>
                                </div>
                                <div style="background: #fff; border: 1px solid #eee; border-radius: 7px; padding: 14px 18px; display: flex; align-items: center; gap: 16px;">
                                    <input type="checkbox" name="specialization" value="Oral Surgery" style="margin-right: 10px;">
                                    <span>Oral Surgery</span>
                                </div>
                                <div style="background: #fff; border: 1px solid #eee; border-radius: 7px; padding: 14px 18px; display: flex; align-items: center; gap: 16px;">
                                    <input type="checkbox" name="specialization" value="Cosmetic Dentistry" style="margin-right: 10px;">
                                    <span>Cosmetic Dentistry</span>
                                </div>
                                <div style="background: #fff; border: 1px solid #eee; border-radius: 7px; padding: 14px 18px; display: flex; align-items: center; gap: 16px;">
                                    <input type="checkbox" name="specialization" value="Pediatric Dentistry" style="margin-right: 10px;">
                                    <span>Pediatric Dentistry</span>
                                </div>
                                <div style="background: #fff; border: 1px solid #eee; border-radius: 7px; padding: 14px 18px; display: flex; align-items: center; gap: 16px;">
                                    <input type="checkbox" name="specialization" value="Endodontics" style="margin-right: 10px;">
                                    <span>Endodontics</span>
                                </div>
                                <div style="background: #fff; border: 1px solid #eee; border-radius: 7px; padding: 14px 18px; display: flex; align-items: center; gap: 16px;">
                                    <input type="checkbox" name="specialization" value="Periodontics" style="margin-right: 10px;">
                                    <span>Periodontics</span>
                                </div>
                                <div style="background: #fff; border: 1px solid #eee; border-radius: 7px; padding: 14px 18px; display: flex; align-items: center; gap: 16px;">
                                    <input type="checkbox" name="specialization" value="Prosthodontics" style="margin-right: 10px;">
                                    <span>Prosthodontics</span>
                                </div>
                            </div>
                        </div>

                        <!-- Availability -->
                        <div class="form-group card">
                            <h3>Availability</h3>
                            <div style="display: flex; flex-direction: column; gap: 12px;">
                                <div class="availability-row" style="background: #fff; border: 1px solid #eee; border-radius: 7px; padding: 14px 18px;">
                                    <input type="checkbox" name="availability" value="Monday" style="margin-right: 10px;">
                                    <span style="min-width: 90px;">Monday</span>
                                    <input type="time" value="09:00" class="avail-from" style="margin: 0 10px 0 30px; width: 120px;">
                                    <span style="margin: 0 10px;">To</span>
                                    <input type="time" value="17:00" class="avail-to" style="width: 120px;">
                                </div>
                                <div class="availability-row" style="background: #fff; border: 1px solid #eee; border-radius: 7px; padding: 14px 18px;">
                                    <input type="checkbox" name="availability" value="Tuesday" style="margin-right: 10px;">
                                    <span style="min-width: 90px;">Tuesday</span>
                                    <input type="time" value="09:00" class="avail-from" style="margin: 0 10px 0 30px; width: 120px;">
                                    <span style="margin: 0 10px;">To</span>
                                    <input type="time" value="17:00" class="avail-to" style="width: 120px;">
                                </div>
                                <div class="availability-row" style="background: #fff; border: 1px solid #eee; border-radius: 7px; padding: 14px 18px;">
                                    <input type="checkbox" name="availability" value="Wednesday" style="margin-right: 10px;">
                                    <span style="min-width: 90px;">Wednesday</span>
                                    <input type="time" value="09:00" class="avail-from" style="margin: 0 10px 0 30px; width: 120px;">
                                    <span style="margin: 0 10px;">To</span>
                                    <input type="time" value="17:00" class="avail-to" style="width: 120px;">
                                </div>
                                <div class="availability-row" style="background: #fff; border: 1px solid #eee; border-radius: 7px; padding: 14px 18px;">
                                    <input type="checkbox" name="availability" value="Thursday" style="margin-right: 10px;">
                                    <span style="min-width: 90px;">Thursday</span>
                                    <input type="time" value="09:00" class="avail-from" style="margin: 0 10px 0 30px; width: 120px;">
                                    <span style="margin: 0 10px;">To</span>
                                    <input type="time" value="17:00" class="avail-to" style="width: 120px;">
                                </div>
                                <div class="availability-row" style="background: #fff; border: 1px solid #eee; border-radius: 7px; padding: 14px 18px;">
                                    <input type="checkbox" name="availability" value="Friday" style="margin-right: 10px;">
                                    <span style="min-width: 90px;">Friday</span>
                                    <input type="time" value="09:00" class="avail-from" style="margin: 0 10px 0 30px; width: 120px;">
                                    <span style="margin: 0 10px;">To</span>
                                    <input type="time" value="17:00" class="avail-to" style="width: 120px;">
                                </div>
                                <div class="availability-row" style="background: #fff; border: 1px solid #eee; border-radius: 7px; padding: 14px 18px;">
                                    <input type="checkbox" name="availability" value="Saturday" style="margin-right: 10px;">
                                    <span style="min-width: 90px;">Saturday</span>
                                    <input type="time" value="09:00" class="avail-from" style="margin: 0 10px 0 30px; width: 120px;">
                                    <span style="margin: 0 10px;">To</span>
                                    <input type="time" value="17:00" class="avail-to" style="width: 120px;">
                                </div>
                            </div>
                        </div>

                        <!-- License No. -->
                        <div class="form-group card">
                            <label for="dentistLicense">License No.</label>
                            <input type="text" id="dentistLicense" required>
                        </div>

                        <button type="submit" class="btn" style="width:100%; margin-top:10px;">Add Dentist</button>
                    </form>

                    <!-- Staff Form -->
                    <form id="staffForm" class="recovery-form" style="display: none;">
                        <div class="form-group card">
                            <h3>Personal Information</h3>
                            <div style="display: flex; flex-direction: column; gap: 12px;">
                                <div style="background: #fff; border: 1px solid #eee; border-radius: 7px; padding: 14px 18px; display: flex; align-items: center; gap: 20px;">
                                    <label for="staffFirstName" style="min-width: 120px; margin-bottom: 0;">First Name</label>
                                    <input type="text" id="staffFirstName" required placeholder="Enter first name" style="flex:1;">
                                </div>
                                <div style="background: #fff; border: 1px solid #eee; border-radius: 7px; padding: 14px 18px; display: flex; align-items: center; gap: 20px;">
                                    <label for="staffLastName" style="min-width: 120px; margin-bottom: 0;">Last Name</label>
                                    <input type="text" id="staffLastName" required placeholder="Enter last name" style="flex:1;">
                                </div>
                                <div style="background: #fff; border: 1px solid #eee; border-radius: 7px; padding: 14px 18px; display: flex; align-items: center; gap: 20px;">
                                    <label for="staffEmail" style="min-width: 120px; margin-bottom: 0;">Email</label>
                                    <input type="email" id="staffEmail" required placeholder="staff@example.com" style="flex:1;">
                                </div>
                                <div style="background: #fff; border: 1px solid #eee; border-radius: 7px; padding: 14px 18px; display: flex; align-items: center; gap: 20px;">
                                    <label for="staffPhone" style="min-width: 120px; margin-bottom: 0;">Phone Number</label>
                                    <input type="text" id="staffPhone" required pattern="[0-9]{10,15}" placeholder="Enter phone number" style="flex:1;">
                                </div>
                                <div style="background: #fff; border: 1px solid #eee; border-radius: 7px; padding: 14px 18px; display: flex; align-items: center; gap: 20px;">
                                    <label for="staffSex" style="min-width: 120px; margin-bottom: 0;">Sex</label>
                                    <select id="staffSex" required style="flex:1;">
                                        <option value="">Select sex</option>
                                        <option value="MALE">Male</option>
                                        <option value="FEMALE">Female</option>
                                    </select>
                                </div>
                                <div style="background: #fff; border: 1px solid #eee; border-radius: 7px; padding: 14px 18px; display: flex; align-items: center; gap: 20px;">
                                    <label for="staffDateOfBirth" style="min-width: 120px; margin-bottom: 0;">Date of Birth</label>
                                    <input type="date" id="staffDateOfBirth" required max="<?php echo date('Y-m-d'); ?>" style="flex:1;">
                                </div>
                                <div style="background: #fff; border: 1px solid #eee; border-radius: 7px; padding: 14px 18px; display: flex; align-items: center; gap: 20px;">
                                    <label for="staffAge" style="min-width: 120px; margin-bottom: 0;">Age</label>
                                    <input type="text" id="staffAge" readonly style="flex:1;">
                                </div>
                                <div style="background: #fff; border: 1px solid #eee; border-radius: 7px; padding: 14px 18px; display: flex; align-items: center; gap: 20px;">
                                    <label for="staffRole" style="min-width: 120px; margin-bottom: 0;">Role</label>
                                    <select id="staffRole" required style="flex:1;">
                                        <option value="">Select role</option>
                                        <option value="Receptionist">Receptionist</option>
                                        <option value="Assistant">Assistant</option>
                                        <option value="Hygienist">Hygienist</option>
                                        <option value="Technician">Technician</option>
                                        <option value="Other">Other</option>
                                    </select>
                                </div>
                            </div>
                        </div>
                        <button type="submit" class="btn" style="width:100%; margin-top:10px;">Add Staff</button>
                    </form>

                </div>

                <!-- Display Settings Content (Hidden) -->
                <div id="display" class="content-section">
                    <h2>Display Settings</h2>
                    <div class="toggle-switch">
                        <label>
                            <input type="checkbox" id="darkModeToggle">
                            <span class="slider"></span>
                        </label>
                        <span>Dark Mode</span>
                    </div>
                    <div class="form-group">
                        <label for="fontSize">Font Size</label>
                        <input type="range" id="fontSize" min="12" max="24" value="16">
                        <span id="fontSizeValue">16px</span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="system_settings_module.js"></script>
</body>
</html>