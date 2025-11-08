<?php
header('Content-Type: application/json');
require __DIR__ . '/../includes/db.php';
require __DIR__ . '/../includes/auth.php';
if ($_SERVER['REQUEST_METHOD'] !== 'POST') { echo json_encode(['error'=>'invalid_method']); exit; }
if (!is_logged_in()) { echo json_encode(['error'=>'auth']); exit; }
$user = current_user();
// support JSON body or form-encoded POST (fallback)
$data = json_decode(file_get_contents('php://input'), true);
$post_id = 0;
if (is_array($data) && isset($data['post_id'])) {
    $post_id = (int)$data['post_id'];
} elseif (isset($_POST['post_id'])) {
    $post_id = (int)$_POST['post_id'];
}
if (!$post_id) { echo json_encode(['error'=>'invalid']); exit; }
$stmt = $pdo->prepare('SELECT id FROM user_library WHERE user_id = ? AND post_id = ?');
$stmt->execute([$user['id'], $post_id]);
if ($stmt->fetch()) {
    $del = $pdo->prepare('DELETE FROM user_library WHERE user_id = ? AND post_id = ?');
    $del->execute([$user['id'], $post_id]);
    echo json_encode(['status'=>'removed']);
} else {
    $ins = $pdo->prepare('INSERT INTO user_library (user_id, post_id) VALUES (?,?)');
    $ins->execute([$user['id'], $post_id]);
    echo json_encode(['status'=>'added']);
}
exit;
