<?php
// ============================================================
// appointments.php - Appointment Management (CRUD)
// Admin can: Add, View, Edit, Delete Appointments
// Project: Hospital Management System
// BCA Semester-5 College Project
// ============================================================

session_start();

// ---- Session Check ----
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header("Location: ../login.php");
    exit();
}

require_once '../includes/db.php';

$message  = '';
$msg_type = 'success';

// ============================================================
// HANDLE: DELETE APPOINTMENT
// ============================================================
if (isset($_GET['delete']) && is_numeric($_GET['delete'])) {
    $id           = (int)$_GET['delete'];
    $delete_query = "DELETE FROM appointments WHERE appointment_id = $id";

    if (mysqli_query($conn, $delete_query)) {
        $message = "✅ Appointment deleted successfully!";
    } else {
        $message  = "❌ Error: " . mysqli_error($conn);
        $msg_type = 'danger';
    }
}

// ============================================================
// HANDLE: ADD APPOINTMENT
// ============================================================
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['action']) && $_POST['action'] == 'add') {

    $patient_id = (int)$_POST['patient_id'];
    $doctor_id  = (int)$_POST['doctor_id'];
    $date       = mysqli_real_escape_string($conn, $_POST['appointment_date']);
    $time       = mysqli_real_escape_string($conn, $_POST['appointment_time']);
    $status     = mysqli_real_escape_string($conn, $_POST['status']);

    if (empty($patient_id) || empty($doctor_id) || empty($date) || empty($time)) {
        $message  = "⚠️ All fields are required.";
        $msg_type = 'warning';
    } else {
        // Check for duplicate appointment (same doctor, same date & time)
        $check_dup = mysqli_query($conn, "SELECT appointment_id FROM appointments
                                          WHERE doctor_id=$doctor_id AND appointment_date='$date' AND appointment_time='$time'");

        if (mysqli_num_rows($check_dup) > 0) {
            $message  = "⚠️ This doctor already has an appointment at the same date and time.";
            $msg_type = 'warning';
        } else {
            $insert_query = "INSERT INTO appointments (patient_id, doctor_id, appointment_date, appointment_time, status)
                             VALUES ($patient_id, $doctor_id, '$date', '$time', '$status')";

            if (mysqli_query($conn, $insert_query)) {
                $message = "✅ Appointment booked successfully!";
            } else {
                $message  = "❌ Error: " . mysqli_error($conn);
                $msg_type = 'danger';
            }
        }
    }
}

// ============================================================
// HANDLE: EDIT APPOINTMENT
// ============================================================
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['action']) && $_POST['action'] == 'edit') {

    $appt_id    = (int)$_POST['appointment_id'];
    $patient_id = (int)$_POST['patient_id'];
    $doctor_id  = (int)$_POST['doctor_id'];
    $date       = mysqli_real_escape_string($conn, $_POST['appointment_date']);
    $time       = mysqli_real_escape_string($conn, $_POST['appointment_time']);
    $status     = mysqli_real_escape_string($conn, $_POST['status']);

    if (empty($patient_id) || empty($doctor_id) || empty($date) || empty($time)) {
        $message  = "⚠️ All fields are required.";
        $msg_type = 'warning';
    } else {
        $update_query = "UPDATE appointments
                         SET patient_id=$patient_id, doctor_id=$doctor_id,
                             appointment_date='$date', appointment_time='$time', status='$status'
                         WHERE appointment_id = $appt_id";

        if (mysqli_query($conn, $update_query)) {
            $message = "✅ Appointment updated successfully!";
        } else {
            $message  = "❌ Error: " . mysqli_error($conn);
            $msg_type = 'danger';
        }
    }
}

// ---- Fetch all appointments with patient & doctor names (JOIN) ----
$appointments_query = "
    SELECT a.appointment_id, a.appointment_date, a.appointment_time, a.status,
           a.patient_id, a.doctor_id,
           p.name AS patient_name,
           d.name AS doctor_name,
           d.department
    FROM appointments a
    JOIN patients p ON a.patient_id = p.patient_id
    JOIN doctors  d ON a.doctor_id  = d.doctor_id
    ORDER BY a.appointment_date DESC, a.appointment_time DESC
