<?php
require __DIR__ . '/includes/db.php';
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$stmt = $pdo->prepare('SELECT p.*, u.username, u.avatar AS author_avatar FROM blogPost p JOIN user u ON p.user_id = u.id WHERE p.id = ?');
$stmt->execute([$id]);
$post = $stmt->fetch(PDO::FETCH_ASSOC);
if(!$post){http_response_code(404); echo 'Post not found'; exit;}

// increment view count
$inc = $pdo->prepare('UPDATE blogPost SET view_count = view_count + 1 WHERE id = ?');
$inc->execute([$id]);

// check if in user's library
$inLibrary = false;
if (session_status() === PHP_SESSION_NONE) session_start();
if (isset($_SESSION['user_id'])) {
  $uid = (int)$_SESSION['user_id'];
  $s = $pdo->prepare('SELECT id FROM user_library WHERE user_id = ? AND post_id = ?');
  $s->execute([$uid, $id]);
  $inLibrary = (bool)$s->fetch();
}
// prepare library button label safely to avoid inline-php parsing issues
$libLabel = $inLibrary ? '<i class="fa fa-bookmark"></i> In Library' : '<i class="fa-regular fa-bookmark"></i> Save';
?>
<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title><?=htmlspecialchars($post['title'])?></title>
  <link rel="stylesheet" href="public/css/style.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
  <div class="container">
    <?php include __DIR__ . '/includes/header.php'; ?>

    <article class="card">
      <h1 class="post-title"><?=htmlspecialchars($post['title'])?></h1>
  <div class="post-meta"><?=avatar_img_html($post['author_avatar'] ?? $post['avatar'] ?? null, 36, 'author')?> <?=title_case_html($post['username'])?> — <?=format_time_ago($post['created_at'])?></div>
    <div class="post-content">
    <?php
      // Render content. If Parsedown + HTMLPurifier are available use them.
      // Otherwise try a conservative sanitization so Editor.js HTML stored in `content` renders as HTML instead of escaped text.
      function sanitize_basic($html){
        // allow basic formatting tags
        $allowed = '<p><br><strong><b><em><i><ul><ol><li><h1><h2><h3><h4><h5><h6><a><img><pre><code>';
        $clean = strip_tags($html, $allowed);
        // remove inline event handlers like onclick
        $clean = preg_replace('/\s+on[a-z]+\s*=\s*("[^"]*"|\'[^\']*\'|[^>\s]+)/i','',$clean);
        // remove javascript: in href/src
        $clean = preg_replace_callback('/(href|src)\s*=\s*("[^"]*"|\'[^\']*\'|[^>\s]+)/i', function($m){
          $attr = $m[1]; $val = trim($m[2], " \"'");
          // strip dangerous protocol
          if (preg_match('/^\s*javascript\:/i', $val)) return '';
          // allow http, https, data (for images) and relative
          return sprintf(' %s="%s"', $attr, htmlspecialchars($val, ENT_QUOTES));
        }, $clean);
        return $clean;
      }

      $rendered = '';
      if (file_exists(__DIR__ . '/vendor/autoload.php')) {
        require_once __DIR__ . '/vendor/autoload.php';
        try {
          $pd = new Parsedown();
          $html = $pd->text($post['content']);
          $config = HTMLPurifier_Config::createDefault();
          $purifier = new HTMLPurifier($config);
          $rendered = $purifier->purify($html);
        } catch (Exception $e) {
          $rendered = nl2br(htmlspecialchars($post['content']));
        }
      } else {
        // If content appears to contain HTML tags (e.g. Editor.js output), sanitize and output as HTML.
        if ($post['content'] !== '' && $post['content'] !== htmlspecialchars($post['content'])) {
          // content likely contains HTML — sanitize conservatively
          $rendered = sanitize_basic($post['content']);
        } else {
          $rendered = nl2br(htmlspecialchars($post['content']));
        }
      }
      echo $rendered;
    ?>
    </div>
      <div class="actions">
        <div style="display:flex;gap:8px;align-items:center">
          <div class="muted">Views: <?=htmlspecialchars($post['view_count'] ?? 0)?></div>
            <div class="muted" style="margin-left:12px">Likes: <span data-likes="<?=$post['id']?>"><?=htmlspecialchars($post['likes'] ?? 0)?></span></div>
          <?php if (isset($_SESSION['user_id'])): ?>
              <form method="post" action="toggle_library.php" style="display:inline">
                <input type="hidden" name="post_id" value="<?=$post['id']?>">
                <noscript>
                  <button class="btn ghost small" type="submit"><?= $libLabel ?></button>
                </noscript>
                <button type="button" class="btn ghost small" onclick="libraryToggle(this, <?=$post['id']?>); event.preventDefault();"><?= $libLabel ?></button>
              </form>
              <button class="btn small" onclick="likeToggle(this, <?=$post['id']?>)"><i class="fa fa-heart"></i> Like</button>
          <?php endif; ?>
        </div>
        <?php
          if (session_status() === PHP_SESSION_NONE) session_start();
          if (isset($_SESSION['user_id']) && $_SESSION['user_id'] == $post['user_id']):
        ?>
          <a class="btn" href="editor.php?id=<?=$post['id']?>">Edit</a>
          <form method="post" action="delete_post.php" style="display:inline" onsubmit="return confirm('Delete this post?')">
            <input type="hidden" name="id" value="<?=$post['id']?>">
            <button class="btn ghost" type="submit">Delete</button>
          </form>
        <?php endif; ?>
      </div>
    </article>

  <!-- Comments -->
  <section id="comments" class="comments">
      <h3>Comments</h3>
      <?php
  // fetch comments for this post (include commenter avatar)
  $cstmt = $pdo->prepare('SELECT c.*, u.username, u.avatar AS commenter_avatar FROM comments c JOIN user u ON c.user_id = u.id WHERE c.post_id = ? ORDER BY c.created_at ASC');
        $cstmt->execute([$post['id']]);
        $comments = $cstmt->fetchAll(PDO::FETCH_ASSOC);
      ?>
      <div id="comment-list">
        <?php if (empty($comments)): ?>
          <div class="muted">No comments yet. Be the first to comment.</div>
        <?php else: ?>
          <?php foreach($comments as $cm): ?>
            <div class="comment" data-id="<?=htmlspecialchars($cm['id'])?>">
              <div class="comment-meta"><?=avatar_img_html($cm['commenter_avatar'] ?? null, 28, 'commenter')?> <strong><?=title_case_html($cm['username'])?></strong></div>
              <div class="comment-body"><?=nl2br(htmlspecialchars($cm['content']))?></div>
            </div>
          <?php endforeach; ?>
        <?php endif; ?>
      </div>

      <?php if (isset($_SESSION['user_id'])): ?>
  <form id="comment-form" method="post" action="/save_comment.php" style="margin-top:12px">
        <input type="hidden" name="post_id" value="<?=$post['id']?>">
        <textarea name="content" id="comment-content" class="input" placeholder="Write a comment…" rows="4"></textarea>
        <div style="margin-top:8px">
          <button type="submit" class="btn small">Post comment</button>
        </div>
      </form>
      <?php else: ?>
  <div class="muted">Please <a href="/auth/login.php">login</a> to leave a comment.</div>
      <?php endif; ?>
    </section>

    <div class="site-footer">
      <div class="inner">
        <nav class="links" aria-label="Footer links">
          <a href="/about.php">About</a>
          <a href="/contact.php">Contact</a>
          <a href="/library.php">Library</a>
          <a href="/stats.php">Stats</a>
        </nav>
      </div>
    </div>
  </div>
</body>
</html>
