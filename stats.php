<?php
require __DIR__ . '/includes/db.php';
require __DIR__ . '/includes/auth.php';
require_login();
$user = current_user();
$stmt = $pdo->prepare('SELECT COUNT(*) as posts, SUM(view_count) as views FROM blogPost WHERE user_id = ?');
$stmt->execute([$user['id']]);
$stats = $stmt->fetch(PDO::FETCH_ASSOC);
$lib = $pdo->prepare('SELECT COUNT(*) FROM user_library WHERE user_id = ?');
$lib->execute([$user['id']]);
$libCount = $lib->fetchColumn();
?>
<!doctype html>
<html><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Stats</title>
<link rel="stylesheet" href="public/css/style.css"></head><body>
<div class="container">
  <?php include __DIR__ . '/includes/header.php'; ?>
  <div class="card">
  <h2><?=avatar_img_html($user['avatar'] ?? null, 48, 'me', 'avatar-md')?> Stats for <?=title_case_html($user['username'])?></h2>
    <div class="stats-grid">
      <article class="card stat-card">
        <div class="value"><?=htmlspecialchars($stats['posts'] ?? 0)?></div>
        <div class="label">Posts</div>
      </article>
      <article class="card stat-card">
        <div class="value"><?=htmlspecialchars($stats['views'] ?? 0)?></div>
        <div class="label">Total views</div>
      </article>
      <article class="card stat-card">
        <div class="value"><?=htmlspecialchars($libCount)?></div>
        <div class="label">Saved to library</div>
      </article>
    </div>
  </div>
</div>
</body></html>
