<?php
require __DIR__ . '/includes/db.php';
if (session_status() === PHP_SESSION_NONE) session_start();
require_once __DIR__ . '/includes/flash.php';
?>
<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>About</title>
  <link rel="stylesheet" href="public/css/style.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
  <div class="container">
    <?php include __DIR__ . '/includes/header.php'; ?>

    <div class="card">
      <h1>Make your stories shine.</h1>
      <p class="muted">Write boldly. Publish beautifully. Grow your audience.</p>

  <p style="font-size:16px;line-height:1.6;margin-top:8px">Needle is the writing companion that gets out of your way - fast, focused, and built for people who care about words. Whether you're a solo creator, a niche publication, or a team sharing ideas, Needle helps you publish with confidence.</p>

      <ul style="margin-top:16px;margin-bottom:16px">
        <li><strong>Simple editor:</strong> clean, distraction-free writing with powerful formatting when you need it.</li>
        <li><strong>Reader-first design:</strong> beautifully balanced pages that make content inviting and easy to read.</li>
        <li><strong>Profiles &amp; community:</strong> personalize your presence with avatars, comments and collections.</li>
        <li><strong>Lightweight &amp; portable:</strong> self-host easily and keep full control of your content.</li>
      </ul>

      <blockquote style="margin:18px 0;padding:12px 18px;border-left:4px solid rgba(15,103,161,0.12);background:rgba(15,103,161,0.03)">"Finally, a blog that looks beautiful and helps me focus on the writing." - a happy writer</blockquote>

      <div class="actions" style="margin-top:18px">
  <a class="btn" href="/auth/register.php">Get started</a>
  <a class="btn ghost" href="/index.php">Home</a>
      </div>
    </div>

    <div class="site-footer">
      <div class="inner">
        <nav class="links" aria-label="Footer links">
          <a href="/about.php">About</a>
          <a href="/contact.php">Contact</a>
          <a href="/stats.php">Stats</a>
          <a href="/library.php">Library</a>
        </nav>
      </div>
    </div>

  </div>
</body>
</html>
