<?php

require_once __DIR__ . '/includes/session.php';

if (empty($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

if ($_SESSION['role'] === 'admin') {
    header('Location: card-list.php');
} elseif ($_SESSION['role'] === 'customer') {
    header('Location: customer-profile.php');
} else {
    header('Location: logout.php');
}

exit;
