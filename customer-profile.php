<?php
require_once __DIR__.'/includes/customer.php'; $a=customer_account($pdo);
$pageTitle='My Profile'; require __DIR__.'/includes/header.php'; ?>
<h1>My Profile</h1><table class="details-table"><?php foreach(['username'=>'Username','first_name'=>'First name','last_name'=>'Last name','email'=>'Email','points_balance'=>'Available reward points'] as $key=>$label): ?><tr><th><?= h($label) ?></th><td><?= h($a[$key]) ?></td></tr><?php endforeach; ?></table><?php require __DIR__.'/includes/footer.php'; ?>
