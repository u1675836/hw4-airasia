<?php
require_once __DIR__.'/authorization.php'; require_role('customer');
require_once __DIR__.'/db.php';
function customer_account(PDO $pdo): array {
 $q=$pdo->prepare('SELECT A.* FROM ACCOUNT A JOIN USER U ON U.account_id=A.account_id WHERE U.user_id=? AND U.role=\'customer\'');
 $q->execute([$_SESSION['user_id']]); $a=$q->fetch(); if(!$a) { http_response_code(403); exit('Account unavailable.'); } return $a;
}
