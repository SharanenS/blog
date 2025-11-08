<?php
header('Content-Type: application/json');
require __DIR__ . '/../includes/db.php';
require __DIR__ . '/../includes/auth.php';
if ($_SERVER['REQUEST_METHOD'] !== 'POST') { echo json_encode(['error'=>'invalid']); exit; }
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
$stmt = $pdo->prepare('SELECT id FROM blogPost WHERE id = ?'); $stmt->execute([$post_id]); if (!$stmt->fetch()) { echo json_encode(['error'=>'notfound']); exit; }
// check existing like
$check = $pdo->prepare('SELECT id FROM user_likes WHERE user_id = ? AND post_id = ?');
$check->execute([$user['id'], $post_id]);
if ($check->fetch()) {
	// remove like
	$del = $pdo->prepare('DELETE FROM user_likes WHERE user_id = ? AND post_id = ?'); $del->execute([$user['id'], $post_id]);
	$pdo->prepare('UPDATE blogPost SET likes = GREATEST(0, likes - 1) WHERE id = ?')->execute([$post_id]);
	$status = 'removed';
} else {
	$pdo->prepare('INSERT INTO user_likes (user_id, post_id) VALUES (?,?)')->execute([$user['id'], $post_id]);
	$pdo->prepare('UPDATE blogPost SET likes = likes + 1 WHERE id = ?')->execute([$post_id]);
	$status = 'added';
}
$count = $pdo->prepare('SELECT likes FROM blogPost WHERE id = ?'); $count->execute([$post_id]);
echo json_encode(['status'=>$status,'likes'=>$count->fetchColumn()]);
exit;
