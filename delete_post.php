<?php
require __DIR__ . '/includes/db.php';
require __DIR__ . '/includes/auth.php';
require_login();
$user = current_user();
$id = isset($_POST['id']) ? (int)$_POST['id'] : 0;
if (!$id) die('Invalid');
$stmt = $pdo->prepare('SELECT user_id FROM blogPost WHERE id = ?');
$stmt->execute([$id]);
$row = $stmt->fetch(PDO::FETCH_ASSOC);
if (!$row || $row['user_id'] != $user['id']) { http_response_code(403); die('Forbidden'); }
$stmt = $pdo->prepare('DELETE FROM blogPost WHERE id = ?');
$stmt->execute([$id]);
require_once __DIR__ . '/includes/flash.php';
flash_set('success', 'Post deleted.');
header('Location: index.php');
exit;
