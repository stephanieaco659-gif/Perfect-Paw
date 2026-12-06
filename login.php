<?php
session_start(); require 'includes/db.php';
$err = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $u = $_POST['username'] ?? ''; $p = $_POST['password'] ?? '';
  $stmt = $conn->prepare("SELECT password_hash FROM admins WHERE username=?");
  $stmt->bind_param('s', $u); $stmt->execute();
  $row = $stmt->get_result()->fetch_assoc();
  if ($row && password_verify($p, $row['password_hash'])) {
    $_SESSION['admin'] = $u; header('Location: admin.php'); exit;
  }
  $err = 'Wrong username or password.';
}
?><!DOCTYPE html><html><head><meta charset="utf-8"><title>Admin Login</title>
<link rel="stylesheet" href="css/style.css"></head><body>
<div class="booking-container" style="max-width:400px;margin-top:80px">
  <h2 style="color:var(--main-pink);margin-bottom:20px">Admin Login</h2>
  <?php if($err): ?><div class="alert alert-error"><?= $err ?></div><?php endif; ?>
  <form method="post">
    <div class="form-group"><label>Username</label><input name="username" required></div>
    <div class="form-group"><label>Password</label><input type="password" name="password" required></div>
    <button class="btn-submit">Log In</button>
  </form>
</div></body></html>