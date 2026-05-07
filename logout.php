<?php
session_start();
session_unset();
session_destroy();
header('Location: /job-link/login.php');
exit;
?>
