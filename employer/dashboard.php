<?php
session_start();
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/auth_guard.php';
require_role('employer');

$user_id = $_SESSION['user_id'];
$emp     = mysqli_fetch_assoc(mysqli_query($conn,
    "SELECT * FROM employer_profiles WHERE user_id = $user_id"));

$jobs = mysqli_query($conn,
    "SELECT j.*,
            (SELECT COUNT(*) FROM applications a WHERE a.job_id = j.id) AS app_count
     FROM jobs j
     WHERE j.employer_id = {$emp['id']}
     ORDER BY j.created_at DESC");

$total_jobs = mysqli_fetch_assoc(mysqli_query($conn,
    "SELECT COUNT(*) c FROM jobs WHERE employer_id={$emp['id']} AND status='active'"))['c'];
$total_apps = mysqli_fetch_assoc(mysqli_query($conn,
    "SELECT COUNT(*) c FROM applications a
     JOIN jobs j ON j.id=a.job_id WHERE j.employer_id={$emp['id']}"))['c'];
$new_apps   = mysqli_fetch_assoc(mysqli_query($conn,
    "SELECT COUNT(*) c FROM applications a
     JOIN jobs j ON j.id=a.job_id
     WHERE j.employer_id={$emp['id']}
       AND a.applied_at >= DATE_SUB(NOW(), INTERVAL 7 DAY)"))['c'];

$page_title = 'Employer Dashboard';
require_once __DIR__ . '/../includes/header.php';
?>

<div class="dash-layout">
  <aside class="sidebar">
    <div style="margin-bottom:24px;">
      <div class="profile-avatar" style="width:52px;height:52px;font-size:1.1rem;margin-bottom:10px;background:var(--clr-accent);">
        <?= strtoupper(substr($emp['company_name'],0,1)) ?>
      </div>
      <div style="font-weight:600;"><?= htmlspecialchars($emp['company_name']) ?></div>
      <div style="font-size:.82rem;color:var(--clr-muted);">Employer</div>
    </div>
    <ul class="sidebar-nav">
      <li><a href="/job-link/employer/dashboard.php" class="active">Dashboard</a></li>
      <li><a href="/job-link/employer/post-job.php">Post a Job</a></li>
      <li><a href="/job-link/jobseekers.php">Browse Candidates</a></li>
    </ul>
  </aside>

  <main class="dash-content">
    <div class="flex-between" style="margin-bottom:28px;">
      <div>
        <h2 style="margin-bottom:4px;">Employer Dashboard</h2>
        <p>Manage your job postings and review applicants.</p>
      </div>
      <a href="/job-link/employer/post-job.php" class="btn btn-accent">+ Post New Job</a>
    </div>

    <div class="grid-3" style="margin-bottom:36px;">
      <div class="stat-card"><div class="stat-num"><?= $total_jobs ?></div><div class="stat-label">Active Vacancies</div></div>
      <div class="stat-card"><div class="stat-num"><?= $total_apps ?></div><div class="stat-label">Total Applicants</div></div>
      <div class="stat-card"><div class="stat-num"><?= $new_apps ?></div><div class="stat-label">New This Week</div></div>
    </div>

    <h3 style="margin-bottom:16px;">My Job Postings</h3>

    <?php if (mysqli_num_rows($jobs) === 0): ?>
      <p class="text-muted">No jobs posted yet. <a href="/job-link/employer/post-job.php">Post your first job</a></p>
    <?php else: ?>
      <div style="display:flex;flex-direction:column;gap:12px;">
        <?php while ($job = mysqli_fetch_assoc($jobs)): ?>
          <div class="job-card">
            <div class="job-logo"><?= strtoupper(substr($emp['company_name'],0,1)) ?></div>
            <div class="job-info">
              <h3><?= htmlspecialchars($job['title']) ?></h3>
              <div class="job-company">Posted <?= date('M j, Y', strtotime($job['created_at'])) ?></div>
              <div class="job-meta" style="margin-top:8px;">
                <?php if ($job['status']==='active'): ?>
                  <span class="badge badge-success">Active</span>
                <?php else: ?>
                  <span class="badge" style="background:#FEE2E2;color:#991B1B;">Closed</span>
                <?php endif; ?>
                <span class="badge badge-muted"><?= $job['app_count'] ?> Applicant<?= $job['app_count']!==1?'s':'' ?></span>
              </div>
            </div>
            <div style="display:flex;gap:8px;flex-shrink:0;align-items:center;flex-wrap:wrap;">
              <a href="/job-link/employer/applicants.php?job_id=<?= $job['id'] ?>"
                 class="btn btn-ghost" style="font-size:.82rem;padding:6px 12px;">View Applicants</a>
              <?php if ($job['status']==='active'): ?>
                <a href="/job-link/employer/close-job.php?id=<?= $job['id'] ?>"
                   class="btn btn-outline" style="font-size:.82rem;padding:6px 12px;"
                   onclick="return confirm('Close this job?')">Close</a>
              <?php else: ?>
                <a href="/job-link/employer/reopen-job.php?id=<?= $job['id'] ?>"
                   class="btn btn-outline" style="font-size:.82rem;padding:6px 12px;">Reopen</a>
              <?php endif; ?>
            </div>
          </div>
        <?php endwhile; ?>
      </div>
    <?php endif; ?>
  </main>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
