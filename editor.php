<?php
require __DIR__ . '/includes/db.php';
require __DIR__ . '/includes/auth.php';
require_login();

$user = current_user();
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$post = null;
if ($id) {
    $stmt = $pdo->prepare('SELECT * FROM blogPost WHERE id = ?');
    $stmt->execute([$id]);
    $post = $stmt->fetch(PDO::FETCH_ASSOC);
    if (!$post || $post['user_id'] != $user['id']) {
        http_response_code(403); echo 'Forbidden'; exit;
    }
}

?>
<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>Editor</title>
  <link rel="stylesheet" href="public/css/style.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
  <div class="container">
    <?php include __DIR__ . '/includes/header.php'; ?>
    <div class="card">
      <?php $f = flash_all(); if($f): foreach($f as $k=>$m): ?>
        <div style="color:<?= $k==='success' ? 'green' : 'red' ?>"><?=htmlspecialchars($m)?></div>
      <?php endforeach; endif; ?>
      <form id="post-form" method="post" action="save_post.php" class="form">
        <input type="hidden" name="id" value="<?= $post ? htmlspecialchars($post['id']) : '' ?>">
        <input class="input" id="title" name="title" placeholder="Title" value="<?= $post ? htmlspecialchars($post['title']) : '' ?>">
        <!-- Medium-like editor: toolbar + contenteditable area -->
        <div class="editor-toolbar" role="toolbar" aria-label="Editor toolbar">
          <button type="button" class="tool" data-cmd="formatBlock" data-arg="H2"><i class="fa fa-heading"></i></button>
          <button type="button" class="tool" data-cmd="bold"><i class="fa fa-bold"></i></button>
          <button type="button" class="tool" data-cmd="italic"><i class="fa fa-italic"></i></button>
          <button type="button" class="tool" data-cmd="insertUnorderedList"><i class="fa fa-list-ul"></i></button>
          <button type="button" class="tool" data-cmd="formatBlock" data-arg="BLOCKQUOTE"><i class="fa fa-quote-right"></i></button>
          <button type="button" class="tool" id="link-btn"><i class="fa fa-link"></i></button>
          <button type="button" class="tool" id="image-btn"><i class="fa fa-image"></i></button>
        </div>
        <div id="editor" class="editor" contenteditable="true" aria-multiline="true" role="textbox">
        </div>
        <input type="hidden" id="content" name="content" value="<?= $post ? htmlspecialchars($post['content']) : '' ?>">
        <input type="hidden" id="editor_data" name="editor_data" value="<?= $post && isset($post['editor_data']) ? htmlspecialchars($post['editor_data']) : '' ?>">
        <div style="display:flex;gap:8px;align-items:center;margin-top:8px">
          <button class="btn" id="save-btn" type="submit"><i class="fa fa-floppy-disk"></i> Save</button>
          <a class="btn ghost small" href="index.php"><i class="fa fa-arrow-left"></i> Cancel</a>
        </div>
      </form>
    </div>
  </div>
  <script src="https://cdn.jsdelivr.net/npm/@editorjs/editorjs@2.24.2/dist/editor.js"></script>
  <script src="public/js/main.js"></script>
  <script>
    // Initialize our simpler Medium-like editor by populating the contenteditable with prior content
    (function(){
      // compute initial HTML from server-side: prefer editor_data (if JSON), else content
      let initialHtml = '';
      <?php if ($post): ?>
        <?php if (!empty($post['editor_data'])): ?>
          try{
            const ed = <?= json_encode(json_decode($post['editor_data'], true)) ?>;
            // naive conversion: if blocks exist, join paragraphs
            if (ed && ed.blocks && ed.blocks.length){
              initialHtml = ed.blocks.map(b=>{
                if (b.type === 'paragraph') return '<p>'+ (b.data.text || '') + '</p>';
                if (b.type === 'header') return '<h2>'+ (b.data.text || '') + '</h2>';
                if (b.type === 'list') return '<ul>'+ (b.data.items||[]).map(i=>'<li>'+i+'</li>').join('') + '</ul>';
                if (b.type === 'image') return '<img src="'+(b.data.url||b.data.file?.url||'')+'" alt="">';
                return '<div>'+JSON.stringify(b.data)+'</div>';
              }).join('\n');
            }
          }catch(e){ initialHtml = <?= json_encode($post['content']) ?>; }
        <?php else: ?>
          initialHtml = <?= json_encode($post['content']) ?>;
        <?php endif; ?>
      <?php endif; ?>

      const editorEl = document.getElementById('editor');
      if (editorEl){
        editorEl.innerHTML = initialHtml || '';
      }

      // toolbar actions using document.execCommand for simplicity
      document.querySelectorAll('.editor-toolbar .tool').forEach(btn=>{
        btn.addEventListener('click', ()=>{
          const cmd = btn.getAttribute('data-cmd');
          const arg = btn.getAttribute('data-arg') || null;
          if (cmd === 'formatBlock' && arg) document.execCommand('formatBlock', false, arg);
          else document.execCommand(cmd, false, arg);
          editorEl.focus();
        });
      });

      // link and image buttons
      document.getElementById('link-btn').addEventListener('click', ()=>{
        const url = prompt('Enter URL'); if (!url) return; document.execCommand('createLink', false, url);
      });
      document.getElementById('image-btn').addEventListener('click', ()=>{
        // open file picker to upload image, or cancel to enter URL manually
        const fileInput = document.createElement('input');
        fileInput.type = 'file'; fileInput.accept = 'image/*';
        fileInput.style.display = 'none';
        document.body.appendChild(fileInput);
        fileInput.addEventListener('change', async function(){
          const f = this.files && this.files[0];
          if (!f) { document.body.removeChild(this); const url = prompt('Or enter image URL'); if (url) { const img = document.createElement('img'); img.src = url; insertImageAtCursor(img); } return; }
          try{
            const fd = new FormData(); fd.append('image', f);
            const btn = document.getElementById('image-btn'); btn.disabled = true; btn.innerHTML = '<i class="fa fa-spinner fa-spin"></i>';
            const res = await fetch('/api/upload_image.php', { method: 'POST', credentials: 'same-origin', body: fd });
            const j = await res.json();
            btn.disabled = false; btn.innerHTML = '<i class="fa fa-image"></i>';
            if (j && j.success && j.url) {
              const img = document.createElement('img'); img.src = j.url; img.alt = '';
              insertImageAtCursor(img);
            } else if (j && j.error) {
              alert('Upload error: ' + j.error);
            } else {
              alert('Upload failed');
            }
          }catch(err){
            console.error(err); alert('Upload failed');
            const btn = document.getElementById('image-btn'); if(btn){btn.disabled=false; btn.innerHTML='<i class="fa fa-image"></i>'}
          } finally { try{ document.body.removeChild(fileInput); }catch(e){} }
        });
        fileInput.click();
      });

      // helper to insert image/node at caret in contenteditable
      function insertImageAtCursor(node){
        const sel = window.getSelection();
        if (!sel || sel.rangeCount === 0) {
          editorEl.appendChild(node); return;
        }
        const range = sel.getRangeAt(0);
        range.collapse(false);
        const frag = document.createDocumentFragment();
        frag.appendChild(node);
        range.insertNode(frag);
        // move caret after node
        range.setStartAfter(node);
        range.collapse(true);
        sel.removeAllRanges(); sel.addRange(range);
      }

      // on submit, set hidden content value to innerHTML
      const form = document.getElementById('post-form');
      form.addEventListener('submit', function(e){
        document.getElementById('content').value = document.getElementById('editor').innerHTML;
        // keep editor_data as-is (we store null or previous JSON if available)
      });
    })();
  </script>
</body>
</html>
