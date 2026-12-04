<?php
require __DIR__ . '/../config/bootstrap.php';
$_SESSION = [];
session_destroy();
header('Location: login.php');
