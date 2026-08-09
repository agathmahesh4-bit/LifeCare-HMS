<?php
// ============================================================
// logout.php - Admin Logout
// Project: Hospital Management System
// ============================================================

session_start();    // Start session to access session variables

// Destroy all session data
session_unset();    // Remove all session variables
session_destroy();  // Destroy the session

// Redirect to login page with a success message
// We use a GET parameter to show a message on the login page
header("Location: login.php?msg=loggedout");
exit();
?>
