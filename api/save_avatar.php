<?php
require __DIR__ . '/../includes/db.php';
require __DIR__ . '/../includes/auth.php';
header('Content-Type: application/json');
if (!is_logged_in()) { http_response_code(403); echo json_encode(['error'=>'auth']); exit; }

$body = file_get_contents('php://input');
$json = json_decode($body, true);
if (!is_array($json) || empty($json['url'])) {
  http_response_code(400); echo json_encode(['error'=>'invalid']); exit;
}

$url = $json['url'];
// Basic validation: ensure url points to our uploads folder
if (strpos($url, '/public/uploads/') !== 0) {
  http_response_code(400); echo json_encode(['error'=>'bad_url']); exit;
}

try {
  $uid = (int) $_SESSION['user_id'];
  $stmt = $pdo->prepare('UPDATE `user` SET avatar = ? WHERE id = ?');
  $stmt->execute([$url, $uid]);
  echo json_encode(['status'=>'ok','url'=>$url]);
  exit;
} catch (Exception $e) {
  http_response_code(500); echo json_encode(['error'=>'server','message'=>$e->getMessage()]); exit;
}
