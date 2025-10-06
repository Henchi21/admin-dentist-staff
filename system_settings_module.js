// Switch between Account/Display tabs
const tabs = document.querySelectorAll(".category-tab");
const contentSections = document.querySelectorAll(".content-section");

tabs.forEach(tab => {
    tab.addEventListener("click", () => {
        tabs.forEach(t => t.classList.remove("active"));
        contentSections.forEach(s => s.classList.remove("active"));

        tab.classList.add("active");
        const target = tab.getAttribute("data-target");
        document.getElementById(target).classList.add("active");
    });
});

// Admin/Dentist Toggle
const adminBtn = document.getElementById("adminBtn");
const dentistBtn = document.getElementById("dentistBtn");
const adminForm = document.getElementById("adminForm");
const dentistForm = document.getElementById("dentistForm");
const adminSection = document.querySelector('.admin-section-container');
const staffBtn = document.getElementById("staffBtn");
const staffForm = document.getElementById("staffForm");

adminBtn.addEventListener("click", (e) => {
    e.preventDefault();
    adminBtn.classList.add("active");
    dentistBtn.classList.remove("active");
    staffBtn.classList.remove("active");
    if (adminSection) adminSection.style.display = "block";
    dentistForm.style.display = "none";
    staffForm.style.display = "none";
});

dentistBtn.addEventListener("click", (e) => {
    e.preventDefault();
    dentistBtn.classList.add("active");
    adminBtn.classList.remove("active");
    staffBtn.classList.remove("active");
    if (adminSection) adminSection.style.display = "none";
    dentistForm.style.display = "block";
    staffForm.style.display = "none";
});

staffBtn.addEventListener("click", (e) => {
    e.preventDefault();
    staffBtn.classList.add("active");
    adminBtn.classList.remove("active");
    dentistBtn.classList.remove("active");
    if (adminSection) adminSection.style.display = "none";
    dentistForm.style.display = "none";
    staffForm.style.display = "block";
});

// Dark Mode Toggle
const darkModeToggle = document.getElementById("darkModeToggle");
darkModeToggle.addEventListener("change", () => {
    document.body.setAttribute("data-theme", darkModeToggle.checked ? "dark" : "light");
    localStorage.setItem("darkMode", darkModeToggle.checked);
});

// Font Size Control
const fontSize = document.getElementById("fontSize");
const fontSizeValue = document.getElementById("fontSizeValue");

fontSize.addEventListener("input", () => {
    const size = fontSize.value + "px";
    document.body.style.fontSize = size;
    fontSizeValue.textContent = size;
    localStorage.setItem("fontSize", fontSize.value);
});

// Password Form Submit
document.getElementById("passwordForm").addEventListener("submit", async (e) => {
    e.preventDefault();

    const current = document.getElementById("currentPassword").value;
    const newPass = document.getElementById("newPassword").value;
    const confirm = document.getElementById("confirmPassword").value;

    const formData = new FormData();
    formData.append("currentPassword", current);
    formData.append("newPassword", newPass);
    formData.append("confirmPassword", confirm);

    try {
        const response = await fetch("update_password.php", {
            method: "POST",
            body: formData
        });

        const result = await response.json();
        
if (result.success) {
    alert("✅ Please check your email to click the change password.");
} else {
    alert("❌ " + result.error);
}
    } catch (err) {
        alert("❌ Server error: " + err.message);
    }
});

// Modernize Date of Birth input and auto-compute age
document.addEventListener("DOMContentLoaded", () => {
    const dentistDOB = document.getElementById("dentistDOB");
    const dentistAge = document.getElementById("dentistAge");
    if (dentistDOB) {
        // Set max date to today
        dentistDOB.max = new Date().toISOString().split("T")[0];

        dentistDOB.addEventListener("input", function() {
            const dob = new Date(this.value);
            if (!isNaN(dob)) {
                const today = new Date();
                let age = today.getFullYear() - dob.getFullYear();
                const m = today.getMonth() - dob.getMonth();
                if (m < 0 || (m === 0 && today.getDate() < dob.getDate())) {
                    age--;
                }
                dentistAge.value = age > 0 ? age : "";
            } else {
                dentistAge.value = "";
            }
        });
    }
});

// Load saved settings
document.addEventListener("DOMContentLoaded", () => {
    // Dark Mode
    const savedDarkMode = localStorage.getItem("darkMode") === "true";
    darkModeToggle.checked = savedDarkMode;
    document.body.setAttribute("data-theme", savedDarkMode ? "dark" : "light");

    // Font Size
    const savedFontSize = localStorage.getItem("fontSize");
    if (savedFontSize) {
        fontSize.value = savedFontSize;
        document.body.style.fontSize = savedFontSize + "px";
        fontSizeValue.textContent = savedFontSize + "px";
    }
});

document.getElementById("dentistForm").addEventListener("submit", async function(e) {
    e.preventDefault();

    const firstName = document.getElementById("dentistFirstName").value;
    const lastName = document.getElementById("dentistLastName").value;
    const email = document.getElementById("dentistEmail").value;
    const sex = document.getElementById("dentistSex").value;
    const dob = document.getElementById("dentistDOB").value;
    const age = document.getElementById("dentistAge").value;
    const license = document.getElementById("dentistLicense").value;

    // Get checked specializations
    const specialization = Array.from(document.querySelectorAll('input[name="specialization"]:checked')).map(cb => cb.value);

    // Get availability
    const availability = [];
    document.querySelectorAll('.availability-row').forEach(row => {
        const dayCb = row.querySelector('input[type="checkbox"]');
        if (dayCb.checked) {
            const from = row.querySelector('.avail-from').value;
            const to = row.querySelector('.avail-to').value;
            availability.push({ day: dayCb.value, from, to });
        }
    });

    const formData = new FormData();
    formData.append("firstName", firstName);
    formData.append("lastName", lastName);
    formData.append("email", email);
    formData.append("sex", sex);
    formData.append("dob", dob);
    formData.append("age", age);
    formData.append("license", license);
    specialization.forEach(s => formData.append("specialization[]", s));
    formData.append("availability", JSON.stringify(availability));

    try {
        const response = await fetch("add_dentist.php", {
            method: "POST",
            body: formData
        });
        const result = await response.json();
        if (result.success) {
            alert("Dentist added successfully!");
            this.reset();
        } else {
            alert("Error: " + result.error);
        }
    } catch (err) {
        alert("Server error: " + err.message);
    }
});

