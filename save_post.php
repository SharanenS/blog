<?php
require __DIR__ . '/includes/db.php';
require __DIR__ . '/includes/auth.php';
require_login();

$user = current_user();
 $title = trim($_POST['title'] ?? '');
 $content = $_POST['content'] ?? '';
 $editor_data = isset($_POST['editor_data']) ? $_POST['editor_data'] : null; // JSON string from Editor.js
 $status = isset($_POST['status']) ? $_POST['status'] : 'published';
// rough reading time (words / 200 wpm)
$words = str_word_count(strip_tags($content));
$reading = max(1, (int)round($words / 200));
$id = isset($_POST['id']) && $_POST['id'] !== '' ? (int)$_POST['id'] : 0;
if ($title === '' ) {
    die('Title required');
}
// Normalize editor_data for JSON column: MySQL JSON column rejects empty string or invalid JSON.
// Convert empty or invalid values to NULL so the INSERT/UPDATE succeeds.
$editor_data_db = null;
if ($editor_data !== null && $editor_data !== '') {
    // If editor_data is JSON (string), validate it
    if (is_string($editor_data)) {
        json_decode($editor_data);
        if (json_last_error() === JSON_ERROR_NONE) {
            $editor_data_db = $editor_data;
        } else {
            // invalid JSON: attempt to treat as plain text HTML -> store NULL for editor_data
            $editor_data_db = null;
        }
    } else {
        // not a string (unexpected) - ignore
        $editor_data_db = null;
    }
}
if ($id) {
    // update
    $stmt = $pdo->prepare('SELECT user_id FROM blogPost WHERE id = ?');
    $stmt->execute([$id]);
    $row = $stmt->fetch(PDO::FETCH_ASSOC);
    if (!$row || $row['user_id'] != $user['id']) { http_response_code(403); die('Forbidden'); }
    $stmt = $pdo->prepare('UPDATE blogPost SET title = ?, content = ?, editor_data = ?, updated_at = NOW(), status = ?, reading_time = ? WHERE id = ?');
    $stmt->execute([$title, $content, $editor_data_db, $status, $reading, $id]);
    require_once __DIR__ . '/includes/flash.php';
    flash_set('success', 'Post updated.');
    header('Location: post.php?id=' . $id);
    exit;
} else {
    $stmt = $pdo->prepare('INSERT INTO blogPost (user_id,title,content,editor_data,created_at,updated_at,status,reading_time) VALUES (?,?,?,?,?,?,?,?)');
    $now = date('Y-m-d H:i:s');
    $stmt->execute([$user['id'], $title, $content, $editor_data_db, $now, $now, $status, $reading]);
    $newId = $pdo->lastInsertId();
    require_once __DIR__ . '/includes/flash.php';
    flash_set('success', 'Post created.');
    header('Location: post.php?id=' . $newId);
    exit;
}
