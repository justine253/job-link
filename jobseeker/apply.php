<?php
session_start();
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/auth_guard.php';
require_role('jobseeker');

$job_id  = (int)($_GET['job_id'] ?? 0);
if (!$job_id) { header('Location: /job-link/jobs.php'); exit; }

$job = mysqli_fetch_assoc(mysqli_query($conn,
    "SELECT j.*, ep.company_name
     FROM jobs j
     JOIN employer_profiles ep ON ep.id = j.employer_id
     WHERE j.id = $job_id AND j.status = 'active'"));

if (!$job) { header('Location: /job-link/jobs.php'); exit; }

$user_id = $_SESSION['user_id'];
$profile = mysqli_fetch_assoc(mysqli_query($conn,
    "SELECT * FROM jobseeker_profiles WHERE user_id = $user_id"));

$already_applied = mysqli_fetch_assoc(mysqli_query($conn,
    "SELECT id FROM applications WHERE job_id=$job_id AND jobseeker_id={$profile['id']}"));

$success = false;
$error   = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && !$already_applied) {
    $cover  = trim($_POST['cover_letter'] ?? '');
    $cv     = trim($_POST['cv_link']      ?? '');

    $stmt = mysqli_prepare($conn,
        'INSERT INTO applications (job_id, jobseeker_id, cover_letter, cv_link) VALUES (?,?,?,?)');
    mysqli_stmt_bind_param($stmt, 'iiss', $job_id, $profile['id'], $cover, $cv);

    if (mysqli_stmt_execute($stmt)) {
        $success = true;
    } else {
        $error = 'Something went wrong. Please try again.';
    }
    mysqli_stmt_close($stmt);
}

$page_title = 'Apply — '.$job['title'];
require_once __DIR__ . '/../includes/header.php';
?>

<section class="section">
  <div class="container" style="max-width:700px;">

    <div class="card" style="margin-bottom:28px;">
      <div style="display:flex;gap:16px;align-items:center;">
        <div class="job-logo" style="width:56px;height:56px;font-size:1.2rem;">
          <?= strtoupper(substr($job['company_name'],0,1)) ?>
        </div>
        <div>
          <h2 style="margin-bottom:4px;"><?= htmlspecialchars($job['title']) ?></h2>
          <div style="color:var(--clr-muted);">
            <?= htmlspecialchars($job['company_name']) ?> &bull; <?= htmlspecialchars($job['location']) ?>
          </div>
        </div>
      </div>
      <hr class="divider"/>
      <p style="font-size:.9rem;color:var(--clr-text);line-height:1.7;">
        <?= nl2br(htmlspecialchars($job['description'])) ?>
      </p>
      <div style="margin-top:14px;display:flex;gap:8px;">
        <span class="badge badge-primary"><?= htmlspecialchars($job['job_type']) ?></span>
        <span class="badge badge-muted"><?= $job['remote']==='yes'?'Remote':($job['remote']==='hybrid'?'Hybrid':'On-site') ?></span>
      </div>
    </div>

    <?php if ($success): ?>
      <div style="background:#DCFCE7;border:1px solid #86EFAC;border-radius:var(--radius-md);
                  padding:32px;text-align:center;">
        <div style="font-size:2.5rem;margin-bottom:12px;">✅</div>
        <h3 style="margin-bottom:8px;">Application Submitted!</h3>
        <p>You successfully applied to <strong><?= htmlspecialchars($job['title']) ?></strong>.</p>
        <a href="/job-link/jobseeker/dashboard.php" class="btn btn-primary" style="margin-top:20px;">
          View My Applications
        </a>
      </div>

    <?php elseif ($already_applied): ?>
      <div style="background:#FEF9C3;border:1px solid #FDE047;border-radius:var(--radius-md);
                  padding:24px;text-align:center;">
        <p>You have already applied to this job.</p>
        <a href="/job-link/jobseeker/dashboard.php" class="btn btn-ghost" style="margin-top:12px;">
          View Dashboard
        </a>
      </div>

    <?php else: ?>
      <div class="card">
        <h3 style="margin-bottom:6px;">Your Application</h3>
        <p style="font-size:.9rem;margin-bottom:24px;">Fill in the form below to apply.</p>

        <?php if ($error): ?>
          <div style="background:#FEE2E2;padding:12px;border-radius:var(--radius-sm);margin-bottom:16px;">
            <p style="color:#991B1B;font-size:.875rem;"><?= htmlspecialchars($error) ?></p>
          </div>
        <?php endif; ?>

        <form action="apply.php?job_id=<?= $job_id ?>" method="POST">
          <div class="form-group">
            <label>Cover Letter</label>
            <textarea name="cover_letter" rows="7"
              placeholder="Tell the employer why you are the right fit..."><?= htmlspecialchars($_POST['cover_letter'] ?? '') ?></textarea>
          </div>
          <div class="form-group">
            <label>Link to CV / Portfolio <span style="font-weight:400;color:var(--clr-muted);">(optional)</span></label>
            <input type="url" name="cv_link" placeholder="https://yourportfolio.com"
                   value="<?= htmlspecialchars($_POST['cv_link'] ?? '') ?>"/>
          </div>
          <button type="submit" class="btn btn-accent w-full" style="padding:14px;">
            Submit Application
          </button>
        </form>
      </div>
    <?php endif; ?>

    <div style="text-align:center;margin-top:20px;">
      <a href="/job-link/jobs.php" style="color:var(--clr-muted);font-size:.9rem;">← Back to Job Listings</a>
    </div>

  </div>
</section>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
