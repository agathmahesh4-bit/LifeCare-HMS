<?php
session_start();
require_once '../config/db.php';
/** @var mysqli $conn */

if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header('Location: ' . BASE_URL . '/login.php');
    exit();
}

$message  = '';
$msg_type = 'success';

// DELETE
if (isset($_GET['delete']) && is_numeric($_GET['delete'])) {
    $id  = (int)$_GET['delete'];
    $chk = mysqli_query($conn, "SELECT COUNT(*) AS cnt FROM appointments WHERE doctor_id = $id");
    $cnt = 0;
    if ($chk) {
        $row = mysqli_fetch_assoc($chk);
        $cnt = (int)$row['cnt'];
    }
    if ($cnt > 0) {
        $message  = "Cannot delete doctor — they have $cnt appointment(s) linked.";
        $msg_type = 'warning';
    } else {
        $del = mysqli_query($conn, "DELETE FROM doctors WHERE doctor_id = $id");
        if ($del) {
            $message  = 'Doctor deleted successfully!';
            $msg_type = 'success';
        } else {
            $message  = 'Delete error: ' . mysqli_error($conn);
            $msg_type = 'danger';
        }
    }
}

// ADD
if ($_SERVER['REQUEST_METHOD'] === 'POST' && (isset($_POST['action']) ? $_POST['action'] : '') === 'add') {
    $name  = trim(mysqli_real_escape_string($conn, isset($_POST['name'])       ? $_POST['name']       : ''));
    $dept  = trim(mysqli_real_escape_string($conn, isset($_POST['department']) ? $_POST['department'] : ''));
    $phone = trim(mysqli_real_escape_string($conn, isset($_POST['phone'])      ? $_POST['phone']      : ''));
    $email = trim(mysqli_real_escape_string($conn, isset($_POST['email'])      ? $_POST['email']      : ''));

    if (!$name || !$dept || !$phone || !$email) {
        $message  = 'All fields are required.';
        $msg_type = 'warning';
    } else {
        $ins = mysqli_query($conn,
            "INSERT INTO doctors (name, department, phone, email)
             VALUES ('$name', '$dept', '$phone', '$email')"
        );
        if ($ins) {
            $message  = "Doctor $name added successfully!";
            $msg_type = 'success';
        } else {
            $message  = 'Insert error: ' . mysqli_error($conn);
            $msg_type = 'danger';
        }
    }
}

// EDIT
if ($_SERVER['REQUEST_METHOD'] === 'POST' && (isset($_POST['action']) ? $_POST['action'] : '') === 'edit') {
    $id    = (int)(isset($_POST['doctor_id']) ? $_POST['doctor_id'] : 0);
    $name  = trim(mysqli_real_escape_string($conn, isset($_POST['name'])       ? $_POST['name']       : ''));
    $dept  = trim(mysqli_real_escape_string($conn, isset($_POST['department']) ? $_POST['department'] : ''));
    $phone = trim(mysqli_real_escape_string($conn, isset($_POST['phone'])      ? $_POST['phone']      : ''));
    $email = trim(mysqli_real_escape_string($conn, isset($_POST['email'])      ? $_POST['email']      : ''));

    if (!$name || !$dept || !$phone || !$email) {
        $message  = 'All fields are required.';
        $msg_type = 'warning';
    } else {
        $upd = mysqli_query($conn,
            "UPDATE doctors SET name='$name', department='$dept', phone='$phone', email='$email'
             WHERE doctor_id = $id"
        );
        if ($upd) {
            $message  = "Doctor $name updated successfully!";
            $msg_type = 'success';
        } else {
            $message  = 'Update error: ' . mysqli_error($conn);
            $msg_type = 'danger';
        }
    }
}

// Fetch doctors
$doctors_result = mysqli_query($conn, "SELECT * FROM doctors ORDER BY doctor_id DESC");
if (!$doctors_result) $doctors_result = false;
$doctors_count = $doctors_result ? mysqli_num_rows($doctors_result) : 0;

