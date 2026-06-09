<?php
// admin/api/set-locale.php
declare(strict_types=1);

require_once __DIR__ . '/../lib/i18n.php';
require_once __DIR__ . '/../lib/csrf.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

header('Content-Type: application/json; charset=utf-8');

if (($_SERVER['REQUEST_METHOD'] ?? '') !== 'POST') {
    http_response_code(405);
    echo json_encode(['error' => t('err.method_not_allowed')]);
    exit;
}

if (!csrf_validate()) {
    http_response_code(403);
    echo json_encode(['error' => t('err.csrf_invalid')]);
    exit;
}

$locale = (string)($_POST['locale'] ?? '');
if (!set_locale($locale)) {
    http_response_code(400);
    echo json_encode(['error' => 'Invalid locale']);
    exit;
}

echo json_encode(['ok' => true, 'locale' => $locale]);
