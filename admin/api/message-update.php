<?php
// admin/api/message-update.php — mark message read/unread or delete
declare(strict_types=1);

require_once __DIR__ . '/../lib/auth.php';
require_once __DIR__ . '/../lib/storage.php';

auth_require();
csrf_require();

header('Content-Type: application/json; charset=utf-8');

if (($_SERVER['REQUEST_METHOD'] ?? '') !== 'POST') {
    http_response_code(405);
    echo json_encode(['error' => t('err.method_not_allowed')]);
    exit;
}

$id = (string)($_POST['id'] ?? '');
$action = (string)($_POST['action'] ?? '');

if (!preg_match('/^[0-9]+-[a-f0-9]+$/', $id)) {
    http_response_code(400);
    echo json_encode(['error' => 'Invalid id']);
    exit;
}

$ok = match($action) {
    'mark_read'   => storage_message_update_read($id, true),
    'mark_unread' => storage_message_update_read($id, false),
    'delete'      => storage_message_delete($id),
    default       => false,
};

if (!$ok) {
    http_response_code(400);
    echo json_encode(['error' => 'Action failed']);
    exit;
}

echo json_encode(['ok' => true]);
