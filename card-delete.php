<?php
require_once __DIR__.'/includes/authorization.php';
require_role('admin');
if ($_SERVER['REQUEST_METHOD'] === 'POST') check_csrf();
// Use case: Delete a Gift Card
// GET shows a confirmation page. Only a confirmed POST deletes the record.
require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/validation.php';

$isPost = $_SERVER['REQUEST_METHOD'] === 'POST';
$cardId = validate_card_id($isPost ? ($_POST['card_id'] ?? null) : ($_GET['card_id'] ?? null));
$card = $cardId !== null ? find_gift_card($pdo, $cardId) : null;

if ($card === null) {
    require __DIR__ . '/includes/not-found.php';
}

$error = null;

if ($isPost) {
    if (($_POST['confirm'] ?? '') === 'yes') {
        $stmt = $pdo->prepare('DELETE FROM GIFTCARD WHERE card_id = :card_id');
        $stmt->execute([':card_id' => $cardId]);

        header('Location: card-list.php?status=deleted');
        exit;
    }
    $error = 'Please tick the confirmation box to delete this gift card.';
}

$detailsUrl = 'card-details.php?card_id=' . urlencode((string) $cardId);
$pageTitle = 'Delete Gift Card';
require __DIR__ . '/includes/header.php';
?>
<a class="back-link" href="<?= h($detailsUrl) ?>">&larr; Back to card details</a>

<section class="form-card">
    <h1>Delete Gift Card</h1>

    <?php if ($error): ?>
        <p class="alert alert-error" role="alert"><?= h($error) ?></p>
    <?php endif; ?>

    <p>You are about to permanently delete this gift card:</p>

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

    <form action="card-delete.php" method="post"><?php csrf_field(); ?>
        <input type="hidden" name="card_id" value="<?= h($cardId) ?>">

        <div class="form-field checkbox-field">
            <input type="checkbox" id="confirm" name="confirm" value="yes" required>
            <label for="confirm">Yes, delete &ldquo;<?= h($card['card_name']) ?>&rdquo;. This cannot be undone.</label>
        </div>

        <div class="form-buttons">
            <button type="submit" class="btn btn-danger">Delete Gift Card</button>
            <a class="btn btn-secondary" href="<?= h($detailsUrl) ?>">Cancel</a>
        </div>
    </form>
</section>
<?php require __DIR__ . '/includes/footer.php'; ?>
