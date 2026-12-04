<?php
require __DIR__ . '/../config/bootstrap.php';
$error = '';
if ($_SERVER['REQUEST_METHOD']==='POST') {
 $stmt=db()->prepare('SELECT id,name,password_hash FROM admins WHERE email=? LIMIT 1');
 $stmt->execute([trim($_POST['email']??'')]); $admin=$stmt->fetch();
 if ($admin && password_verify($_POST['password']??'', $admin['password_hash'])) {
  session_regenerate_id(true); $_SESSION['admin_id']=$admin['id']; $_SESSION['admin_name']=$admin['name'];
  header('Location: index.php'); exit;
 }
 $error='The email or password is incorrect.';
}
?><!doctype html><html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Admin Login | Richard Luxury Hotel</title><link rel="stylesheet" href="../assets/css/style.css"></head><body class="admin-body"><form class="admin-login" method="post"><a class="brand" href="../index.php"><span class="brand-mark">R</span><span>RICHARD <small>LUXURY HOTEL</small></span></a><p class="eyebrow">MANAGEMENT PORTAL</p><h1>Welcome back.</h1><?php if($error): ?><p class="notice error"><?= e($error) ?></p><?php endif; ?><label>Email<input type="email" name="email" required></label><label>Password<input type="password" name="password" required></label><button class="btn btn-dark" type="submit">Sign in ↗</button><a href="../index.php">← Return to website</a></form></body></html>
