<?php
// ============================================================
//  includes/db.php
//  Database connection — include this file at the top of
//  every PHP page that needs to talk to the database.
//
//  Usage:
//      require_once __DIR__ . '/../includes/db.php';
//  Then use $conn anywhere in your script.
// ============================================================


// ── 1. CONNECTION SETTINGS ───────────────────────────────────
// These match XAMPP's defaults. Change only if you set a
// custom MariaDB password in phpMyAdmin.

define('DB_HOST', 'localhost');   // Always localhost with XAMPP
define('DB_USER', 'root');        // Default XAMPP username
define('DB_PASS', '');            // Default XAMPP password (empty)
define('DB_NAME', 'job_link');    // The database we created


// ── 2. OPEN THE CONNECTION ───────────────────────────────────
// mysqli_connect() returns a connection object or FALSE.

$conn = mysqli_connect(DB_HOST, DB_USER, DB_PASS, DB_NAME);


// ── 3. CHECK FOR ERRORS ──────────────────────────────────────
// If the connection fails, stop everything and show the error.
// In production you would log this and show a friendly message.

if (!$conn) {
    die('Database connection failed: ' . mysqli_connect_error());
}


// ── 4. SET CHARACTER ENCODING ────────────────────────────────
// Tell MySQL to use UTF-8 for all data going in and out.
// This prevents garbled characters (especially for accents).

mysqli_set_charset($conn, 'utf8mb4');


// ── HOW TO USE $conn IN YOUR PHP FILES ──────────────────────
//
//  FETCH ROWS (SELECT):
//
//      $result = mysqli_query($conn, "SELECT * FROM users");
//      while ($row = mysqli_fetch_assoc($result)) {
//          echo $row['email'];
//      }
//
//
//  INSERT / UPDATE / DELETE:
//
//      $sql = "INSERT INTO users (first_name, email) VALUES ('Jane', 'jane@example.com')";
//      mysqli_query($conn, $sql);
//      $new_id = mysqli_insert_id($conn);  // get the auto-generated id
//
//
//  SAFE QUERIES with prepared statements (Step 4+):
//
//      $stmt = mysqli_prepare($conn, "SELECT * FROM users WHERE email = ?");
//      mysqli_stmt_bind_param($stmt, "s", $email);
//      mysqli_stmt_execute($stmt);
//      $result = mysqli_stmt_get_result($stmt);
//
// ─────────────────────────────────────────────────────────────
?>
