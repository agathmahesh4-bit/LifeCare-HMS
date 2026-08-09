<?php
// ============================================================
// db.php - Database Connection File
// Project: Hospital Management System
// ============================================================

// Database Configuration
define('DB_HOST', 'localhost');      // XAMPP MySQL Host
define('DB_USER', 'root');           // Default XAMPP username
define('DB_PASS', '');               // Default XAMPP password (empty)
define('DB_NAME', 'hospital_db');    // Our database name

// Create MySQL Connection
$conn = mysqli_connect(DB_HOST, DB_USER, DB_PASS, DB_NAME);

// Check Connection
if (!$conn) {
    // If connection fails, show error and stop script
    die("<div style='color:red; text-align:center; padding:20px;'>
         <h3>Database Connection Failed!</h3>
         <p>" . mysqli_connect_error() . "</p>
         <p>Please make sure XAMPP MySQL is running and the database 'hospital_db' exists.</p>
         </div>");
}

// Set character set to utf8 (supports all characters)
mysqli_set_charset($conn, "utf8");
?>
