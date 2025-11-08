<?php
require __DIR__ . '/includes/db.php';
require __DIR__ . '/includes/auth.php';
require_login();
$user = current_user();
$q = trim($_GET['q'] ?? '');
$perPage = 8; $page = isset($_GET['page'])?max(1,(int)$_GET['page']):1; $offset = ($page-1)*$perPage;
$sql = 'SELECT p.*, u.username, u.avatar FROM blogPost p JOIN user u ON p.user_id = u.id JOIN user_library ul ON ul.post_id = p.id WHERE ul.user_id = :uid';
if ($q !== '') { $sql .= ' AND (p.title LIKE :q OR p.content LIKE :q)'; }
$sql .= ' ORDER BY ul.created_at DESC LIMIT :lim OFFSET :off';
$stmt = $pdo->prepare($sql);
$stmt->bindValue(':uid', $user['id'], PDO::PARAM_INT);
$stmt->bindValue(':lim', $perPage, PDO::PARAM_INT);
$stmt->bindValue(':off', $offset, PDO::PARAM_INT);
if ($q !== '') { $stmt->bindValue(':q', "%$q%", PDO::PARAM_STR); }
$stmt->execute();
$posts = $stmt->fetchAll(PDO::FETCH_ASSOC);

// total count for pagination
$countSql = 'SELECT COUNT(*) FROM blogPost p JOIN user_library ul ON ul.post_id = p.id WHERE ul.user_id = :uid' . ($q !== '' ? ' AND (p.title LIKE :q OR p.content LIKE :q)' : '');
$countStmt = $pdo->prepare($countSql);
$countStmt->bindValue(':uid', $user['id'], PDO::PARAM_INT);
if ($q !== '') { $countStmt->bindValue(':q', "%$q%", PDO::PARAM_STR); }
$countStmt->execute();
$total = $countStmt->fetchColumn();
$totalPages = (int) ceil($total / $perPage);
?>
<!doctype html>
<html><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Library</title>
<link rel="stylesheet" href="public/css/style.css"></head><body>
<div class="container">
  <?php include __DIR__ . '/includes/header.php'; ?>
  <div class="card">
    <div style="display:flex;justify-content:space-between;align-items:center"><h2>Your Library</h2>
      <form method="get" style="display:flex;gap:8px;align-items:center"><input name="q" placeholder="Search your library" class="input" value="<?=htmlspecialchars($q)?>"><button class="btn small" type="submit">Search</button></form></div>
    <?php if(!$posts) echo '<p>No saved posts yet.</p>'; ?>
    <?php foreach($posts as $p): ?>
      <article class="card">
        <h2 class="post-title"><?=htmlspecialchars($p['title'])?></h2>
  <div class="post-meta"><?=avatar_img_html($p['avatar'] ?? null, 28, 'author')?> <?=title_case_html($p['username'])?> — <?=format_time_ago($p['created_at'])?></div>
        <p class="post-excerpt"><?=nl2br(htmlspecialchars(substr(strip_tags($p['content']),0,300)))?>...</p>
        <div class="actions">
          <a class="btn" href="post.php?id=<?=$p['id']?>">Read</a>
        </div>
      </article>
    <?php endforeach; ?>
    <div style="display:flex;gap:6px;justify-content:center;margin-top:12px">
      <?php for($p=1;$p<=$totalPages;$p++): ?>
        <a class="btn ghost small" href="?page=<?=$p?>&q=<?=urlencode($q)?>"><?=$p?></a>
      <?php endfor; ?>
    </div>
  </div>
</div>
</body></html>
