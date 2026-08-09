<?php
// ============================================================
// doctors.php - Doctor Management (CRUD)
// Admin can: Add, View, Edit, Delete Doctors
// Project: Hospital Management System
// BCA Semester-5 College Project
// ============================================================

session_start();    // Start session

// ---- Session Check ----
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header("Location: ../login.php");
    exit();
}

require_once '../includes/db.php';  // Database connection

$message = '';  // Message to show after operations
$msg_type = 'success';

// ============================================================
// HANDLE: DELETE DOCTOR
// ============================================================
if (isset($_GET['delete']) && is_numeric($_GET['delete'])) {
    $id = (int)$_GET['delete'];

    // Check if doctor has appointments before deleting
    $check = mysqli_query($conn, "SELECT COUNT(*) as cnt FROM appointments WHERE doctor_id = $id");
    $row   = mysqli_fetch_assoc($check);

    if ($row['cnt'] > 0) {
        $message  = "⚠️ Cannot delete doctor. They have " . $row['cnt'] . " appointment(s) scheduled.";
        $msg_type = 'warning';
    } else {
        // Safe to delete
        $delete_query = "DELETE FROM doctors WHERE doctor_id = $id";
        if (mysqli_query($conn, $delete_query)) {
            $message = "✅ Doctor deleted successfully!";
        } else {
            $message  = "❌ Error deleting doctor: " . mysqli_error($conn);
            $msg_type = 'danger';
        }
    }
}

// ============================================================
// HANDLE: ADD DOCTOR (Form Submission)
// ============================================================
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['action']) && $_POST['action'] == 'add') {

    // Sanitize and get form data
    $name       = trim(mysqli_real_escape_string($conn, $_POST['name']));
    $department = trim(mysqli_real_escape_string($conn, $_POST['department']));
    $phone      = trim(mysqli_real_escape_string($conn, $_POST['phone']));
    $email      = trim(mysqli_real_escape_string($conn, $_POST['email']));

    // Basic validation
    if (empty($name) || empty($department) || empty($phone) || empty($email)) {
        $message  = "⚠️ All fields are required.";
        $msg_type = 'warning';
    } else {
        // Insert into database
        $insert_query = "INSERT INTO doctors (name, department, phone, email)
                         VALUES ('$name', '$department', '$phone', '$email')";

        if (mysqli_query($conn, $insert_query)) {
            $message = "✅ Doctor '<strong>$name</strong>' added successfully!";
        } else {
            $message  = "❌ Error adding doctor: " . mysqli_error($conn);
            $msg_type = 'danger';
        }
    }
}

// ============================================================
// HANDLE: EDIT DOCTOR (Form Submission)
// ============================================================
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['action']) && $_POST['action'] == 'edit') {

    $id         = (int)$_POST['doctor_id'];
    $name       = trim(mysqli_real_escape_string($conn, $_POST['name']));
    $department = trim(mysqli_real_escape_string($conn, $_POST['department']));
    $phone      = trim(mysqli_real_escape_string($conn, $_POST['phone']));
    $email      = trim(mysqli_real_escape_string($conn, $_POST['email']));

    if (empty($name) || empty($department) || empty($phone) || empty($email)) {
        $message  = "⚠️ All fields are required for update.";
        $msg_type = 'warning';
    } else {
        // Update query
        $update_query = "UPDATE doctors
                         SET name='$name', department='$department', phone='$phone', email='$email'
                         WHERE doctor_id = $id";

        if (mysqli_query($conn, $update_query)) {
            $message = "✅ Doctor '<strong>$name</strong>' updated successfully!";
        } else {
            $message  = "❌ Error updating doctor: " . mysqli_error($conn);
            $msg_type = 'danger';
        }
    }
}

// ---- Fetch all doctors for display ----
$doctors = mysqli_query($conn, "SELECT * FROM doctors ORDER BY doctor_id DESC");

// ---- Fetch specific doctor for editing (if edit requested) ----
$edit_doctor = null;
if (isset($_GET['edit']) && is_numeric($_GET['edit'])) {
    $edit_id     = (int)$_GET['edit'];
    $edit_result = mysqli_query($conn, "SELECT * FROM doctors WHERE doctor_id = $edit_id");
    $edit_doctor = mysqli_fetch_assoc($edit_result);
}

// List of departments for dropdown
$departments = [
    'Cardiology', 'Neurology', 'Orthopedics', 'Pediatrics',
    'General Medicine', 'Emergency', 'Radiology', 'Surgery',
    'Gynecology', 'Dermatology', 'ENT', 'Ophthalmology',
    'Psychiatry', 'Oncology', 'Nephrology', 'Urology'
];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Doctor Management | LifeCare HMS</title>
    <link rel="stylesheet" href="../css/style.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
</head>
<body>

