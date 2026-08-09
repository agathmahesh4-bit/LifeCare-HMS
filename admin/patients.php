<?php
// ============================================================
// patients.php - Patient Management (CRUD)
// Admin can: Add, View, Edit, Delete Patients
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

$message  = '';
$msg_type = 'success';

// ============================================================
// HANDLE: DELETE PATIENT
// ============================================================
if (isset($_GET['delete']) && is_numeric($_GET['delete'])) {
    $id = (int)$_GET['delete'];

    // Check for related appointments
    $check = mysqli_query($conn, "SELECT COUNT(*) as cnt FROM appointments WHERE patient_id = $id");
    $row   = mysqli_fetch_assoc($check);

    if ($row['cnt'] > 0) {
        $message  = "⚠️ Cannot delete patient. They have " . $row['cnt'] . " appointment(s) linked.";
        $msg_type = 'warning';
    } else {
        $delete_query = "DELETE FROM patients WHERE patient_id = $id";
        if (mysqli_query($conn, $delete_query)) {
            $message = "✅ Patient deleted successfully!";
        } else {
            $message  = "❌ Error: " . mysqli_error($conn);
            $msg_type = 'danger';
        }
    }
}

// ============================================================
// HANDLE: ADD PATIENT
// ============================================================
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['action']) && $_POST['action'] == 'add') {

    $name    = trim(mysqli_real_escape_string($conn, $_POST['name']));
    $age     = (int)$_POST['age'];
    $gender  = mysqli_real_escape_string($conn, $_POST['gender']);
    $phone   = trim(mysqli_real_escape_string($conn, $_POST['phone']));
    $address = trim(mysqli_real_escape_string($conn, $_POST['address']));

    if (empty($name) || empty($age) || empty($gender) || empty($phone) || empty($address)) {
        $message  = "⚠️ All fields are required.";
        $msg_type = 'warning';
    } elseif ($age < 1 || $age > 150) {
        $message  = "⚠️ Please enter a valid age between 1 and 150.";
        $msg_type = 'warning';
    } else {
        $insert_query = "INSERT INTO patients (name, age, gender, phone, address)
                         VALUES ('$name', $age, '$gender', '$phone', '$address')";

        if (mysqli_query($conn, $insert_query)) {
            $message = "✅ Patient '<strong>$name</strong>' added successfully!";
        } else {
            $message  = "❌ Error: " . mysqli_error($conn);
            $msg_type = 'danger';
        }
    }
}

// ============================================================
// HANDLE: EDIT PATIENT
// ============================================================
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['action']) && $_POST['action'] == 'edit') {

    $id      = (int)$_POST['patient_id'];
    $name    = trim(mysqli_real_escape_string($conn, $_POST['name']));
    $age     = (int)$_POST['age'];
    $gender  = mysqli_real_escape_string($conn, $_POST['gender']);
    $phone   = trim(mysqli_real_escape_string($conn, $_POST['phone']));
    $address = trim(mysqli_real_escape_string($conn, $_POST['address']));

    if (empty($name) || empty($age) || empty($gender) || empty($phone) || empty($address)) {
        $message  = "⚠️ All fields are required.";
        $msg_type = 'warning';
    } else {
        $update_query = "UPDATE patients
                         SET name='$name', age=$age, gender='$gender', phone='$phone', address='$address'
                         WHERE patient_id = $id";

        if (mysqli_query($conn, $update_query)) {
            $message = "✅ Patient '<strong>$name</strong>' updated successfully!";
        } else {
            $message  = "❌ Error: " . mysqli_error($conn);
            $msg_type = 'danger';
        }
    }
}

