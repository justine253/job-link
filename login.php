<?php
session_start();
require_once __DIR__ . '/includes/db.php';

if (isset($_SESSION['user_id'])) {
    header('Location: /job-link/index.php');
    exit;
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email    = trim($_POST['email']    ?? '');
    $password = $_POST['password']      ?? '';

    if ($email && $password) {
        $stmt = mysqli_prepare($conn,
            'SELECT id, first_name, password_hash, role FROM users WHERE email = ?');
        mysqli_stmt_bind_param($stmt, 's', $email);
        mysqli_stmt_execute($stmt);
        $result = mysqli_stmt_get_result($stmt);
        $user   = mysqli_fetch_assoc($result);
        mysqli_stmt_close($stmt);

        if ($user && password_verify($password, $user['password_hash'])) {
            $_SESSION['user_id']    = $user['id'];
            $_SESSION['first_name'] = $user['first_name'];
            $_SESSION['role']       = $user['role'];

            if ($user['role'] === 'employer') {
                header('Location: /job-link/employer/dashboard.php');
            } else {
                header('Location: /job-link/jobseeker/dashboard.php');
            }
            exit;
        } else {
            $error = 'Incorrect email or password.';
        }
    } else {
        $error = 'Please fill in all fields.';
    }
}

$page_title = 'Log In';
require_once __DIR__ . '/includes/header.php';
?>

<div class="auth-wrapper">
  <div class="auth-card">
    <h2>Welcome Back</h2>
    <p class="subtitle text-muted">Log in to your Job-Link account.</p>

    <?php if ($error): ?>
      <div style="background:#FEE2E2;border:1px solid #FECACA;border-radius:var(--radius-sm);
                  padding:12px 16px;margin-bottom:20px;">
        <p style="color:#991B1B;font-size:.875rem;">&#x26A0; <?= htmlspecialchars($error) ?></p>
      </div>
    <?php endif; ?>

    <form action="login.php" method="POST">
      <div class="form-group">
        <label>Email Address</label>
        <input type="email" name="email" required
               value="<?= htmlspecialchars($_POST['email'] ?? '') ?>"/>
      </div>
      <div class="form-group">
        <label>Password</label>
        <input type="password" name="password" required/>
      </div>
      <button type="submit" class="btn btn-primary w-full">Log In</button>
    </form>

    <hr class="divider"/>
    <div class="auth-footer">
      Don't have an account? <a href="register.php">Register here</a>
    </div>
  </div>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
