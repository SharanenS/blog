<?php
// includes/flash.php - simple flash helpers
if (session_status() === PHP_SESSION_NONE) session_start();

function flash_set($key, $message)
{
    $_SESSION['flash'][$key] = $message;
}

function flash_get($key)
{
    if (!isset($_SESSION['flash'])) return null;
    $v = $_SESSION['flash'][$key] ?? null;
    if ($v) unset($_SESSION['flash'][$key]);
    return $v;
}

function flash_all()
{
    $all = $_SESSION['flash'] ?? [];
    // clear stored flashes so they don't persist
    unset($_SESSION['flash']);
    // remove the internal-only 'typing' key so it isn't rendered as a visible flash
    if (is_array($all) && array_key_exists('typing', $all)) {
        unset($all['typing']);
    }
    return $all;
}
