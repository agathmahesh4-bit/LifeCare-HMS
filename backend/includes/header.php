<?php
// ============================================================
// header.php  ─  Common Navigation Header
// Location  : backend/includes/header.php
// Project   : LifeCare Hospital Management System
//
// REQUIRES: BASE_URL constant defined (in backend/config/db.php)
//           session_start() called before including this file
// ============================================================
// Variables you may set before including:
//   $pageTitle  (string) – browser tab title
//   $activePage (string) – 'home' | 'book' | 'login' | 'dashboard'
// ============================================================
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="LifeCare Hospital Management System – BCA Semester‑5 Project">
    <title>
        <?php
        echo isset($pageTitle)
            ? htmlspecialchars($pageTitle) . ' | LifeCare HMS'
            : 'LifeCare Hospital Management System';
        ?>
    </title>

    <!-- ── Stylesheet (absolute URL via BASE_URL) ── -->
    <link rel="stylesheet" href="<?= BASE_URL ?>/frontend/css/style.css">

    <!-- ── Google Fonts ── -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap"
          rel="stylesheet">
</head>
<body>

<!-- ====================================================
     NAVIGATION BAR
     ==================================================== -->
<nav class="navbar">
    <div class="container">

        <!-- Brand Logo -->
        <a href="<?= BASE_URL ?>/" class="navbar-brand">
            <div class="logo-icon">🏥</div>
            <div>
                <div>LifeCare Hospital</div>
                <div style="font-size:.7rem; opacity:.75; font-weight:400;">Management System</div>
            </div>
        </a>

        <!-- Nav Links -->
        <ul class="nav-links">
            <li>
                <a href="<?= BASE_URL ?>/"
                   class="<?= ($activePage ?? '') === 'home' ? 'active' : '' ?>">
                    🏠 Home
                </a>
            </li>
            <li><a href="<?= BASE_URL ?>/#about">ℹ️ About</a></li>
            <li><a href="<?= BASE_URL ?>/#services">🩺 Services</a></li>
            <li>
                <a href="<?= BASE_URL ?>/#doctors"
                   class="<?= ($activePage ?? '') === 'doctors_pub' ? 'active' : '' ?>">
                    👨‍⚕️ Our Doctors
                </a>
            </li>
            <li>
                <a href="<?= BASE_URL ?>/book_appointment.php"
                   class="<?= ($activePage ?? '') === 'book' ? 'active' : '' ?>"
                   style="background:rgba(255,255,255,0.15);">
                    📅 Book Appointment
                </a>
            </li>
            <li><a href="<?= BASE_URL ?>/#contact">📞 Contact</a></li>

            <?php if (isset($_SESSION['admin_logged_in']) && $_SESSION['admin_logged_in'] === true): ?>
                <!-- Admin is logged in -->
                <li>
                    <a href="<?= BASE_URL ?>/backend/admin/dashboard.php"
                       class="<?= ($activePage ?? '') === 'dashboard' ? 'active' : '' ?>">
                        📊 Dashboard
                    </a>
                </li>
                <li>
                    <a href="<?= BASE_URL ?>/logout.php"
                       style="background:rgba(255,100,100,0.15); color:rgba(255,200,200,0.9);">
                        🚪 Logout
                    </a>
                </li>
            <?php else: ?>
                <!-- Not logged in -->
                <li>
                    <a href="<?= BASE_URL ?>/login.php"
                       class="<?= ($activePage ?? '') === 'login' ? 'active' : '' ?>"
                       style="background:rgba(255,255,255,0.15);">
                        🔐 Admin Login
                    </a>
                </li>
            <?php endif; ?>
        </ul>

    </div>
</nav>
<!-- ====== END NAVBAR ====== -->