";
$appointments = mysqli_query($conn, $appointments_query);

// ---- Fetch patients list for dropdown ----
$patients_list = mysqli_query($conn, "SELECT patient_id, name FROM patients ORDER BY name ASC");
$patients_arr  = [];
while ($p = mysqli_fetch_assoc($patients_list)) {
    $patients_arr[] = $p;
}

// ---- Fetch doctors list for dropdown ----
$doctors_list = mysqli_query($conn, "SELECT doctor_id, name, department FROM doctors ORDER BY name ASC");
$doctors_arr  = [];
while ($d = mysqli_fetch_assoc($doctors_list)) {
    $doctors_arr[] = $d;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Appointment Management | LifeCare HMS</title>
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
            <li><a href="patients.php">🧑‍🤝‍🧑 Patients</a></li>
            <li><a href="appointments.php" class="active">📅 Appointments</a></li>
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
            <li><a href="patients.php"><span class="nav-icon">🧑‍🤝‍🧑</span> Patients</a></li>
            <li><a href="appointments.php" class="active"><span class="nav-icon">📅</span> Appointments</a></li>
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
                    <span>Appointment Management</span>
                </div>
                <h1>📅 Appointment Management</h1>
                <p>Add, view, edit, and delete appointment records</p>
            </div>
            <?php if (count($patients_arr) > 0 && count($doctors_arr) > 0): ?>
                <button onclick="openModal('addApptModal')" class="btn btn-primary">
                    ➕ Book Appointment
                </button>
            <?php else: ?>
                <span class="badge badge-warning" style="padding:10px 18px; font-size:.85rem;">
                    ⚠️ Add patients & doctors first
                </span>
            <?php endif; ?>
        </div>

        <!-- Alert Message -->
        <?php if (!empty($message)): ?>
            <div class="alert alert-<?php echo $msg_type; ?>"><?php echo $message; ?></div>
        <?php endif; ?>

        <?php if (count($patients_arr) == 0 || count($doctors_arr) == 0): ?>
            <div class="alert alert-warning">
                ⚠️ To book appointments, please first
                <?php if (count($patients_arr) == 0): ?><a href="patients.php">add patients</a><?php endif; ?>
                <?php if (count($patients_arr) == 0 && count($doctors_arr) == 0): ?> and <?php endif; ?>
                <?php if (count($doctors_arr) == 0): ?><a href="doctors.php">add doctors</a><?php endif; ?>.
            </div>
        <?php endif; ?>

        <!-- ====== APPOINTMENTS TABLE ====== -->
        <div class="table-card fade-in">
            <div class="table-card-header">
                <h3>📋 All Appointments (<?php echo mysqli_num_rows($appointments); ?>)</h3>
                <?php if (count($patients_arr) > 0 && count($doctors_arr) > 0): ?>
                    <button onclick="openModal('addApptModal')" class="btn btn-primary btn-sm">+ Book Appointment</button>
                <?php endif; ?>
            </div>

            <div class="table-wrapper">
                <?php if (mysqli_num_rows($appointments) > 0): ?>
                    <table>
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Patient Name</th>
                                <th>Doctor Name</th>
                                <th>Department</th>
                                <th>Date</th>
                                <th>Time</th>
                                <th>Status</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php while ($appt = mysqli_fetch_assoc($appointments)): ?>
                                <tr>
                                    <td>#<?php echo $appt['appointment_id']; ?></td>
                                    <td>👤 <?php echo htmlspecialchars($appt['patient_name']); ?></td>
                                    <td>👨‍⚕️ <?php echo htmlspecialchars($appt['doctor_name']); ?></td>
                                    <td>
                                        <span class="badge badge-teal"><?php echo htmlspecialchars($appt['department']); ?></span>
                                    </td>
                                    <td>📅 <?php echo date('d M Y', strtotime($appt['appointment_date'])); ?></td>
                                    <td>⏰ <?php echo date('h:i A', strtotime($appt['appointment_time'])); ?></td>
                                    <td>
                                        <?php
                                        $status = $appt['status'];
                                        if ($status == 'Confirmed') {
                                            echo '<span class="badge badge-success">✅ Confirmed</span>';
                                        } elseif ($status == 'Pending') {
                                            echo '<span class="badge badge-warning">⏳ Pending</span>';
                                        } else {
                                            echo '<span class="badge badge-danger">❌ Cancelled</span>';
                                        }
                                        ?>
                                    </td>
                                    <td style="white-space:nowrap;">
                                        <button
                                            onclick="openEditModal(
                                                '<?php echo $appt['appointment_id']; ?>',
                                                '<?php echo $appt['patient_id']; ?>',
                                                '<?php echo $appt['doctor_id']; ?>',
                                                '<?php echo $appt['appointment_date']; ?>',
                                                '<?php echo $appt['appointment_time']; ?>',
                                                '<?php echo $appt['status']; ?>'
                                            )"
                                            class="btn btn-warning btn-sm">
                                            ✏️ Edit
                                        </button>
                                        <a href="?delete=<?php echo $appt['appointment_id']; ?>"
                                           class="btn btn-danger btn-sm"
                                           onclick="return confirm('⚠️ Delete this appointment?')">
                                            🗑️ Delete
                                        </a>
                                    </td>
                                </tr>
                            <?php endwhile; ?>
                        </tbody>
                    </table>
                <?php else: ?>
                    <div class="empty-state">
                        <div class="empty-icon">📅</div>
                        <p>No appointments found.
                            <?php if (count($patients_arr) > 0 && count($doctors_arr) > 0): ?>
                                <a href="#" onclick="openModal('addApptModal')">Book the first appointment</a>
                            <?php endif; ?>
                        </p>
                    </div>
                <?php endif; ?>
            </div>
        </div>

    </main>
