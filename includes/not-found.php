<?php
// Shared response for a missing, invalid or nonexistent card_id.
// Expects $cardId (null when the ID was invalid). Stops the page.
http_response_code($cardId === null ? 400 : 404);
$pageTitle = 'Gift Card Not Found';
require __DIR__ . '/header.php';
?>
<section class="form-card">
    <h1>Gift card not found</h1>
    <p class="alert alert-error" role="alert">
        <?= $cardId === null ? 'The gift card ID is missing or invalid.' : 'No gift card exists with that ID.' ?>
    </p>
    <a class="btn btn-primary" href="card-list.php">Return to Gift Card List</a>
</section>
<?php
require __DIR__ . '/footer.php';
exit;
