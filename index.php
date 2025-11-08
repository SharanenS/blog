<?php
// index.php - list all posts
require __DIR__ . '/includes/db.php';
$config = require __DIR__ . '/config.php';
if (session_status() === PHP_SESSION_NONE) session_start();
require_once __DIR__ . '/includes/flash.php';

// Pagination
$perPage = 5;
$page = isset($_GET['page']) ? max(1,(int)$_GET['page']) : 1;
$offset = ($page - 1) * $perPage;
$total = $pdo->query('SELECT COUNT(*) FROM blogPost')->fetchColumn();
$posts = $pdo->prepare('SELECT p.*, u.username, u.avatar FROM blogPost p JOIN user u ON p.user_id = u.id ORDER BY created_at DESC LIMIT :lim OFFSET :off');
$posts->bindValue(':lim', $perPage, PDO::PARAM_INT);
$posts->bindValue(':off', $offset, PDO::PARAM_INT);
$posts->execute();
$posts = $posts->fetchAll(PDO::FETCH_ASSOC);
$totalPages = (int) ceil($total / $perPage);
?>
<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>Blog Home</title>
  <link rel="stylesheet" href="public/css/style.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  <link href="https://fonts.googleapis.com/css2?family=Merriweather:wght@300;400;700&display=swap" rel="stylesheet">
</head>
<body>
  <div class="container">
    <?php include __DIR__ . '/includes/header.php'; ?>
    <?php $f = flash_all(); if($f): foreach($f as $k=>$m): ?>
      <div style="margin-top:12px;color:<?= $k==='success' ? 'green' : 'red' ?>"><?=htmlspecialchars($m)?></div>
    <?php endforeach; endif; ?>


    <?php foreach($posts as $post): ?>
      <article class="card">
        <h2 class="post-title"><?=htmlspecialchars($post['title'])?></h2>
  <div class="post-meta"><?=avatar_img_html($post['avatar'] ?? null, 32, 'author')?> <?=title_case_html($post['username'])?> — <?=format_time_ago($post['created_at'])?></div>
        <p class="post-excerpt"><?=nl2br(htmlspecialchars(substr(strip_tags($post['content']),0,300)))?>...</p>
        <div class="actions">
          <a class="btn" href="post.php?id=<?=$post['id']?>">Read</a>
        </div>
      </article>
    <?php endforeach; ?>

    <div style="display:flex;gap:8px;justify-content:center;margin-top:16px">
      <?php for($p=1;$p<=$totalPages;$p++): ?>
        <a class="btn ghost" href="?page=<?=$p?>" style="background:<?= $p==$page ? 'var(--accent)' : 'transparent' ?>; color:<?= $p==$page ? '#fff' : 'var(--accent)' ?>"><?=$p?></a>
      <?php endfor; ?>
    </div>

    <div class="site-footer">
      <div class="inner">
        <nav class="links" aria-label="Footer links">
          <a href="/about.php">About</a>
          <a href="/contact.php">Contact</a>
          <a href="/stats.php">Stats</a>
          <a href="/library.php">Library</a>
          <!-- Privacy link removed per request -->
        </nav>
      </div>
    </div>
    </div>
  </div>
  </body>
  </html>
