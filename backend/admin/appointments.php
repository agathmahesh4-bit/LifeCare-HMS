<?php
// ============================================================
// appointments.php  -  Appointment Management (CRUD)
// Location  : backend/admin/appointments.php
// Project   : LifeCare Hospital Management System
// ============================================================

session_start();
require_once '../config/db.php';
/** @var mysqli $conn */

// Auth Guard
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header('Location: ' . BASE_URL . '/login.php');
    exit();
}

$message  = '';
$msg_type = 'success';

// ── DELETE ───────────────────────────────────────────────────
if (isset($_GET['delete']) && is_numeric($_GET['delete'])) {
    $id     = (int)$_GET['delete'];
    $result = mysqli_query($conn, "DELETE FROM appointments WHERE appointment_id = $id");
    if ($result) {
        $message  = 'Appointment deleted successfully!';
        $msg_type = 'success';
    } else {
        $message  = 'Delete error: ' . mysqli_error($conn);
        $msg_type = 'danger';
    }
}

// ── ADD ──────────────────────────────────────────────────────
if ($_SERVER['REQUEST_METHOD'] === 'POST' && (isset($_POST['action']) ? $_POST['action'] : '') === 'add') {
    $patient_id = (int)(isset($_POST['patient_id'])        ? $_POST['patient_id']        : 0);
    $doctor_id  = (int)(isset($_POST['doctor_id'])         ? $_POST['doctor_id']         : 0);
    $date       = mysqli_real_escape_string($conn, isset($_POST['appointment_date']) ? $_POST['appointment_date'] : '');
    $time       = mysqli_real_escape_string($conn, isset($_POST['appointment_time']) ? $_POST['appointment_time'] : '');
    $status     = mysqli_real_escape_string($conn, isset($_POST['status'])           ? $_POST['status']           : 'Pending');

    if (!$patient_id || !$doctor_id || !$date || !$time) {
        $message  = 'All fields are required.';
        $msg_type = 'warning';
    } else {
        // Duplicate slot check
        $dup = mysqli_query($conn,
            "SELECT appointment_id FROM appointments
             WHERE doctor_id = $doctor_id
               AND appointment_date = '$date'
               AND appointment_time = '$time'
             LIMIT 1"
        );
        if ($dup && mysqli_num_rows($dup) > 0) {
            $message  = 'This doctor already has an appointment at that date and time. Choose a different slot.';
            $msg_type = 'warning';
        } else {
            $ins = mysqli_query($conn,
                "INSERT INTO appointments (patient_id, doctor_id, appointment_date, appointment_time, status)
                 VALUES ($patient_id, $doctor_id, '$date', '$time', '$status')"
            );
            if ($ins) {
                $message  = 'Appointment booked successfully!';
                $msg_type = 'success';
            } else {
                $message  = 'Insert error: ' . mysqli_error($conn);
                $msg_type = 'danger';
            }
        }
    }
}

// ── EDIT ─────────────────────────────────────────────────────
if ($_SERVER['REQUEST_METHOD'] === 'POST' && (isset($_POST['action']) ? $_POST['action'] : '') === 'edit') {
    $appt_id    = (int)(isset($_POST['appointment_id']) ? $_POST['appointment_id'] : 0);
    $patient_id = (int)(isset($_POST['patient_id'])     ? $_POST['patient_id']     : 0);
    $doctor_id  = (int)(isset($_POST['doctor_id'])      ? $_POST['doctor_id']      : 0);
    $date       = mysqli_real_escape_string($conn, isset($_POST['appointment_date']) ? $_POST['appointment_date'] : '');
    $time       = mysqli_real_escape_string($conn, isset($_POST['appointment_time']) ? $_POST['appointment_time'] : '');
    $status     = mysqli_real_escape_string($conn, isset($_POST['status'])           ? $_POST['status']           : 'Pending');

    if (!$patient_id || !$doctor_id || !$date || !$time) {
        $message  = 'All fields are required.';
        $msg_type = 'warning';
    } else {
        $upd = mysqli_query($conn,
            "UPDATE appointments
             SET patient_id  = $patient_id,
                 doctor_id   = $doctor_id,
                 appointment_date = '$date',
                 appointment_time = '$time',
                 status      = '$status'
             WHERE appointment_id = $appt_id"
        );
        if ($upd) {
            $message  = 'Appointment updated successfully!';
            $msg_type = 'success';
        } else {
            $message  = 'Update error: ' . mysqli_error($conn);
            $msg_type = 'danger';
        }
    }
}

