<?php
session_start();
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/auth_guard.php';
require_role('employer');

$user_id = $_SESSION['user_id'];
$emp     = mysqli_fetch_assoc(mysqli_query($conn,
    "SELECT * FROM employer_profiles WHERE user_id = $user_id"));

$errors = [];
$old    = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $old          = $_POST;
    $title        = trim($_POST['title']        ?? '');
    $description  = trim($_POST['description']  ?? '');
    $requirements = trim($_POST['requirements'] ?? '');
    $job_type     = $_POST['job_type']           ?? '';
    $location     = trim($_POST['location']      ?? '');
    $remote       = $_POST['remote']             ?? 'no';
    $salary       = trim($_POST['salary']        ?? '');
    $deadline     = $_POST['deadline']           ?? '';

    if (!$title)        $errors[] = 'Job title is required.';
    if (!$description)  $errors[] = 'Job description is required.';
    if (!$requirements) $errors[] = 'Requirements are required.';
    if (!in_array($job_type, ['full-time','part-time','contract','internship']))
                        $errors[] = 'Please select a valid job type.';
    if (!$location)     $errors[] = 'Location is required.';

    if (empty($errors)) {
        $deadline_val = $deadline ?: null;
        $salary_val   = $salary   ?: null;

        $stmt = mysqli_prepare($conn,
            'INSERT INTO jobs
             (employer_id, title, description, requirements, job_type, location, remote, salary, deadline)
             VALUES (?,?,?,?,?,?,?,?,?)');
        mysqli_stmt_bind_param($stmt, 'issssssss',
            $emp['id'], $title, $description, $requirements,
            $job_type, $location, $remote, $salary_val, $deadline_val);
        mysqli_stmt_execute($stmt);
        mysqli_stmt_close($stmt);

        header('Location: /job-link/employer/dashboard.php');
        exit;
    }
}

$page_title = 'Post a Job';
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
      <li><a href="/job-link/employer/dashboard.php">Dashboard</a></li>
      <li><a href="/job-link/employer/post-job.php" class="active">Post a Job</a></li>
      <li><a href="/job-link/jobseekers.php">Browse Candidates</a></li>
    </ul>
  </aside>

  <main class="dash-content">
    <h2 style="margin-bottom:24px;">Post a New Job</h2>

    <?php if ($errors): ?>
      <div style="background:#FEE2E2;border:1px solid #FECACA;border-radius:var(--radius-sm);
                  padding:12px 16px;margin-bottom:20px;">
        <?php foreach ($errors as $e): ?>
          <p style="color:#991B1B;font-size:.875rem;margin:2px 0;">&#x26A0; <?= htmlspecialchars($e) ?></p>
        <?php endforeach; ?>
      </div>
    <?php endif; ?>

    <div class="card">
      <form action="post-job.php" method="POST">
        <div class="form-group">
          <label>Job Title *</label>
          <input type="text" name="title" required
                 value="<?= htmlspecialchars($old['title'] ?? '') ?>" placeholder="e.g. Frontend Developer"/>
        </div>

        <div class="grid-2" style="gap:14px;">
          <div class="form-group">
            <label>Job Type *</label>
            <select name="job_type" required>
              <option value="">Select type...</option>
              <?php foreach (['full-time','part-time','contract','internship'] as $t): ?>
                <option value="<?= $t ?>" <?= ($old['job_type']??'')===$t?'selected':'' ?>><?= ucfirst($t) ?></option>
              <?php endforeach; ?>
            </select>
          </div>
          <div class="form-group">
            <label>Location *</label>
            <input type="text" name="location" required
                   value="<?= htmlspecialchars($old['location'] ?? '') ?>" placeholder="e.g. Kigali, Rwanda"/>
          </div>
        </div>

        <div class="form-group">
          <label>Remote Work</label>
          <select name="remote">
            <option value="no"     <?= ($old['remote']??'')==='no'     ?'selected':'' ?>>On-site only</option>
            <option value="hybrid" <?= ($old['remote']??'')==='hybrid' ?'selected':'' ?>>Hybrid</option>
            <option value="yes"    <?= ($old['remote']??'')==='yes'    ?'selected':'' ?>>Fully Remote</option>
          </select>
        </div>

        <div class="form-group">
          <label>Job Description *</label>
          <textarea name="description" rows="6" required
            placeholder="Describe the role, responsibilities..."><?= htmlspecialchars($old['description'] ?? '') ?></textarea>
        </div>

        <div class="form-group">
          <label>Requirements *</label>
          <textarea name="requirements" rows="5" required
            placeholder="List required skills and experience..."><?= htmlspecialchars($old['requirements'] ?? '') ?></textarea>
        </div>

        <div class="form-group">
          <label>Salary / Compensation <span style="font-weight:400;color:var(--clr-muted);">(optional)</span></label>
          <input type="text" name="salary"
                 value="<?= htmlspecialchars($old['salary'] ?? '') ?>" placeholder="e.g. $800–$1200/month"/>
        </div>

        <div class="form-group">
          <label>Application Deadline <span style="font-weight:400;color:var(--clr-muted);">(optional)</span></label>
          <input type="date" name="deadline" value="<?= htmlspecialchars($old['deadline'] ?? '') ?>"/>
        </div>

        <div style="display:flex;gap:12px;margin-top:8px;">
          <button type="submit" class="btn btn-accent" style="flex:1;padding:14px;">Publish Job</button>
          <a href="/job-link/employer/dashboard.php" class="btn btn-ghost" style="padding:14px 20px;">Cancel</a>
        </div>
      </form>
    </div>
  </main>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
