<?php
require __DIR__ . '/includes/db.php';
require __DIR__ . '/includes/auth.php';
require_login();
$user = current_user();
if ($user['role'] !== 'admin') { http_response_code(403); echo 'Forbidden'; exit; }
$users = $pdo->query('SELECT id,username,email,role,avatar FROM user')->fetchAll(PDO::FETCH_ASSOC);
$posts = $pdo->query('SELECT p.*, u.username, u.avatar FROM blogPost p JOIN user u ON p.user_id = u.id ORDER BY created_at DESC')->fetchAll(PDO::FETCH_ASSOC);
?>
<!doctype html>
<html><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Admin</title>
<link rel="stylesheet" href="public/css/style.css"></head><body>
<div class="container">
<?php include __DIR__ . '/includes/header.php'; ?>
<div class="card">
  <h3>Users</h3>
  <ul>
    <?php foreach($users as $u): ?><li><?=avatar_img_html($u['avatar'] ?? null, 28, 'user')?> <?=title_case_html($u['username'])?> (<?=htmlspecialchars($u['email'])?>) - <?=htmlspecialchars($u['role'])?></li><?php endforeach; ?>
  </ul>
  <h3>Posts</h3>
  <?php foreach($posts as $p): ?>
  <div style="margin-bottom:12px"><a href="post.php?id=<?=$p['id']?>"><?=htmlspecialchars($p['title'])?></a> <?=avatar_img_html($p['avatar'] ?? null, 28, 'author')?> <?=title_case_html($p['username'])?> — <?=format_time_ago($p['created_at'])?></div>
  <?php endforeach; ?>
</div>
</div>
</body></html>
