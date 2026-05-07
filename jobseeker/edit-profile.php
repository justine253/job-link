<?php
session_start();
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/auth_guard.php';
require_role('jobseeker');

$user_id = $_SESSION['user_id'];
$profile = mysqli_fetch_assoc(mysqli_query($conn,
    "SELECT * FROM jobseeker_profiles WHERE user_id = $user_id"));

$success = false;
$errors  = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $headline = trim($_POST['headline']  ?? '');
    $about    = trim($_POST['about']     ?? '');
    $location = trim($_POST['location']  ?? '');
    $skills   = trim($_POST['skills']    ?? '');

    $stmt = mysqli_prepare($conn,
        'UPDATE jobseeker_profiles SET headline=?, about=?, location=? WHERE id=?');
    mysqli_stmt_bind_param($stmt, 'sssi', $headline, $about, $location, $profile['id']);
    mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);

    mysqli_query($conn, "DELETE FROM skills WHERE jobseeker_id = {$profile['id']}");
    if ($skills) {
        $skill_list = array_filter(array_map('trim', explode(',', $skills)));
        foreach ($skill_list as $sk) {
            $sk   = substr($sk, 0, 80);
            $stmt = mysqli_prepare($conn,
                'INSERT INTO skills (jobseeker_id, skill_name) VALUES (?,?)');
            mysqli_stmt_bind_param($stmt, 'is', $profile['id'], $sk);
            mysqli_stmt_execute($stmt);
            mysqli_stmt_close($stmt);
        }
    }

    $profile  = mysqli_fetch_assoc(mysqli_query($conn,
        "SELECT * FROM jobseeker_profiles WHERE user_id = $user_id"));
    $success  = true;
}

$existing_skills = [];
$sk_res = mysqli_query($conn, "SELECT skill_name FROM skills WHERE jobseeker_id = {$profile['id']}");
while ($r = mysqli_fetch_assoc($sk_res)) {
    $existing_skills[] = $r['skill_name'];
}

$page_title = 'Edit Profile';
require_once __DIR__ . '/../includes/header.php';
?>

<div class="dash-layout">
  <aside class="sidebar">
    <div style="margin-bottom:24px;">
      <div class="profile-avatar" style="width:52px;height:52px;font-size:1.1rem;margin-bottom:10px;">
        <?= strtoupper(substr($_SESSION['first_name'],0,1)) ?>
      </div>
      <div style="font-weight:600;"><?= htmlspecialchars($_SESSION['first_name']) ?></div>
      <div style="font-size:.82rem;color:var(--clr-muted);">Jobseeker</div>
    </div>
    <ul class="sidebar-nav">
      <li><a href="/job-link/jobseeker/dashboard.php">Dashboard</a></li>
      <li><a href="/job-link/jobseeker/profile.php?id=<?= $profile['id'] ?>">My Profile</a></li>
      <li><a href="/job-link/jobseeker/edit-profile.php" class="active">Edit Profile</a></li>
      <li><a href="/job-link/jobs.php">Browse Jobs</a></li>
    </ul>
  </aside>

  <main class="dash-content">
    <h2 style="margin-bottom:24px;">Edit My Profile</h2>

    <?php if ($success): ?>
      <div style="background:#DCFCE7;border:1px solid #86EFAC;border-radius:var(--radius-sm);
                  padding:12px 16px;margin-bottom:20px;">
        <p style="color:#166534;">&#10003; Profile updated successfully.</p>
      </div>
    <?php endif; ?>

    <div class="card">
      <form action="edit-profile.php" method="POST">
        <div class="form-group">
          <label>Professional Headline</label>
          <input type="text" name="headline" placeholder="e.g. Frontend Developer"
                 value="<?= htmlspecialchars($profile['headline'] ?? '') ?>"/>
        </div>
        <div class="form-group">
          <label>Location</label>
          <input type="text" name="location" placeholder="e.g. Kigali, Rwanda"
                 value="<?= htmlspecialchars($profile['location'] ?? '') ?>"/>
        </div>
        <div class="form-group">
          <label>About Me</label>
          <textarea name="about" rows="6" placeholder="Write a short bio..."><?= htmlspecialchars($profile['about'] ?? '') ?></textarea>
        </div>
        <div class="form-group">
          <label>Skills <span style="font-weight:400;color:var(--clr-muted);">(comma-separated)</span></label>
          <input type="text" name="skills" placeholder="PHP, MySQL, HTML, CSS"
                 value="<?= htmlspecialchars(implode(', ', $existing_skills)) ?>"/>
          <div class="form-hint">Example: PHP, MySQL, JavaScript, Figma</div>
        </div>
        <button type="submit" class="btn btn-primary">Save Changes</button>
      </form>
    </div>
  </main>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
