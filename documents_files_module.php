DOCUMENTS / FILES MODULE


documents_files_module.php:
<!-- upload_handler -->
<?php
session_start(); // Start the session to access session variables

if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    // Not an admin, redirect to home or login page
    header("Location: login.php");
    exit;
}


?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Umipig Dental Clinic - Documents</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="documents_files_module.css">
</head>
<body>

        <h1 style="color: royalblue; margin-top: 100px; margin-left: 150px; margin-bottom: 50px;">Documents / Files</h1>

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
                     <a href="reports_module.php" class="nav-link active">Reports</a>
               <li class="nav-item">
                     <a href="documents_files_module.php" class="nav-link active">Documents / Files</a>
               </li>
               <li class="nav-item">
                     <a href="calendar_module.php" class="nav-link active">Calendar</a>
               </li>
               <li class="nav-item">
                     <a href="tasks_reminders_module.php" class="nav-link active">Tasks & Reminders</a>
               <li class="nav-item">
                     <a href="system_settings_module.php" class="nav-link active">System Settings</a>
               </li>
        </div>



    <div class="documents-module">
        <div class="search-box">
            <span class="search-icon">🔍</span>
            <input type="text" id="search-input" placeholder="Search files...">
        </div>

            <div class="module-header">
            <div class="action-buttons">
                <button class="btn btn-primary" id="create-group-btn">Create a group</button>
                <button class="btn btn-secondary" id="select-items-btn" style="display: none;">Create group with selected</button>
                <button class="btn btn-outline" id="cancel-group-btn" style="display: none;">Cancel</button>
                <button class="btn btn-outline" id="upload-btn">Upload File</button>
            </div>
        </div>


        <div class="column-tabs" id="column-tabs">
            <div class="column-tab active" data-tab="documents">Documents/Files</div>
            <div class="column-tab" data-tab="images">Images</div>
            <div class="column-tab" data-tab="consentForms">Clinic Forms</div>
            <div class="column-tab" data-tab="others">Others</div>
        </div>

        <div class="files-container" id="files-container">
            <!-- Columns will be added by JavaScript -->
        </div>
    </div>

    <!-- File Preview Modal -->
    <div class="modal" id="preview-modal">
        <div class="modal-content">
            <div class="modal-header">
                <h2 id="preview-title">File Preview</h2>
                <button class="close-modal" id="close-preview">&times;</button>
            </div>
            <div class="file-preview">
                <img src="" alt="File preview" id="preview-image" style="display: none;">
                <div id="unsupported-file">
                    <div class="file-icon" style="font-size: 3rem; margin: 20px 0;">📄</div>
                    <p>Preview not available for this file type</p>
                </div>
            </div>
            <div class="file-actions">
                <button class="btn btn-primary" id="open-btn">Open</button>
                <button class="btn btn-outline" id="modal-download-btn">Download</button>
                <button class="btn btn-danger" id="modal-delete-btn">Delete</button>
            </div>
        </div>
    </div>


        <!-- Add this new Upload Modal -->
        <!-- Upload Modal -->
        <div class="modal" id="upload-modal">
            <div class="modal-content upload-modal-content">
                <div class="modal-header">
                    <h2>Upload Files</h2>
                    <button class="close-modal" id="close-upload-modal">&times;</button>
                </div>

                <!-- Upload form -->
                <form id="upload-form" action="upload_handler.php" method="POST" enctype="multipart/form-data">
                    <div class="upload-area" id="upload-area">
                        <div class="upload-icon">📤</div>
                        <p>Drag & drop files here or click to browse</p>
                        <input type="file" name="files[]" id="file-input" class="file-input" multiple required>
                    </div>

                    <div class="file-list" id="file-list"></div>

                    <div class="file-actions">
                        <button type="button" class="btn btn-outline" id="cancel-upload-btn">Cancel</button>
                        <button type="submit" class="btn btn-primary" id="confirm-upload-btn">Upload</button>
                    </div>
                </form>
            </div>
        </div>
        



    <!-- Group Creation Modal -->
    <div class="modal" id="group-modal">
        <div class="modal-content">
            <div class="modal-header">
                <h2>Create New Group</h2>
                <button class="close-modal" id="close-group-modal">&times;</button>
            </div>
            <div class="group-creation">
                <p>Enter a name for your group:</p>
                <input type="text" id="group-name-input" placeholder="Group name">
                <button class="btn btn-primary" id="confirm-group-btn">Create Group</button>
            </div>
        </div>
    </div>

    <script src="documents_files_module.js"></script>
</body>
</html>
<!-- upload_handler -->
