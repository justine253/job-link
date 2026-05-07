<?php
session_start();
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/auth_guard.php';
require_role('employer');

$user_id = $_SESSION['user_id'];
$emp     = mysqli_fetch_assoc(mysqli_query($conn,
    "SELECT * FROM employer_profiles WHERE user_id = $user_id"));

$job_id  = (int)($_GET['job_id'] ?? 0);
$job     = mysqli_fetch_assoc(mysqli_query($conn,
    "SELECT * FROM jobs WHERE id = $job_id AND employer_id = {$emp['id']}"));

if (!$job) { header('Location: /job-link/employer/dashboard.php'); exit; }

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['app_id'], $_POST['status'])) {
    $app_id    = (int)$_POST['app_id'];
    $new_status = $_POST['status'];
    $allowed   = ['pending','under_review','interview','rejected'];
    if (in_array($new_status, $allowed)) {
        $stmt = mysqli_prepare($conn,
            'UPDATE applications SET status=? WHERE id=?');
        mysqli_stmt_bind_param($stmt, 'si', $new_status, $app_id);
        mysqli_stmt_execute($stmt);
        mysqli_stmt_close($stmt);
    }
    header("Location: applicants.php?job_id=$job_id");
    exit;
}

$apps = mysqli_query($conn,
    "SELECT a.*, u.first_name, u.last_name, u.email, jp.headline, jp.location, jp.id AS profile_id
     FROM applications a
     JOIN jobseeker_profiles jp ON jp.id = a.jobseeker_id
     JOIN users u ON u.id = jp.user_id
     WHERE a.job_id = $job_id
     ORDER BY a.applied_at DESC");

$page_title = 'Applicants — '.$job['title'];
require_once __DIR__ . '/../includes/header.php';

$status_styles = [
    'pending'      => 'background:#FEF9C3;color:#854D0E;',
    'under_review' => 'background:#DCFCE7;color:#166534;',
    'interview'    => 'background:#DBEAFE;color:#1E40AF;',
    'rejected'     => 'background:#FEE2E2;color:#991B1B;',
];
?>

<div class="dash-layout">
  <aside class="sidebar">
    <div style="margin-bottom:24px;">
      <div class="profile-avatar" style="width:52px;height:52px;font-size:1.1rem;margin-bottom:10px;background:var(--clr-accent);">
        <?= strtoupper(substr($emp['company_name'],0,1)) ?>
      </div>
      <div style="font-weight:600;"><?= htmlspecialchars($emp['company_name']) ?></div>
    </div>
    <ul class="sidebar-nav">
      <li><a href="/job-link/employer/dashboard.php">Dashboard</a></li>
      <li><a href="/job-link/employer/post-job.php">Post a Job</a></li>
      <li><a href="/job-link/jobseekers.php">Browse Candidates</a></li>
    </ul>
  </aside>

  <main class="dash-content">
    <div style="margin-bottom:24px;">
      <a href="/job-link/employer/dashboard.php" style="color:var(--clr-muted);font-size:.9rem;">← Back to Dashboard</a>
      <h2 style="margin-top:10px;margin-bottom:4px;">Applicants for: <?= htmlspecialchars($job['title']) ?></h2>
      <p><?= mysqli_num_rows($apps) ?> application<?= mysqli_num_rows($apps)!==1?'s':'' ?> received</p>
    </div>

    <?php if (mysqli_num_rows($apps) === 0): ?>
      <p class="text-muted">No applications yet.</p>
    <?php else: ?>
      <div style="display:flex;flex-direction:column;gap:16px;">
        <?php while ($app = mysqli_fetch_assoc($apps)):
          $initials = strtoupper(substr($app['first_name'],0,1).substr($app['last_name'],0,1));
        ?>
          <div class="card">
            <div class="flex-between" style="flex-wrap:wrap;gap:12px;margin-bottom:16px;">
              <div class="flex-center gap-2">
                <div class="profile-avatar" style="width:48px;height:48px;font-size:1rem;"><?= $initials ?></div>
                <div>
                  <strong><?= htmlspecialchars($app['first_name'].' '.$app['last_name']) ?></strong>
                  <div style="font-size:.85rem;color:var(--clr-muted);">
                    <?= htmlspecialchars($app['headline'] ?: 'Jobseeker') ?>
                    <?php if ($app['location']): ?>&bull; <?= htmlspecialchars($app['location']) ?><?php endif; ?>
                  </div>
                </div>
              </div>
              <div style="display:flex;align-items:center;gap:10px;">
                <span class="badge" style="<?= $status_styles[$app['status']] ?>">
                  <?= ucfirst(str_replace('_',' ',$app['status'])) ?>
                </span>
                <span style="font-size:.82rem;color:var(--clr-muted);">
                  <?= date('M j, Y', strtotime($app['applied_at'])) ?>
                </span>
              </div>
            </div>

            <?php if ($app['cover_letter']): ?>
              <div style="background:var(--clr-bg);border-radius:var(--radius-sm);padding:14px;margin-bottom:14px;">
                <div style="font-size:.78rem;font-weight:600;color:var(--clr-muted);margin-bottom:6px;">COVER LETTER</div>
                <p style="font-size:.9rem;color:var(--clr-text);line-height:1.6;">
                  <?= nl2br(htmlspecialchars($app['cover_letter'])) ?>
                </p>
              </div>
            <?php endif; ?>

            <div style="display:flex;gap:10px;flex-wrap:wrap;align-items:center;">
              <?php if ($app['cv_link']): ?>
                <a href="<?= htmlspecialchars($app['cv_link']) ?>" target="_blank"
                   class="btn btn-ghost" style="font-size:.82rem;padding:6px 12px;">View CV</a>
              <?php endif; ?>
              <a href="/job-link/jobseeker/profile.php?id=<?= $app['profile_id'] ?>"
                 class="btn btn-ghost" style="font-size:.82rem;padding:6px 12px;">View Profile</a>
              <a href="mailto:<?= htmlspecialchars($app['email']) ?>"
                 class="btn btn-ghost" style="font-size:.82rem;padding:6px 12px;">Email</a>

              <form action="applicants.php?job_id=<?= $job_id ?>" method="POST"
                    style="display:flex;gap:6px;align-items:center;margin-left:auto;">
                <input type="hidden" name="app_id" value="<?= $app['id'] ?>"/>
                <select name="status" style="padding:6px 10px;border:1.5px solid var(--clr-border);
                        border-radius:var(--radius-sm);font-family:var(--font-body);font-size:.82rem;">
                  <option value="pending"      <?= $app['status']==='pending'      ?'selected':'' ?>>Pending</option>
                  <option value="under_review" <?= $app['status']==='under_review' ?'selected':'' ?>>Under Review</option>
                  <option value="interview"    <?= $app['status']==='interview'    ?'selected':'' ?>>Interview</option>
                  <option value="rejected"     <?= $app['status']==='rejected'     ?'selected':'' ?>>Rejected</option>
                </select>
                <button type="submit" class="btn btn-primary" style="font-size:.82rem;padding:6px 12px;">Update</button>
              </form>
            </div>
          </div>
        <?php endwhile; ?>
      </div>
    <?php endif; ?>
  </main>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
