<?php
require_once __DIR__.'/includes/authorization.php';
require_role('admin');
if ($_SERVER['REQUEST_METHOD'] === 'POST') check_csrf();
// Use case: Add a Gift Card
require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/validation.php';

$card = [
    'card_name'       => '',
    'card_type'       => '',
    'card_value'      => '',
    'points_required' => '',
    'card_image'      => CARD_IMAGES[0],
];
$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $result = validate_gift_card($_POST);
    $card = $result['data'];
    $errors = $result['errors'];

    if (!$errors) {
        $stmt = $pdo->prepare(
            'INSERT INTO GIFTCARD (card_name, card_type, card_value, points_required, card_image)
             VALUES (:card_name, :card_type, :card_value, :points_required, :card_image)'
        );
        $stmt->execute([
            ':card_name'       => $card['card_name'],
            ':card_type'       => $card['card_type'],
            ':card_value'      => $card['card_value'],
            ':points_required' => $card['points_required'],
            ':card_image'      => $card['card_image'],
        ]);

        // Post/Redirect/Get: back to the list so a refresh cannot add the card twice
        header('Location: card-list.php?status=added');
        exit;
    }
}

$pageTitle = 'Add Gift Card';
require __DIR__ . '/includes/header.php';
?>
<a class="back-link" href="card-list.php">&larr; Return to Gift Card List</a>

<section class="form-card">
    <h1>Add a New Gift Card</h1>

    <?php if ($errors): ?>
        <div class="alert alert-error" role="alert">
            <p>Please fix the following and try again:</p>
            <ul>
                <?php foreach ($errors as $message): ?>
                    <li><?= h($message) ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
    <?php endif; ?>

    <form action="card-add.php" method="post"><?php csrf_field(); ?>
        <?php require __DIR__ . '/includes/card-form.php'; ?>

        <div class="form-buttons">
            <button type="submit" class="btn btn-primary">Add Gift Card</button>
            <a class="btn btn-secondary" href="card-list.php">Cancel</a>
        </div>
    </form>
</section>
<?php require __DIR__ . '/includes/footer.php'; ?>
