<?php
session_start();
require_once '../config/db.php';

if (!isset($conn)) {
    die('Database connection is unavailable.');
}

if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header('Location: ' . BASE_URL . '/login.php');
    exit();
}

$message  = '';
$msg_type = 'success';

// DELETE
if (isset($_GET['delete']) && is_numeric($_GET['delete'])) {
    $id  = (int)$_GET['delete'];
    $chk = mysqli_query($conn, "SELECT COUNT(*) AS cnt FROM appointments WHERE patient_id = $id");
    $cnt = 0;
    if ($chk) {
        $row = mysqli_fetch_assoc($chk);
        $cnt = (int)$row['cnt'];
    }
    if ($cnt > 0) {
        $message  = "Cannot delete patient — they have $cnt appointment(s) linked.";
        $msg_type = 'warning';
    } else {
        $del = mysqli_query($conn, "DELETE FROM patients WHERE patient_id = $id");
        if ($del) {
            $message  = 'Patient deleted successfully!';
            $msg_type = 'success';
        } else {
            $message  = 'Delete error: ' . mysqli_error($conn);
            $msg_type = 'danger';
        }
    }
}

// ADD
if ($_SERVER['REQUEST_METHOD'] === 'POST' && (isset($_POST['action']) ? $_POST['action'] : '') === 'add') {
    $name    = trim(mysqli_real_escape_string($conn, isset($_POST['name'])    ? $_POST['name']    : ''));
    $age     = (int)(isset($_POST['age'])    ? $_POST['age']    : 0);
    $gender  = mysqli_real_escape_string($conn, isset($_POST['gender'])       ? $_POST['gender']  : '');
    $phone   = trim(mysqli_real_escape_string($conn, isset($_POST['phone'])   ? $_POST['phone']   : ''));
    $address = trim(mysqli_real_escape_string($conn, isset($_POST['address']) ? $_POST['address'] : ''));

    if (!$name || !$age || !$gender || !$phone || !$address) {
        $message  = 'All fields are required.';
        $msg_type = 'warning';
    } elseif ($age < 1 || $age > 999) {
        $message  = 'Please enter a valid age (1-999).';
        $msg_type = 'warning';
    } elseif (!preg_match('/^[6-9][0-9]{9}$/', $phone)) {
        $message  = 'Enter a valid 10-digit Indian mobile number starting with 6, 7, 8, or 9.';
        $msg_type = 'warning';
    } else {
        $ins = mysqli_query($conn,
            "INSERT INTO patients (name, age, gender, phone, address)
             VALUES ('$name', $age, '$gender', '$phone', '$address')"
        );
        if ($ins) {
            $message  = "Patient $name added successfully!";
            $msg_type = 'success';
        } else {
            $message  = 'Insert error: ' . mysqli_error($conn);
            $msg_type = 'danger';
        }
    }
}

// EDIT
if ($_SERVER['REQUEST_METHOD'] === 'POST' && (isset($_POST['action']) ? $_POST['action'] : '') === 'edit') {
    $id      = (int)(isset($_POST['patient_id']) ? $_POST['patient_id'] : 0);
    $name    = trim(mysqli_real_escape_string($conn, isset($_POST['name'])    ? $_POST['name']    : ''));
    $age     = (int)(isset($_POST['age'])    ? $_POST['age']    : 0);
    $gender  = mysqli_real_escape_string($conn, isset($_POST['gender'])       ? $_POST['gender']  : '');
    $phone   = trim(mysqli_real_escape_string($conn, isset($_POST['phone'])   ? $_POST['phone']   : ''));
    $address = trim(mysqli_real_escape_string($conn, isset($_POST['address']) ? $_POST['address'] : ''));

    if (!$name || !$age || !$gender || !$phone || !$address) {
        $message  = 'All fields are required.';
        $msg_type = 'warning';
    } elseif ($age < 1 || $age > 999) {
        $message  = 'Please enter a valid age (1-999).';
        $msg_type = 'warning';
    } else {
        $upd = mysqli_query($conn,
            "UPDATE patients
             SET name='$name', age=$age, gender='$gender', phone='$phone', address='$address'
             WHERE patient_id = $id"
        );
        if ($upd) {
            $message  = "Patient $name updated successfully!";
            $msg_type = 'success';
        } else {
            $message  = 'Update error: ' . mysqli_error($conn);
            $msg_type = 'danger';
        }
    }
}

