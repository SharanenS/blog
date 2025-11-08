<?php
require __DIR__ . '/includes/db.php';
require __DIR__ . '/includes/auth.php';
require_login();
$user = current_user();
// fetch user's posts including author info so we can render consistent post cards
$stmt = $pdo->prepare('SELECT p.*, u.username, u.avatar FROM blogPost p JOIN user u ON p.user_id = u.id WHERE p.user_id = ? ORDER BY p.created_at DESC');
$stmt->execute([$user['id']]);
$posts = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!doctype html>
<html><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Profile</title>
<link rel="stylesheet" href="public/css/style.css"></head><body>
<div class="container">
<?php include __DIR__ . '/includes/header.php'; ?>
<div class="card">
  <div class="profile-hero">
    <div class="profile-avatar" id="profileAvatar" role="button" aria-label="Edit profile picture" tabindex="0">
      <?php if (!empty($user['avatar'])): ?>
        <img id="profileAvatarImg" src="<?=htmlspecialchars($user['avatar'])?>" alt="avatar">
      <?php else: ?>
        <!-- Use a common 'mystery person' default avatar from Gravatar (no account needed) -->
        <img id="profileAvatarImg" src="https://www.gravatar.com/avatar/?d=mp&s=512" alt="avatar">
      <?php endif; ?>
    </div>
    <div>
      <div class="profile-name"><?=title_case_html($user['username'])?></div>
    </div>
  </div>
  <h3>Your posts</h3>
  <?php if(empty($posts)): ?>
    <p class="muted">You haven't written any posts yet.</p>
  <?php else: ?>
    <?php foreach($posts as $p): ?>
      <article class="card">
        <h2 class="post-title"><?=htmlspecialchars($p['title'])?></h2>
        <div class="post-meta"><?=avatar_img_html($p['avatar'] ?? null, 24, 'author')?> <?=title_case_html($p['username'])?> — <?=format_time_ago($p['created_at'])?></div>
        <p class="post-excerpt"><?=nl2br(htmlspecialchars(substr(strip_tags($p['content']),0,300)))?>...</p>
        <div class="actions">
          <a class="btn" href="post.php?id=<?=$p['id']?>">Read</a>
          <a class="btn" href="editor.php?id=<?=$p['id']?>">Edit</a>
          <form method="post" action="delete_post.php" style="display:inline" onsubmit="return confirm('Delete this post?')">
            <input type="hidden" name="id" value="<?=$p['id']?>">
            <button class="btn ghost" type="submit">Delete</button>
          </form>
        </div>
      </article>
    <?php endforeach; ?>
  <?php endif; ?>
</div>
</div>
<input type="file" id="avatarInput" accept="image/*" style="display:none">
<script>
document.addEventListener('DOMContentLoaded', ()=>{
  const avatarContainer = document.getElementById('profileAvatar');
  const input = document.getElementById('avatarInput');
  const img = document.getElementById('profileAvatarImg');
  if (!avatarContainer || !input || !img) return;
  // allow clicking the avatar circle or pressing Enter/Space when focused
  avatarContainer.addEventListener('click', ()=> input.click());
  avatarContainer.addEventListener('keydown', (e)=>{ if(e.key==='Enter' || e.key===' ') { e.preventDefault(); input.click(); } });
  // On file select: center-crop to square using canvas, convert to blob and upload
  input.addEventListener('change', async (e)=>{
    const f = e.target.files[0]; if (!f) return;
    // validate size (<=5MB)
    if (f.size > 5 * 1024 * 1024) { alert('File too large (max 5MB)'); return; }
    const url = URL.createObjectURL(f);
    const image = new Image(); image.src = url;
    await new Promise(r=> image.onload = r);
    // center-crop to square
    const size = Math.min(image.naturalWidth, image.naturalHeight);
    const sx = Math.floor((image.naturalWidth - size)/2);
    const sy = Math.floor((image.naturalHeight - size)/2);
    const canvas = document.createElement('canvas');
    const outSize = 512;
    canvas.width = outSize; canvas.height = outSize;
    const ctx = canvas.getContext('2d');
    ctx.drawImage(image, sx, sy, size, size, 0, 0, outSize, outSize);
    canvas.toBlob(async (blob)=>{
      try {
        const fd = new FormData(); fd.append('image', blob, 'avatar.png');
  const up = await fetch('/api/upload_image.php', { method: 'POST', credentials: 'same-origin', body: fd });
        const j = await up.json();
        if (!j || !j.url) { alert('Upload failed'); return; }
        // preview
        img.src = j.url + '?t=' + Date.now();
        // save avatar URL to user
  const save = await fetch('/api/save_avatar.php', { method: 'POST', credentials: 'same-origin', headers:{'Content-Type':'application/json'}, body: JSON.stringify({url: j.url}) });
        const sj = await save.json();
        if (!sj || sj.status !== 'ok') { alert('Unable to save avatar'); }
      } catch (err) { console.error(err); alert('Error uploading avatar'); }
    }, 'image/png');
  });
});
</script>
</body></html>