</div>

<!-- ============================================================
     MODAL: ADD APPOINTMENT
     ============================================================ -->
<div class="modal-overlay" id="addApptModal">
    <div class="modal">
        <div class="modal-header">
            <h3>📅 Book New Appointment</h3>
            <button class="modal-close" onclick="closeModal('addApptModal')">✕</button>
        </div>

        <form method="POST" action="appointments.php">
            <input type="hidden" name="action" value="add">

            <div class="form-group">
                <label for="add_patient">👤 Select Patient</label>
                <select id="add_patient" name="patient_id" class="form-control" required>
                    <option value="">-- Select Patient --</option>
                    <?php foreach ($patients_arr as $p): ?>
                        <option value="<?php echo $p['patient_id']; ?>">
                            #<?php echo $p['patient_id']; ?> - <?php echo htmlspecialchars($p['name']); ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="form-group">
                <label for="add_doctor">👨‍⚕️ Select Doctor</label>
                <select id="add_doctor" name="doctor_id" class="form-control" required>
                    <option value="">-- Select Doctor --</option>
                    <?php foreach ($doctors_arr as $d): ?>
                        <option value="<?php echo $d['doctor_id']; ?>">
                            <?php echo htmlspecialchars($d['name']); ?> (<?php echo htmlspecialchars($d['department']); ?>)
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label for="add_date">📅 Appointment Date</label>
                    <input type="date" id="add_date" name="appointment_date" class="form-control"
                           min="<?php echo date('Y-m-d'); ?>" required>
                </div>
                <div class="form-group">
                    <label for="add_time">⏰ Appointment Time</label>
                    <input type="time" id="add_time" name="appointment_time" class="form-control" required>
                </div>
            </div>

            <div class="form-group">
                <label for="add_status">📌 Status</label>
                <select id="add_status" name="status" class="form-control">
                    <option value="Pending">⏳ Pending</option>
                    <option value="Confirmed">✅ Confirmed</option>
                    <option value="Cancelled">❌ Cancelled</option>
                </select>
            </div>

            <div class="modal-footer">
                <button type="button" class="btn btn-outline" onclick="closeModal('addApptModal')">Cancel</button>
                <button type="submit" class="btn btn-primary">💾 Book Appointment</button>
            </div>
        </form>
    </div>
