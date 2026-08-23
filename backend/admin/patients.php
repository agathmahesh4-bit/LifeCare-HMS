<?php
// ============================================================
// patients.php  ─  Patient Management (CRUD)
// Location  : backend/admin/patients.php
// Project   : LifeCare Hospital Management System
// ============================================================

session_start();
require_once '../config/db.php';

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
    $chk = mysqli_query($conn, "SELECT COUNT(*) AS cnt FROM appointments WHERE patient_id = $id");
    $cnt = mysqli_fetch_assoc($chk)['cnt'];

    if ($cnt > 0) {
        $message  = "⚠️ Cannot delete patient — they have $cnt appointment(s) linked.";
        $msg_type = 'warning';
    } else {
        mysqli_query($conn, "DELETE FROM patients WHERE patient_id = $id")
            ? $message = '✅ Patient deleted successfully!'
            : [$message = '❌ Delete error: ' . mysqli_error($conn), $msg_type = 'danger'];
    }
}

// ── ADD ──────────────────────────────────────────────────────
if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? '') === 'add') {
    $name    = trim(mysqli_real_escape_string($conn, $_POST['name']    ?? ''));
    $age     = (int)($_POST['age']    ?? 0);
    $gender  = mysqli_real_escape_string($conn, $_POST['gender']       ?? '');
    $phone   = trim(mysqli_real_escape_string($conn, $_POST['phone']   ?? ''));
    $address = trim(mysqli_real_escape_string($conn, $_POST['address'] ?? ''));

    if (!$name || !$age || !$gender || !$phone || !$address) {
        $message  = '⚠️ All fields are required.';
        $msg_type = 'warning';
    } elseif ($age < 1 || $age > 150) {
        $message  = '⚠️ Please enter a valid age (1 – 150).';
        $msg_type = 'warning';
    } else {
        mysqli_query($conn,
            "INSERT INTO patients (name, age, gender, phone, address)
             VALUES ('$name', $age, '$gender', '$phone', '$address')"
        )
            ? $message = "✅ Patient <strong>$name</strong> added successfully!"
            : [$message = '❌ Insert error: ' . mysqli_error($conn), $msg_type = 'danger'];
    }
}

// ── EDIT ─────────────────────────────────────────────────────
if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? '') === 'edit') {
    $id      = (int)$_POST['patient_id'];
    $name    = trim(mysqli_real_escape_string($conn, $_POST['name']    ?? ''));
    $age     = (int)($_POST['age']    ?? 0);
    $gender  = mysqli_real_escape_string($conn, $_POST['gender']       ?? '');
    $phone   = trim(mysqli_real_escape_string($conn, $_POST['phone']   ?? ''));
    $address = trim(mysqli_real_escape_string($conn, $_POST['address'] ?? ''));

    if (!$name || !$age || !$gender || !$phone || !$address) {
        $message  = '⚠️ All fields are required.';
        $msg_type = 'warning';
    } else {
        mysqli_query($conn,
            "UPDATE patients
             SET name='$name', age=$age, gender='$gender',
                 phone='$phone', address='$address'
             WHERE patient_id = $id"
        )
            ? $message = "✅ Patient <strong>$name</strong> updated successfully!"
            : [$message = '❌ Update error: ' . mysqli_error($conn), $msg_type = 'danger'];
    }
}

// ── Fetch all patients ────────────────────────────────────────
$patients = mysqli_query($conn, "SELECT * FROM patients ORDER BY patient_id DESC");

