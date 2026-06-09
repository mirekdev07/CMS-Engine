<?php
// admin/api/page-versions.php — list version history for a page
declare(strict_types=1);

require_once __DIR__ . '/../lib/auth.php';
require_once __DIR__ . '/../lib/storage.php';

auth_require();

header('Content-Type: application/json; charset=utf-8');

$slug = (string)($_GET['slug'] ?? '');
if (!preg_match('/^[a-z0-9-]+$/', $slug)) {
    http_response_code(400);
    echo json_encode(['error' => t('err.invalid_slug')]);
    exit;
}

$entries = storage_history_load($slug);
$out = [];
foreach ($entries as $e) {
    $out[] = ['ts' => (int)($e['ts'] ?? 0)];
}

echo json_encode(['ok' => true, 'versions' => $out]);
