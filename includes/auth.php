<?php
// includes/auth.php
// Ensure consistent session cookie params before starting session so session is available across requests
if (session_status() === PHP_SESSION_NONE) {
    // set cookie path to root so the session cookie is sent for all /blog requests
    session_set_cookie_params([
        'lifetime' => 0,
        'path' => '/',
        'domain' => '',
        'secure' => false,
        'httponly' => true,
        'samesite' => 'Lax',
    ]);
    session_start();
}
require_once __DIR__ . '/flash.php';

function is_logged_in()
{
    return isset($_SESSION['user_id']);
}

function login_user(array $user)
{
    // minimal login: store id in session
    $_SESSION['user_id'] = $user['id'];
}

function logout_user()
{
    $_SESSION = [];
    if (ini_get("session.use_cookies")) {
        $params = session_get_cookie_params();
        setcookie(session_name(), '', time() - 42000,
            $params['path'], $params['domain'],
            $params['secure'], $params['httponly']
        );
    }
    session_destroy();
}

function current_user()
{
    global $pdo;
    if (!is_logged_in()) return null;
    $id = (int) $_SESSION['user_id'];
    // include avatar so pages can show the saved profile picture across requests
    $stmt = $pdo->prepare('SELECT id, username, email, role, avatar FROM user WHERE id = ?');
    $stmt->execute([$id]);
    return $stmt->fetch(PDO::FETCH_ASSOC);
}

function require_login()
{
    if (!is_logged_in()) {
    header('Location: /auth/login.php');
        exit;
    }
}
