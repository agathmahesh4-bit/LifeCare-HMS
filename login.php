<?php
// ============================================================
// login.php  -  Admin Login Page
// Project   : LifeCare Hospital Management System
// ============================================================

session_start();
require_once 'backend/config/db.php';

// Already logged in? Go to dashboard
if (isset($_SESSION['admin_logged_in']) && $_SESSION['admin_logged_in'] === true) {
    header('Location: ' . BASE_URL . '/backend/admin/dashboard.php');
    exit();
}

$error = '';

// Handle login form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim(mysqli_real_escape_string($conn, $_POST['username'] ?? ''));
    $password = trim($_POST['password'] ?? '');

    if ($username === '' || $password === '') {
        $error = 'Please enter both username and password.';
    } else {
        $hashed = md5($password);
        $result = mysqli_query($conn,
            "SELECT * FROM admin WHERE username='$username' AND password='$hashed' LIMIT 1"
        );

        if ($result && mysqli_num_rows($result) === 1) {
            $admin = mysqli_fetch_assoc($result);
            $_SESSION['admin_logged_in'] = true;
            $_SESSION['admin_id']        = $admin['id'];
            $_SESSION['admin_username']  = $admin['username'];
            header('Location: ' . BASE_URL . '/backend/admin/dashboard.php');
            exit();
        } else {
            $error = 'Wrong username or password. Please try again.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login | LifeCare HMS</title>
    <link rel="stylesheet" href="<?= BASE_URL ?>/frontend/css/style.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap"
          rel="stylesheet">
    <style>
        /* ── Full-page gradient background ── */
        .login-page {
            min-height: 100vh;
            background: linear-gradient(135deg, #1a73e8 0%, #0097a7 55%, #1557b0 100%);
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }

        /* ── Login card ── */
        .login-card {
            background: #ffffff;
            border-radius: 20px;
            padding: 44px 40px 36px;
            width: 100%;
            max-width: 420px;
            box-shadow: 0 24px 64px rgba(0,0,0,0.22);
            text-align: center;
            animation: popIn .35s ease;
        }

        @keyframes popIn {
            from { opacity:0; transform: scale(0.94) translateY(16px); }
            to   { opacity:1; transform: scale(1)    translateY(0); }
        }

        /* ── Hospital logo circle ── */
        .login-logo {
            width: 80px;
            height: 80px;
            border-radius: 50%;
            background: linear-gradient(135deg, #1a73e8, #0097a7);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 2.2rem;
            margin: 0 auto 18px;
            box-shadow: 0 8px 24px rgba(26,115,232,0.35);
        }

        .login-card h2 {
            font-size: 1.5rem;
            font-weight: 700;
            color: #1a1a2e;
            margin-bottom: 4px;
        }

        .login-card .subtitle {
            font-size: .88rem;
            color: #888;
            margin-bottom: 28px;
        }

        /* ── Error alert ── */
        .login-error {
            background: #ffebee;
            color: #c62828;
            border-left: 4px solid #c62828;
            border-radius: 0 8px 8px 0;
            padding: 11px 14px;
            font-size: .88rem;
            font-weight: 500;
            margin-bottom: 20px;
            text-align: left;
        }

        /* ── Form fields ── */
        .login-form-group {
            margin-bottom: 18px;
            text-align: left;
        }

        .login-form-group label {
            display: block;
            font-size: .8rem;
            font-weight: 600;
            color: #555;
            margin-bottom: 6px;
            text-transform: uppercase;
            letter-spacing: .5px;
        }

        .login-input {
            width: 100%;
            padding: 13px 16px;
            border: 2px solid #d0d8e8;
            border-radius: 10px;
            font-family: 'Poppins', sans-serif;
            font-size: .95rem;
            color: #1a1a2e;
            transition: border-color .2s, box-shadow .2s;
            outline: none;
            background: #f8faff;
        }

        .login-input:focus {
            border-color: #1a73e8;
            background: #fff;
            box-shadow: 0 0 0 4px rgba(26,115,232,0.1);
        }

        /* ── Login button ── */
        .login-btn {
            width: 100%;
            padding: 14px;
            background: linear-gradient(135deg, #1a73e8, #0097a7);
            color: white;
            border: none;
            border-radius: 10px;
            font-family: 'Poppins', sans-serif;
            font-size: 1rem;
            font-weight: 600;
            cursor: pointer;
            margin-top: 6px;
            transition: opacity .2s, transform .2s, box-shadow .2s;
            box-shadow: 0 4px 16px rgba(26,115,232,0.35);
        }

        .login-btn:hover {
            opacity: .92;
            transform: translateY(-2px);
            box-shadow: 0 8px 24px rgba(26,115,232,0.4);
        }

        .login-btn:active { transform: translateY(0); }

        /* ── Default credentials hint ── */
        .credentials-hint {
            background: #e8f0fe;
            border-radius: 10px;
            padding: 12px 16px;
            margin-top: 22px;
            font-size: .82rem;
            color: #1a73e8;
        }

        .credentials-hint strong { font-weight: 700; }

        .cred-row {
            display: flex;
            justify-content: center;
            gap: 20px;
            margin-top: 6px;
        }

        .cred-item {
            background: white;
            border: 1px solid #c5d8fc;
            border-radius: 6px;
            padding: 4px 12px;
            font-size: .82rem;
            font-weight: 600;
            color: #1557b0;
        }

        /* ── Back to home link ── */
        .back-home {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            margin-top: 22px;
            color: #888;
            font-size: .88rem;
            text-decoration: none;
            transition: color .2s;
            border-top: 1px solid #eee;
            padding-top: 18px;
            width: 100%;
            justify-content: center;
        }

        .back-home:hover { color: #1a73e8; }

        /* ── Responsive ── */
        @media (max-width: 480px) {
            .login-card { padding: 32px 22px 28px; }
            .login-card h2 { font-size: 1.3rem; }
        }
    </style>
</head>
<body>

<div class="login-page">
    <div class="login-card fade-in">

        <!-- Hospital Logo -->
        <div class="login-logo">🏥</div>

        <h2>Admin Login</h2>
        <p class="subtitle">LifeCare Hospital Management System</p>

        <!-- Error message -->
        <?php if ($error !== ''): ?>
            <div class="login-error">⚠️ <?= htmlspecialchars($error) ?></div>
        <?php endif; ?>

        <!-- Login Form -->
        <form method="POST" action="<?= BASE_URL ?>/login.php">

            <div class="login-form-group">
                <label for="username">Username</label>
                <input type="text"
                       id="username"
                       name="username"
                       class="login-input"
                       placeholder="admin"
                       value="admin"
                       required
                       autocomplete="username">
            </div>

            <div class="login-form-group">
                <label for="password">Password</label>
                <input type="password"
                       id="password"
                       name="password"
                       class="login-input"
                       placeholder="admin123"
                       value="admin123"
                       required
                       autocomplete="current-password">
            </div>

            <button type="submit" class="login-btn">
                🔐 &nbsp; Login to Dashboard
            </button>

        </form>

        <!-- Default credentials info -->
        <div class="credentials-hint">
            <strong>Default Credentials</strong>
            <div class="cred-row">
                <span class="cred-item">👤 admin</span>
                <span class="cred-item">🔑 admin123</span>
            </div>
        </div>

        <!-- Back to Home -->
        <a href="<?= BASE_URL ?>/" class="back-home">
            ← Back to Home
        </a>

    </div>
</div>

</body>
</html>
