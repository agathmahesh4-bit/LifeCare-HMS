<?php
// ============================================================
// db.php  ─  Database Configuration & Global Constants
// Location : backend/config/db.php
// Project  : LifeCare Hospital Management System
// ============================================================

// ----------------------------------------------------------
// BASE_URL  – root URL of the project (no trailing slash).
// Change this if your project folder is named differently.
// ----------------------------------------------------------
define('BASE_URL', '/HMS');

// ----------------------------------------------------------
// Database Credentials (XAMPP defaults)
// ----------------------------------------------------------
define('DB_HOST', 'localhost');     // MySQL host
define('DB_USER', 'root');          // XAMPP default username
define('DB_PASS', '');              // XAMPP default password (empty)
define('DB_NAME', 'hospital_db');   // Our database

// ----------------------------------------------------------
// Create Connection
// ----------------------------------------------------------
$conn = mysqli_connect(DB_HOST, DB_USER, DB_PASS, DB_NAME);

// ----------------------------------------------------------
// Check Connection
// ----------------------------------------------------------
if (!$conn) {
    die("
    <div style='font-family:sans-serif;color:#c62828;background:#ffebee;
                border-left:4px solid #c62828;padding:24px;margin:40px auto;
                max-width:560px;border-radius:8px;'>
        <h3 style='margin:0 0 10px'>⚠️ Database Connection Failed</h3>
        <p style='margin:0'>" . mysqli_connect_error() . "</p>
        <p style='margin:10px 0 0;font-size:.88rem;opacity:.8;'>
            Make sure XAMPP MySQL is running and the database
            <strong>hospital_db</strong> exists.<br>
            Import <code>database/hospital.sql</code> via phpMyAdmin.
        </p>
    </div>");
}

// Use UTF-8 character set (supports all languages/symbols)
mysqli_set_charset($conn, 'utf8');
?>
