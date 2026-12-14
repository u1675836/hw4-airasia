<?php
require_once __DIR__.'/includes/authorization.php';
// Use case: View Details of One Gift Card
require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/validation.php';

$cardId = validate_card_id($_GET['card_id'] ?? null);
$card = $cardId !== null ? find_gift_card($pdo, $cardId) : null;

if ($card === null) {
    require __DIR__ . '/includes/not-found.php';
}

$updated = ($_GET['status'] ?? '') === 'updated';
$cardQuery = '?card_id=' . urlencode((string) $card['card_id']);

$pageTitle = $card['card_name'];
require __DIR__ . '/includes/header.php';
?>
<a class="back-link" href="card-list.php">&larr; Return to Gift Card List</a>

<?php if ($updated): ?>
    <p class="alert alert-success" role="status">The gift card was updated. The new details are shown below.</p>
<?php endif; ?>

<article class="details">
    <img src="images/<?= h($card['card_image']) ?>" alt="<?= h($card['card_name']) ?> gift card">

    <div>
        <h1><?= h($card['card_name']) ?></h1>

        <table class="details-table">
            <tr>
                <th scope="row">Card ID</th>
                <td><?= h($card['card_id']) ?></td>
            </tr>
            <tr>
                <th scope="row">Card name</th>
                <td><?= h($card['card_name']) ?></td>
            </tr>
            <tr>
                <th scope="row">Card type</th>
                <td><?= h($card['card_type']) ?></td>
            </tr>
            <tr>
                <th scope="row">Card value</th>
                <td>$<?= h(number_format((float) $card['card_value'], 2)) ?></td>
            </tr>
            <tr>
                <th scope="row">Points required</th>
                <td><?= h(number_format((int) $card['points_required'])) ?></td>
            </tr>
        </table>

        <div class="form-buttons">
            <?php if ($_SESSION['role'] === 'admin'): ?><a class="btn btn-primary" href="card-update.php<?= h($cardQuery) ?>">Update Gift Card</a>
            <a class="btn btn-danger" href="card-delete.php<?= h($cardQuery) ?>">Delete Gift Card</a><?php else: ?><a class="btn btn-primary" href="redeem.php<?= h($cardQuery) ?>">Redeem Gift Card</a><?php endif; ?>
        </div>
    </div>
</article>
<?php require __DIR__ . '/includes/footer.php'; ?>
