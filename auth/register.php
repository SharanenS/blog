<?php
require __DIR__ . '/../includes/db.php';
if (session_status() === PHP_SESSION_NONE) session_start();

$errors = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    if ($username === '' || $email === '' || $password === '') {
        $errors[] = 'All fields are required.';
    } else {
        // check existing
        $stmt = $pdo->prepare('SELECT id FROM user WHERE email = ? OR username = ?');
        $stmt->execute([$email, $username]);
    if ($stmt->fetch()) {
      $errors[] = 'User with that email or username already exists.';
    } else {
      $hash = password_hash($password, PASSWORD_DEFAULT);
      $stmt = $pdo->prepare('INSERT INTO user (username,email,password,role) VALUES (?,?,?,?)');
      $stmt->execute([$username, $email, $hash, 'user']);
      require_once __DIR__ . '/../includes/flash.php';
      flash_set('success', 'Registration successful. Please login.');
      header('Location: login.php');
      exit;
    }
    }
}
?>
<!doctype html>
<html><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Register</title>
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
      <input name="username" placeholder="Username" class="input">
      <input name="email" placeholder="Email" class="input" type="email">
      <input name="password" placeholder="Password" class="input" type="password">
      <button class="btn" type="submit"><i class="fa fa-user-plus"></i> Register</button>
    </form>
    <p>Already have an account? <a href="login.php">Login</a></p>
  </div>
</div>
</body></html>
