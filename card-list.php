<?php
require_once __DIR__.'/includes/authorization.php';
// Use case: View a List of Gift Cards
require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/validation.php';

$cards = $pdo->query(
    'SELECT card_id, card_name, points_required, card_image
     FROM GIFTCARD
     ORDER BY card_name'
)->fetchAll();

// Fixed success messages (the status value itself is never printed)
$messages = [
    'added'   => 'The gift card was added.',
    'deleted' => 'The gift card was deleted.',
];
$status = $_GET['status'] ?? '';
$message = is_string($status) ? ($messages[$status] ?? null) : null;

$pageTitle = 'Gift Cards';
require __DIR__ . '/includes/header.php';
?>
<?php if ($message): ?>
    <p class="alert alert-success" role="status"><?= h($message) ?></p>
<?php endif; ?>

<div class="page-heading">
    <h1>Gift Cards</h1>
    <?php if ($_SESSION['role'] === 'admin'): ?><a class="btn btn-primary" href="card-add.php">+ Add Gift Card</a><?php endif; ?>
</div>

<?php if (!$cards): ?>
    <p>No gift cards yet. </p>
<?php else: ?>
    <ul class="card-grid">
        <?php foreach ($cards as $card):
            $detailsUrl = 'card-details.php?card_id=' . urlencode((string) $card['card_id']); ?>
            <li class="gift-card">
                <a href="<?= h($detailsUrl) ?>">
                    <img src="images/<?= h($card['card_image']) ?>" alt="<?= h($card['card_name']) ?>">
                </a>
                <h2><a href="<?= h($detailsUrl) ?>"><?= h($card['card_name']) ?></a></h2>
                <p class="points"><?= h(number_format((int) $card['points_required'])) ?> points</p>
            </li>
        <?php endforeach; ?>
    </ul>
<?php endif; ?>
<?php require __DIR__ . '/includes/footer.php'; ?>
