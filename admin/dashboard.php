<?php
// ============================================================
// dashboard.php - Admin Dashboard
// Project: Hospital Management System
// BCA Semester-5 College Project
// ============================================================

session_start();    // Start session

// ---- Session Check: Only allow logged-in admins ----
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header("Location: ../login.php");
    exit();
}

require_once '../includes/db.php';  // Database connection

// ---- Fetch Dashboard Statistics ----
$total_doctors      = mysqli_fetch_row(mysqli_query($conn, "SELECT COUNT(*) FROM doctors"))[0];
$total_patients     = mysqli_fetch_row(mysqli_query($conn, "SELECT COUNT(*) FROM patients"))[0];
$total_appointments = mysqli_fetch_row(mysqli_query($conn, "SELECT COUNT(*) FROM appointments"))[0];
$confirmed_appts    = mysqli_fetch_row(mysqli_query($conn, "SELECT COUNT(*) FROM appointments WHERE status='Confirmed'"))[0];
$pending_appts      = mysqli_fetch_row(mysqli_query($conn, "SELECT COUNT(*) FROM appointments WHERE status='Pending'"))[0];

// ---- Fetch Recent Appointments (Last 5) ----
$recent_appts_query = "
    SELECT a.appointment_id, p.name AS patient_name, d.name AS doctor_name,
           a.appointment_date, a.appointment_time, a.status
    FROM appointments a
    JOIN patients p ON a.patient_id  = p.patient_id
    JOIN doctors  d ON a.doctor_id   = d.doctor_id
    ORDER BY a.created_at DESC
    LIMIT 5
