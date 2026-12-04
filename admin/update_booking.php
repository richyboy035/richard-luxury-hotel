<?php
require __DIR__ . '/../config/bootstrap.php';
if (empty($_SESSION['admin_id'])) { http_response_code(403); exit('Forbidden'); }
if ($_SERVER['REQUEST_METHOD']!=='POST') { header('Location: index.php'); exit; }
$allowed=['pending','confirmed','cancelled','completed'];
$id=filter_var($_POST['id']??0,FILTER_VALIDATE_INT); $status=$_POST['status']??'';
if ($id && in_array($status,$allowed,true)) {
 $stmt=db()->prepare('UPDATE bookings SET status=? WHERE id=?'); $stmt->execute([$status,$id]);
}
header('Location: index.php');
