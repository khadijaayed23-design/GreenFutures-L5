<?php

session_start();

header('Content-Type: application/json; charset=utf-8');

// Return a JSON response
function respond(int $status, string $message): void {

    http_response_code($status);

    echo json_encode([
        'message' => $message
    ]);

    exit;

}

// Check the request method
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {

    header('Allow: POST');

    respond(405, 'Please use the donation form.');

}

// Check whether the visitor is logged in
if (!isset($_SESSION['visitor_id'])) {

    respond(401, 'Please log in first.');

}

// Verify the donation security token
$token = $_POST['donation_token'] ?? '';

if (
    !isset($_SESSION['donation_token']) ||
    !is_string($token) ||
    !hash_equals($_SESSION['donation_token'], $token)
) {

    respond(403, 'Please reload the donation page.');

}

// Validate the request ID
$requestId = $_POST['request_id'] ?? '';

if (
    !is_string($requestId) ||
    !preg_match('/^[a-f0-9]{32}$/D', $requestId)
) {

    respond(400, 'Please reload the donation page.');

}

// Set the donation currency
$currency = 'EGP';

// Receive the donation amounts
$preset = $_POST['donation_amount'] ?? '';

$custom = $_POST['custom_amount'] ?? '';

// Validate submitted values
if (!is_string($preset) || !is_string($custom)) {

    respond(422, 'Invalid donation amount.');

}

// Check whether an amount was entered
if ($preset === '' && $custom === '') {

    respond(422, 'Please choose or enter a donation amount.');

}

// Prevent choosing both options
if ($preset !== '' && $custom !== '') {

    respond(
        422,
        'Please choose a preset amount or enter a custom amount.'
    );

}

// Validate the preset donation amounts
if (
    $preset !== '' &&
    !in_array($preset, ['100', '250', '500'], true)
) {

    respond(422, 'Please choose a valid donation amount.');

}

// Determine the final donation amount
if ($custom !== '') {

    $amount = $custom;

} else {

    $amount = $preset;

}

// Validate the final donation amount
if (!preg_match('/^[1-9][0-9]{0,7}$/D', $amount)) {

    respond(
        422,
        'Enter a positive whole EGP amount of up to 8 digits.'
    );

}

// Set the donation type
$type = 'one_time';

try {

    // Connect to the database
    require __DIR__ . '/db.php';

    // Prepare the donation query
    $statement = $db->prepare(
        'INSERT INTO donations
         (visitor_id, amount, currency, donation_type, request_id)
         VALUES
         (:visitor, :amount, :currency, :type, :request)'
    );

    // Save the donation
    $statement->execute([
        'visitor' => $_SESSION['visitor_id'],
        'amount' => $amount,
        'currency' => $currency,
        'type' => $type,
        'request' => $requestId
    ]);

    // Return a successful JSON response
    respond(
        201,
        "Demo donation recorded: $amount $currency. No payment taken."
    );

} catch (PDOException $error) {

    // Prevent duplicate donation submissions
    if ((int) ($error->errorInfo[1] ?? 0) === 1062) {

        respond(
            409,
            'This submission was already recorded.'
        );

    }

    // Handle other database errors
    error_log($error->getMessage());

    respond(
        500,
        'Unable to record the donation. Please try again.'
    );

}