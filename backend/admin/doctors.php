<?php
// ============================================================
// doctors.php  ─  Doctor Management (CRUD)
// Location  : backend/admin/doctors.php
// Project   : LifeCare Hospital Management System
// ============================================================

session_start();
require_once '../config/db.php';   // DB + BASE_URL

// ── Auth Guard ───────────────────────────────────────────────
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header('Location: ' . BASE_URL . '/login.php');
    exit();
}

$message  = '';
$msg_type = 'success';

// ── DELETE ───────────────────────────────────────────────────
if (isset($_GET['delete']) && is_numeric($_GET['delete'])) {
    $id  = (int)$_GET['delete'];
    $chk = mysqli_query($conn, "SELECT COUNT(*) AS cnt FROM appointments WHERE doctor_id = $id");
    $cnt = mysqli_fetch_assoc($chk)['cnt'];

    if ($cnt > 0) {
        $message  = "⚠️ Cannot delete doctor — they have $cnt appointment(s) linked.";
        $msg_type = 'warning';
    } else {
        mysqli_query($conn, "DELETE FROM doctors WHERE doctor_id = $id")
            ? $message = '✅ Doctor deleted successfully!'
            : [$message = '❌ Delete error: ' . mysqli_error($conn), $msg_type = 'danger'];
    }
}

// ── ADD ──────────────────────────────────────────────────────
if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? '') === 'add') {
    $name  = trim(mysqli_real_escape_string($conn, $_POST['name']       ?? ''));
    $dept  = trim(mysqli_real_escape_string($conn, $_POST['department'] ?? ''));
    $phone = trim(mysqli_real_escape_string($conn, $_POST['phone']      ?? ''));
    $email = trim(mysqli_real_escape_string($conn, $_POST['email']      ?? ''));

    if (!$name || !$dept || !$phone || !$email) {
        $message  = '⚠️ All fields are required.';
        $msg_type = 'warning';
    } else {
        mysqli_query($conn,
            "INSERT INTO doctors (name, department, phone, email)
             VALUES ('$name', '$dept', '$phone', '$email')"
        )
            ? $message = "✅ Doctor <strong>$name</strong> added successfully!"
            : [$message = '❌ Insert error: ' . mysqli_error($conn), $msg_type = 'danger'];
    }
}

// ── EDIT ─────────────────────────────────────────────────────
if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? '') === 'edit') {
    $id    = (int)$_POST['doctor_id'];
    $name  = trim(mysqli_real_escape_string($conn, $_POST['name']       ?? ''));
    $dept  = trim(mysqli_real_escape_string($conn, $_POST['department'] ?? ''));
    $phone = trim(mysqli_real_escape_string($conn, $_POST['phone']      ?? ''));
    $email = trim(mysqli_real_escape_string($conn, $_POST['email']      ?? ''));

    if (!$name || !$dept || !$phone || !$email) {
        $message  = '⚠️ All fields are required.';
        $msg_type = 'warning';
    } else {
        mysqli_query($conn,
            "UPDATE doctors
             SET name='$name', department='$dept', phone='$phone', email='$email'
             WHERE doctor_id = $id"
        )
            ? $message = "✅ Doctor <strong>$name</strong> updated successfully!"
            : [$message = '❌ Update error: ' . mysqli_error($conn), $msg_type = 'danger'];
    }
}

// ── Fetch data ───────────────────────────────────────────────
$doctors = mysqli_query($conn, "SELECT * FROM doctors ORDER BY doctor_id DESC");

$departments = [
    'Cardiology','Neurology','Orthopedics','Pediatrics','General Medicine',
    'Emergency','Radiology','Surgery','Gynecology','Dermatology',
    'ENT','Ophthalmology','Psychiatry','Oncology','Nephrology','Urology',
];

$pageTitle  = 'Doctor Management';
$activePage = 'doctors';
require_once '../includes/header.php';
?>

