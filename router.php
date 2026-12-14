<?php
// Use with php -S 0.0.0.0:8000 router.php to prevent database/source downloads.
$path=parse_url($_SERVER['REQUEST_URI'],PHP_URL_PATH);
$allowed=['/','/index.php','/login.php','/authenticate.php','/logout.php','/card-list.php','/card-details.php','/card-add.php','/card-update.php','/card-delete.php','/cust-add.php','/customer-profile.php','/redeem.php','/process-redemption.php','/css/styles.css','/images/gift-card.png'];
if(!in_array($path,$allowed,true)){http_response_code(404);exit('Not found');}
return false;
