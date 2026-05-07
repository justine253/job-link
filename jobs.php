<?php
session_start();
require_once __DIR__ . '/includes/db.php';

$q    = trim($_GET['q']    ?? '');
$type = trim($_GET['type'] ?? '');

$where  = ["j.status = 'active'"];
$params = [];
$types  = '';

if ($q) {
    $where[]  = "(j.title LIKE ? OR j.description LIKE ? OR ep.company_name LIKE ?)";
    $like     = "%$q%";
    $params   = array_merge($params, [$like, $like, $like]);
    $types   .= 'sss';
}
if ($type) {
    $where[]  = "j.job_type = ?";
    $params[] = $type;
    $types   .= 's';
}

$sql = "SELECT j.*, ep.company_name
        FROM jobs j
        JOIN employer_profiles ep ON ep.id = j.employer_id
        WHERE " . implode(' AND ', $where) . "
        ORDER BY j.created_at DESC";

$stmt = mysqli_prepare($conn, $sql);
if ($params) {
    mysqli_stmt_bind_param($stmt, $types, ...$params);
}
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);

$page_title = 'Browse Jobs';
require_once __DIR__ . '/includes/header.php';
?>

<div style="background:#fff;border-bottom:1px solid var(--clr-border);padding:32px 24px;">
  <div class="container">
    <h2 style="margin-bottom:20px;">Browse All Jobs</h2>
    <form action="jobs.php" method="GET">
      <div style="display:flex;gap:12px;flex-wrap:wrap;">
        <input type="text" name="q" placeholder="Job title, skill, keyword..."
               value="<?= htmlspecialchars($q) ?>"
               style="flex:2;min-width:200px;padding:10px 14px;border:1.5px solid var(--clr-border);
                      border-radius:var(--radius-sm);font-family:var(--font-body);font-size:.95rem;outline:none;"/>
        <select name="type"
                style="flex:1;min-width:140px;padding:10px 14px;border:1.5px solid var(--clr-border);
                       border-radius:var(--radius-sm);font-family:var(--font-body);font-size:.95rem;">
          <option value="">All Types</option>
          <option value="full-time"  <?= $type==='full-time'  ? 'selected':'' ?>>Full-time</option>
          <option value="part-time"  <?= $type==='part-time'  ? 'selected':'' ?>>Part-time</option>
          <option value="contract"   <?= $type==='contract'   ? 'selected':'' ?>>Contract</option>
          <option value="internship" <?= $type==='internship' ? 'selected':'' ?>>Internship</option>
        </select>
        <button type="submit" class="btn btn-primary">Search</button>
        <?php if ($q || $type): ?>
          <a href="jobs.php" class="btn btn-ghost">Clear</a>
        <?php endif; ?>
      </div>
    </form>
  </div>
</div>

<section class="section">
  <div class="container">
    <?php $count = mysqli_num_rows($result); ?>
    <p class="text-muted" style="margin-bottom:20px;">
      Showing <strong><?= $count ?></strong> job<?= $count !== 1 ? 's' : '' ?>
    </p>

    <?php if ($count === 0): ?>
      <p class="text-muted">No jobs match your search. <a href="jobs.php">Clear filters</a></p>
    <?php else: ?>
      <div style="display:flex;flex-direction:column;gap:14px;">
        <?php while ($job = mysqli_fetch_assoc($result)): ?>
          <div class="job-card">
            <div class="job-logo"><?= strtoupper(substr($job['company_name'], 0, 1)) ?></div>
            <div class="job-info">
              <h3><?= htmlspecialchars($job['title']) ?></h3>
              <div class="job-company"><?= htmlspecialchars($job['company_name']) ?> &mdash; <?= htmlspecialchars($job['location']) ?></div>
              <p style="font-size:.88rem;margin:8px 0;color:var(--clr-text);">
                <?= htmlspecialchars(substr($job['description'], 0, 120)) ?>...
              </p>
              <div class="job-meta">
                <span class="badge badge-primary"><?= htmlspecialchars($job['job_type']) ?></span>
                <span class="badge badge-muted"><?= $job['remote']==='yes' ? 'Remote' : ($job['remote']==='hybrid' ? 'Hybrid' : 'On-site') ?></span>
                <?php if ($job['salary']): ?>
                  <span class="badge badge-muted"><?= htmlspecialchars($job['salary']) ?></span>
                <?php endif; ?>
              </div>
            </div>
            <div style="text-align:right;flex-shrink:0;min-width:90px;">
              <div style="font-size:.82rem;color:var(--clr-muted);margin-bottom:10px;">
                <?= date('M j, Y', strtotime($job['created_at'])) ?>
              </div>
              <?php if (isset($_SESSION['role']) && $_SESSION['role'] === 'jobseeker'): ?>
                <a href="/job-link/jobseeker/apply.php?job_id=<?= $job['id'] ?>" class="btn btn-outline"
                   style="padding:6px 14px;font-size:.82rem;">Apply</a>
              <?php elseif (!isset($_SESSION['user_id'])): ?>
                <a href="/job-link/login.php" class="btn btn-outline"
                   style="padding:6px 14px;font-size:.82rem;">Apply</a>
              <?php endif; ?>
            </div>
          </div>
        <?php endwhile; ?>
      </div>
    <?php endif; ?>
  </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
