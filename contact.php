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
  <title>Contact</title>
  <link rel="stylesheet" href="public/css/style.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
  <div class="container">
    <?php include __DIR__ . '/includes/header.php'; ?>

    <div class="card">
      <h1>Get in touch</h1>
      <p class="muted">We'd love to hear from you - whether it's feedback, a bug report, or a collaboration idea.</p>

  <p style="margin-top:12px">Prefer email? Reach us at <a href="mailto:ssharanen@gmail.com">ssharanen@gmail.com</a>.</p>

      <h3 style="margin-top:18px">Send a message</h3>
      <p class="muted" style="margin-top:6px">Use the form below to send a quick note (this will open your email client).</p>

  <form action="mailto:ssharanen@gmail.com" method="post" enctype="text/plain" style="margin-top:12px">
        <!-- Message box first, then name and email -->
        <textarea class="input" name="message" rows="8" placeholder="Write your message here..."></textarea>
        <label style="margin-top:8px">Name</label>
        <input class="input" type="text" name="name" placeholder="Your name">
        <label style="margin-top:8px">Email</label>
        <input class="input" type="email" name="email" placeholder="you@example.com">
        <div style="margin-top:12px;display:flex;gap:8px">
          <button class="btn" type="submit">Send message</button>
          <a class="btn ghost" href="/index.php">Home</a>
        </div>
      </form>

      <hr style="margin:18px 0;border:none;border-top:1px solid rgba(0,0,0,0.06)">
      <p class="muted">Or follow us:</p>
      <div style="display:flex;gap:12px;margin-top:8px">
        <a href="https://www.linkedin.com/in/sharanen-ssg-696073303/" class="btn ghost small" aria-label="LinkedIn" target="_blank" rel="noopener noreferrer">
          <!-- LinkedIn SVG -->
          <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" aria-hidden="true" focusable="false"><path d="M4.98 3.5C4.98 4.88 3.86 6 2.48 6S0 4.88 0 3.5 1.12 1 2.5 1 4.98 2.12 4.98 3.5zM0 8h5v16H0V8zm7.5 0h4.8v2.2h.1c.7-1.3 2.4-2.6 4.9-2.6 3.5 0 5.2 2.5 5.2 6.6V24h-5v-8.1c0-1.9 0-4.3-2.6-4.3-2.6 0-3 2-3 4.1V24h-5V8z"/></svg>
          <span class="social-label">LinkedIn</span>
        </a>
  <a href="https://github.com/SharanenS" class="btn ghost small" aria-label="GitHub" target="_blank" rel="noopener noreferrer">
          <!-- GitHub SVG -->
          <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" aria-hidden="true" focusable="false"><path d="M12 .5C5.73.5.5 5.73.5 12c0 5.08 3.29 9.38 7.86 10.9.58.1.79-.25.79-.55 0-.27-.01-.99-.01-1.95-3.2.7-3.88-1.38-3.88-1.38-.53-1.36-1.3-1.72-1.3-1.72-1.06-.73.08-.72.08-.72 1.18.08 1.8 1.21 1.8 1.21 1.04 1.78 2.73 1.27 3.4.97.1-.76.41-1.27.75-1.56-2.56-.29-5.26-1.28-5.26-5.7 0-1.26.45-2.29 1.2-3.1-.12-.3-.52-1.51.11-3.15 0 0 .98-.31 3.22 1.19A11.2 11.2 0 0112 7.88c.99.01 1.98.13 2.9.37 2.24-1.5 3.22-1.19 3.22-1.19.63 1.64.23 2.85.11 3.15.75.81 1.2 1.84 1.2 3.1 0 4.43-2.71 5.41-5.29 5.69.42.36.8 1.07.8 2.16 0 1.56-.01 2.82-.01 3.2 0 .3.2.66.8.55A10.5 10.5 0 0023.5 12C23.5 5.73 18.27.5 12 .5z"/></svg>
          <span class="social-label">GitHub</span>
        </a>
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