$pageTitle  = 'Patient Management';
$activePage = 'patients';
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
            <li><a href="<?= BASE_URL ?>/backend/admin/doctors.php"     ><span class="nav-icon">👨‍⚕️</span> Doctors</a></li>
            <li><a href="<?= BASE_URL ?>/backend/admin/patients.php"    class="active"><span class="nav-icon">🧑‍🤝‍🧑</span> Patients</a></li>
            <li><a href="<?= BASE_URL ?>/backend/admin/appointments.php"><span class="nav-icon">📅</span> Appointments</a></li>
            <li style="margin-top:20px;border-top:1px solid rgba(255,255,255,.15);padding-top:20px;">
                <a href="<?= BASE_URL ?>/logout.php" style="color:rgba(255,180,180,.85);">
                    <span class="nav-icon">🚪</span> Logout
                </a>
            </li>
        </ul>
    </aside>

    <main class="admin-content">

        <div class="page-header">
            <div class="page-title">
                <div class="breadcrumb">
                    <a href="<?= BASE_URL ?>/backend/admin/dashboard.php">Dashboard</a>
                    <span>›</span><span>Patient Management</span>
                </div>
                <h1>🧑‍🤝‍🧑 Patient Management</h1>
                <p>Add, view, edit, and delete patient records</p>
            </div>
            <button onclick="openModal('addPatientModal')" class="btn btn-success">
                ➕ Add New Patient
            </button>
        </div>

        <?php if ($message): ?>
            <div class="alert alert-<?= $msg_type ?>"><?= $message ?></div>
        <?php endif; ?>

        <!-- Patients Table -->
        <div class="table-card fade-in">
            <div class="table-card-header">
                <h3>📋 All Patients (<?= mysqli_num_rows($patients) ?>)</h3>
                <button onclick="openModal('addPatientModal')"
                        class="btn btn-success btn-sm">+ Add Patient</button>
            </div>
            <div class="table-wrapper">
                <?php if (mysqli_num_rows($patients) > 0): ?>
                    <table>
                        <thead>
                            <tr>
                                <th>ID</th><th>Name</th><th>Age</th><th>Gender</th>
                                <th>Phone</th><th>Address</th><th>Registered</th><th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php while ($p = mysqli_fetch_assoc($patients)): ?>
                                <tr>
                                    <td>#<?= $p['patient_id'] ?></td>
                                    <td>👤 <?= htmlspecialchars($p['name']) ?></td>
                                    <td><?= $p['age'] ?> yrs</td>
                                    <td>
                                        <?php
                                        if ($p['gender'] === 'Male')
                                            echo '<span class="badge badge-primary">♂ Male</span>';
                                        elseif ($p['gender'] === 'Female')
                                            echo '<span class="badge badge-teal">♀ Female</span>';
                                        else
                                            echo '<span class="badge badge-warning">⚧ Other</span>';
                                        ?>
                                    </td>
                                    <td>📞 <?= htmlspecialchars($p['phone']) ?></td>
                                    <td style="max-width:160px;white-space:nowrap;
                                               overflow:hidden;text-overflow:ellipsis;"
                                        title="<?= htmlspecialchars($p['address']) ?>">
                                        <?= htmlspecialchars($p['address']) ?>
                                    </td>
                                    <td><?= date('d M Y', strtotime($p['created_at'])) ?></td>
                                    <td style="white-space:nowrap;">
                                        <button onclick="openEditModal(
                                            '<?= $p['patient_id'] ?>',
                                            '<?= addslashes($p['name']) ?>',
                                            '<?= $p['age'] ?>',
                                            '<?= $p['gender'] ?>',
                                            '<?= addslashes($p['phone']) ?>',
                                            '<?= addslashes($p['address']) ?>'
                                        )" class="btn btn-warning btn-sm">✏️ Edit</button>

                                        <a href="?delete=<?= $p['patient_id'] ?>"
                                           class="btn btn-danger btn-sm"
                                           onclick="return confirm('Delete patient <?= addslashes($p['name']) ?>?')">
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

<!-- ── ADD PATIENT MODAL ───────────────────────────────────── -->
<div class="modal-overlay" id="addPatientModal">
    <div class="modal">
        <div class="modal-header">
            <h3>➕ Add New Patient</h3>
            <button class="modal-close" onclick="closeModal('addPatientModal')">✕</button>
        </div>
        <form method="POST" action="<?= BASE_URL ?>/backend/admin/patients.php">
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
                          placeholder="Full home address…" required></textarea>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-outline"
                        onclick="closeModal('addPatientModal')">Cancel</button>
                <button type="submit" class="btn btn-success">💾 Save Patient</button>
            </div>
        </form>
    </div>
</div>

<!-- ── EDIT PATIENT MODAL ─────────────────────────────────── -->
<div class="modal-overlay" id="editPatientModal">
    <div class="modal">
        <div class="modal-header">
            <h3>✏️ Edit Patient</h3>
            <button class="modal-close" onclick="closeModal('editPatientModal')">✕</button>
        </div>
        <form method="POST" action="<?= BASE_URL ?>/backend/admin/patients.php">
            <input type="hidden" name="action"     value="edit">
            <input type="hidden" name="patient_id" id="edit_patient_id">
            <div class="form-group">
                <label for="edit_name">👤 Patient Name</label>
                <input type="text" id="edit_name" name="name" class="form-control" required>
            </div>
            <div class="form-row">
                <div class="form-group">
                    <label for="edit_age">🎂 Age</label>
                    <input type="number" id="edit_age" name="age" class="form-control"
                           min="1" max="150" required>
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
                <input type="text" id="edit_phone" name="phone" class="form-control"
                       maxlength="15" required>
            </div>
            <div class="form-group">
                <label for="edit_address">📍 Address</label>
                <textarea id="edit_address" name="address" class="form-control" required></textarea>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-outline"
                        onclick="closeModal('editPatientModal')">Cancel</button>
                <button type="submit" class="btn btn-warning">💾 Update Patient</button>
            </div>
        </form>
    </div>
</div>

<script src="<?= BASE_URL ?>/frontend/js/main.js"></script>
<script>
function openEditModal(id, name, age, gender, phone, address) {
    document.getElementById('edit_patient_id').value = id;
    document.getElementById('edit_name').value        = name;
    document.getElementById('edit_age').value         = age;
    document.getElementById('edit_phone').value       = phone;
    document.getElementById('edit_address').value     = address;
    setSelectValue('edit_gender', gender);
    openModal('editPatientModal');
}

<?php if (isset($_GET['action']) && $_GET['action'] === 'add'): ?>
window.addEventListener('DOMContentLoaded', () => openModal('addPatientModal'));
<?php endif; ?>
</script>

<?php require_once '../includes/footer.php'; ?>
