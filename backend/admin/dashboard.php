<?php
// ============================================================
// dashboard.php  ─  Admin Dashboard
// Location  : backend/admin/dashboard.php
// Project   : LifeCare Hospital Management System
// ============================================================

session_start();
require_once '../config/db.php';    // DB + BASE_URL  (one level up from admin/)

// db.php may expose the connection under a different common name.
if (!isset($conn)) {
    if (isset($connection) && $connection instanceof mysqli) {
        $conn = $connection;
    } elseif (isset($mysqli) && $mysqli instanceof mysqli) {
        $conn = $mysqli;
    }
}

if (!isset($conn) || !($conn instanceof mysqli)) {
    die('Database connection unavailable.');
}

// ── Auth Guard ───────────────────────────────────────────────
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header('Location: ' . BASE_URL . '/login.php');
    exit();
}

// ── Helper: safe count query ────────────────────────────────
function db_count(mysqli $conn, string $sql): int {
    $r = mysqli_query($conn, $sql);
    if (!$r) return 0;
    $row = mysqli_fetch_row($r);
    return $row ? (int)$row[0] : 0;
}

// ── Stats ────────────────────────────────────────────────────
$total_doctors      = db_count($conn, "SELECT COUNT(*) FROM doctors");
$total_patients     = db_count($conn, "SELECT COUNT(*) FROM patients");
$total_appointments = db_count($conn, "SELECT COUNT(*) FROM appointments");
$confirmed_appts    = db_count($conn, "SELECT COUNT(*) FROM appointments WHERE status='Confirmed'");
$pending_appts      = db_count($conn, "SELECT COUNT(*) FROM appointments WHERE status='Pending'");

// ── Recent 5 appointments ────────────────────────────────────
$recent_sql = "
    SELECT a.appointment_id, p.name AS patient_name, d.name AS doctor_name,
           a.appointment_date, a.appointment_time, a.status
    FROM   appointments a
    JOIN   patients p ON a.patient_id = p.patient_id
    JOIN   doctors  d ON a.doctor_id  = d.doctor_id
    ORDER BY a.appointment_id DESC
    LIMIT 5
";
$recent_appts = mysqli_query($conn, $recent_sql);

$pageTitle  = 'Dashboard';
$activePage = 'dashboard';
require_once '../includes/header.php';
?>

