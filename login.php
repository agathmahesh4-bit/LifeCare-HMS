<?php
// ============================================================
// login.php  ─  Admin Login Page
// Location  : login.php  (project root)
// Project   : LifeCare Hospital Management System
// ============================================================

session_start();
require_once 'backend/config/db.php'; // DB connection + BASE_URL

// ── Redirect if already logged in ───────────────────────────
if (isset($_SESSION['admin_logged_in']) && $_SESSION['admin_logged_in'] === true) {
    header('Location: ' . BASE_URL . '/backend/admin/dashboard.php');
    exit();
}

$error   = '';
$success = '';

// ── Handle Login Form Submission ─────────────────────────────
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // Sanitise inputs
    $username = trim(mysqli_real_escape_string($conn, $_POST['username'] ?? ''));
    $password = trim($_POST['password'] ?? '');

    if ($username === '' || $password === '') {
        $error = '⚠️ Please enter both username and password.';

    } else {
        // Hash password with MD5 (same as stored in DB)
        $hashed = md5($password);

        $sql    = "SELECT * FROM admin
                   WHERE username = '$username' AND password = '$hashed'
                   LIMIT 1";
        $result = mysqli_query($conn, $sql);

        if ($result && mysqli_num_rows($result) === 1) {
            // ── Login success ──
            $admin = mysqli_fetch_assoc($result);

            $_SESSION['admin_logged_in'] = true;
            $_SESSION['admin_id']        = $admin['id'];
            $_SESSION['admin_username']  = $admin['username'];

            header('Location: ' . BASE_URL . '/backend/admin/dashboard.php');
            exit();

        } else {
            $error = '❌ Invalid username or password. Please try again.';
        }
    }
}

$pageTitle  = 'Admin Login';
$activePage = 'login';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($pageTitle) ?> | LifeCare HMS</title>
    <link rel="stylesheet" href="<?= BASE_URL ?>/frontend/css/style.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap"
          rel="stylesheet">
</head>
<body>

<!-- ====== LOGIN PAGE ====== -->
<div class="login-page">
    <div class="login-card fade-in">

        <!-- Icon & Heading -->
        <div class="login-icon">🏥</div>
        <h2>Admin Login</h2>
        <p>Sign in to access the Hospital Management Dashboard</p>

        <!-- Alert Messages -->
        <?php if ($error !== ''): ?>
            <div class="alert alert-danger"><?= $error ?></div>
        <?php endif; ?>

        <?php if ($success !== ''): ?>
            <div class="alert alert-success"><?= $success ?></div>
        <?php endif; ?>

        <!-- Login Form -->
        <form method="POST" action="<?= BASE_URL ?>/login.php" style="text-align:left;">

            <div class="form-group">
                <label for="username">👤 Username</label>
                <input type="text"
                       id="username"
                       name="username"
                       class="form-control"
                       placeholder="Enter admin username"
                       value="<?= htmlspecialchars($_POST['username'] ?? '') ?>"
                       required
                       autocomplete="username">
            </div>

            <div class="form-group">
                <label for="password">🔒 Password</label>
                <input type="password"
                       id="password"
                       name="password"
                       class="form-control"
                       placeholder="Enter your password"
                       required
                       autocomplete="current-password">
            </div>

            <button type="submit"
                    class="btn btn-primary"
                    style="width:100%;justify-content:center;padding:13px;">
                🔐 Login to Dashboard
            </button>
        </form>

        <!-- Back to Home -->
        <div style="margin-top:20px;text-align:center;">
            <a href="<?= BASE_URL ?>/" style="color:var(--text-light);font-size:.88rem;">
                ← Back to Home
            </a>
        </div>

        <!-- Dev hint -->
        <div style="margin-top:22px;padding:14px;background:var(--primary-light);
                    border-radius:8px;text-align:center;">
            <p style="font-size:.82rem;color:var(--primary);font-weight:600;">
                📌 Default: <strong>admin</strong> / <strong>admin123</strong>
            </p>
        </div>

    </div>
</div>

<script src="<?= BASE_URL ?>/frontend/js/main.js"></script>
</body>
</html>
