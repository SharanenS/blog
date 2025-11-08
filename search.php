<?php
require __DIR__ . '/includes/db.php';
require __DIR__ . '/includes/auth.php';
$q = trim($_GET['q'] ?? '');
$perPage = 10; $page = isset($_GET['page'])?max(1,(int)$_GET['page']):1; $offset = ($page-1)*$perPage;
$sql = 'SELECT p.*, u.username, u.avatar FROM blogPost p JOIN user u ON p.user_id = u.id WHERE (p.title LIKE :q OR p.content LIKE :q) AND p.status = "published" ORDER BY p.created_at DESC LIMIT :lim OFFSET :off';
$stmt = $pdo->prepare($sql);
$stmt->bindValue(':q','%'.$q.'%'); $stmt->bindValue(':lim',$perPage,PDO::PARAM_INT); $stmt->bindValue(':off',$offset,PDO::PARAM_INT);
$stmt->execute(); $posts = $stmt->fetchAll(PDO::FETCH_ASSOC);
$count = $pdo->prepare('SELECT COUNT(*) FROM blogPost WHERE (title LIKE :q OR content LIKE :q) AND status = "published"'); $count->execute([':q'=>'%'.$q.'%']); $total = $count->fetchColumn(); $totalPages = ceil($total/$perPage);
?>
<!doctype html>
<html><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Search</title>
<link rel="stylesheet" href="public/css/style.css"></head><body>
<div class="container">
  <?php include __DIR__ . '/includes/header.php'; ?>
  <div class="card">
    <h2>Search results for "<?=htmlspecialchars($q)?>"</h2>

    <?php if(empty($posts)): ?>
      <p class="muted">No results found.</p>
    <?php else: ?>
      <?php foreach($posts as $p): ?>
        <article class="card">
          <h3 class="post-title"><?=htmlspecialchars($p['title'])?></h3>
          <div class="post-meta"><?=avatar_img_html($p['avatar'] ?? null, 28, 'author')?> <?=title_case_html($p['username'])?> — <?=format_time_ago($p['created_at'])?></div>
          <p class="post-excerpt"><?=nl2br(htmlspecialchars(substr(strip_tags($p['content']),0,300)))?>...</p>
          <div class="actions">
            <a class="btn" href="post.php?id=<?=$p['id']?>">Read</a>
          </div>
        </article>
      <?php endforeach; ?>
    <?php endif; ?>

    <div style="display:flex;gap:6px;justify-content:center;margin-top:12px">
      <?php for($pp=1;$pp<=$totalPages;$pp++): ?>
        <a class="btn ghost small" href="?q=<?=urlencode($q)?>&page=<?=$pp?>"><?=$pp?></a>
      <?php endfor; ?>
    </div>
  </div>
</div>
</body></html>
