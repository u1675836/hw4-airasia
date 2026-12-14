<?php
// Shared PDO connection to the SQLite database.
// Pages include this file instead of repeating connection code.

$dbPath = __DIR__ . '/../database/rewards.db';

try {
    $pdo = new PDO('sqlite:' . $dbPath);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
    $pdo->exec('PRAGMA foreign_keys = ON');
} catch (PDOException $e) {
    // Do not show database details to the user.
    error_log('Database connection failed: ' . $e->getMessage());
    http_response_code(500);
    exit('Sorry, the gift card database is not available right now.');
}

// Fetch one Gift Card by its ID with a prepared statement. Returns null if not found.
function find_gift_card(PDO $pdo, int $cardId): ?array
{
    $stmt = $pdo->prepare(
        'SELECT card_id, card_name, card_type, card_value, points_required, card_image
         FROM GIFTCARD WHERE card_id = :card_id'
    );
    $stmt->execute([':card_id' => $cardId]);
    $card = $stmt->fetch();
    return $card ?: null;
}
