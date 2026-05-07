<?php
session_start();
require_once __DIR__ . '/includes/db.php';

$result = mysqli_query($conn,
    "SELECT jp.*, u.first_name, u.last_name
     FROM jobseeker_profiles jp
     JOIN users u ON u.id = jp.user_id
     ORDER BY jp.created_at DESC");

$page_title = 'Jobseekers';
require_once __DIR__ . '/includes/header.php';
?>

<div style="background:#fff;border-bottom:1px solid var(--clr-border);padding:32px 24px;">
  <div class="container">
    <h2 style="margin-bottom:6px;">Browse Jobseekers</h2>
    <p>Find qualified candidates for your vacancies.</p>
  </div>
</div>

<section class="section">
  <div class="container">
    <?php if (mysqli_num_rows($result) === 0): ?>
      <p class="text-muted">No jobseeker profiles yet.</p>
    <?php else: ?>
      <div class="grid-3">
        <?php while ($js = mysqli_fetch_assoc($result)):
          $initials = strtoupper(substr($js['first_name'],0,1).substr($js['last_name'],0,1));
          $skills_r = mysqli_query($conn,
              "SELECT skill_name FROM skills WHERE jobseeker_id = {$js['id']} LIMIT 5");
        ?>
          <div class="card">
            <div class="flex-center gap-2" style="margin-bottom:14px;">
              <div class="profile-avatar"><?= $initials ?></div>
              <div>
                <h3 style="margin:0;"><?= htmlspecialchars($js['first_name'].' '.$js['last_name']) ?></h3>
                <div style="font-size:.85rem;color:var(--clr-muted);">
                  <?= htmlspecialchars($js['headline'] ?: 'Jobseeker') ?>
                </div>
              </div>
            </div>
            <?php if ($js['about']): ?>
              <p style="font-size:.88rem;margin-bottom:14px;">
                <?= htmlspecialchars(substr($js['about'], 0, 100)) ?>...
              </p>
            <?php endif; ?>
            <div style="display:flex;flex-wrap:wrap;gap:6px;margin-bottom:16px;">
              <?php while ($sk = mysqli_fetch_assoc($skills_r)): ?>
                <span class="skill-tag"><?= htmlspecialchars($sk['skill_name']) ?></span>
              <?php endwhile; ?>
            </div>
            <a href="/job-link/jobseeker/profile.php?id=<?= $js['id'] ?>"
               class="btn btn-outline w-full" style="font-size:.85rem;">View Profile</a>
          </div>
        <?php endwhile; ?>
      </div>
    <?php endif; ?>
  </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
