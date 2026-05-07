<?php
session_start();
require_once __DIR__ . '/includes/db.php';

if (isset($_SESSION['user_id'])) {
    header('Location: /job-link/index.php');
    exit;
}

$errors = [];
$old    = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $old = $_POST;

    $first_name = trim($_POST['first_name'] ?? '');
    $last_name  = trim($_POST['last_name']  ?? '');
    $email      = trim($_POST['email']      ?? '');
    $password   = $_POST['password']        ?? '';
    $password2  = $_POST['password_confirm']?? '';
    $role       = $_POST['role']            ?? '';

    if (!$first_name)                          $errors[] = 'First name is required.';
    if (!$last_name)                           $errors[] = 'Last name is required.';
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = 'Valid email is required.';
    if (strlen($password) < 8)                 $errors[] = 'Password must be at least 8 characters.';
    if ($password !== $password2)              $errors[] = 'Passwords do not match.';
    if (!in_array($role, ['jobseeker','employer'])) $errors[] = 'Please select a role.';

    if (empty($errors)) {
        $stmt = mysqli_prepare($conn, 'SELECT id FROM users WHERE email = ?');
        mysqli_stmt_bind_param($stmt, 's', $email);
        mysqli_stmt_execute($stmt);
        mysqli_stmt_store_result($stmt);
        if (mysqli_stmt_num_rows($stmt) > 0) {
            $errors[] = 'An account with this email already exists.';
        }
        mysqli_stmt_close($stmt);
    }

    if (empty($errors)) {
        $hash = password_hash($password, PASSWORD_DEFAULT);

        $stmt = mysqli_prepare($conn,
            'INSERT INTO users (first_name, last_name, email, password_hash, role) VALUES (?,?,?,?,?)');
        mysqli_stmt_bind_param($stmt, 'sssss', $first_name, $last_name, $email, $hash, $role);
        mysqli_stmt_execute($stmt);
        $user_id = mysqli_insert_id($conn);
        mysqli_stmt_close($stmt);

        if ($role === 'employer') {
            $company = trim($_POST['company_name'] ?? $first_name . ' ' . $last_name);
            $stmt = mysqli_prepare($conn,
                'INSERT INTO employer_profiles (user_id, company_name) VALUES (?,?)');
            mysqli_stmt_bind_param($stmt, 'is', $user_id, $company);
            mysqli_stmt_execute($stmt);
            mysqli_stmt_close($stmt);
        } else {
            $stmt = mysqli_prepare($conn,
                'INSERT INTO jobseeker_profiles (user_id) VALUES (?)');
            mysqli_stmt_bind_param($stmt, 'i', $user_id);
            mysqli_stmt_execute($stmt);
            mysqli_stmt_close($stmt);
        }

        $_SESSION['user_id']    = $user_id;
        $_SESSION['first_name'] = $first_name;
        $_SESSION['role']       = $role;

        if ($role === 'employer') {
            header('Location: /job-link/employer/dashboard.php');
        } else {
            header('Location: /job-link/jobseeker/dashboard.php');
        }
        exit;
    }
}

$page_title = 'Register';
require_once __DIR__ . '/includes/header.php';
?>

<div class="auth-wrapper">
  <div class="auth-card">
    <h2>Create Account</h2>
    <p class="subtitle text-muted">Join Job-Link today — it's free.</p>

    <?php if ($errors): ?>
      <div style="background:#FEE2E2;border:1px solid #FECACA;border-radius:var(--radius-sm);
                  padding:12px 16px;margin-bottom:20px;">
        <?php foreach ($errors as $e): ?>
          <p style="color:#991B1B;font-size:.875rem;margin:2px 0;">&#x26A0; <?= htmlspecialchars($e) ?></p>
        <?php endforeach; ?>
      </div>
    <?php endif; ?>

    <div class="role-selector">
      <label class="role-option">
        <input type="radio" name="role_ui" value="jobseeker"
          <?= (($old['role'] ?? 'jobseeker') === 'jobseeker') ? 'checked' : '' ?> />
        <span class="role-icon">👤</span>
        <span class="role-label">Jobseeker</span>
      </label>
      <label class="role-option">
        <input type="radio" name="role_ui" value="employer"
          <?= (($old['role'] ?? '') === 'employer') ? 'checked' : '' ?> />
        <span class="role-icon">🏢</span>
        <span class="role-label">Employer</span>
      </label>
    </div>

    <form action="register.php" method="POST">
      <input type="hidden" name="role" id="role_hidden"
             value="<?= htmlspecialchars($old['role'] ?? 'jobseeker') ?>"/>

      <div class="grid-2" style="gap:14px;">
        <div class="form-group">
          <label>First Name</label>
          <input type="text" name="first_name" required
                 value="<?= htmlspecialchars($old['first_name'] ?? '') ?>"/>
        </div>
        <div class="form-group">
          <label>Last Name</label>
          <input type="text" name="last_name" required
                 value="<?= htmlspecialchars($old['last_name'] ?? '') ?>"/>
        </div>
      </div>

      <div class="form-group" id="company_field" style="display:none;">
        <label>Company Name</label>
        <input type="text" name="company_name"
               value="<?= htmlspecialchars($old['company_name'] ?? '') ?>"/>
      </div>

      <div class="form-group">
        <label>Email Address</label>
        <input type="email" name="email" required
               value="<?= htmlspecialchars($old['email'] ?? '') ?>"/>
      </div>
      <div class="form-group">
        <label>Password</label>
        <input type="password" name="password" required/>
      </div>
      <div class="form-group">
        <label>Confirm Password</label>
        <input type="password" name="password_confirm" required/>
      </div>

      <button type="submit" class="btn btn-primary w-full">Create My Account</button>
    </form>

    <div class="auth-footer">
      Already have an account? <a href="login.php">Log In</a>
    </div>
  </div>
</div>

<script>
const radios    = document.querySelectorAll('input[name="role_ui"]');
const hidden    = document.getElementById('role_hidden');
const compField = document.getElementById('company_field');

function syncRole() {
  const val = document.querySelector('input[name="role_ui"]:checked').value;
  hidden.value = val;
  compField.style.display = val === 'employer' ? 'block' : 'none';
}
radios.forEach(r => r.addEventListener('change', syncRole));
syncRole();
</script>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
