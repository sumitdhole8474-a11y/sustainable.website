<?php
/**
 * EcoVerse – Newsletter Subscription Handler
 */

header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');

require_once __DIR__ . '/db.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['success' => false, 'message' => 'Method not allowed.']);
    exit;
}

$email = filter_var(trim($_POST['email'] ?? ''), FILTER_VALIDATE_EMAIL);

if (!$email) {
    http_response_code(422);
    echo json_encode(['success' => false, 'message' => 'Please provide a valid email address.']);
    exit;
}

try {
    $col = getCollection('newsletter');

    // Check for duplicate
    $existing = $col->findOne(['email' => $email]);
    if ($existing) {
        echo json_encode(['success' => true, 'message' => 'You are already subscribed!']);
        exit;
    }

    $col->insertOne([
        'email'        => $email,
        'subscribed_at'=> new MongoDB\BSON\UTCDateTime(),
        'status'       => 'active',
        'source'       => 'website',
    ]);

    echo json_encode(['success' => true, 'message' => 'Subscribed! Welcome to the EcoVerse community 🌿']);

} catch (Exception $e) {
    error_log('Newsletter Error: ' . $e->getMessage());
    http_response_code(500);
    echo json_encode(['success' => false, 'message' => 'Server error. Please try again.']);
}