$departments = array(
    'Cardiology','Neurology','Orthopedics','Pediatrics','General Medicine',
    'Emergency','Radiology','Surgery','Gynecology','Dermatology',
    'ENT','Ophthalmology','Psychiatry','Oncology','Nephrology','Urology'
);

$pageTitle  = 'Doctor Management';
$activePage = 'doctors';
require_once '../includes/header.php';
?>

<div class="admin-wrapper">
    <aside class="sidebar">
        <div class="sidebar-logo">
            <div style="font-size:2rem;">&#127973;</div>
            <div class="logo-text">Admin Panel</div>
            <div class="logo-sub">LifeCare HMS</div>
        </div>
        <ul class="sidebar-nav">
            <li><a href="<?= BASE_URL ?>/backend/admin/dashboard.php"   ><span class="nav-icon">&#128202;</span> Dashboard</a></li>
            <li><a href="<?= BASE_URL ?>/backend/admin/doctors.php"      class="active"><span class="nav-icon">&#128104;&#8205;&#9877;</span> Doctors</a></li>
            <li><a href="<?= BASE_URL ?>/backend/admin/patients.php"    ><span class="nav-icon">&#129329;</span> Patients</a></li>
            <li><a href="<?= BASE_URL ?>/backend/admin/appointments.php"><span class="nav-icon">&#128197;</span> Appointments</a></li>
            <li style="margin-top:20px;border-top:1px solid rgba(255,255,255,.15);padding-top:20px;">
                <a href="<?= BASE_URL ?>/logout.php" style="color:rgba(255,180,180,.85);">
                    <span class="nav-icon">&#128682;</span> Logout
                </a>
            </li>
        </ul>
    </aside>

    <main class="admin-content">
        <div class="page-header">
            <div class="page-title">
                <div class="breadcrumb">
                    <a href="<?= BASE_URL ?>/backend/admin/dashboard.php">Dashboard</a>
                    <span>&rsaquo;</span><span>Doctor Management</span>
                </div>
                <h1>Doctor Management</h1>
                <p>Add, view, edit and delete doctor records</p>
            </div>
            <button onclick="openModal('addDoctorModal')" class="btn btn-primary">
                + Add Doctor
            </button>
        </div>

        <?php if ($message !== ''): ?>
            <div class="alert alert-<?= htmlspecialchars($msg_type) ?>">
                <?= htmlspecialchars($message) ?>
            </div>
        <?php endif; ?>

        <div class="table-card fade-in">
            <div class="table-card-header">
                <h3>All Doctors (<?= $doctors_count ?>)</h3>
                <button onclick="openModal('addDoctorModal')" class="btn btn-primary btn-sm">+ Add Doctor</button>
            </div>
            <div class="table-wrapper">
                <?php if ($doctors_result && $doctors_count > 0): ?>
                    <table>
                        <thead>
                            <tr>
                                <th>ID</th><th>Name</th><th>Department</th>
                                <th>Phone</th><th>Email</th><th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php while ($doc = mysqli_fetch_assoc($doctors_result)): ?>
                                <tr>
                                    <td>#<?= (int)$doc['doctor_id'] ?></td>
                                    <td><?= htmlspecialchars($doc['name']) ?></td>
                                    <td><span class="badge badge-primary"><?= htmlspecialchars($doc['department']) ?></span></td>
                                    <td><?= htmlspecialchars($doc['phone']) ?></td>
                                    <td><?= htmlspecialchars($doc['email']) ?></td>
                                    <td style="white-space:nowrap;">
                                        <button onclick="openEditDoctorModal(
                                            '<?= (int)$doc['doctor_id'] ?>',
                                            '<?= htmlspecialchars($doc['name'], ENT_QUOTES) ?>',
                                            '<?= htmlspecialchars($doc['department'], ENT_QUOTES) ?>',
                                            '<?= htmlspecialchars($doc['phone'], ENT_QUOTES) ?>',
                                            '<?= htmlspecialchars($doc['email'], ENT_QUOTES) ?>'
                                        )" class="btn btn-warning btn-sm">Edit</button>
                                        <a href="?delete=<?= (int)$doc['doctor_id'] ?>"
                                           class="btn btn-danger btn-sm"
                                           onclick="return confirm('Delete this doctor?')">Delete</a>
                                    </td>
                                </tr>
                            <?php endwhile; ?>
                        </tbody>
                    </table>
                <?php else: ?>
                    <div class="empty-state">
                        <div class="empty-icon">&#128104;&#8205;&#9877;</div>
                        <p>No doctors found. <a href="#" onclick="openModal('addDoctorModal')">Add the first one</a></p>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </main>