// ── Fetch appointments (JOIN) ─────────────────────────────────
$appts_sql = "
    SELECT a.appointment_id, a.appointment_date, a.appointment_time, a.status,
           a.patient_id, a.doctor_id,
           p.name AS patient_name,
           d.name AS doctor_name,
           d.department
    FROM   appointments a
    JOIN   patients p ON a.patient_id = p.patient_id
    JOIN   doctors  d ON a.doctor_id  = d.doctor_id
    ORDER BY a.appointment_id DESC
";
$appointments    = mysqli_query($conn, $appts_sql);
if (!$appointments) $appointments = false;
$total_appts     = $appointments ? mysqli_num_rows($appointments) : 0;

// ── Dropdown data (null-safe) ─────────────────────────────────
$patients_arr = array();
$pq = mysqli_query($conn, "SELECT patient_id, name FROM patients ORDER BY name ASC");
if ($pq) {
    while ($row = mysqli_fetch_assoc($pq)) {
        $patients_arr[] = $row;
    }
}

$doctors_arr = array();
$dq = mysqli_query($conn, "SELECT doctor_id, name, department FROM doctors ORDER BY name ASC");
if ($dq) {
    while ($row = mysqli_fetch_assoc($dq)) {
        $doctors_arr[] = $row;
    }
}

$pageTitle  = 'Appointment Management';
$activePage = 'appointments';
require_once '../includes/header.php';
?>

