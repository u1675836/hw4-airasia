<?php
require_once __DIR__.'/includes/auth.php';
if ($_SERVER['REQUEST_METHOD'] !== 'POST') { http_response_code(405); exit; }
check_csrf(); $_SESSION=[];
setcookie(session_name(), '', time()-3600, '/'); session_destroy();
header('Location: login.php'); exit;
