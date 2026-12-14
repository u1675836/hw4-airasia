<?php
// Reusable server-side validation and safe-output functions for Gift Cards.
// Used by card-add.php, card-update.php, card-details.php, card-delete.php
// and tests/validation-tests.php. No database access happens here.

const CARD_NAME_MIN = 2;
const CARD_NAME_MAX = 100;
const CARD_VALUE_MAX = 10000;      // dollars
const POINTS_MAX = 1000000;

const CARD_TYPES = [
    'Food & Beverage',
    'Shopping',
    'Travel',
    'Transportation',
    'Electronics',
    'Beauty',
];

const CARD_IMAGES = [
    'gift-card.png',
];

// Escape a value before printing it in HTML.
function h($value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}

// Return a positive integer ID, or null if the value is not a valid ID.
function validate_card_id($value): ?int
{
    if (is_int($value)) {
        return $value > 0 ? $value : null;
    }
    if (!is_string($value) || !preg_match('/^[1-9][0-9]{0,9}$/', trim($value))) {
        return null;
    }
    return (int) trim($value);
}

// Card Name: required, 2-100 characters.
function validate_card_name($value): ?string
{
    $name = trim((string) $value);
    if ($name === '') {
        return 'Card name is required.';
    }
    $length = mb_strlen($name);
    if ($length < CARD_NAME_MIN || $length > CARD_NAME_MAX) {
        return 'Card name must be between ' . CARD_NAME_MIN . ' and ' . CARD_NAME_MAX . ' characters.';
    }
    return null;
}

// Card Type: must be one of the allowed values (strict match).
function validate_card_type($value): ?string
{
    if (!is_string($value) || trim($value) === '') {
        return 'Please select a card type.';
    }
    if (!in_array($value, CARD_TYPES, true)) {
        return 'Card type is not an allowed value.';
    }
    return null;
}

// Card Value: positive number, at most 2 decimal places.
function validate_card_value($value): ?string
{
    $text = trim((string) $value);
    if ($text === '') {
        return 'Card value is required.';
    }
    if (!preg_match('/^-?\d+(\.\d{1,2})?$/', $text)) {
        return 'Card value must be a number with up to 2 decimal places.';
    }
    $amount = (float) $text;
    if ($amount <= 0) {
        return 'Card value must be greater than 0.';
    }
    if ($amount > CARD_VALUE_MAX) {
        return 'Card value cannot be more than $' . number_format(CARD_VALUE_MAX) . '.';
    }
    return null;
}

// Points Required: positive whole number.
function validate_points_required($value): ?string
{
    $text = trim((string) $value);
    if ($text === '') {
        return 'Points required is required.';
    }
    if (!preg_match('/^-?\d+$/', $text)) {
        return 'Points required must be a whole number.';
    }
    $points = (int) $text;
    if ($points <= 0) {
        return 'Points required must be greater than 0.';
    }
    if ($points > POINTS_MAX) {
        return 'Points required cannot be more than ' . number_format(POINTS_MAX) . '.';
    }
    return null;
}

// Card Image: must be one of the image files in the images folder list.
function validate_card_image($value): ?string
{
    if (!is_string($value) || !in_array($value, CARD_IMAGES, true)) {
        return 'Please choose a valid card image.';
    }
    return null;
}

// Validate a whole submitted Gift Card.
// Returns ['data' => cleaned values, 'errors' => field => message].
function validate_gift_card(array $input): array
{
    $data = [
        'card_name'       => trim((string) ($input['card_name'] ?? '')),
        'card_type'       => is_string($input['card_type'] ?? null) ? $input['card_type'] : '',
        'card_value'      => trim((string) ($input['card_value'] ?? '')),
        'points_required' => trim((string) ($input['points_required'] ?? '')),
        'card_image'      => is_string($input['card_image'] ?? null) ? $input['card_image'] : '',
    ];

    $checks = [
        'card_name'       => validate_card_name($data['card_name']),
        'card_type'       => validate_card_type($data['card_type']),
        'card_value'      => validate_card_value($data['card_value']),
        'points_required' => validate_points_required($data['points_required']),
        'card_image'      => validate_card_image($data['card_image']),
    ];
    $errors = array_filter($checks, fn($message) => $message !== null);

    if (!$errors) {
        $data['card_value'] = round((float) $data['card_value'], 2);
        $data['points_required'] = (int) $data['points_required'];
    }

    return ['data' => $data, 'errors' => $errors];
}