<div class="admin-wrapper">

    <!-- SIDEBAR -->
    <aside class="sidebar">
        <div class="sidebar-logo">
            <div style="font-size:2rem;">&#127973;</div>
            <div class="logo-text">Admin Panel</div>
            <div class="logo-sub">LifeCare HMS</div>
        </div>
        <ul class="sidebar-nav">
            <li><a href="<?= BASE_URL ?>/backend/admin/dashboard.php"   ><span class="nav-icon">&#128202;</span> Dashboard</a></li>
            <li><a href="<?= BASE_URL ?>/backend/admin/doctors.php"     ><span class="nav-icon">&#128104;&#8205;&#9877;&#65039;</span> Doctors</a></li>
            <li><a href="<?= BASE_URL ?>/backend/admin/patients.php"    ><span class="nav-icon">&#129329;&#8205;&#129309;&#8205;&#129329;</span> Patients</a></li>
            <li><a href="<?= BASE_URL ?>/backend/admin/appointments.php" class="active"><span class="nav-icon">&#128197;</span> Appointments</a></li>
            <li style="margin-top:20px;border-top:1px solid rgba(255,255,255,.15);padding-top:20px;">
                <a href="<?= BASE_URL ?>/logout.php" style="color:rgba(255,180,180,.85);">
                    <span class="nav-icon">&#128682;</span> Logout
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
                    <span>&rsaquo;</span><span>Appointment Management</span>
                </div>
                <h1>Appointment Management</h1>
                <p>Add, view, edit and delete appointment records</p>
            </div>
            <?php if (!empty($patients_arr) && !empty($doctors_arr)): ?>
                <button onclick="openModal('addApptModal')" class="btn btn-primary">
                    + Book Appointment
                </button>
            <?php else: ?>
                <span class="badge badge-warning" style="padding:10px 18px;font-size:.85rem;">
                    Add patients &amp; doctors first
                </span>
            <?php endif; ?>
        </div>

        <?php if ($message !== ''): ?>
            <div class="alert alert-<?= htmlspecialchars($msg_type) ?>">
                <?= htmlspecialchars($message) ?>
            </div>
        <?php endif; ?>

        <?php if (empty($patients_arr) || empty($doctors_arr)): ?>
            <div class="alert alert-warning">
                To book appointments, please first
                <?php if (empty($patients_arr)): ?>
                    <a href="<?= BASE_URL ?>/backend/admin/patients.php">add patients</a>
                <?php endif; ?>
                <?php if (empty($patients_arr) && empty($doctors_arr)): ?> and <?php endif; ?>
                <?php if (empty($doctors_arr)): ?>
                    <a href="<?= BASE_URL ?>/backend/admin/doctors.php">add doctors</a>
                <?php endif; ?>.
            </div>
        <?php endif; ?>

        <!-- Appointments Table -->
        <div class="table-card fade-in">
            <div class="table-card-header">
                <h3>All Appointments (<?= $total_appts ?>)</h3>
                <?php if (!empty($patients_arr) && !empty($doctors_arr)): ?>
                    <button onclick="openModal('addApptModal')"
                            class="btn btn-primary btn-sm">+ Book Appointment</button>
                <?php endif; ?>
            </div>
            <div class="table-wrapper">
                <?php if ($appointments && $total_appts > 0): ?>
                    <table>
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Patient</th>
                                <th>Doctor</th>
                                <th>Department</th>
                                <th>Date</th>
                                <th>Time</th>
                                <th>Status</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php while ($a = mysqli_fetch_assoc($appointments)): ?>
                                <tr>
                                    <td>#<?= (int)$a['appointment_id'] ?></td>
                                    <td><?= htmlspecialchars($a['patient_name']) ?></td>
                                    <td><?= htmlspecialchars($a['doctor_name']) ?></td>
                                    <td><span class="badge badge-teal"><?= htmlspecialchars($a['department']) ?></span></td>
                                    <td><?= date('d M Y', strtotime($a['appointment_date'])) ?></td>
                                    <td><?= date('h:i A', strtotime($a['appointment_time'])) ?></td>
                                    <td>
                                        <?php
                                        $s = $a['status'];
                                        if ($s === 'Confirmed')
                                            echo '<span class="badge badge-success">Confirmed</span>';
                                        elseif ($s === 'Pending')
                                            echo '<span class="badge badge-warning">Pending</span>';
                                        else
                                            echo '<span class="badge badge-danger">Cancelled</span>';
                                        ?>
                                    </td>
                                    <td style="white-space:nowrap;">
                                        <button onclick="openEditModal(
                                            '<?= (int)$a['appointment_id'] ?>',
                                            '<?= (int)$a['patient_id'] ?>',
                                            '<?= (int)$a['doctor_id'] ?>',
                                            '<?= htmlspecialchars($a['appointment_date']) ?>',
                                            '<?= htmlspecialchars($a['appointment_time']) ?>',
                                            '<?= htmlspecialchars($a['status']) ?>'
                                        )" class="btn btn-warning btn-sm">Edit</button>

                                        <a href="?delete=<?= (int)$a['appointment_id'] ?>"
                                           class="btn btn-danger btn-sm"
                                           onclick="return confirm('Delete this appointment?')">
                                            Delete
                                        </a>
                                    </td>
                                </tr>
                            <?php endwhile; ?>
                        </tbody>
                    </table>
                <?php else: ?>
                    <div class="empty-state">
                        <div class="empty-icon">&#128197;</div>
                        <p>No appointments found.
                            <?php if (!empty($patients_arr) && !empty($doctors_arr)): ?>
                                <a href="#" onclick="openModal('addApptModal')">Book the first one</a>
                            <?php endif; ?>
                        </p>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </main>
</div>

