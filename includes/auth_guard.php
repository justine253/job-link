<?php
function require_login() {
    if (!isset($_SESSION['user_id'])) {
        header('Location: /job-link/login.php');
        exit;
    }
}

function require_role($role) {
    require_login();
    if ($_SESSION['role'] !== $role) {
        header('Location: /job-link/index.php');
        exit;
    }
}
?>
