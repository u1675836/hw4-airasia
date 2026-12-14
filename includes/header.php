<?php
// Shared page header. Set $pageTitle before requiring this file.
require_once __DIR__ . '/validation.php';
$pageTitle = $pageTitle ?? 'Gift Cards';
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= h($pageTitle) ?> | AirAsia Rewards</title>
    <link rel="stylesheet" href="css/styles.css">
</head>

<body>
    <header class="site-header">
        <a class="brand" href="card-list.php">AirAsia Rewards</a>
        <?php require __DIR__ . '/nav.php'; ?>
    </header>

    <main>