<!-- ADD APPOINTMENT MODAL -->
<div class="modal-overlay" id="addApptModal">
    <div class="modal">
        <div class="modal-header">
            <h3>Book New Appointment</h3>
            <button class="modal-close" onclick="closeModal('addApptModal')">X</button>
        </div>
        <form method="POST" action="<?= BASE_URL ?>/backend/admin/appointments.php">
            <input type="hidden" name="action" value="add">

            <div class="form-group">
                <label for="add_patient">Select Patient</label>
                <select id="add_patient" name="patient_id" class="form-control" required>
                    <option value="">-- Select Patient --</option>
                    <?php foreach ($patients_arr as $p): ?>
                        <option value="<?= (int)$p['patient_id'] ?>">
                            #<?= (int)$p['patient_id'] ?> - <?= htmlspecialchars($p['name']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="form-group">
                <label for="add_doctor">Select Doctor</label>
                <select id="add_doctor" name="doctor_id" class="form-control" required>
                    <option value="">-- Select Doctor --</option>
                    <?php foreach ($doctors_arr as $d): ?>
                        <option value="<?= (int)$d['doctor_id'] ?>">
                            <?= htmlspecialchars($d['name']) ?> (<?= htmlspecialchars($d['department']) ?>)
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label for="add_date">Preferred Date</label>
                    <input type="date" id="add_date" name="appointment_date"
                           class="form-control"
                           min="<?= date('Y-m-d') ?>"
                           max="<?= date('Y-m-d', strtotime('+3 months')) ?>"
                           required>
                    <small style="color:var(--text-light);font-size:.76rem;">
                        Today to <?= date('d M Y', strtotime('+3 months')) ?>
                    </small>
                </div>
                <div class="form-group">
                    <label for="add_time">Preferred Time</label>
                    <input type="time" id="add_time" name="appointment_time"
                           class="form-control"
                           min="08:00" max="20:00" step="900"
                           required>
                    <small id="add_time_hint" style="color:var(--text-light);font-size:.76rem;">
                        OPD: 8:00 AM - 8:00 PM
                    </small>
                </div>
            </div>

            <div class="form-group">
                <label for="add_status">Status</label>
                <select id="add_status" name="status" class="form-control">
                    <option value="Pending">Pending</option>
                    <option value="Confirmed">Confirmed</option>
                    <option value="Cancelled">Cancelled</option>
                </select>
            </div>

            <div class="modal-footer">
                <button type="button" class="btn btn-outline"
                        onclick="closeModal('addApptModal')">Cancel</button>
                <button type="submit" class="btn btn-primary">Book Appointment</button>
            </div>
        </form>
    </div>
</div>

