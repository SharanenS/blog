<?php
require __DIR__ . '/../includes/db.php';
if (session_status() === PHP_SESSION_NONE) session_start();

$errors = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    if ($email === '' || $password === '') $errors[] = 'Both fields required.';
    else {
        $stmt = $pdo->prepare('SELECT * FROM user WHERE email = ?');
        $stmt->execute([$email]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);
    if ($user && password_verify($password, $user['password'])) {
      // prevent session fixation: regenerate session id on successful login
      if (function_exists('session_regenerate_id')) {
        session_regenerate_id(true);
      }
      $_SESSION['user_id'] = $user['id'];
  require_once __DIR__ . '/../includes/flash.php';
  // Do not set a visible "Logged in successfully" flash message per preference.
  // Keep the typing overlay trigger if desired.
  flash_set('typing', '1');
  header('Location: /');
      exit;
    } else {
      $errors[] = 'Invalid credentials.';
    }
    }
}
?>
<!doctype html>
<html><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Login</title>
<link rel="stylesheet" href="../public/css/style.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css"></head><body>
<div class="container">
    <?php include __DIR__ . '/../includes/header.php'; ?>
    <div class="card">
    <?php if($errors): ?>
      <div style="color:red"><?=htmlspecialchars(implode('\n',$errors))?></div>
    <?php endif; ?>
    <?php require_once __DIR__ . '/../includes/flash.php'; $f = flash_all(); if($f): foreach($f as $k=>$m): ?>
      <div style="color:<?= $k==='success' ? 'green' : 'red' ?>"><?=htmlspecialchars($m)?></div>
    <?php endforeach; endif; ?>
    <form method="post" class="form">
      <input name="email" placeholder="Email" class="input" type="email">
      <input name="password" placeholder="Password" class="input" type="password">
      <button class="btn" type="submit"><i class="fa fa-right-to-bracket"></i> Login</button>
    </form>
    <p>No account? <a href="register.php">Register</a></p>
  </div>
</div>
</body></html>
