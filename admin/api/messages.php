<?php
// admin/api/messages.php — list contact form messages
declare(strict_types=1);

require_once __DIR__ . '/../lib/auth.php';
require_once __DIR__ . '/../lib/storage.php';

auth_require();

header('Content-Type: application/json; charset=utf-8');

$messages = array_map(function($m) {
    return [
        'id'             => $m['_id'] ?? '',
        'ts'             => (int)($m['ts'] ?? 0),
        'read'           => !empty($m['read']),
        'page'           => (string)($m['page'] ?? ''),
        'name'           => (string)($m['name'] ?? ''),
        'email'          => (string)($m['email'] ?? ''),
        'phone'          => (string)($m['phone'] ?? ''),
        'message'        => (string)($m['message'] ?? ''),
        'service'        => (string)($m['service'] ?? ''),
        'preferred_date' => (string)($m['preferred_date'] ?? ''),
    ];
}, storage_messages_list());

echo json_encode(['ok' => true, 'messages' => $messages, 'unread' => storage_messages_unread_count()]);