";
$recent_appts = mysqli_query($conn, $recent_appts_query);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard | LifeCare HMS</title>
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
            <li><a href="dashboard.php" class="active">📊 Dashboard</a></li>
            <li>
                <span style="color:rgba(255,255,255,0.6); font-size:.88rem;">
                    👤 <?php echo htmlspecialchars($_SESSION['admin_username']); ?>
                </span>
            </li>
            <li>
                <a href="../logout.php" style="background:rgba(255,100,100,0.2); color:rgba(255,200,200,0.9);">🚪 Logout</a>
            </li>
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
            <li>
                <a href="dashboard.php" class="active">
                    <span class="nav-icon">📊</span> Dashboard
                </a>
            </li>
            <li>
                <a href="doctors.php">
                    <span class="nav-icon">👨‍⚕️</span> Doctors
                </a>
            </li>
            <li>
                <a href="patients.php">
                    <span class="nav-icon">🧑‍🤝‍🧑</span> Patients
                </a>
            </li>
            <li>
                <a href="appointments.php">
                    <span class="nav-icon">📅</span> Appointments
                </a>
            </li>
            <li style="margin-top:20px; border-top:1px solid rgba(255,255,255,0.15); padding-top:20px;">
                <a href="../logout.php" style="color:rgba(255,180,180,0.85);">
                    <span class="nav-icon">🚪</span> Logout
                </a>
            </li>
        </ul>
    </aside>

    <!-- ---- MAIN CONTENT ---- -->
    <main class="admin-content">

        <!-- Page Header -->
        <div class="page-header">
            <div class="page-title">
                <div class="breadcrumb">
                    <a href="../index.php">Home</a>
                    <span>›</span>
                    <span>Dashboard</span>
                </div>
                <h1>📊 Admin Dashboard</h1>
                <p>Welcome back, <strong><?php echo htmlspecialchars($_SESSION['admin_username']); ?></strong>! Here's your hospital overview.</p>
            </div>
            <div>
                <span style="background:var(--success-light); color:var(--success); padding:8px 16px; border-radius:20px; font-size:.83rem; font-weight:600;">
                    🟢 System Online
                </span>
            </div>
        </div>

        <!-- ====== STATS CARDS ====== -->
        <div class="stats-grid" style="margin-bottom:32px;">

            <!-- Total Doctors -->
            <div class="stat-card fade-in">
                <div class="stat-icon blue">👨‍⚕️</div>
                <div class="stat-number"><?php echo $total_doctors; ?></div>
                <div class="stat-label">Total Doctors</div>
                <div style="margin-top:14px;">
                    <a href="doctors.php" class="btn btn-primary btn-sm">View All</a>
                </div>
            </div>

            <!-- Total Patients -->
            <div class="stat-card fade-in">
                <div class="stat-icon green">🧑‍🤝‍🧑</div>
                <div class="stat-number"><?php echo $total_patients; ?></div>
                <div class="stat-label">Total Patients</div>
                <div style="margin-top:14px;">
                    <a href="patients.php" class="btn btn-success btn-sm">View All</a>
                </div>
            </div>

            <!-- Total Appointments -->
            <div class="stat-card fade-in">
                <div class="stat-icon teal">📅</div>
                <div class="stat-number"><?php echo $total_appointments; ?></div>
                <div class="stat-label">Total Appointments</div>
                <div style="margin-top:14px;">
                    <a href="appointments.php" class="btn btn-outline btn-sm">View All</a>
                </div>
            </div>

            <!-- Confirmed Appointments -->
            <div class="stat-card fade-in">
                <div class="stat-icon orange">✅</div>
                <div class="stat-number"><?php echo $confirmed_appts; ?></div>
                <div class="stat-label">Confirmed Appointments</div>
                <div style="margin-top:14px;">
                    <span class="badge badge-warning"><?php echo $pending_appts; ?> Pending</span>
                </div>
            </div>
        </div>

        <!-- ====== RECENT APPOINTMENTS TABLE ====== -->
        <div class="table-card fade-in">
            <div class="table-card-header">
                <h3>📋 Recent Appointments</h3>
                <a href="appointments.php" class="btn btn-primary btn-sm">+ Add Appointment</a>
            </div>

            <div class="table-wrapper">
                <?php if (mysqli_num_rows($recent_appts) > 0): ?>
                    <table>
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Patient Name</th>
                                <th>Doctor Name</th>
                                <th>Date</th>
                                <th>Time</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php while ($row = mysqli_fetch_assoc($recent_appts)): ?>
                                <tr>
                                    <td><?php echo $row['appointment_id']; ?></td>
                                    <td>👤 <?php echo htmlspecialchars($row['patient_name']); ?></td>
                                    <td>👨‍⚕️ <?php echo htmlspecialchars($row['doctor_name']); ?></td>
                                    <td>📅 <?php echo date('d M Y', strtotime($row['appointment_date'])); ?></td>
                                    <td>⏰ <?php echo date('h:i A', strtotime($row['appointment_time'])); ?></td>
                                    <td>
                                        <?php
                                        // Show colored badge based on status
                                        $status = $row['status'];
                                        if ($status == 'Confirmed') {
                                            echo '<span class="badge badge-success">✅ Confirmed</span>';
                                        } elseif ($status == 'Pending') {
                                            echo '<span class="badge badge-warning">⏳ Pending</span>';
                                        } else {
                                            echo '<span class="badge badge-danger">❌ Cancelled</span>';
                                        }
                                        ?>
                                    </td>
                                </tr>
                            <?php endwhile; ?>
                        </tbody>
                    </table>
                <?php else: ?>
                    <div class="empty-state">
                        <div class="empty-icon">📅</div>
                        <p>No appointments found. <a href="appointments.php">Add one now</a></p>
                    </div>
                <?php endif; ?>
            </div>
        </div>

        <!-- ====== QUICK LINKS ====== -->
        <div style="display:grid; grid-template-columns:repeat(auto-fit, minmax(200px, 1fr)); gap:16px; margin-top:24px;">
            <a href="doctors.php?action=add" class="btn btn-primary" style="justify-content:center; padding:16px;">
                ➕ Add New Doctor
            </a>
            <a href="patients.php?action=add" class="btn btn-success" style="justify-content:center; padding:16px;">
                ➕ Add New Patient
            </a>
            <a href="appointments.php?action=add" class="btn btn-outline" style="justify-content:center; padding:16px;">
                📅 Book Appointment
            </a>
        </div>

    </main>
</div>

<!-- ====== FOOTER ====== -->
<footer class="site-footer">
    <div class="container">
        <p>&copy; <?php echo date('Y'); ?> <strong>LifeCare Hospital Management System</strong> | BCA Semester-5 Project</p>
    </div>
</footer>

</body>
</html>
