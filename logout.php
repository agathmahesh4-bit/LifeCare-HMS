<?php
// ============================================================
// logout.php  ─  Admin Logout
// Location  : logout.php  (project root)
// Project   : LifeCare Hospital Management System
// ============================================================

session_start();        // Start session so we can access & destroy it

// Unset all session variables
session_unset();

// Destroy the session completely
session_destroy();

// Redirect to login page
header('Location: /HMS/login.php');
exit();
?>
