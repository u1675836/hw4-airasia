<?php
require_once __DIR__.'/includes/customer.php'; require_once __DIR__.'/includes/validation.php';
$a=customer_account($pdo); $id=validate_card_id($_GET['card_id']??null); $card=$id?find_gift_card($pdo,$id):null;
$pageTitle='Redeem Gift Card'; require __DIR__.'/includes/header.php'; ?>
<h1>Redeem Gift Card</h1><p>Available points: <?= h($a['points_balance']) ?></p>
<?php if($card): ?><section class="form-card"><h2><?= h($card['card_name']) ?></h2><p>Value: $<?= h(number_format($card['card_value'],2)) ?> | Required points: <?= h($card['points_required']) ?></p><form method="post" action="process-redemption.php"><?php csrf_field(); ?><input type="hidden" name="card_id" value="<?= h($id) ?>"><button class="btn btn-primary">Confirm redemption</button></form></section><?php else: ?><?php foreach($pdo->query('SELECT * FROM GIFTCARD ORDER BY card_name') as $c): ?><p><a href="redeem.php?card_id=<?= h($c['card_id']) ?>"><?= h($c['card_name']) ?></a> — $<?= h($c['card_value']) ?> — <?= h($c['points_required']) ?> points</p><?php endforeach; ?><?php endif; ?><?php require __DIR__.'/includes/footer.php'; ?>
