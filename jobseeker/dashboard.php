<?php
session_start();
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/auth_guard.php';
require_role('jobseeker');

$user_id = $_SESSION['user_id'];

$profile = mysqli_fetch_assoc(mysqli_query($conn,
    "SELECT * FROM jobseeker_profiles WHERE user_id = $user_id"));

$applications = mysqli_query($conn,
    "SELECT a.*, j.title, j.job_type, j.location, ep.company_name
     FROM applications a
     JOIN jobs j ON j.id = a.job_id
     JOIN employer_profiles ep ON ep.id = j.employer_id
     WHERE a.jobseeker_id = {$profile['id']}
     ORDER BY a.applied_at DESC");

$total_apps     = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) c FROM applications WHERE jobseeker_id={$profile['id']}"))['c'];
$interviews     = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) c FROM applications WHERE jobseeker_id={$profile['id']} AND status='interview'"))['c'];

$page_title = 'My Dashboard';
require_once __DIR__ . '/../includes/header.php';

$status_styles = [
    'pending'      => 'background:#FEF9C3;color:#854D0E;',
    'under_review' => 'background:#DCFCE7;color:#166534;',
    'interview'    => 'background:#DBEAFE;color:#1E40AF;',
    'rejected'     => 'background:#FEE2E2;color:#991B1B;',
];
$status_labels = [
    'pending'      => 'Pending',
    'under_review' => 'Under Review',
    'interview'    => 'Interview',
    'rejected'     => 'Not Selected',
];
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
      <li><a href="/job-link/jobseeker/dashboard.php" class="active">Dashboard</a></li>
      <li><a href="/job-link/jobseeker/profile.php?id=<?= $profile['id'] ?>">My Profile</a></li>
      <li><a href="/job-link/jobseeker/edit-profile.php">Edit Profile</a></li>
      <li><a href="/job-link/jobs.php">Browse Jobs</a></li>
    </ul>
  </aside>

  <main class="dash-content">
    <div style="margin-bottom:32px;">
      <h2 style="margin-bottom:4px;">My Dashboard</h2>
      <p>Welcome back, <?= htmlspecialchars($_SESSION['first_name']) ?>.</p>
    </div>

    <div class="grid-3" style="margin-bottom:36px;">
      <div class="stat-card"><div class="stat-num"><?= $total_apps ?></div><div class="stat-label">Jobs Applied To</div></div>
      <div class="stat-card"><div class="stat-num"><?= $interviews ?></div><div class="stat-label">Interview Invites</div></div>
      <div class="stat-card"><div class="stat-num"><?= $profile['headline'] ? '✔' : '✘' ?></div><div class="stat-label">Profile Complete</div></div>
    </div>

    <div class="flex-between" style="margin-bottom:16px;">
      <h3>My Applications</h3>
      <a href="/job-link/jobs.php" class="btn btn-accent" style="font-size:.85rem;padding:8px 16px;">+ Apply to Job</a>
    </div>

    <?php if (mysqli_num_rows($applications) === 0): ?>
      <p class="text-muted">You haven't applied to any jobs yet. <a href="/job-link/jobs.php">Browse jobs</a></p>
    <?php else: ?>
      <div style="display:flex;flex-direction:column;gap:12px;">
        <?php while ($app = mysqli_fetch_assoc($applications)):
          $st  = $app['status'];
          $sty = $status_styles[$st] ?? '';
          $lbl = $status_labels[$st] ?? $st;
        ?>
          <div class="job-card">
            <div class="job-logo"><?= strtoupper(substr($app['company_name'],0,1)) ?></div>
            <div class="job-info">
              <h3><?= htmlspecialchars($app['title']) ?></h3>
              <div class="job-company"><?= htmlspecialchars($app['company_name']) ?> &mdash; <?= htmlspecialchars($app['location']) ?></div>
              <div class="job-meta" style="margin-top:8px;">
                <span class="badge badge-muted">Applied <?= date('M j', strtotime($app['applied_at'])) ?></span>
                <span class="badge" style="<?= $sty ?>"><?= $lbl ?></span>
              </div>
            </div>
          </div>
        <?php endwhile; ?>
      </div>
    <?php endif; ?>
  </main>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