<!-- ====== NAVBAR ====== -->
<nav class="navbar">
    <div class="container">
        <a href="../index.php" class="navbar-brand">
            <div class="logo-icon">🏥</div>
            <div>
                <div>LifeCare Hospital</div>
                <div style="font-size:.7rem; opacity:.75; font-weight:400;">Admin Panel</div>
            </div>
        </a>
        <ul class="nav-links">
            <li><a href="../index.php">🏠 Home</a></li>
            <li><a href="dashboard.php">📊 Dashboard</a></li>
            <li><a href="doctors.php" class="active">👨‍⚕️ Doctors</a></li>
            <li><a href="patients.php">🧑‍🤝‍🧑 Patients</a></li>
            <li><a href="appointments.php">📅 Appointments</a></li>
            <li><a href="../logout.php" style="background:rgba(255,100,100,0.2); color:rgba(255,200,200,0.9);">🚪 Logout</a></li>
        </ul>
    </div>
</nav>

<!-- ====== ADMIN LAYOUT ====== -->
<div class="admin-wrapper">

    <!-- ---- SIDEBAR ---- -->
    <aside class="sidebar">
        <div class="sidebar-logo">
            <div style="font-size:2rem;">🏥</div>
            <div class="logo-text">Admin Panel</div>
            <div class="logo-sub">LifeCare HMS</div>
        </div>
        <ul class="sidebar-nav">
            <li><a href="dashboard.php"><span class="nav-icon">📊</span> Dashboard</a></li>
            <li><a href="doctors.php" class="active"><span class="nav-icon">👨‍⚕️</span> Doctors</a></li>
            <li><a href="patients.php"><span class="nav-icon">🧑‍🤝‍🧑</span> Patients</a></li>
            <li><a href="appointments.php"><span class="nav-icon">📅</span> Appointments</a></li>
            <li style="margin-top:20px; border-top:1px solid rgba(255,255,255,0.15); padding-top:20px;">
                <a href="../logout.php" style="color:rgba(255,180,180,0.85);"><span class="nav-icon">🚪</span> Logout</a>
            </li>
        </ul>
    </aside>

    <!-- ---- MAIN CONTENT ---- -->
    <main class="admin-content">

        <!-- Page Header -->
        <div class="page-header">
            <div class="page-title">
                <div class="breadcrumb">
                    <a href="dashboard.php">Dashboard</a>
                    <span>›</span>
                    <span>Doctor Management</span>
                </div>
                <h1>👨‍⚕️ Doctor Management</h1>
                <p>Add, view, edit, and delete doctor records</p>
            </div>
            <button onclick="openModal('addDoctorModal')" class="btn btn-primary">
                ➕ Add New Doctor
            </button>
        </div>

        <!-- Alert Message -->
        <?php if (!empty($message)): ?>
            <div class="alert alert-<?php echo $msg_type; ?>"><?php echo $message; ?></div>
        <?php endif; ?>

        <!-- ====== DOCTORS TABLE ====== -->
        <div class="table-card fade-in">
            <div class="table-card-header">
                <h3>📋 All Doctors (<?php echo mysqli_num_rows($doctors); ?>)</h3>
                <button onclick="openModal('addDoctorModal')" class="btn btn-primary btn-sm">+ Add Doctor</button>
            </div>

            <div class="table-wrapper">
                <?php if (mysqli_num_rows($doctors) > 0): ?>
                    <table>
                        <thead>
                            <tr>
                                <th>Doctor ID</th>
                                <th>Name</th>
                                <th>Department</th>
                                <th>Phone</th>
                                <th>Email</th>
                                <th>Added On</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php while ($doctor = mysqli_fetch_assoc($doctors)): ?>
                                <tr>
                                    <td>#<?php echo $doctor['doctor_id']; ?></td>
                                    <td>👨‍⚕️ <?php echo htmlspecialchars($doctor['name']); ?></td>
                                    <td>
                                        <span class="badge badge-teal"><?php echo htmlspecialchars($doctor['department']); ?></span>
                                    </td>
                                    <td>📞 <?php echo htmlspecialchars($doctor['phone']); ?></td>
                                    <td>✉️ <?php echo htmlspecialchars($doctor['email']); ?></td>
                                    <td><?php echo date('d M Y', strtotime($doctor['created_at'])); ?></td>
                                    <td style="white-space:nowrap;">
                                        <!-- Edit Button - Opens modal with pre-filled data -->
                                        <button
                                            onclick="openEditModal(
                                                '<?php echo $doctor['doctor_id']; ?>',
                                                '<?php echo addslashes($doctor['name']); ?>',
                                                '<?php echo addslashes($doctor['department']); ?>',
                                                '<?php echo addslashes($doctor['phone']); ?>',
                                                '<?php echo addslashes($doctor['email']); ?>'
                                            )"
                                            class="btn btn-warning btn-sm">
                                            ✏️ Edit
                                        </button>
                                        <!-- Delete Button with confirmation -->
                                        <a href="?delete=<?php echo $doctor['doctor_id']; ?>"
                                           class="btn btn-danger btn-sm"
                                           onclick="return confirm('⚠️ Are you sure you want to delete Dr. <?php echo addslashes($doctor['name']); ?>?')">
                                            🗑️ Delete
                                        </a>
                                    </td>
                                </tr>
                            <?php endwhile; ?>
                        </tbody>
                    </table>
                <?php else: ?>
                    <div class="empty-state">
                        <div class="empty-icon">👨‍⚕️</div>
                        <p>No doctors found. <a href="#" onclick="openModal('addDoctorModal')">Add the first doctor</a></p>
                    </div>
                <?php endif; ?>
            </div>
        </div>

    </main>
