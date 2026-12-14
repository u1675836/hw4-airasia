<?php
// Site root (/): logged-in users go to their role's starting page; everyone else goes to login.php.
require_once __DIR__ . '/includes/auth.php';

$user = require_login();
header('Location: ' . home_page_for($user['role']));
exit;