<!-- EDIT APPOINTMENT MODAL -->
<div class="modal-overlay" id="editApptModal">
    <div class="modal">
        <div class="modal-header">
            <h3>Edit Appointment</h3>
            <button class="modal-close" onclick="closeModal('editApptModal')">X</button>
        </div>
        <form method="POST" action="<?= BASE_URL ?>/backend/admin/appointments.php">
            <input type="hidden" name="action"         value="edit">
            <input type="hidden" name="appointment_id" id="edit_appt_id">

            <div class="form-group">
                <label for="edit_patient">Select Patient</label>
                <select id="edit_patient" name="patient_id" class="form-control" required>
                    <option value="">-- Select Patient --</option>
                    <?php foreach ($patients_arr as $p): ?>
                        <option value="<?= (int)$p['patient_id'] ?>">
                            #<?= (int)$p['patient_id'] ?> - <?= htmlspecialchars($p['name']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="form-group">
                <label for="edit_doctor">Select Doctor</label>
                <select id="edit_doctor" name="doctor_id" class="form-control" required>
                    <option value="">-- Select Doctor --</option>
                    <?php foreach ($doctors_arr as $d): ?>
                        <option value="<?= (int)$d['doctor_id'] ?>">
                            <?= htmlspecialchars($d['name']) ?> (<?= htmlspecialchars($d['department']) ?>)
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label for="edit_date">Preferred Date</label>
                    <input type="date" id="edit_date" name="appointment_date"
                           class="form-control"
                           min="<?= date('Y-m-d') ?>"
                           max="<?= date('Y-m-d', strtotime('+3 months')) ?>"
                           required>
                    <small style="color:var(--text-light);font-size:.76rem;">
                        Today to <?= date('d M Y', strtotime('+3 months')) ?>
                    </small>
                </div>
                <div class="form-group">
                    <label for="edit_time">Preferred Time</label>
                    <input type="time" id="edit_time" name="appointment_time"
                           class="form-control"
                           min="08:00" max="20:00" step="900"
                           required>
                    <small id="edit_time_hint" style="color:var(--text-light);font-size:.76rem;">
                        OPD: 8:00 AM - 8:00 PM
                    </small>
                </div>
            </div>

            <div class="form-group">
                <label for="edit_status">Status</label>
                <select id="edit_status" name="status" class="form-control">
                    <option value="Pending">Pending</option>
                    <option value="Confirmed">Confirmed</option>
                    <option value="Cancelled">Cancelled</option>
                </select>
            </div>

            <div class="modal-footer">
                <button type="button" class="btn btn-outline"
                        onclick="closeModal('editApptModal')">Cancel</button>
                <button type="submit" class="btn btn-warning">Update Appointment</button>
            </div>
        </form>
    </div>
</div>

<script src="<?= BASE_URL ?>/frontend/js/main.js"></script>
<script>
(function () {
    var todayStr = '<?= date("Y-m-d") ?>';
    var nowH     = <?= (int)date('H') ?>;
    var nowM     = <?= (int)date('i') ?>;
    var rem      = nowM % 15;
    if (rem !== 0) nowM = nowM + (15 - rem);
    if (nowM >= 60) { nowH += 1; nowM = 0; }
    if (nowH >= 20) nowH = 8;

    function pad(n) { return n < 10 ? '0' + n : '' + n; }
    var minToday = pad(nowH) + ':' + pad(nowM);

    function formatAMPM(t) {
        var p = t.split(':'), h = parseInt(p[0]), m = p[1];
        var a = h >= 12 ? 'PM' : 'AM';
        h = h % 12 || 12;
        return h + ':' + m + ' ' + a;
    }

    function bindFields(dateId, timeId, hintId) {
        var dEl  = document.getElementById(dateId);
        var tEl  = document.getElementById(timeId);
        var hint = document.getElementById(hintId);
        if (!dEl || !tEl) return;

        function update() {
            if (dEl.value === todayStr) {
                tEl.min = minToday;
                if (tEl.value && tEl.value <= minToday) tEl.value = '';
                if (hint) {
                    hint.textContent = 'Today: after ' + formatAMPM(minToday) + ' | OPD closes 8 PM';
                    hint.style.color = '#f57c00';
                }
            } else {
                tEl.min = '08:00';
                if (hint) { hint.textContent = 'OPD: 8:00 AM - 8:00 PM'; hint.style.color = ''; }
            }
        }
        dEl.addEventListener('change', update);
        update();
    }

    bindFields('add_date',  'add_time',  'add_time_hint');
    bindFields('edit_date', 'edit_time', 'edit_time_hint');
})();

function openEditModal(apptId, patientId, doctorId, date, time, status) {
    document.getElementById('edit_appt_id').value = apptId;
    document.getElementById('edit_date').value    = date;
    document.getElementById('edit_time').value    = time;
    setSelectValue('edit_patient', patientId);
    setSelectValue('edit_doctor',  doctorId);
    setSelectValue('edit_status',  status);
    openModal('editApptModal');
}

<?php if (isset($_GET['action']) && $_GET['action'] === 'add'): ?>
window.addEventListener('DOMContentLoaded', function() { openModal('addApptModal'); });
<?php endif; ?>
</script>

<?php require_once '../includes/footer.php'; ?>
