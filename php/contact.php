<?php
/**
 * EcoVerse - Contact Form Handler
 * PHP Backend with MongoDB Integration
 */

header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST');
header('Access-Control-Allow-Headers: Content-Type');

// ─── MONGODB CONFIG ─────────────────────────────
define('MONGO_URI', 'mongodb://localhost:27017');
define('DB_NAME', 'ecoverse');
define('COLLECTION', 'contacts');

// ─── ONLY ACCEPT POST ────────────────────────────
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['success' => false, 'message' => 'Method not allowed.']);
    exit;
}

// ─── SANITIZE INPUT ──────────────────────────────
function sanitize($input) {
    return htmlspecialchars(strip_tags(trim($input)), ENT_QUOTES, 'UTF-8');
}

// ─── SERVER-SIDE VALIDATION ──────────────────────
function validateForm($data) {
    $errors = [];

    // Name: required, letters only, min 2 chars
    if (empty($data['name'])) {
        $errors['name'] = 'Name is required.';
    } elseif (!preg_match('/^[A-Za-z\s]{2,100}$/', $data['name'])) {
        $errors['name'] = 'Name must contain only letters (2–100 chars).';
    }

    // Email: required, valid format
    if (empty($data['email'])) {
        $errors['email'] = 'Email is required.';
    } elseif (!filter_var($data['email'], FILTER_VALIDATE_EMAIL)) {
        $errors['email'] = 'Please enter a valid email address.';
    }

    // Phone: optional, valid if provided
    if (!empty($data['phone']) && !preg_match('/^[\+]?[\d\s\-\(\)]{7,15}$/', $data['phone'])) {
        $errors['phone'] = 'Please enter a valid phone number.';
    }

    // Topic: required
    $validTopics = ['volunteer', 'collaborate', 'education', 'event', 'climate', 'feedback', 'other'];
    if (empty($data['topic']) || !in_array($data['topic'], $validTopics)) {
        $errors['topic'] = 'Please select a valid topic.';
    }

    // Message: required, min 20 chars
    if (empty($data['message'])) {
        $errors['message'] = 'Message is required.';
    } elseif (strlen($data['message']) < 20) {
        $errors['message'] = 'Message must be at least 20 characters.';
    } elseif (strlen($data['message']) > 1000) {
        $errors['message'] = 'Message must not exceed 1000 characters.';
    }

    // Privacy: required
    if (empty($data['privacy']) || $data['privacy'] !== 'on') {
        $errors['privacy'] = 'You must agree to the privacy policy.';
    }

    return $errors;
}

// ─── COLLECT & SANITIZE DATA ─────────────────────
$rawData = [
    'name'         => sanitize($_POST['name'] ?? ''),
    'email'        => sanitize($_POST['email'] ?? ''),
    'phone'        => sanitize($_POST['phone'] ?? ''),
    'topic'        => sanitize($_POST['topic'] ?? ''),
    'organisation' => sanitize($_POST['organisation'] ?? ''),
    'message'      => sanitize($_POST['message'] ?? ''),
    'how'          => sanitize($_POST['how'] ?? ''),
    'privacy'      => $_POST['privacy'] ?? '',
    'newsletter'   => isset($_POST['newsletter']) ? true : false,
];

// ─── VALIDATE ────────────────────────────────────
$errors = validateForm($rawData);
if (!empty($errors)) {
    http_response_code(422);
    echo json_encode([
        'success' => false,
        'message' => 'Validation failed.',
        'errors'  => $errors
    ]);
    exit;
}

// ─── ANTI-SPAM: HONEYPOT / RATE LIMIT ────────────
session_start();
$ip = $_SERVER['REMOTE_ADDR'] ?? 'unknown';
$sessionKey = 'last_submit_' . md5($ip);
if (isset($_SESSION[$sessionKey]) && (time() - $_SESSION[$sessionKey]) < 60) {
    http_response_code(429);
    echo json_encode(['success' => false, 'message' => 'Please wait 60 seconds before submitting again.']);
    exit;
}

// ─── SAVE TO MONGODB ─────────────────────────────
try {
    // Requires: composer require mongodb/mongodb
    // OR install ext-mongodb PHP extension
    $mongoClient = new MongoDB\Client(MONGO_URI);
    $collection  = $mongoClient->{DB_NAME}->{COLLECTION};

    $document = [
        'name'         => $rawData['name'],
        'email'        => $rawData['email'],
        'phone'        => $rawData['phone'],
        'topic'        => $rawData['topic'],
        'organisation' => $rawData['organisation'],
        'message'      => $rawData['message'],
        'how_found'    => $rawData['how'],
        'newsletter'   => $rawData['newsletter'],
        'ip_address'   => $ip,
        'user_agent'   => $_SERVER['HTTP_USER_AGENT'] ?? '',
        'submitted_at' => new MongoDB\BSON\UTCDateTime(),
        'status'       => 'new',
    ];

    $result = $collection->insertOne($document);

    if (!$result->getInsertedId()) {
        throw new Exception('MongoDB insert failed.');
    }

    // Update rate limit tracker
    $_SESSION[$sessionKey] = time();

    // Optional: Send confirmation email
    $emailSent = sendConfirmationEmail($rawData['email'], $rawData['name']);

    echo json_encode([
        'success'   => true,
        'message'   => 'Thank you! Your message has been received. We\'ll respond within 24 hours.',
        'id'        => (string) $result->getInsertedId(),
        'email_sent'=> $emailSent,
    ]);

} catch (MongoDB\Driver\Exception\Exception $e) {
    error_log('MongoDB Error: ' . $e->getMessage());
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'message' => 'Database error. Please try again later.',
    ]);
} catch (Exception $e) {
    error_log('General Error: ' . $e->getMessage());
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'message' => 'An unexpected error occurred. Please try again.',
    ]);
}

// ─── SEND CONFIRMATION EMAIL ─────────────────────
function sendConfirmationEmail($toEmail, $name) {
    $subject = '🌿 Thank you for contacting EcoVerse!';
    $message = "
    <html>
    <head><meta charset='UTF-8' /></head>
    <body style='font-family:Arial,sans-serif; background:#0a2e1a; color:#fff; padding:20px;'>
      <div style='max-width:500px; margin:0 auto; background:#1a5c35; border-radius:16px; padding:30px;'>
        <h1 style='color:#4ade80;'>🌿 EcoVerse</h1>
        <p>Dear {$name},</p>
        <p>Thank you for reaching out to EcoVerse! We've received your message and will get back to you within <strong>24 hours</strong>.</p>
        <p style='color:#a3e635;'><strong>Together, we can protect our planet. 🌍</strong></p>
        <hr style='border-color:#2d9e5f; margin:20px 0;' />
        <p style='font-size:12px; color:#86efac;'>EcoVerse | Environmental Sustainability Awareness<br/>Pune, Maharashtra, India</p>
      </div>
    </body>
    </html>
    ";

    $headers  = "MIME-Version: 1.0\r\n";
    $headers .= "Content-Type: text/html; charset=UTF-8\r\n";
    $headers .= "From: EcoVerse <no-reply@ecoverse.in>\r\n";
    $headers .= "Reply-To: hello@ecoverse.in\r\n";

    return mail($toEmail, $subject, $message, $headers);
}
