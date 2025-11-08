<?php
// debug_session.php - shows session, cookies and current user for debugging AJAX/session issues
header('Content-Type: application/json; charset=utf-8');
require __DIR__ . '/includes/db.php';
require __DIR__ . '/includes/auth.php';
if (session_status() === PHP_SESSION_NONE) session_start();
$out = [];
$out['php_version'] = phpversion();
$out['session_id'] = session_id();
$out['cookies'] = $_COOKIE;
$out['session'] = $_SESSION;
$out['is_logged_in'] = is_logged_in();
if (is_logged_in()) {
    $out['current_user'] = current_user();
} else {
    $out['current_user'] = null;
}
// request headers
if (function_exists('getallheaders')) $out['headers'] = getallheaders();
echo json_encode($out, JSON_PRETTY_PRINT);
