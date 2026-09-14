<?php
// ============================================================
// db.php  -  Database Configuration & Global Constants
// Location : backend/config/db.php
// Project  : LifeCare Hospital Management System
// ============================================================

// ----------------------------------------------------------
// BASE_URL  - root URL of the project (no trailing slash).
// ----------------------------------------------------------
if (!defined('BASE_URL')) {
    define('BASE_URL', '/HMS');
}

// ----------------------------------------------------------
// Database Credentials (XAMPP defaults)
// ----------------------------------------------------------
if (!defined('DB_HOST')) define('DB_HOST', 'localhost');
if (!defined('DB_USER')) define('DB_USER', 'root');
if (!defined('DB_PASS')) define('DB_PASS', '');
if (!defined('DB_NAME')) define('DB_NAME', 'hospital_db');

// ----------------------------------------------------------
// Create Connection  (suppress native warnings — we handle it)
// ----------------------------------------------------------
$conn = @mysqli_connect(DB_HOST, DB_USER, DB_PASS, DB_NAME);

// ----------------------------------------------------------
// Connection failed — show friendly error and stop
// ----------------------------------------------------------
if (!$conn) {
    $err = mysqli_connect_error();
    die("
    <!DOCTYPE html>
    <html lang='en'>
    <head>
        <meta charset='UTF-8'>
        <meta name='viewport' content='width=device-width,initial-scale=1'>
        <title>Database Error | LifeCare HMS</title>
        <style>
            *{box-sizing:border-box;margin:0;padding:0}
            body{font-family:Arial,sans-serif;background:#f5f5f5;
                 display:flex;align-items:center;justify-content:center;min-height:100vh;padding:20px}
            .box{background:#fff;border-radius:12px;padding:36px 32px;
                 max-width:540px;width:100%;box-shadow:0 4px 24px rgba(0,0,0,.12);
                 border-top:5px solid #c62828;}
            h2{color:#c62828;margin-bottom:12px;font-size:1.3rem}
            p{color:#555;line-height:1.6;margin-bottom:10px;font-size:.95rem}
            code{background:#f5f5f5;padding:2px 8px;border-radius:4px;font-size:.88rem;color:#333}
            .step{background:#fff8e1;border-left:4px solid #f9a825;
                  padding:12px 16px;border-radius:0 8px 8px 0;margin-top:16px}
            .step p{margin-bottom:6px}
            a{color:#1a73e8;text-decoration:none}
        </style>
    </head>
    <body>
        <div class='box'>
            <h2>&#9888;&#65039; Database Connection Failed</h2>
            <p><strong>Error:</strong> $err</p>
            <p>MySQL is not running or the database <code>hospital_db</code> does not exist.</p>
            <div class='step'>
                <p><strong>Fix in 3 steps:</strong></p>
                <p>1. Open <strong>XAMPP Control Panel</strong> and <strong>Start</strong> both Apache &amp; MySQL.</p>
                <p>2. Visit <a href='http://localhost/phpmyadmin' target='_blank'>phpMyAdmin</a> and import <code>database/hospital.sql</code></p>
                <p>3. Refresh this page.</p>
            </div>
        </div>
    </body>
    </html>
    ");
}

// Use UTF-8 character set
mysqli_set_charset($conn, 'utf8mb4');
?>