<!-- ── Admin Wrapper ──────────────────────────────────────── -->
<div class="admin-wrapper">

    <!-- ── SIDEBAR ──────────────────────────────────────── -->
    <aside class="sidebar">
        <div class="sidebar-logo">
            <div style="font-size:2rem;">🏥</div>
            <div class="logo-text">Admin Panel</div>
            <div class="logo-sub">LifeCare HMS</div>
        </div>
        <ul class="sidebar-nav">
            <li><a href="<?= BASE_URL ?>/backend/admin/dashboard.php"    class="active"><span class="nav-icon">📊</span> Dashboard</a></li>
            <li><a href="<?= BASE_URL ?>/backend/admin/doctors.php"              ><span class="nav-icon">👨‍⚕️</span> Doctors</a></li>
            <li><a href="<?= BASE_URL ?>/backend/admin/patients.php"             ><span class="nav-icon">🧑‍🤝‍🧑</span> Patients</a></li>
            <li><a href="<?= BASE_URL ?>/backend/admin/appointments.php"         ><span class="nav-icon">📅</span> Appointments</a></li>
            <li style="margin-top:20px;border-top:1px solid rgba(255,255,255,.15);padding-top:20px;">
                <a href="<?= BASE_URL ?>/logout.php"
                   style="color:rgba(255,180,180,.85);">
                    <span class="nav-icon">🚪</span> Logout
                </a>
            </li>
        </ul>
    </aside>

    <!-- ── MAIN CONTENT ─────────────────────────────────── -->
    <main class="admin-content">

        <!-- Page Header -->
        <div class="page-header">
            <div class="page-title">
                <div class="breadcrumb">
                    <a href="<?= BASE_URL ?>/">Home</a>
                    <span>›</span><span>Dashboard</span>
                </div>
                <h1>📊 Admin Dashboard</h1>
                <p>Welcome back, <strong><?= htmlspecialchars($_SESSION['admin_username']) ?></strong>! Here's your hospital overview.</p>
            </div>
            <span style="background:var(--success-light);color:var(--success);
                         padding:8px 16px;border-radius:20px;font-size:.83rem;font-weight:600;">
                🟢 System Online
            </span>
        </div>

        <!-- Stats Cards -->
        <div class="stats-grid" style="margin-bottom:32px;">
            <div class="stat-card fade-in">
                <div class="stat-icon blue">👨‍⚕️</div>
                <div class="stat-number"><?= $total_doctors ?></div>
                <div class="stat-label">Total Doctors</div>
                <div style="margin-top:14px;">
                    <a href="<?= BASE_URL ?>/backend/admin/doctors.php"
                       class="btn btn-primary btn-sm">View All</a>
                </div>
            </div>
            <div class="stat-card fade-in">
                <div class="stat-icon green">🧑‍🤝‍🧑</div>
                <div class="stat-number"><?= $total_patients ?></div>
                <div class="stat-label">Total Patients</div>
                <div style="margin-top:14px;">
                    <a href="<?= BASE_URL ?>/backend/admin/patients.php"
                       class="btn btn-success btn-sm">View All</a>
                </div>
            </div>
            <div class="stat-card fade-in">
                <div class="stat-icon teal">📅</div>
                <div class="stat-number"><?= $total_appointments ?></div>
                <div class="stat-label">Total Appointments</div>
                <div style="margin-top:14px;">
                    <a href="<?= BASE_URL ?>/backend/admin/appointments.php"
                       class="btn btn-outline btn-sm">View All</a>
                </div>
            </div>
            <div class="stat-card fade-in">
                <div class="stat-icon orange">✅</div>
                <div class="stat-number"><?= $confirmed_appts ?></div>
                <div class="stat-label">Confirmed Appointments</div>
                <div style="margin-top:14px;">
                    <span class="badge badge-warning"><?= $pending_appts ?> Pending</span>
                </div>
            </div>
        </div>

        <!-- Recent Appointments Table -->
        <div class="table-card fade-in">
            <div class="table-card-header">
                <h3>📋 Recent Appointments</h3>
                <a href="<?= BASE_URL ?>/backend/admin/appointments.php"
                   class="btn btn-primary btn-sm">+ Add Appointment</a>
            </div>
            <div class="table-wrapper">
                <?php if (mysqli_num_rows($recent_appts) > 0): ?>
                    <table>
                        <thead>
                            <tr>
                                <th>#</th><th>Patient Name</th><th>Doctor Name</th>
                                <th>Date</th><th>Time</th><th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php while ($row = mysqli_fetch_assoc($recent_appts)): ?>
                                <tr>
                                    <td><?= $row['appointment_id'] ?></td>
                                    <td>👤 <?= htmlspecialchars($row['patient_name']) ?></td>
                                    <td>👨‍⚕️ <?= htmlspecialchars($row['doctor_name']) ?></td>
                                    <td>📅 <?= date('d M Y', strtotime($row['appointment_date'])) ?></td>
                                    <td>⏰ <?= date('h:i A', strtotime($row['appointment_time'])) ?></td>
                                    <td>
                                        <?php
                                        $s = $row['status'];
                                        if ($s === 'Confirmed')
                                            echo '<span class="badge badge-success">✅ Confirmed</span>';
                                        elseif ($s === 'Pending')
                                            echo '<span class="badge badge-warning">⏳ Pending</span>';
                                        else
                                            echo '<span class="badge badge-danger">❌ Cancelled</span>';
                                        ?>
                                    </td>
                                </tr>
                            <?php endwhile; ?>
                        </tbody>
                    </table>
                <?php else: ?>
                    <div class="empty-state">
                        <div class="empty-icon">📅</div>
                        <p>No appointments found. <a href="<?= BASE_URL ?>/backend/admin/appointments.php">Add one</a></p>
                    </div>
                <?php endif; ?>
            </div>
        </div>

        <!-- Quick Links -->
        <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(200px,1fr));
                    gap:16px;margin-top:24px;">
            <a href="<?= BASE_URL ?>/backend/admin/doctors.php?action=add"
               class="btn btn-primary" style="justify-content:center;padding:16px;">
                ➕ Add New Doctor
            </a>
            <a href="<?= BASE_URL ?>/backend/admin/patients.php?action=add"
               class="btn btn-success" style="justify-content:center;padding:16px;">
                ➕ Add New Patient
            </a>
            <a href="<?= BASE_URL ?>/backend/admin/appointments.php?action=add"
               class="btn btn-outline" style="justify-content:center;padding:16px;">
                📅 Book Appointment
            </a>
        </div>

    </main>
</div>

<script src="<?= BASE_URL ?>/frontend/js/main.js"></script>
<?php require_once '../includes/footer.php'; ?>