<div class="admin-wrapper">

    <!-- SIDEBAR -->
    <aside class="sidebar">
        <div class="sidebar-logo">
            <div style="font-size:2rem;">🏥</div>
            <div class="logo-text">Admin Panel</div>
            <div class="logo-sub">LifeCare HMS</div>
        </div>
        <ul class="sidebar-nav">
            <li><a href="<?= BASE_URL ?>/backend/admin/dashboard.php"   ><span class="nav-icon">📊</span> Dashboard</a></li>
            <li><a href="<?= BASE_URL ?>/backend/admin/doctors.php"      class="active"><span class="nav-icon">👨‍⚕️</span> Doctors</a></li>
            <li><a href="<?= BASE_URL ?>/backend/admin/patients.php"     ><span class="nav-icon">🧑‍🤝‍🧑</span> Patients</a></li>
            <li><a href="<?= BASE_URL ?>/backend/admin/appointments.php" ><span class="nav-icon">📅</span> Appointments</a></li>
            <li style="margin-top:20px;border-top:1px solid rgba(255,255,255,.15);padding-top:20px;">
                <a href="<?= BASE_URL ?>/logout.php" style="color:rgba(255,180,180,.85);">
                    <span class="nav-icon">🚪</span> Logout
                </a>
            </li>
        </ul>
    </aside>

    <main class="admin-content">

        <!-- Page Header -->
        <div class="page-header">
            <div class="page-title">
                <div class="breadcrumb">
                    <a href="<?= BASE_URL ?>/backend/admin/dashboard.php">Dashboard</a>
                    <span>›</span><span>Doctor Management</span>
                </div>
                <h1>👨‍⚕️ Doctor Management</h1>
                <p>Add, view, edit, and delete doctor records</p>
            </div>
            <button onclick="openModal('addDoctorModal')" class="btn btn-primary">
                ➕ Add New Doctor
            </button>
        </div>

        <!-- Alert -->
        <?php if ($message): ?>
            <div class="alert alert-<?= $msg_type ?>"><?= $message ?></div>
        <?php endif; ?>

        <!-- Doctors Table -->
        <div class="table-card fade-in">
            <div class="table-card-header">
                <h3>📋 All Doctors (<?= mysqli_num_rows($doctors) ?>)</h3>
                <button onclick="openModal('addDoctorModal')"
                        class="btn btn-primary btn-sm">+ Add Doctor</button>
            </div>
            <div class="table-wrapper">
                <?php if (mysqli_num_rows($doctors) > 0): ?>
                    <table>
                        <thead>
                            <tr>
                                <th>ID</th><th>Name</th><th>Department</th>
                                <th>Phone</th><th>Email</th><th>Added On</th><th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php while ($d = mysqli_fetch_assoc($doctors)): ?>
                                <tr>
                                    <td>#<?= $d['doctor_id'] ?></td>
                                    <td>👨‍⚕️ <?= htmlspecialchars($d['name']) ?></td>
                                    <td><span class="badge badge-teal"><?= htmlspecialchars($d['department']) ?></span></td>
                                    <td>📞 <?= htmlspecialchars($d['phone']) ?></td>
                                    <td>✉️ <?= htmlspecialchars($d['email']) ?></td>
                                    <td><?= date('d M Y', strtotime($d['created_at'])) ?></td>
                                    <td style="white-space:nowrap;">
                                        <button onclick="openEditModal(
                                            '<?= $d['doctor_id'] ?>',
                                            '<?= addslashes($d['name']) ?>',
                                            '<?= addslashes($d['department']) ?>',
                                            '<?= addslashes($d['phone']) ?>',
                                            '<?= addslashes($d['email']) ?>'
                                        )" class="btn btn-warning btn-sm">✏️ Edit</button>

                                        <a href="?delete=<?= $d['doctor_id'] ?>"
                                           class="btn btn-danger btn-sm"
                                           onclick="return confirm('Delete Dr. <?= addslashes($d['name']) ?>?')">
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

<!-- ── ADD DOCTOR MODAL ────────────────────────────────────── -->
<div class="modal-overlay" id="addDoctorModal">
    <div class="modal">
        <div class="modal-header">
            <h3>➕ Add New Doctor</h3>
            <button class="modal-close" onclick="closeModal('addDoctorModal')">✕</button>
        </div>
        <form method="POST" action="<?= BASE_URL ?>/backend/admin/doctors.php">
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
                    <?php foreach ($departments as $dep): ?>
                        <option value="<?= $dep ?>"><?= $dep ?></option>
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
                <button type="button" class="btn btn-outline"
                        onclick="closeModal('addDoctorModal')">Cancel</button>
                <button type="submit" class="btn btn-primary">💾 Save Doctor</button>
            </div>
        </form>
    </div>
</div>

<!-- ── EDIT DOCTOR MODAL ───────────────────────────────────── -->
<div class="modal-overlay" id="editDoctorModal">
    <div class="modal">
        <div class="modal-header">
            <h3>✏️ Edit Doctor</h3>
            <button class="modal-close" onclick="closeModal('editDoctorModal')">✕</button>
        </div>
        <form method="POST" action="<?= BASE_URL ?>/backend/admin/doctors.php">
            <input type="hidden" name="action"    value="edit">
            <input type="hidden" name="doctor_id" id="edit_doctor_id">

            <div class="form-group">
                <label for="edit_name">👨‍⚕️ Doctor Name</label>
                <input type="text" id="edit_name" name="name" class="form-control" required>
            </div>
            <div class="form-group">
                <label for="edit_dept">🏥 Department</label>
                <select id="edit_dept" name="department" class="form-control" required>
                    <option value="">-- Select Department --</option>
                    <?php foreach ($departments as $dep): ?>
                        <option value="<?= $dep ?>"><?= $dep ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="form-row">
                <div class="form-group">
                    <label for="edit_phone">📞 Phone</label>
                    <input type="text" id="edit_phone" name="phone" class="form-control"
                           maxlength="15" required>
                </div>
                <div class="form-group">
                    <label for="edit_email">✉️ Email</label>
                    <input type="email" id="edit_email" name="email" class="form-control" required>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-outline"
                        onclick="closeModal('editDoctorModal')">Cancel</button>
                <button type="submit" class="btn btn-warning">💾 Update Doctor</button>
            </div>
        </form>
    </div>
</div>

<script src="<?= BASE_URL ?>/frontend/js/main.js"></script>
<script>
// Page-specific: pre-fill the Edit Doctor modal
function openEditModal(id, name, department, phone, email) {
    document.getElementById('edit_doctor_id').value = id;
    document.getElementById('edit_name').value       = name;
    document.getElementById('edit_phone').value      = phone;
    document.getElementById('edit_email').value      = email;
    setSelectValue('edit_dept', department);
    openModal('editDoctorModal');
}

<?php if (isset($_GET['action']) && $_GET['action'] === 'add'): ?>
window.addEventListener('DOMContentLoaded', () => openModal('addDoctorModal'));
<?php endif; ?>
</script>

<?php require_once '../includes/footer.php'; ?>
