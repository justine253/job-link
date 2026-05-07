<?php
session_start();
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/auth_guard.php';
require_role('employer');

$user_id = $_SESSION['user_id'];
$emp     = mysqli_fetch_assoc(mysqli_query($conn,
    "SELECT * FROM employer_profiles WHERE user_id = $user_id"));

$id  = (int)($_GET['id'] ?? 0);
$job = mysqli_fetch_assoc(mysqli_query($conn,
    "SELECT * FROM jobs WHERE id = $id AND employer_id = {$emp['id']}"));

if ($job) {
    $new_status = 'closed';
    $stmt = mysqli_prepare($conn, 'UPDATE jobs SET status=? WHERE id=?');
    mysqli_stmt_bind_param($stmt, 'si', $new_status, $id);
    mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);
}

header('Location: /job-link/employer/dashboard.php');
exit;
?>
