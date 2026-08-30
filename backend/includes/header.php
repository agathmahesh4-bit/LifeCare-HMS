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
                <div class="brand-name">LifeCare Hospital</div>
                <div class="brand-sub">Management System</div>
            </div>
        </a>

        <!-- ☰ Hamburger (mobile only) -->
        <button class="nav-hamburger" id="navHamburger"
                aria-label="Toggle Navigation" aria-expanded="false">
            <span></span>
            <span></span>
            <span></span>
        </button>

        <!-- Nav Links -->
        <ul class="nav-links" id="navLinks">
            <li>
                <a href="<?= BASE_URL ?>/"
                   class="<?= ($activePage ?? '') === 'home' ? 'active' : '' ?>">
                    Home
                </a>
            </li>
            <li><a href="<?= BASE_URL ?>/#about">About</a></li>
            <li><a href="<?= BASE_URL ?>/#services">Services</a></li>
            <li>
                <a href="<?= BASE_URL ?>/#doctors"
                   class="<?= ($activePage ?? '') === 'doctors_pub' ? 'active' : '' ?>">
                    Our Doctors
                </a>
            </li>
            <li>
                <a href="<?= BASE_URL ?>/book_appointment.php"
                   class="<?= ($activePage ?? '') === 'book' ? 'active' : '' ?>"
                   style="background:rgba(255,255,255,0.18);">
                    📅 Book Now
                </a>
            </li>
            <li><a href="<?= BASE_URL ?>/#contact">Contact</a></li>

            <?php if (isset($_SESSION['admin_logged_in']) && $_SESSION['admin_logged_in'] === true): ?>
                <li>
                    <a href="<?= BASE_URL ?>/backend/admin/dashboard.php"
                       class="<?= ($activePage ?? '') === 'dashboard' ? 'active' : '' ?>">
                        Dashboard
                    </a>
                </li>
                <li>
                    <a href="<?= BASE_URL ?>/logout.php"
                       style="background:rgba(255,80,80,0.2); color:rgba(255,200,200,0.95);">
                        Logout
                    </a>
                </li>
            <?php else: ?>
                <li>
                    <a href="<?= BASE_URL ?>/login.php"
                       class="<?= ($activePage ?? '') === 'login' ? 'active' : '' ?>"
                       style="background:rgba(255,255,255,0.18);">
                        🔐 Admin
                    </a>
                </li>
            <?php endif; ?>
        </ul>

    </div>
</nav>
<!-- ====== END NAVBAR ====== -->

<script>
// ── Hamburger menu toggle ──────────────────────────────────
(function () {
    var btn   = document.getElementById('navHamburger');
    var links = document.getElementById('navLinks');
    if (!btn || !links) return;

    btn.addEventListener('click', function () {
        var isOpen = links.classList.toggle('open');
        btn.classList.toggle('open', isOpen);
        btn.setAttribute('aria-expanded', isOpen ? 'true' : 'false');
    });

    // Close menu when any nav link is clicked (smooth UX)
    links.querySelectorAll('a').forEach(function (a) {
        a.addEventListener('click', function () {
            links.classList.remove('open');
            btn.classList.remove('open');
            btn.setAttribute('aria-expanded', 'false');
        });
    });

    // Close menu when clicking outside the navbar
    document.addEventListener('click', function (e) {
        if (!e.target.closest('.navbar')) {
            links.classList.remove('open');
            btn.classList.remove('open');
            btn.setAttribute('aria-expanded', 'false');
        }
    });
})();
</script>
