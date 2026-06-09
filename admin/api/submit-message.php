<?php
// admin/api/submit-message.php — PUBLIC endpoint (no auth) for contact form submissions
declare(strict_types=1);

require_once __DIR__ . '/../lib/bootstrap.php';
require_once __DIR__ . '/../lib/storage.php';
require_once __DIR__ . '/../lib/i18n.php';

header('Content-Type: application/json; charset=utf-8');

if (($_SERVER['REQUEST_METHOD'] ?? '') !== 'POST') {
    http_response_code(405);
    echo json_encode(['error' => t('err.method_not_allowed')]);
    exit;
}

// Honeypot — bots fill all fields blindly. Real users leave _hp empty.
if (!empty($_POST['_hp'])) {
    // Pretend success to avoid spam learning
    echo json_encode(['ok' => true, 'message' => t('form.success')]);
    exit;
}

// Min-time guard — submissions faster than 1.5s likely automated.
$rendered = (int)($_POST['_t'] ?? 0);
if ($rendered > 0 && (time() - $rendered) < 2) {
    echo json_encode(['ok' => true, 'message' => t('form.success')]);
    exit;
}

$pageSlug = (string)($_POST['_page'] ?? '');
if ($pageSlug !== '' && !preg_match('/^[a-z0-9-]+$/', $pageSlug)) {
    $pageSlug = '';
}

$name           = trim((string)($_POST['name']           ?? ''));
$email          = trim((string)($_POST['email']          ?? ''));
$phone          = trim((string)($_POST['phone']          ?? ''));
$message        = trim((string)($_POST['message']        ?? ''));
$service        = trim((string)($_POST['service']        ?? ''));
$preferredDate  = trim((string)($_POST['preferred_date'] ?? ''));

// Require name + at least one of (message, phone). Booking forms may have empty message.
if ($name === '' || ($message === '' && $phone === '')) {
    http_response_code(400);
    echo json_encode(['error' => t('form.field_required')]);
    exit;
}
if ($email !== '' && !filter_var($email, FILTER_VALIDATE_EMAIL)) {
    http_response_code(400);
    echo json_encode(['error' => t('form.field_email_invalid')]);
    exit;
}
// Validate preferred_date if provided (YYYY-MM-DD only)
if ($preferredDate !== '' && !preg_match('/^\d{4}-\d{2}-\d{2}$/', $preferredDate)) {
    $preferredDate = '';
}

// Cap field sizes
$name    = mb_substr($name,    0, 200);
$email   = mb_substr($email,   0, 200);
$phone   = mb_substr($phone,   0, 80);
$message = mb_substr($message, 0, 5000);
$service = mb_substr($service, 0, 200);

$messageData = [
    'page' => $pageSlug,
    'name' => $name,
    'email' => $email,
    'phone' => $phone,
    'message' => $message,
    'ip' => $_SERVER['REMOTE_ADDR'] ?? '',
    'user_agent' => mb_substr((string)($_SERVER['HTTP_USER_AGENT'] ?? ''), 0, 300),
];
if ($service !== '')       $messageData['service']        = $service;
if ($preferredDate !== '') $messageData['preferred_date'] = $preferredDate;

$ok = storage_message_save($messageData);

if (!$ok) {
    http_response_code(500);
    echo json_encode(['error' => t('form.error')]);
    exit;
}

echo json_encode(['ok' => true, 'message' => t('form.success')]);