</div>

<!-- ADD DOCTOR MODAL -->
<div class="modal-overlay" id="addDoctorModal">
    <div class="modal">
        <div class="modal-header">
            <h3>Add New Doctor</h3>
            <button class="modal-close" onclick="closeModal('addDoctorModal')">X</button>
        </div>
        <form method="POST" action="<?= BASE_URL ?>/backend/admin/doctors.php">
            <input type="hidden" name="action" value="add">
            <div class="form-group">
                <label>Full Name</label>
                <input type="text" name="name" class="form-control" placeholder="Dr. Full Name" required maxlength="100">
            </div>
            <div class="form-group">
                <label>Department</label>
                <select name="department" class="form-control" required>
                    <option value="">-- Select Department --</option>
                    <?php foreach ($departments as $dep): ?>
                        <option value="<?= htmlspecialchars($dep) ?>"><?= htmlspecialchars($dep) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="form-row">
                <div class="form-group">
                    <label>Phone</label>
                    <input type="tel" name="phone" class="form-control" placeholder="10-digit number"
                           pattern="[6-9][0-9]{9}" maxlength="10" required>
                </div>
                <div class="form-group">
                    <label>Email</label>
                    <input type="email" name="email" class="form-control" placeholder="doctor@email.com" required>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-outline" onclick="closeModal('addDoctorModal')">Cancel</button>
                <button type="submit" class="btn btn-primary">Add Doctor</button>
            </div>
        </form>
    </div>
</div>

<!-- EDIT DOCTOR MODAL -->
<div class="modal-overlay" id="editDoctorModal">
    <div class="modal">
        <div class="modal-header">
            <h3>Edit Doctor</h3>
            <button class="modal-close" onclick="closeModal('editDoctorModal')">X</button>
        </div>
        <form method="POST" action="<?= BASE_URL ?>/backend/admin/doctors.php">
            <input type="hidden" name="action"    value="edit">
            <input type="hidden" name="doctor_id" id="edit_doc_id">
            <div class="form-group">
                <label>Full Name</label>
                <input type="text" name="name" id="edit_doc_name" class="form-control" required maxlength="100">
            </div>
            <div class="form-group">
                <label>Department</label>
                <select name="department" id="edit_doc_dept" class="form-control" required>
                    <option value="">-- Select Department --</option>
                    <?php foreach ($departments as $dep): ?>
                        <option value="<?= htmlspecialchars($dep) ?>"><?= htmlspecialchars($dep) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="form-row">
                <div class="form-group">
                    <label>Phone</label>
                    <input type="tel" name="phone" id="edit_doc_phone" class="form-control"
                           pattern="[6-9][0-9]{9}" maxlength="10" required>
                </div>
                <div class="form-group">
                    <label>Email</label>
                    <input type="email" name="email" id="edit_doc_email" class="form-control" required>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-outline" onclick="closeModal('editDoctorModal')">Cancel</button>
                <button type="submit" class="btn btn-warning">Update Doctor</button>
            </div>
        </form>
    </div>
</div>

<script src="<?= BASE_URL ?>/frontend/js/main.js"></script>
<script>
function openEditDoctorModal(id, name, dept, phone, email) {
    document.getElementById('edit_doc_id').value    = id;
    document.getElementById('edit_doc_name').value  = name;
    document.getElementById('edit_doc_phone').value = phone;
    document.getElementById('edit_doc_email').value = email;
    setSelectValue('edit_doc_dept', dept);
    openModal('editDoctorModal');
}
</script>

<?php require_once '../includes/footer.php'; ?>
