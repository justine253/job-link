<?php
$base = '/job-link';
$logged_in = isset($_SESSION['user_id']);
$role      = $logged_in ? $_SESSION['role'] : '';
$name      = $logged_in ? htmlspecialchars($_SESSION['first_name']) : '';
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8"/>
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title><?= isset($page_title) ? htmlspecialchars($page_title).' — ' : '' ?>Job-Link</title>
  <link rel="stylesheet" href="<?= $base ?>/css/style.css"/>
</head>
<body>
<nav class="navbar">
  <div class="navbar-inner">
    <a href="<?= $base ?>/index.php" class="logo">Job<span>Link</span></a>
    <ul class="nav-links">
      <li><a href="<?= $base ?>/index.php">Home</a></li>
      <li><a href="<?= $base ?>/jobs.php">Browse Jobs</a></li>
      <?php if (!$logged_in || $role === 'employer'): ?>
      <li><a href="<?= $base ?>/jobseekers.php">Jobseekers</a></li>
      <?php endif; ?>
    </ul>
    <div class="nav-actions">
      <?php if ($logged_in): ?>
        <span style="font-size:.9rem;color:var(--clr-muted);">Hi, <strong><?= $name ?></strong></span>
        <?php if ($role === 'employer'): ?>
          <a href="<?= $base ?>/employer/dashboard.php" class="btn btn-ghost">Dashboard</a>
        <?php else: ?>
          <a href="<?= $base ?>/jobseeker/dashboard.php" class="btn btn-ghost">Dashboard</a>
        <?php endif; ?>
        <a href="<?= $base ?>/logout.php" class="btn btn-outline">Log Out</a>
      <?php else: ?>
        <a href="<?= $base ?>/login.php"    class="btn btn-ghost">Log In</a>
        <a href="<?= $base ?>/register.php" class="btn btn-primary">Register</a>
      <?php endif; ?>
    </div>
  </div>
</nav>
