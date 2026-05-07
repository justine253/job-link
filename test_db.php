<?php
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <title>DB Connection Test — Job-Link</title>
  <link rel="stylesheet" href="css/style.css" />
</head>
<body style="padding: 40px;">

<h2 style="font-family: var(--font-display); color: var(--clr-primary); margin-bottom: 24px;">
  Database Connection Test
</h2>

<?php
// ── Test 1: Connection ────────────────────────────────────────
if ($conn) {
    echo '<p style="color: #1A6B3C; font-weight:600;">✔ Connected to MariaDB successfully.</p>';
} else {
    echo '<p style="color: red;">✘ Connection failed.</p>';
    exit;
}

// ── Test 2: List tables ───────────────────────────────────────
echo '<h3 style="margin: 24px 0 12px; font-family: var(--font-display);">Tables found in <em>job_link</em>:</h3>';
echo '<ul style="font-family: monospace; font-size: 1rem; line-height: 2;">';

$result = mysqli_query($conn, "SHOW TABLES");

if (mysqli_num_rows($result) === 0) {
    echo '<li style="color: orange;">No tables found yet — run the SQL script first.</li>';
} else {
    while ($row = mysqli_fetch_row($result)) {
        echo '<li>📋 ' . htmlspecialchars($row[0]) . '</li>';
    }
}
echo '</ul>';

// ── Test 3: Count rows in users ───────────────────────────────
$result2 = mysqli_query($conn, "SELECT COUNT(*) AS total FROM users");
if ($result2) {
    $row2 = mysqli_fetch_assoc($result2);
    echo '<p style="margin-top: 16px;">Users in database: <strong>' . $row2['total'] . '</strong></p>';
}

<p style="margin-top: 32px; color: var(--clr-muted); font-size: 0.85rem;">
  Remember to delete <code>test_db.php</code> when you are done testing.
</p>

</body>
</html>
?>