<?php
require __DIR__ . '/includes/db.php';
require __DIR__ . '/includes/auth.php';
require_login();
$user = current_user();
$perPage = 10; $page = isset($_GET['page'])?max(1,(int)$_GET['page']):1; $offset = ($page-1)*$perPage;
$stmt = $pdo->prepare('SELECT * FROM blogPost WHERE user_id = :uid ORDER BY created_at DESC LIMIT :lim OFFSET :off');
$stmt->bindValue(':uid', $user['id'], PDO::PARAM_INT);
$stmt->bindValue(':lim',$perPage,PDO::PARAM_INT);
$stmt->bindValue(':off',$offset,PDO::PARAM_INT);
$stmt->execute();
$posts = $stmt->fetchAll(PDO::FETCH_ASSOC);
$total = $pdo->prepare('SELECT COUNT(*) FROM blogPost WHERE user_id = :uid');
$total->bindValue(':uid', $user['id'], PDO::PARAM_INT);
$total->execute();
$totalPages = ceil($total->fetchColumn()/$perPage);
?>
<!doctype html>
<html><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Stories</title>
<link rel="stylesheet" href="public/css/style.css"></head><body>
<div class="container">
  <?php include __DIR__ . '/includes/header.php'; ?>
  <div class="card">
    <div style="display:flex;justify-content:space-between;align-items:center"><h2>Your Stories</h2><a class="btn" href="editor.php">New Story</a></div>
    <?php foreach($posts as $p): ?>
      <div style="padding:12px;border-bottom:1px solid rgba(0,0,0,0.04);display:flex;justify-content:space-between;align-items:center">
        <div>
          <a href="post.php?id=<?=$p['id']?>"><?=htmlspecialchars($p['title'])?></a>
          <div class="muted" style="font-size:13px"><?=htmlspecialchars($p['status'])?> — <?=format_time_ago($p['created_at'])?></div>
        </div>
        <div style="display:flex;gap:8px">
          <a class="btn ghost small" href="editor.php?id=<?=$p['id']?>">Edit</a>
          <?php if($p['status']==='draft'): ?>
            <form method="post" action="save_post.php" style="display:inline"><input type="hidden" name="id" value="<?=$p['id']?>"><input type="hidden" name="title" value="<?=htmlspecialchars($p['title'],ENT_QUOTES)?>"><input type="hidden" name="content" value="<?=htmlspecialchars($p['content'],ENT_QUOTES)?>"><input type="hidden" name="status" value="published"><button class="btn small" type="submit">Publish</button></form>
          <?php else: ?>
            <form method="post" action="save_post.php" style="display:inline"><input type="hidden" name="id" value="<?=$p['id']?>"><input type="hidden" name="title" value="<?=htmlspecialchars($p['title'],ENT_QUOTES)?>"><input type="hidden" name="content" value="<?=htmlspecialchars($p['content'],ENT_QUOTES)?>"><input type="hidden" name="status" value="draft"><button class="btn ghost small" type="submit">Make Draft</button></form>
          <?php endif; ?>
        </div>
      </div>
    <?php endforeach; ?>
    <div style="margin-top:12px;display:flex;gap:6px;justify-content:center">
      <?php for($p=1;$p<=$totalPages;$p++): ?><a class="btn ghost small" href="?page=<?=$p?>"><?=$p?></a><?php endfor; ?>
    </div>
  </div>
</div>
</body></html>
