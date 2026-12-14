<?php
require_once __DIR__.'/includes/customer.php'; require_once __DIR__.'/includes/validation.php';
if ($_SERVER['REQUEST_METHOD']!=='POST') { header('Location: redeem.php'); exit; } check_csrf();
try {
 $pdo->beginTransaction(); $a=customer_account($pdo); $id=validate_card_id($_POST['card_id']??null); $card=$id?find_gift_card($pdo,$id):null;
 if(!$card) throw new DomainException('Gift card not found.');
 $points=(int)$card['points_required'];
 if($a['points_balance']<$points) throw new DomainException('Insufficient reward points.');
 $q=$pdo->prepare('INSERT INTO REDEMPTION(account_id,card_id,card_name,points_used) VALUES(?,?,?,?)'); $q->execute([$a['account_id'],$id,$card['card_name'],$points]);
 $q=$pdo->prepare('UPDATE ACCOUNT SET points_balance=points_balance-? WHERE account_id=? AND points_balance>=?'); $q->execute([$points,$a['account_id'],$points]);
 if($q->rowCount()!==1) throw new DomainException('Insufficient reward points.');
 $pdo->commit(); $message='Redeemed '.$card['card_name'].'. Updated balance: '.($a['points_balance']-$points).' points.'; $ok=true;
} catch(Throwable $e) { if($pdo->inTransaction()) $pdo->rollBack(); $message=$e instanceof DomainException?$e->getMessage():'Redemption failed. Please try again.'; $ok=false; }
$pageTitle='Redemption Result'; require __DIR__.'/includes/header.php'; ?>
<h1>Redemption Result</h1><p class="alert <?= $ok?'alert-success':'alert-error' ?>"><?= h($message) ?></p><a href="redeem.php">Return to gift cards</a><?php require __DIR__.'/includes/footer.php'; ?>
