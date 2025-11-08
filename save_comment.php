<?php
require __DIR__ . '/includes/db.php';
// helpers for time formatting
require_once __DIR__ . '/includes/helpers.php';
if (session_status() === PHP_SESSION_NONE) session_start();

// Accept POST (form) or JSON (AJAX)
$data = $_POST;
$body = file_get_contents('php://input');
if ($body && empty($_POST)) {
  $json = json_decode($body, true);
  if (is_array($json)) $data = array_merge($data, $json);
}

$post_id = isset($data['post_id']) ? (int)$data['post_id'] : 0;
$content = isset($data['content']) ? trim($data['content']) : '';

// detect AJAX request
$isAjax = false;
if (!empty($_SERVER['HTTP_X_REQUESTED_WITH']) && strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) === 'xmlhttprequest') $isAjax = true;
if (!empty($_SERVER['CONTENT_TYPE']) && stripos($_SERVER['CONTENT_TYPE'], 'application/json') !== false) $isAjax = true;

if (!isset($_SESSION['user_id'])) {
  if ($isAjax) {
    header('Content-Type: application/json');
    http_response_code(401);
    echo json_encode(['error' => 'login_required']);
    exit;
  } else {
    // redirect to login, preserve return to post
  $return = '/post.php?id=' . urlencode($post_id) . '#comments';
  header('Location: /auth/login.php?next=' . urlencode($return));
    exit;
  }
}

if ($post_id <= 0 || $content === '') {
  if ($isAjax) {
    header('Content-Type: application/json');
    http_response_code(400);
    echo json_encode(['error' => 'invalid_input']);
    exit;
  } else {
  header('Location: /post.php?id=' . urlencode($post_id) . '#comments');
    exit;
  }
}

$uid = (int)$_SESSION['user_id'];
try {
  // store both created_at and updated_at so future edits show correct "time ago" based on last update
  $stmt = $pdo->prepare('INSERT INTO comments (post_id, user_id, content, created_at, updated_at) VALUES (:post_id, :user_id, :content, NOW(), NOW())');
  $stmt->execute([':post_id'=>$post_id, ':user_id'=>$uid, ':content'=>$content]);
  $comment_id = $pdo->lastInsertId();
} catch (PDOException $e) {
  // If the DB doesn't have updated_at (migration not applied), fall back to an INSERT without it.
  $msg = $e->getMessage();
  if (stripos($msg, 'unknown column') !== false || stripos($msg, 'updated_at') !== false || $e->getCode() === '42S22') {
    try {
      $stmt = $pdo->prepare('INSERT INTO comments (post_id, user_id, content, created_at) VALUES (:post_id, :user_id, :content, NOW())');
      $stmt->execute([':post_id'=>$post_id, ':user_id'=>$uid, ':content'=>$content]);
      $comment_id = $pdo->lastInsertId();
    } catch (Exception $e2) {
      // fallback failed — report server error
      if ($isAjax) {
        header('Content-Type: application/json');
        http_response_code(500);
        echo json_encode(['error'=>'server_error','message'=>$e2->getMessage()]);
        exit;
      } else {
  header('Location: /post.php?id=' . urlencode($post_id) . '#comments');
        exit;
      }
    }
  } else {
    // other DB error — surface useful info for AJAX callers
    if ($isAjax) {
      header('Content-Type: application/json');
      http_response_code(500);
      echo json_encode(['error'=>'server_error','message'=>$msg]);
      exit;
    } else {
  header('Location: /post.php?id=' . urlencode($post_id) . '#comments');
      exit;
    }
  }
}

// Fetch inserted comment with username
$s = $pdo->prepare('SELECT c.*, u.username FROM comments c JOIN user u ON c.user_id = u.id WHERE c.id = ?');
$s->execute([$comment_id]);
$c = $s->fetch(PDO::FETCH_ASSOC);

  if ($isAjax) {
    header('Content-Type: application/json');
    // include a preformatted display_time so the client can show relative time immediately
    $display = format_time_ago($c['updated_at'] ?? $c['created_at']);
    echo json_encode(['status'=>'ok','comment'=>$c,'display_time'=>$display]);
    exit;
  } else {
  // Non-AJAX form submit: redirect back to the post (anchor to comments)
  header('Location: /post.php?id=' . urlencode($post_id) . '#comments');
  exit;
}

?>
