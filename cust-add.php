<?php
require_once __DIR__.'/includes/authorization.php'; require_role('admin');
require_once __DIR__.'/includes/db.php';
$error='';
if ($_SERVER['REQUEST_METHOD']==='POST') {
 check_csrf();
 $v=[]; foreach(['username','first_name','last_name','email','password'] as $k) $v[$k]=is_string($_POST[$k]??null)?($k==='password'?$_POST[$k]:trim($_POST[$k])):'';
 if (!preg_match('/^[A-Za-z0-9_.-]{3,50}$/D',$v['username']) || !filter_var($v['email'],FILTER_VALIDATE_EMAIL) || !$v['first_name'] || !$v['last_name'] || strlen($v['first_name'])>100 || strlen($v['last_name'])>100 || strlen($v['password'])<8 || strlen($v['password'])>72 || str_contains($v['password'], "\0")) $error='Enter valid names, email, username (3–50 characters) and password (8–72 bytes).';
 else { try {
 $pdo->beginTransaction(); $q=$pdo->prepare('SELECT 1 FROM USER WHERE username=?'); $q->execute([$v['username']]);
 if($q->fetchColumn()) throw new DomainException('Username already exists.');
 $hash=password_hash($v['password'],PASSWORD_DEFAULT);
 $q=$pdo->prepare("INSERT INTO ACCOUNT(username,password_hash,first_name,last_name,email,role) VALUES(?,?,?,?,?,'customer')"); $q->execute([$v['username'],$hash,$v['first_name'],$v['last_name'],$v['email']]);
 $id=$pdo->lastInsertId(); $q=$pdo->prepare("INSERT INTO USER(account_id,username,password_hash,role) VALUES(?,?,?,'customer')"); $q->execute([$id,$v['username'],$hash]); $pdo->commit(); header('Location: cust-add.php?created=1'); exit;
 } catch(Throwable $e) { if($pdo->inTransaction()) $pdo->rollBack(); $error=$e instanceof DomainException?$e->getMessage():'Unable to create customer. Username or email may already exist.'; } }
}
$pageTitle='Add Customer'; require __DIR__.'/includes/header.php'; ?>
<section class="form-card"><h1>Add Customer</h1><?php if($error): ?><p class="alert alert-error"><?= h($error) ?></p><?php endif; ?><?php if(isset($_GET['created'])): ?><p class="alert alert-success">Customer created.</p><?php endif; ?>
<form method="post"><?php csrf_field(); ?><?php foreach(['first_name'=>'First name','last_name'=>'Last name','email'=>'Email','username'=>'Username','password'=>'Password'] as $key=>$label): ?><div class="form-field"><label for="<?= h($key) ?>"><?= h($label) ?></label><input required id="<?= h($key) ?>" name="<?= h($key) ?>" type="<?= $key==='password'?'password':($key==='email'?'email':'text') ?>"></div><?php endforeach; ?><button class="btn btn-primary">Create Customer</button></form></section><?php require __DIR__.'/includes/footer.php'; ?>
