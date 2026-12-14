<?php
require_once __DIR__.'/includes/session.php';
if (!empty($_SESSION['user_id'])) { header('Location: card-list.php'); exit; }
$pageTitle='Login'; require __DIR__.'/includes/header.php'; ?>
<section class="form-card"><h1>Login</h1>
<?php if(isset($_GET['error'])): ?><p class="alert alert-error">Invalid username or password.</p><?php endif; ?>
<form method="post" action="authenticate.php"><?php csrf_field(); ?>
<div class="form-field"><label for="username">Username</label><input id="username" name="username" required autocomplete="username"></div>
<div class="form-field"><label for="password">Password</label><input id="password" name="password" type="password" required autocomplete="current-password"></div>
<button class="btn btn-primary">Login</button></form></section>
<?php require __DIR__.'/includes/footer.php'; ?>