// Fetch all patients
$patients_result = mysqli_query($conn, "SELECT * FROM patients ORDER BY patient_id DESC");
if (!$patients_result) $patients_result = false;
$patients_count = $patients_result ? mysqli_num_rows($patients_result) : 0;

$pageTitle  = 'Patient Management';
$activePage = 'patients';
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
            <li><a href="<?= BASE_URL ?>/backend/admin/doctors.php"     ><span class="nav-icon">&#128104;&#8205;&#9877;</span> Doctors</a></li>
            <li><a href="<?= BASE_URL ?>/backend/admin/patients.php"     class="active"><span class="nav-icon">&#129329;</span> Patients</a></li>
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
                    <span>&rsaquo;</span><span>Patient Management</span>
                </div>
                <h1>Patient Management</h1>
                <p>Add, view, edit and delete patient records</p>
            </div>
            <button onclick="openModal('addPatientModal')" class="btn btn-primary">
                + Add Patient
            </button>
        </div>

        <?php if ($message !== ''): ?>
            <div class="alert alert-<?= htmlspecialchars($msg_type) ?>">
                <?= htmlspecialchars($message) ?>
            </div>
        <?php endif; ?>

        <div class="table-card fade-in">
            <div class="table-card-header">
                <h3>All Patients (<?= $patients_count ?>)</h3>
                <button onclick="openModal('addPatientModal')" class="btn btn-primary btn-sm">+ Add Patient</button>
            </div>
            <div class="table-wrapper">
                <?php if ($patients_result && $patients_count > 0): ?>
                    <table>
                        <thead>
                            <tr>
                                <th>ID</th><th>Name</th><th>Age</th>
                                <th>Gender</th><th>Phone</th><th>Address</th><th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php while ($pat = mysqli_fetch_assoc($patients_result)): ?>
                                <tr>
                                    <td>#<?= (int)$pat['patient_id'] ?></td>
                                    <td><?= htmlspecialchars($pat['name']) ?></td>
                                    <td><?= (int)$pat['age'] ?></td>
                                    <td><?= htmlspecialchars($pat['gender']) ?></td>
                                    <td><?= htmlspecialchars($pat['phone']) ?></td>
                                    <td><?= htmlspecialchars($pat['address']) ?></td>
                                    <td style="white-space:nowrap;">
                                        <button onclick="openEditPatientModal(
                                            '<?= (int)$pat['patient_id'] ?>',
                                            '<?= htmlspecialchars($pat['name'],    ENT_QUOTES) ?>',
                                            '<?= (int)$pat['age'] ?>',
                                            '<?= htmlspecialchars($pat['gender'],  ENT_QUOTES) ?>',
                                            '<?= htmlspecialchars($pat['phone'],   ENT_QUOTES) ?>',
                                            '<?= htmlspecialchars($pat['address'], ENT_QUOTES) ?>'
                                        )" class="btn btn-warning btn-sm">Edit</button>
                                        <a href="?delete=<?= (int)$pat['patient_id'] ?>"
                                           class="btn btn-danger btn-sm"
                                           onclick="return confirm('Delete this patient?')">Delete</a>
                                    </td>
                                </tr>
                            <?php endwhile; ?>
                        </tbody>
                    </table>
                <?php else: ?>
                    <div class="empty-state">
                        <div class="empty-icon">&#129329;</div>
                        <p>No patients found. <a href="#" onclick="openModal('addPatientModal')">Add the first one</a></p>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </main>
