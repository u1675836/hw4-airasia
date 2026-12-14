<?php
if (PHP_SAPI !== "cli") { http_response_code(403); exit; }
// Validation test harness for the Gift Card validation functions.
// It only calls functions in includes/validation.php.
// It does NOT connect to the database, so no records are added, changed or deleted.
require_once __DIR__ . '/../includes/validation.php';

// A valid Gift Card that each test changes one field of
$validCard = [
    'card_name'       => 'Starbucks eGift',
    'card_type'       => 'Food & Beverage',
    'card_value'      => '25.00',
    'points_required' => '2500',
    'card_image'      => 'gift-card.png',
];

// [test name, input, expected result: true = passes validation]
$cardTests = [
    ['Valid Gift Card data',                    $validCard,                                          true],
    ['Blank Card Name',                         array_merge($validCard, ['card_name' => '   ']),     false],
    ['Card Name too long (101 characters)',     array_merge($validCard, ['card_name' => str_repeat('A', 101)]), false],
    ['Altered or invalid Card Type',            array_merge($validCard, ['card_type' => 'Gaming']),  false],
    ['Card Type with changed letter case',      array_merge($validCard, ['card_type' => 'shopping']), false],
    ['Zero Card Value',                         array_merge($validCard, ['card_value' => '0']),      false],
    ['Negative Card Value',                     array_merge($validCard, ['card_value' => '-25']),    false],
    ['Non-numeric Card Value',                  array_merge($validCard, ['card_value' => 'abc']),    false],
    ['Invalid Points Required (decimal)',       array_merge($validCard, ['points_required' => '25.5']), false],
    ['Invalid Points Required (zero)',          array_merge($validCard, ['points_required' => '0']),  false],
    ['Invalid Points Required (negative)',      array_merge($validCard, ['points_required' => '-100']), false],
    ['Invalid Points Required (text)',          array_merge($validCard, ['points_required' => 'ten']), false],
    ['Altered Card Image file name',            array_merge($validCard, ['card_image' => '../db.php']), false],
];

// [test name, input, expected result: true = valid ID]
$idTests = [
    ['Valid card_id "12"',         '12',          true],
    ['card_id of zero',            '0',           false],
    ['Negative card_id',           '-5',          false],
    ['Text card_id',               'abc',         false],
    ['SQL text in card_id',        '1 OR 1=1',    false],
    ['Missing card_id',            null,          false],
];

$results = [];

foreach ($cardTests as [$name, $input, $expected]) {
    $outcome = validate_gift_card($input);
    $passedValidation = empty($outcome['errors']);
    $results[] = [
        'name'     => $name,
        'expected' => $expected ? 'Passes validation' : 'Fails validation',
        'actual'   => $passedValidation ? 'Passes validation' : 'Fails validation: ' . implode(' ', $outcome['errors']),
        'pass'     => $passedValidation === $expected,
    ];
}

foreach ($idTests as [$name, $input, $expected]) {
    $isValid = validate_card_id($input) !== null;
    $results[] = [
        'name'     => $name,
        'expected' => $expected ? 'Valid ID' : 'Invalid ID',
        'actual'   => $isValid ? 'Valid ID' : 'Invalid ID',
        'pass'     => $isValid === $expected,
    ];
}

$passCount = count(array_filter($results, fn($r) => $r['pass']));
$total = count($results);
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Validation Tests | AirAsia Rewards</title>
    <link rel="stylesheet" href="../css/styles.css">
    <style>
        .result-pass { color: #14532d; font-weight: 700; }
        .result-fail { color: #b91c1c; font-weight: 700; }
        .test-table td, .test-table th { vertical-align: top; }
        .test-table thead th { width: auto; }
        .test-table td:first-child { width: 40px; }
    </style>
</head>

<body>
    <header class="site-header">
        <a class="brand" href="../card-list.php">AirAsia Rewards</a>
        <nav class="main-nav" aria-label="Main">
            <a href="../card-list.php">Gift Card List</a>
            <a href="../card-add.php">Add Gift Card</a>
        </nav>
    </header>

    <main>
        <h1>Gift Card Validation Tests</h1>
        <p class="muted">These tests call the functions in <code>includes/validation.php</code> only.
            No database records are added, changed or deleted.</p>

        <p class="alert <?= $passCount === $total ? 'alert-success' : 'alert-error' ?>" role="status">
            <?= h($passCount) ?> of <?= h($total) ?> tests passed.
        </p>

        <table class="details-table test-table">
            <thead>
                <tr>
                    <th scope="col">#</th>
                    <th scope="col">Test</th>
                    <th scope="col">Expected result</th>
                    <th scope="col">Actual result</th>
                    <th scope="col">Status</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($results as $i => $r): ?>
                    <tr>
                        <td><?= h($i + 1) ?></td>
                        <td><?= h($r['name']) ?></td>
                        <td><?= h($r['expected']) ?></td>
                        <td><?= h($r['actual']) ?></td>
                        <td class="<?= $r['pass'] ? 'result-pass' : 'result-fail' ?>"><?= $r['pass'] ? 'PASS' : 'FAIL' ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </main>

    <footer class="site-footer">
        <p>&copy; <?= date('Y') ?> AirAsia Rewards Redemption System</p>
    </footer>
</body>

</html>