// ---- Fetch all patients ----
$patients = mysqli_query($conn, "SELECT * FROM patients ORDER BY patient_id DESC");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Patient Management | LifeCare HMS</title>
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
            <li><a href="doctors.php">👨‍⚕️ Doctors</a></li>
            <li><a href="patients.php" class="active">🧑‍🤝‍🧑 Patients</a></li>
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
            <li><a href="doctors.php"><span class="nav-icon">👨‍⚕️</span> Doctors</a></li>
            <li><a href="patients.php" class="active"><span class="nav-icon">🧑‍🤝‍🧑</span> Patients</a></li>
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
                    <span>Patient Management</span>
                </div>
                <h1>🧑‍🤝‍🧑 Patient Management</h1>
                <p>Add, view, edit, and delete patient records</p>
            </div>
            <button onclick="openModal('addPatientModal')" class="btn btn-success">
                ➕ Add New Patient
            </button>
        </div>

        <!-- Alert Message -->
        <?php if (!empty($message)): ?>
            <div class="alert alert-<?php echo $msg_type; ?>"><?php echo $message; ?></div>
        <?php endif; ?>

        <!-- ====== PATIENTS TABLE ====== -->
        <div class="table-card fade-in">
            <div class="table-card-header">
                <h3>📋 All Patients (<?php echo mysqli_num_rows($patients); ?>)</h3>
                <button onclick="openModal('addPatientModal')" class="btn btn-success btn-sm">+ Add Patient</button>
            </div>

            <div class="table-wrapper">
                <?php if (mysqli_num_rows($patients) > 0): ?>
                    <table>
                        <thead>
                            <tr>
                                <th>Patient ID</th>
                                <th>Name</th>
                                <th>Age</th>
                                <th>Gender</th>
                                <th>Phone</th>
                                <th>Address</th>
                                <th>Registered</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php while ($patient = mysqli_fetch_assoc($patients)): ?>
                                <tr>
                                    <td>#<?php echo $patient['patient_id']; ?></td>
                                    <td>👤 <?php echo htmlspecialchars($patient['name']); ?></td>
                                    <td><?php echo $patient['age']; ?> yrs</td>
                                    <td>
                                        <?php
                                        // Show gender badge with appropriate color
                                        if ($patient['gender'] == 'Male') {
                                            echo '<span class="badge badge-primary">♂ Male</span>';
                                        } elseif ($patient['gender'] == 'Female') {
                                            echo '<span class="badge badge-teal">♀ Female</span>';
                                        } else {
                                            echo '<span class="badge badge-warning">⚧ Other</span>';
                                        }
                                        ?>
                                    </td>
                                    <td>📞 <?php echo htmlspecialchars($patient['phone']); ?></td>
                                    <td style="max-width:160px; white-space:nowrap; overflow:hidden; text-overflow:ellipsis;"
                                        title="<?php echo htmlspecialchars($patient['address']); ?>">
                                        <?php echo htmlspecialchars($patient['address']); ?>
                                    </td>
                                    <td><?php echo date('d M Y', strtotime($patient['created_at'])); ?></td>
                                    <td style="white-space:nowrap;">
                                        <!-- Edit button -->
                                        <button
                                            onclick="openEditModal(
                                                '<?php echo $patient['patient_id']; ?>',
                                                '<?php echo addslashes($patient['name']); ?>',
                                                '<?php echo $patient['age']; ?>',
                                                '<?php echo $patient['gender']; ?>',
                                                '<?php echo addslashes($patient['phone']); ?>',
                                                '<?php echo addslashes($patient['address']); ?>'
                                            )"
                                            class="btn btn-warning btn-sm">
                                            ✏️ Edit
                                        </button>
                                        <!-- Delete button -->
                                        <a href="?delete=<?php echo $patient['patient_id']; ?>"
                                           class="btn btn-danger btn-sm"
                                           onclick="return confirm('⚠️ Delete patient <?php echo addslashes($patient['name']); ?>?')">
                                            🗑️ Delete
                                        </a>
                                    </td>
                                </tr>
                            <?php endwhile; ?>
                        </tbody>
                    </table>
                <?php else: ?>
                    <div class="empty-state">
                        <div class="empty-icon">🧑‍🤝‍🧑</div>
                        <p>No patients found. <a href="#" onclick="openModal('addPatientModal')">Add the first patient</a></p>
                    </div>
                <?php endif; ?>
            </div>
        </div>

    </main>
</div>

<!-- ============================================================
     MODAL: ADD PATIENT
     ============================================================ -->
