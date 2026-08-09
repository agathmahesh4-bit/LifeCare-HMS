<?php
// ============================================================
// login.php - Admin Login Page
// Project: Hospital Management System
// ============================================================

session_start();                // Start session

// If admin is already logged in, redirect to dashboard
if (isset($_SESSION['admin_logged_in']) && $_SESSION['admin_logged_in'] === true) {
    header("Location: admin/dashboard.php");
    exit();
}

require_once 'includes/db.php'; // Database connection

$error   = '';   // To store error message
$success = '';   // To store success message

// ---- Process Login Form Submission ----
if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    // Get form inputs and sanitize them
    $username = trim(mysqli_real_escape_string($conn, $_POST['username']));
    $password = trim($_POST['password']);

    // Validate that fields are not empty
    if (empty($username) || empty($password)) {
        $error = "⚠️ Please enter both username and password.";
    } else {
        // Hash the password using MD5 (same as stored in DB)
        $hashed_password = MD5($password);

        // Query to find admin with matching credentials
        $query  = "SELECT * FROM admin WHERE username = '$username' AND password = '$hashed_password'";
        $result = mysqli_query($conn, $query);

        if ($result && mysqli_num_rows($result) == 1) {
            // Login successful
            $admin_data = mysqli_fetch_assoc($result);

            // Store admin info in session
            $_SESSION['admin_logged_in'] = true;
            $_SESSION['admin_id']        = $admin_data['id'];
            $_SESSION['admin_username']  = $admin_data['username'];

            // Redirect to dashboard
            header("Location: admin/dashboard.php");
            exit();
        } else {
            // Login failed
            $error = "❌ Invalid username or password. Please try again.";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Admin Login - LifeCare Hospital Management System">
    <title>Admin Login | LifeCare HMS</title>
    <link rel="stylesheet" href="css/style.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
</head>
<body>

<!-- ====== LOGIN PAGE ====== -->
<div class="login-page">
    <div class="login-card fade-in">

        <!-- Hospital Logo & Title -->
        <div class="login-icon">🏥</div>
        <h2>Admin Login</h2>
        <p>Sign in to access the Hospital Management Dashboard</p>

        <!-- Error / Success Messages -->
        <?php if (!empty($error)): ?>
            <div class="alert alert-danger"><?php echo $error; ?></div>
        <?php endif; ?>

        <?php if (!empty($success)): ?>
            <div class="alert alert-success"><?php echo $success; ?></div>
        <?php endif; ?>

        <!-- Login Form -->
        <form method="POST" action="login.php" style="text-align:left;">

            <!-- Username Field -->
            <div class="form-group">
                <label for="username">👤 Username</label>
                <input
                    type="text"
                    id="username"
                    name="username"
                    class="form-control"
                    placeholder="Enter admin username"
                    value="<?php echo isset($_POST['username']) ? htmlspecialchars($_POST['username']) : ''; ?>"
                    required
                    autocomplete="username"
                >
            </div>

            <!-- Password Field -->
            <div class="form-group">
                <label for="password">🔒 Password</label>
                <input
                    type="password"
                    id="password"
                    name="password"
                    class="form-control"
                    placeholder="Enter your password"
                    required
                    autocomplete="current-password"
                >
            </div>

            <!-- Submit Button -->
            <button type="submit" class="btn btn-primary" style="width:100%; justify-content:center; padding:13px;">
                🔐 Login to Dashboard
            </button>

        </form>

        <!-- Back to Home -->
        <div style="margin-top:20px; text-align:center;">
            <a href="index.php" style="color:var(--text-light); font-size:.88rem;">← Back to Home</a>
        </div>

        <!-- Default Credentials Hint (for development) -->
        <div style="margin-top:22px; padding:14px; background:var(--primary-light); border-radius:8px; text-align:center;">
            <p style="font-size:.82rem; color:var(--primary); font-weight:600;">
                📌 Default: <strong>admin</strong> / <strong>admin123</strong>
            </p>
        </div>

    </div>
</div>

</body>
</html>