</div>

<!-- ADD PATIENT MODAL -->
<div class="modal-overlay" id="addPatientModal">
    <div class="modal">
        <div class="modal-header">
            <h3>Add New Patient</h3>
            <button class="modal-close" onclick="closeModal('addPatientModal')">X</button>
        </div>
        <form method="POST" action="<?= BASE_URL ?>/backend/admin/patients.php">
            <input type="hidden" name="action" value="add">
            <div class="form-group">
                <label>Full Name</label>
                <input type="text" name="name" class="form-control" placeholder="Patient full name" required maxlength="100">
            </div>
            <div class="form-row">
                <div class="form-group">
                    <label>Age</label>
                    <input type="number" name="age" class="form-control" placeholder="Age" min="1" max="999" required>
                </div>
                <div class="form-group">
                    <label>Gender</label>
                    <select name="gender" class="form-control" required>
                        <option value="">-- Select --</option>
                        <option value="Male">Male</option>
                        <option value="Female">Female</option>
                        <option value="Other">Other</option>
                    </select>
                </div>
            </div>
            <div class="form-group">
                <label>Phone (10-digit Indian)</label>
                <input type="tel" name="phone" class="form-control" placeholder="e.g. 9876543210"
                       pattern="[6-9][0-9]{9}" maxlength="10" required>
            </div>
            <div class="form-group">
                <label>Address</label>
                <textarea name="address" class="form-control" placeholder="Full home address" required></textarea>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-outline" onclick="closeModal('addPatientModal')">Cancel</button>
                <button type="submit" class="btn btn-primary">Add Patient</button>
            </div>
        </form>
    </div>
</div>

<!-- EDIT PATIENT MODAL -->
<div class="modal-overlay" id="editPatientModal">
    <div class="modal">
        <div class="modal-header">
            <h3>Edit Patient</h3>
            <button class="modal-close" onclick="closeModal('editPatientModal')">X</button>
        </div>
        <form method="POST" action="<?= BASE_URL ?>/backend/admin/patients.php">
            <input type="hidden" name="action"     value="edit">
            <input type="hidden" name="patient_id" id="edit_pat_id">
            <div class="form-group">
                <label>Full Name</label>
                <input type="text" name="name" id="edit_pat_name" class="form-control" required maxlength="100">
            </div>
            <div class="form-row">
                <div class="form-group">
                    <label>Age</label>
                    <input type="number" name="age" id="edit_pat_age" class="form-control" min="1" max="999" required>
                </div>
                <div class="form-group">
                    <label>Gender</label>
                    <select name="gender" id="edit_pat_gender" class="form-control" required>
                        <option value="">-- Select --</option>
                        <option value="Male">Male</option>
                        <option value="Female">Female</option>
                        <option value="Other">Other</option>
                    </select>
                </div>
            </div>
            <div class="form-group">
                <label>Phone</label>
                <input type="tel" name="phone" id="edit_pat_phone" class="form-control"
                       pattern="[6-9][0-9]{9}" maxlength="10" required>
            </div>
            <div class="form-group">
                <label>Address</label>
                <textarea name="address" id="edit_pat_address" class="form-control" required></textarea>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-outline" onclick="closeModal('editPatientModal')">Cancel</button>
                <button type="submit" class="btn btn-warning">Update Patient</button>
            </div>
        </form>
    </div>
</div>

<script src="<?= BASE_URL ?>/frontend/js/main.js"></script>
<script>
function openEditPatientModal(id, name, age, gender, phone, address) {
    document.getElementById('edit_pat_id').value      = id;
    document.getElementById('edit_pat_name').value    = name;
    document.getElementById('edit_pat_age').value     = age;
    document.getElementById('edit_pat_phone').value   = phone;
    document.getElementById('edit_pat_address').value = address;
    setSelectValue('edit_pat_gender', gender);
    openModal('editPatientModal');
}
</script>

<?php require_once '../includes/footer.php'; ?>
