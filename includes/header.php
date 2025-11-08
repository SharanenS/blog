<?php
// Shared header include - outputs header, typing overlay and triggers
if (session_status() === PHP_SESSION_NONE) session_start();
require_once __DIR__ . '/flash.php';
require_once __DIR__ . '/helpers.php';

$typingFlag = isset($_SESSION['flash']) && array_key_exists('typing', $_SESSION['flash']);
$current = $_SERVER['REQUEST_URI'] ?? '';
$libCount = 0;
/*
  Note: we avoid querying user_library on every page load here to prevent
  exposing a post-login count in the header area. If individual pages need
  the library count (for example, the Stats page) they query it explicitly.
*/
?>
<!---- shared header start ---->
<!-- Load Google Fonts early so CSS can reference them reliably -->
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;700&family=Roboto:wght@300;400;500;700&display=swap" rel="stylesheet">
<?php $cssPath = __DIR__ . '/../public/css/style.css'; $cssVer = file_exists($cssPath) ? filemtime($cssPath) : time(); ?>
<link rel="stylesheet" href="/public/css/style.css?v=<?=$cssVer?>">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
<?php /* Local custom font: place a WOFF2 file at public/fonts/MediumLike.woff2 to use it */ ?>
<style>
@font-face{font-family: 'MediumLike'; src: url('/public/fonts/MediumLike.woff2') format('woff2'); font-weight:400; font-style:normal; font-display:swap}
.typing-title{font-family: 'MediumLike', 'Merriweather', serif; font-size:44px; color:var(--accent); letter-spacing:1px}
</style>

<div id="typing-overlay" style="position:fixed;inset:0;display:none;align-items:center;justify-content:center;background:linear-gradient(180deg,rgba(255,255,255,0.6),rgba(255,255,255,0.3));backdrop-filter:blur(6px);z-index:9999;transition:opacity .3s;">
  <div class="typing-title" id="typing-title"><span id="typing-text"></span><span id="typing-caret" style="opacity:1">|</span></div>
</div>

<header class="header" role="banner">
  <!-- hamburger sits at the very left edge of the header -->
  <button id="sidebar-toggle" aria-label="Open menu" aria-expanded="false" class="sidebar-toggle-outer"><i class="fa fa-bars"></i></button>
  <div class="inner">
    <div class="brand" style="display:flex;align-items:center;gap:12px">
      <div class="logo">
  <img src="/logo1.png" alt="Needle logo" class="logo-img">
      </div>
      <div>
  <div class="title">Needle</div>
        <div class="muted">A Premium Blog App</div>
      </div>
    </div>
    <nav class="nav">
  <form method="get" action="/search.php" class="nav-search">
        <input name="q" placeholder="Search stories" class="input nav-search-input">
      </form>
      <div class="nav-actions">
        <!-- quick action: Write story -->
  <a href="/editor.php" class="btn small ghost write-story"><i class="fa fa-pen-to-square"></i> Write story</a>
        <?php if(isset($_SESSION) && isset($_SESSION['user_id'])): ?>
          <a href="/auth/logout.php" class="auth-link"><i class="fa fa-right-from-bracket"></i> Logout</a>
        <?php else: ?>
          <a href="/auth/login.php" class="auth-link"><i class="fa fa-right-to-bracket"></i> Login</a>
          <a href="/auth/register.php" class="auth-link"><i class="fa fa-user-plus"></i> Register</a>
        <?php endif; ?>
      </div>
    </nav>
  </div>
</header>

<!-- Sidebar -->
<aside id="site-sidebar" class="site-sidebar">
  <div class="sidebar-brand" style="display:flex;align-items:center;gap:12px;margin-bottom:18px">
  <div class="logo"><img src="/logo1.png" alt="logo" class="logo-img"></div>
  <div><div style="font-weight:700">Needle</div><div class="muted" style="font-size:13px">Welcome</div></div>
  </div>
  <nav class="sidebar-nav">
    <!-- small-screen search inside the sidebar -->
  <form method="get" action="/search.php" class="sidebar-search" style="margin-bottom:12px">
      <input name="q" placeholder="Search stories" class="input" />
    </form>
    <a href="/index.php" class="btn ghost small sidebar-link"><i class="fa fa-house"></i> Home</a>
    <a href="/library.php" class="btn ghost small sidebar-link"><i class="fa fa-book"></i> Library</a>
  <a href="/editor.php" class="btn ghost small sidebar-link"><i class="fa fa-pen-to-square"></i> Write stories</a>
    <a href="/stats.php" class="btn ghost small sidebar-link"><i class="fa fa-chart-simple"></i> Stats</a>
    <a href="/profile.php" class="btn ghost small sidebar-link"><i class="fa fa-user"></i> Profile</a>
    <?php if(isset($_SESSION) && isset($_SESSION['user_id'])): ?>
  <a href="/auth/logout.php" class="btn ghost small sidebar-link"><i class="fa fa-right-from-bracket"></i> Logout</a>
    <?php else: ?>
  <a href="/auth/login.php" class="btn ghost small sidebar-link"><i class="fa fa-right-to-bracket"></i> Login</a>
  <a href="/auth/register.php" class="btn ghost small sidebar-link"><i class="fa fa-user-plus"></i> Register</a>
    <?php endif; ?>
  </nav>
</aside>

<div id="sidebar-overlay" class="sidebar-overlay"></div>

<script>
  document.addEventListener('DOMContentLoaded',()=>{
    const btn = document.getElementById('sidebar-toggle');
    const sb = document.getElementById('site-sidebar');
    const overlay = document.getElementById('sidebar-overlay');
    if (!btn || !sb) return;
    function openSidebar(){ sb.classList.add('open'); if(overlay) overlay.classList.add('visible'); document.body.classList.add('sidebar-open'); btn.setAttribute('aria-expanded','true');
      // announce and focus first link for keyboard users
      const first = sb.querySelector('.sidebar-link'); if(first) first.focus();
    }
    function closeSidebar(){ sb.classList.remove('open'); if(overlay) overlay.classList.remove('visible'); document.body.classList.remove('sidebar-open'); btn.setAttribute('aria-expanded','false'); btn.focus(); }
    btn.addEventListener('click',()=>{ if (sb.classList.contains('open')) closeSidebar(); else openSidebar(); });
    if (overlay) overlay.addEventListener('click', closeSidebar);
    // close sidebar when any sidebar link is clicked (also hides before navigation)
    document.querySelectorAll('.sidebar-link').forEach(a=> a.addEventListener('click', (e)=>{
      // let the click navigate normally, but close the sidebar immediately for a clean transition
      closeSidebar();
    }));
    // close on ESC
    document.addEventListener('keydown', (e)=>{ if(e.key === 'Escape' && sb.classList.contains('open')) closeSidebar(); });
  });
</script>

  <!-- Main JS (utilities, handlers) - always include so page buttons work -->
  <script src="/public/js/main.js"></script>
<?php if($typingFlag): ?>
  <script>
    document.addEventListener('DOMContentLoaded',()=>{
  // type 'Needle' with caret and then reveal page
  typeOverlay('Needle', 'typing-overlay', 70, 600, ()=>{
        // on complete, add ready class to container for entrance animation
        const c = document.querySelector('.container'); if(c) { c.classList.add('page-ready'); }
      });
    });
  </script>
<?php endif; ?>

<!---- shared header end ---->
