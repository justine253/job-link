<?php
session_start();
require_once __DIR__ . '/../includes/db.php';

$id = (int)($_GET['id'] ?? 0);
if (!$id) { header('Location: /job-link/jobseekers.php'); exit; }

$profile = mysqli_fetch_assoc(mysqli_query($conn,
    "SELECT jp.*, u.first_name, u.last_name, u.email
     FROM jobseeker_profiles jp
     JOIN users u ON u.id = jp.user_id
     WHERE jp.id = $id"));

if (!$profile) { header('Location: /job-link/jobseekers.php'); exit; }

$skills = mysqli_query($conn, "SELECT skill_name FROM skills WHERE jobseeker_id = $id");

$initials  = strtoupper(substr($profile['first_name'],0,1).substr($profile['last_name'],0,1));
$full_name = htmlspecialchars($profile['first_name'].' '.$profile['last_name']);

$page_title = $full_name;
require_once __DIR__ . '/../includes/header.php';
?>

<section class="section">
  <div class="container" style="max-width:800px;">

    <div class="card" style="margin-bottom:24px;">
      <div style="display:flex;align-items:center;gap:20px;flex-wrap:wrap;">
        <div class="profile-avatar" style="width:88px;height:88px;font-size:2rem;"><?= $initials ?></div>
        <div style="flex:1;">
          <h2 style="margin-bottom:4px;"><?= $full_name ?></h2>
          <div style="font-size:1rem;color:var(--clr-muted);margin-bottom:10px;">
            <?= htmlspecialchars($profile['headline'] ?: 'Jobseeker') ?>
            <?php if ($profile['location']): ?>
              &bull; <?= htmlspecialchars($profile['location']) ?>
            <?php endif; ?>
          </div>
          <span class="badge badge-success">Open to Work</span>
        </div>
        <?php if (isset($_SESSION['role']) && $_SESSION['role'] === 'employer'): ?>
          <a href="mailto:<?= htmlspecialchars($profile['email']) ?>" class="btn btn-accent">Contact</a>
        <?php endif; ?>
      </div>
    </div>

    <?php if ($profile['about']): ?>
    <div class="card" style="margin-bottom:24px;">
      <h3 style="margin-bottom:12px;">About Me</h3>
      <p style="color:var(--clr-text);font-size:.95rem;line-height:1.7;">
        <?= nl2br(htmlspecialchars($profile['about'])) ?>
      </p>
    </div>
    <?php endif; ?>

    <?php if (mysqli_num_rows($skills) > 0): ?>
    <div class="card" style="margin-bottom:24px;">
      <h3 style="margin-bottom:14px;">Skills</h3>
      <div style="display:flex;flex-wrap:wrap;gap:8px;">
        <?php while ($sk = mysqli_fetch_assoc($skills)): ?>
          <span class="skill-tag"><?= htmlspecialchars($sk['skill_name']) ?></span>
        <?php endwhile; ?>
      </div>
    </div>
    <?php endif; ?>

    <div style="margin-top:16px;">
      <a href="/job-link/jobseekers.php" style="color:var(--clr-muted);font-size:.9rem;">← Back to Jobseekers</a>
    </div>

  </div>
</section>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
