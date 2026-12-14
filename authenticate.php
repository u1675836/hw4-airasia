<?php
require_once __DIR__.'/includes/session.php';
require_once __DIR__.'/includes/db.php';
if ($_SERVER['REQUEST_METHOD'] !== 'POST') { header('Location: login.php'); exit; }
check_csrf();
$username=$_POST['username'] ?? ''; $password=$_POST['password'] ?? '';
$stmt=$pdo->prepare('SELECT user_id,username,password_hash,role FROM USER WHERE username=?');
$stmt->execute([is_string($username)?trim($username):'']); $user=$stmt->fetch();
if (!$user || !is_string($password) || !password_verify($password,$user['password_hash'])) { header('Location: login.php?error=1'); exit; }
session_regenerate_id(true);
$_SESSION=['user_id'=>$user['user_id'],'username'=>$user['username'],'role'=>$user['role']];
header('Location: '.($user['role']==='admin'?'card-list.php':'customer-profile.php')); exit;