</div>

<!-- ============================================================
     MODAL: EDIT APPOINTMENT
     ============================================================ -->
<div class="modal-overlay" id="editApptModal">
    <div class="modal">
        <div class="modal-header">
            <h3>✏️ Edit Appointment</h3>
            <button class="modal-close" onclick="closeModal('editApptModal')">✕</button>
        </div>

        <form method="POST" action="appointments.php">
            <input type="hidden" name="action" value="edit">
            <input type="hidden" name="appointment_id" id="edit_appt_id">

            <div class="form-group">
                <label for="edit_patient">👤 Select Patient</label>
                <select id="edit_patient" name="patient_id" class="form-control" required>
                    <option value="">-- Select Patient --</option>
                    <?php foreach ($patients_arr as $p): ?>
                        <option value="<?php echo $p['patient_id']; ?>">
                            #<?php echo $p['patient_id']; ?> - <?php echo htmlspecialchars($p['name']); ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="form-group">
                <label for="edit_doctor">👨‍⚕️ Select Doctor</label>
                <select id="edit_doctor" name="doctor_id" class="form-control" required>
                    <option value="">-- Select Doctor --</option>
                    <?php foreach ($doctors_arr as $d): ?>
                        <option value="<?php echo $d['doctor_id']; ?>">
                            <?php echo htmlspecialchars($d['name']); ?> (<?php echo htmlspecialchars($d['department']); ?>)
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label for="edit_date">📅 Date</label>
                    <input type="date" id="edit_date" name="appointment_date" class="form-control" required>
                </div>
                <div class="form-group">
                    <label for="edit_time">⏰ Time</label>
                    <input type="time" id="edit_time" name="appointment_time" class="form-control" required>
                </div>
            </div>

            <div class="form-group">
                <label for="edit_status">📌 Status</label>
                <select id="edit_status" name="status" class="form-control">
                    <option value="Pending">⏳ Pending</option>
                    <option value="Confirmed">✅ Confirmed</option>
                    <option value="Cancelled">❌ Cancelled</option>
                </select>
            </div>

            <div class="modal-footer">
                <button type="button" class="btn btn-outline" onclick="closeModal('editApptModal')">Cancel</button>
                <button type="submit" class="btn btn-warning">💾 Update Appointment</button>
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

    // Pre-fill edit modal with appointment data
    function openEditModal(apptId, patientId, doctorId, date, time, status) {
        document.getElementById('edit_appt_id').value = apptId;
        document.getElementById('edit_date').value    = date;
        document.getElementById('edit_time').value    = time;

        // Set patient dropdown
        setSelectValue('edit_patient', patientId);
        // Set doctor dropdown
        setSelectValue('edit_doctor', doctorId);
        // Set status dropdown
        setSelectValue('edit_status', status);

        openModal('editApptModal');
    }

    // Helper: Set a select dropdown value
    function setSelectValue(selectId, value) {
        var sel = document.getElementById(selectId);
        for (var i = 0; i < sel.options.length; i++) {
            if (sel.options[i].value == value) {
                sel.selectedIndex = i;
                break;
            }
        }
    }

    // Close modal on outside click
    document.querySelectorAll('.modal-overlay').forEach(function(o) {
        o.addEventListener('click', function(e) {
            if (e.target === o) o.classList.remove('active');
        });
    });

    <?php if (isset($_GET['action']) && $_GET['action'] == 'add'): ?>
        window.onload = function() { openModal('addApptModal'); };
    <?php endif; ?>
</script>

</body>
</html>
