<?php
if (PHP_SAPI !== "cli") { http_response_code(403); exit; }
// Rebuilds database/rewards.db from schema.sql and seed.sql.
// Run from the project root:  php database/build-db.php
// (Same result as: sqlite3 database/rewards.db < database/schema.sql && ... < seed.sql)

$dir = __DIR__;
$pdo = new PDO('sqlite:' . $dir . '/rewards.db');
$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

$pdo->exec(file_get_contents($dir . '/schema.sql'));
$pdo->exec(file_get_contents($dir . '/seed.sql'));

$accounts = $pdo->query('SELECT COUNT(*) FROM ACCOUNT')->fetchColumn();
$cards = $pdo->query('SELECT COUNT(*) FROM GIFTCARD')->fetchColumn();
echo "rewards.db built: {$accounts} ACCOUNT records, {$cards} GIFTCARD records" . PHP_EOL;
