<?php
require __DIR__ . '/includes/db.php';
require __DIR__ . '/includes/auth.php';
require_login();
$user = current_user();
$post_id = isset($_POST['post_id']) ? (int)$_POST['post_id'] : 0;
if (!$post_id) { header('Location: index.php'); exit; }
$stmt = $pdo->prepare('SELECT id FROM user_library WHERE user_id = ? AND post_id = ?');
$stmt->execute([$user['id'], $post_id]);
if ($stmt->fetch()) {
    $del = $pdo->prepare('DELETE FROM user_library WHERE user_id = ? AND post_id = ?');
    $del->execute([$user['id'], $post_id]);
    flash_set('success', 'Removed from library');
} else {
    $ins = $pdo->prepare('INSERT INTO user_library (user_id, post_id) VALUES (?,?)');
    $ins->execute([$user['id'], $post_id]);
    flash_set('success', 'Added to library');
}
header('Location: post.php?id=' . $post_id);
exit;