</div>

<!-- ============================================================
     MODAL: ADD DOCTOR
     ============================================================ -->
<div class="modal-overlay" id="addDoctorModal">
    <div class="modal">
        <div class="modal-header">
            <h3>➕ Add New Doctor</h3>
            <button class="modal-close" onclick="closeModal('addDoctorModal')">✕</button>
        </div>

        <form method="POST" action="doctors.php">
            <input type="hidden" name="action" value="add">

            <div class="form-group">
                <label for="add_name">👨‍⚕️ Doctor Name</label>
                <input type="text" id="add_name" name="name" class="form-control"
                       placeholder="e.g. Dr. Rajesh Sharma" required>
            </div>

            <div class="form-group">
                <label for="add_dept">🏥 Department</label>
                <select id="add_dept" name="department" class="form-control" required>
                    <option value="">-- Select Department --</option>
                    <?php foreach ($departments as $dept): ?>
                        <option value="<?php echo $dept; ?>"><?php echo $dept; ?></option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label for="add_phone">📞 Phone</label>
                    <input type="text" id="add_phone" name="phone" class="form-control"
                           placeholder="10-digit number" maxlength="15" required>
                </div>
                <div class="form-group">
                    <label for="add_email">✉️ Email</label>
                    <input type="email" id="add_email" name="email" class="form-control"
                           placeholder="doctor@hospital.com" required>
                </div>
            </div>

            <div class="modal-footer">
                <button type="button" class="btn btn-outline" onclick="closeModal('addDoctorModal')">Cancel</button>
                <button type="submit" class="btn btn-primary">💾 Save Doctor</button>
            </div>
        </form>
    </div>
</div>

<!-- ============================================================
     MODAL: EDIT DOCTOR
     ============================================================ -->
<div class="modal-overlay" id="editDoctorModal">
    <div class="modal">
        <div class="modal-header">
            <h3>✏️ Edit Doctor</h3>
            <button class="modal-close" onclick="closeModal('editDoctorModal')">✕</button>
        </div>

        <form method="POST" action="doctors.php">
            <input type="hidden" name="action" value="edit">
            <input type="hidden" name="doctor_id" id="edit_doctor_id">

            <div class="form-group">
                <label for="edit_name">👨‍⚕️ Doctor Name</label>
                <input type="text" id="edit_name" name="name" class="form-control" required>
            </div>

            <div class="form-group">
                <label for="edit_dept">🏥 Department</label>
                <select id="edit_dept" name="department" class="form-control" required>
                    <option value="">-- Select Department --</option>
                    <?php foreach ($departments as $dept): ?>
                        <option value="<?php echo $dept; ?>"><?php echo $dept; ?></option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label for="edit_phone">📞 Phone</label>
                    <input type="text" id="edit_phone" name="phone" class="form-control" maxlength="15" required>
                </div>
                <div class="form-group">
                    <label for="edit_email">✉️ Email</label>
                    <input type="email" id="edit_email" name="email" class="form-control" required>
                </div>
            </div>

            <div class="modal-footer">
                <button type="button" class="btn btn-outline" onclick="closeModal('editDoctorModal')">Cancel</button>
                <button type="submit" class="btn btn-warning">💾 Update Doctor</button>
            </div>
        </form>
    </div>
</div>

<!-- ====== FOOTER ====== -->
<footer class="site-footer">
    <div class="container">
        <p>&copy; <?php echo date('Y'); ?> <strong>LifeCare Hospital Management System</strong> | BCA Semester-5 Project</p>
    </div>
</footer>

<!-- ====== JAVASCRIPT for Modals ====== -->
<script>
    // Open a modal by ID
    function openModal(modalId) {
        document.getElementById(modalId).classList.add('active');
    }

    // Close a modal by ID
    function closeModal(modalId) {
        document.getElementById(modalId).classList.remove('active');
    }

    // Open edit modal and populate fields with doctor data
    function openEditModal(id, name, department, phone, email) {
        document.getElementById('edit_doctor_id').value = id;
        document.getElementById('edit_name').value       = name;
        document.getElementById('edit_phone').value      = phone;
        document.getElementById('edit_email').value      = email;

        // Set the select dropdown value
        var deptSelect = document.getElementById('edit_dept');
        for (var i = 0; i < deptSelect.options.length; i++) {
            if (deptSelect.options[i].value === department) {
                deptSelect.selectedIndex = i;
                break;
            }
        }

        openModal('editDoctorModal');
    }

    // Close modal when clicking outside it
    document.querySelectorAll('.modal-overlay').forEach(function(overlay) {
        overlay.addEventListener('click', function(e) {
            if (e.target === overlay) {
                overlay.classList.remove('active');
            }
        });
    });

    // Auto-open edit modal if coming from edit link
    <?php if (isset($_GET['action']) && $_GET['action'] == 'add'): ?>
        window.onload = function() { openModal('addDoctorModal'); };
    <?php endif; ?>
</script>

</body>
</html>