document.addEventListener('DOMContentLoaded', function() {
    // Admin age auto-compute
    var dobInput = document.getElementById('adminDateOfBirth');
    var ageInput = document.getElementById('adminAge');
    if (dobInput && ageInput) {
        dobInput.addEventListener('change', function() {
            var dobValue = dobInput.value;
            if (dobValue) {
                var dobDate = new Date(dobValue);
                var today = new Date();
                var age = today.getFullYear() - dobDate.getFullYear();
                var m = today.getMonth() - dobDate.getMonth();
                if (m < 0 || (m === 0 && today.getDate() < dobDate.getDate())) {
                    age--;
                }
                ageInput.value = age;
            } else {
                ageInput.value = '';
            }
        });
    }
    // Dentist age auto-compute
    var dentistDOB = document.getElementById('dentistDateOfBirth');
    var dentistAge = document.getElementById('dentistAge');
    if (dentistDOB && dentistAge) {
        dentistDOB.max = new Date().toISOString().split("T")[0];
        dentistDOB.addEventListener('input', function() {
            var dob = new Date(this.value);
            if (!isNaN(dob)) {
                var today = new Date();
                var age = today.getFullYear() - dob.getFullYear();
                var m = today.getMonth() - dob.getMonth();
                if (m < 0 || (m === 0 && today.getDate() < dob.getDate())) {
                    age--;
                }
                dentistAge.value = age > 0 ? age : "";
            } else {
                dentistAge.value = "";
            }
        });
    }
    // Admin Edit Button Toggle
    var editBtn = document.getElementById('editAdminBtn');
    var adminFields = [
        document.getElementById('adminFirstName'),
        document.getElementById('adminLastName'),
        document.getElementById('adminPhone'),
        document.getElementById('adminDateOfBirth'),
        document.getElementById('adminSex')
    ];
    if (editBtn) {
        editBtn.addEventListener('click', async function() {
            if (editBtn.textContent === 'Edit') {
                adminFields.forEach(f => f.disabled = false);
                editBtn.textContent = 'Save';
            } else {
                // On Save: send AJAX to update_admin_profile.php
                const data = new FormData();
                data.append('firstName', adminFields[0].value);
                data.append('lastName', adminFields[1].value);
                data.append('phone', adminFields[2].value);
                data.append('date_of_birth', adminFields[3].value);
                data.append('sex', adminFields[4].value);
                try {
                    const response = await fetch('update_admin_profile.php', {
                        method: 'POST',
                        body: data
                    });
                    const result = await response.json();
                    if (result.success) {
                        adminFields.forEach(f => f.disabled = true);
                        editBtn.textContent = 'Edit';
                        alert('Profile updated successfully!');
                    } else {
                        alert('Error: ' + (result.error || 'Could not update profile.'));
                    }
                } catch (err) {
                    alert('Server error: ' + err.message);
                }
            }
        });
    }
});

// Staff Date of Birth auto-compute age
function setupStaffAgeAutoCompute() {
    const staffDOB = document.getElementById('staffDateOfBirth');
    const staffAge = document.getElementById('staffAge');
    if (staffDOB && staffAge) {
        staffDOB.max = new Date().toISOString().split("T")[0];
        staffDOB.addEventListener('input', function() {
            const dob = new Date(this.value);
            if (!isNaN(dob)) {
                const today = new Date();
                let age = today.getFullYear() - dob.getFullYear();
                const m = today.getMonth() - dob.getMonth();
                if (m < 0 || (m === 0 && today.getDate() < dob.getDate())) {
                    age--;
                }
                staffAge.value = age > 0 ? age : "";
            } else {
                staffAge.value = "";
            }
        });
    }
}
document.addEventListener('DOMContentLoaded', setupStaffAgeAutoCompute);

// Staff Form Submission (add this if not present)
document.getElementById("staffForm").addEventListener("submit", async function(e) {
    e.preventDefault();

    const firstName = document.getElementById("staffFirstName").value;
    const lastName = document.getElementById("staffLastName").value;
    const email = document.getElementById("staffEmail").value;
    const phone = document.getElementById("staffPhone").value;
    const sex = document.getElementById("staffSex").value;
    const dob = document.getElementById("staffDateOfBirth").value;
    const age = document.getElementById("staffAge").value;
    const role = document.getElementById("staffRole").value;

    const formData = new FormData();
    formData.append("firstName", firstName);
    formData.append("lastName", lastName);
    formData.append("email", email);
    formData.append("phone", phone);
    formData.append("sex", sex);
    formData.append("dob", dob);
    formData.append("age", age);
    formData.append("role", role);

    try {
        const response = await fetch("add_staff.php", {
            method: "POST",
            body: formData
        });
        const result = await response.json();
        if (result.success) {
            alert("Staff added successfully!");
            this.reset();
        } else {
            alert("Error: " + result.error);
        }
    } catch (err) {
        alert("Server error: " + err.message);
    }
});


