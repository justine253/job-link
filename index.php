<?php
session_start();
require_once __DIR__ . '/includes/db.php';

$jobs_result  = mysqli_query($conn,
    "SELECT j.*, ep.company_name, ep.location AS company_location
     FROM jobs j
     JOIN employer_profiles ep ON ep.id = j.employer_id
     WHERE j.status = 'active'
     ORDER BY j.created_at DESC
     LIMIT 3");

$total_jobs   = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) c FROM jobs WHERE status='active'"))['c'];
$total_users  = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) c FROM users"))['c'];
$total_emp    = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) c FROM employer_profiles"))['c'];

$page_title = 'Home';
require_once __DIR__ . '/includes/header.php';
?>

<section class="hero">
  <span class="badge badge-accent" style="margin-bottom:16px;display:inline-block;">
    <?= $total_jobs ?> Active Listings
  </span>
  <h1>Connect Talent<br>with Opportunity</h1>
  <p>Job-Link brings employers and jobseekers together.<br>
     Post vacancies, build your profile, and apply — all in one place.</p>
  <div class="hero-actions">
    <a href="/job-link/jobs.php"     class="btn btn-primary">Browse Jobs</a>
    <a href="/job-link/register.php" class="btn btn-outline">Post a Vacancy</a>
  </div>
</section>

<div class="container">
  <div class="grid-3" style="margin-bottom:60px;">
    <div class="stat-card text-center"><div class="stat-num"><?= $total_jobs ?></div><div class="stat-label">Active Jobs</div></div>
    <div class="stat-card text-center"><div class="stat-num"><?= $total_users ?></div><div class="stat-label">Registered Users</div></div>
    <div class="stat-card text-center"><div class="stat-num"><?= $total_emp ?></div><div class="stat-label">Companies Hiring</div></div>
  </div>
</div>

<section class="section" style="background:#fff;border-top:1px solid var(--clr-border);">
  <div class="container">
    <div class="section-header text-center">
      <h2>How It Works</h2>
      <p>Three simple steps to get started</p>
    </div>
    <div class="grid-3">
      <div class="card text-center">
        <div style="font-size:2rem;margin-bottom:12px;">📝</div>
        <h3>1. Create an Account</h3>
        <p style="margin-top:8px;font-size:.9rem;">Register as a <strong>Jobseeker</strong> or <strong>Employer</strong>.</p>
      </div>
      <div class="card text-center">
        <div style="font-size:2rem;margin-bottom:12px;">🔍</div>
        <h3>2. Build Your Presence</h3>
        <p style="margin-top:8px;font-size:.9rem;">Fill your profile or post job vacancies with full details.</p>
      </div>
      <div class="card text-center">
        <div style="font-size:2rem;margin-bottom:12px;">🤝</div>
        <h3>3. Connect</h3>
        <p style="margin-top:8px;font-size:.9rem;">Apply directly to vacancies or review incoming applications.</p>
      </div>
    </div>
  </div>
</section>

<section class="section">
  <div class="container">
    <div class="section-header flex-between">
      <div><h2>Latest Jobs</h2><p>Updated daily</p></div>
      <a href="/job-link/jobs.php" class="btn btn-ghost">View All →</a>
    </div>
    <div style="display:flex;flex-direction:column;gap:14px;">
      <?php if (mysqli_num_rows($jobs_result) === 0): ?>
        <p class="text-muted">No jobs posted yet.</p>
      <?php else: ?>
        <?php while ($job = mysqli_fetch_assoc($jobs_result)): ?>
          <a href="/job-link/jobs.php" style="display:block;">
            <div class="job-card">
              <div class="job-logo"><?= strtoupper(substr($job['company_name'], 0, 1)) ?></div>
              <div class="job-info">
                <h3><?= htmlspecialchars($job['title']) ?></h3>
                <div class="job-company"><?= htmlspecialchars($job['company_name']) ?> &mdash; <?= htmlspecialchars($job['location']) ?></div>
                <div class="job-meta">
                  <span class="badge badge-primary"><?= htmlspecialchars($job['job_type']) ?></span>
                  <span class="badge badge-muted"><?= $job['remote'] === 'yes' ? 'Remote' : ($job['remote'] === 'hybrid' ? 'Hybrid' : 'On-site') ?></span>
                </div>
              </div>
              <div style="font-size:.82rem;color:var(--clr-muted);flex-shrink:0;">
                <?= date('M j', strtotime($job['created_at'])) ?>
              </div>
            </div>
          </a>
        <?php endwhile; ?>
      <?php endif; ?>
    </div>
  </div>
</section>

<section style="background:var(--clr-primary);padding:60px 24px;text-align:center;">
  <h2 style="color:#fff;margin-bottom:12px;">Ready to find your next job?</h2>
  <p style="color:rgba(255,255,255,.7);margin-bottom:28px;">Join thousands of professionals already using Job-Link.</p>
  <a href="/job-link/register.php" class="btn btn-accent">Get Started — It's Free</a>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