<div class="modal-overlay" id="addPatientModal">
    <div class="modal">
        <div class="modal-header">
            <h3>➕ Add New Patient</h3>
            <button class="modal-close" onclick="closeModal('addPatientModal')">✕</button>
        </div>

        <form method="POST" action="patients.php">
            <input type="hidden" name="action" value="add">

            <div class="form-group">
                <label for="add_name">👤 Patient Name</label>
                <input type="text" id="add_name" name="name" class="form-control"
                       placeholder="e.g. Ramesh Gupta" required>
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label for="add_age">🎂 Age</label>
                    <input type="number" id="add_age" name="age" class="form-control"
                           placeholder="e.g. 35" min="1" max="150" required>
                </div>
                <div class="form-group">
                    <label for="add_gender">⚧ Gender</label>
                    <select id="add_gender" name="gender" class="form-control" required>
                        <option value="">-- Select --</option>
                        <option value="Male">♂ Male</option>
                        <option value="Female">♀ Female</option>
                        <option value="Other">⚧ Other</option>
                    </select>
                </div>
            </div>

            <div class="form-group">
                <label for="add_phone">📞 Phone</label>
                <input type="text" id="add_phone" name="phone" class="form-control"
                       placeholder="10-digit mobile number" maxlength="15" required>
            </div>

            <div class="form-group">
                <label for="add_address">📍 Address</label>
                <textarea id="add_address" name="address" class="form-control"
                          placeholder="Full home address..." required></textarea>
            </div>

            <div class="modal-footer">
                <button type="button" class="btn btn-outline" onclick="closeModal('addPatientModal')">Cancel</button>
                <button type="submit" class="btn btn-success">💾 Save Patient</button>
            </div>
        </form>
    </div>
</div>

<!-- ============================================================
     MODAL: EDIT PATIENT
     ============================================================ -->
<div class="modal-overlay" id="editPatientModal">
    <div class="modal">
        <div class="modal-header">
            <h3>✏️ Edit Patient</h3>
            <button class="modal-close" onclick="closeModal('editPatientModal')">✕</button>
        </div>

        <form method="POST" action="patients.php">
            <input type="hidden" name="action" value="edit">
            <input type="hidden" name="patient_id" id="edit_patient_id">

            <div class="form-group">
                <label for="edit_name">👤 Patient Name</label>
                <input type="text" id="edit_name" name="name" class="form-control" required>
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label for="edit_age">🎂 Age</label>
                    <input type="number" id="edit_age" name="age" class="form-control" min="1" max="150" required>
                </div>
                <div class="form-group">
                    <label for="edit_gender">⚧ Gender</label>
                    <select id="edit_gender" name="gender" class="form-control" required>
                        <option value="">-- Select --</option>
                        <option value="Male">♂ Male</option>
                        <option value="Female">♀ Female</option>
                        <option value="Other">⚧ Other</option>
                    </select>
                </div>
            </div>

            <div class="form-group">
                <label for="edit_phone">📞 Phone</label>
                <input type="text" id="edit_phone" name="phone" class="form-control" maxlength="15" required>
            </div>

            <div class="form-group">
                <label for="edit_address">📍 Address</label>
                <textarea id="edit_address" name="address" class="form-control" required></textarea>
            </div>

            <div class="modal-footer">
                <button type="button" class="btn btn-outline" onclick="closeModal('editPatientModal')">Cancel</button>
                <button type="submit" class="btn btn-warning">💾 Update Patient</button>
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

<!-- ====== JAVASCRIPT ====== -->
<script>
    function openModal(id)  { document.getElementById(id).classList.add('active'); }
    function closeModal(id) { document.getElementById(id).classList.remove('active'); }

    // Pre-fill edit modal with existing patient data
    function openEditModal(id, name, age, gender, phone, address) {
        document.getElementById('edit_patient_id').value = id;
        document.getElementById('edit_name').value        = name;
        document.getElementById('edit_age').value         = age;
        document.getElementById('edit_phone').value       = phone;
        document.getElementById('edit_address').value     = address;

        // Set gender dropdown
        var genderSelect = document.getElementById('edit_gender');
        for (var i = 0; i < genderSelect.options.length; i++) {
            if (genderSelect.options[i].value === gender) {
                genderSelect.selectedIndex = i;
                break;
            }
        }

        openModal('editPatientModal');
    }

    // Close modal on outside click
    document.querySelectorAll('.modal-overlay').forEach(function(o) {
        o.addEventListener('click', function(e) {
            if (e.target === o) o.classList.remove('active');
        });
    });

    <?php if (isset($_GET['action']) && $_GET['action'] == 'add'): ?>
        window.onload = function() { openModal('addPatientModal'); };
    <?php endif; ?>
</script>

</body>
</html>
