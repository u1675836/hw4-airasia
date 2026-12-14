<?php
$navLinks = [];
if (!empty($_SESSION['user_id'])) {
 $navLinks['card-list.php']='Gift Card List';
 if ($_SESSION['role']==='admin') $navLinks += ['card-add.php'=>'Add Gift Card','cust-add.php'=>'Add Customer'];
 else $navLinks += ['customer-profile.php'=>'My Profile','redeem.php'=>'Redeem'];
}
?>
<nav class="main-nav"><?php foreach($navLinks as $url=>$label): ?><a href="<?= h($url) ?>"><?= h($label) ?></a><?php endforeach; ?>
<?php if ($navLinks): ?><form method="post" action="logout.php"><?php csrf_field(); ?><button type="submit">Logout</button></form><?php endif; ?></nav>
