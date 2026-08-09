<?php
// ============================================================
// header.php - Common Navigation Header
// Project: Hospital Management System
// ============================================================
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="LifeCare Hospital Management System - BCA Semester 5 Project">
    <title><?php echo isset($pageTitle) ? htmlspecialchars($pageTitle) . ' | LifeCare HMS' : 'LifeCare Hospital Management System'; ?></title>
    <link rel="stylesheet" href="<?php echo isset($cssPath) ? $cssPath : 'css/style.css'; ?>">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
</head>
<body>

<!-- ====== NAVIGATION BAR ====== -->
<nav class="navbar">
    <div class="container">
        <!-- Brand / Logo -->
        <a href="<?php echo isset($homePath) ? $homePath : 'index.php'; ?>" class="navbar-brand">
            <div class="logo-icon">🏥</div>
            <div>
                <div>LifeCare Hospital</div>
                <div style="font-size:.7rem; opacity:.75; font-weight:400;">Management System</div>
            </div>
        </a>

        <!-- Navigation Links -->
        <ul class="nav-links">
            <li><a href="<?php echo isset($homePath) ? $homePath : 'index.php'; ?>"
                   class="<?php echo (isset($activePage) && $activePage == 'home') ? 'active' : ''; ?>">🏠 Home</a></li>
            <li><a href="<?php echo (isset($homePath) ? $homePath : 'index.php') . '#about'; ?>">ℹ️ About</a></li>
            <li><a href="<?php echo (isset($homePath) ? $homePath : 'index.php') . '#services'; ?>">🩺 Services</a></li>
            <li><a href="<?php echo (isset($homePath) ? $homePath : 'index.php') . '#doctors'; ?>"
                   class="<?php echo (isset($activePage) && $activePage == 'doctors_pub') ? 'active' : ''; ?>">👨‍⚕️ Our Doctors</a></li>
            <li><a href="<?php echo isset($basePath) ? $basePath . 'book_appointment.php' : 'book_appointment.php'; ?>"
                   class="<?php echo (isset($activePage) && $activePage == 'book') ? 'active' : ''; ?>"
                   style="background:rgba(255,255,255,0.15);">📅 Book Appointment</a></li>
            <li><a href="<?php echo (isset($homePath) ? $homePath : 'index.php') . '#contact'; ?>">📞 Contact</a></li>

            <?php if (isset($_SESSION['admin_logged_in']) && $_SESSION['admin_logged_in'] === true): ?>
                <!-- Show Admin Links if logged in -->
                <li><a href="<?php echo isset($adminPath) ? $adminPath . 'dashboard.php' : 'admin/dashboard.php'; ?>"
                       class="<?php echo (isset($activePage) && $activePage == 'dashboard') ? 'active' : ''; ?>">📊 Dashboard</a></li>
                <li><a href="logout.php" style="background:rgba(255,100,100,0.15); color:rgba(255,200,200,0.9);">🚪 Logout</a></li>
            <?php else: ?>
                <li><a href="login.php"
                       class="<?php echo (isset($activePage) && $activePage == 'login') ? 'active' : ''; ?>"
                       style="background:rgba(255,255,255,0.15);">🔐 Admin Login</a></li>
            <?php endif; ?>
        </ul>
    </div>
</nav>
<!-- ====== END NAVBAR ====== -->
