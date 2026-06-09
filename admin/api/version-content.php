<?php
// admin/api/version-content.php — fetch full content of a specific version + current
declare(strict_types=1);

require_once __DIR__ . '/../lib/auth.php';
require_once __DIR__ . '/../lib/storage.php';

auth_require();

header('Content-Type: application/json; charset=utf-8');

$slug = (string)($_GET['slug'] ?? '');
$ts   = (int)($_GET['ts'] ?? 0);
if (!preg_match('/^[a-z0-9-]+$/', $slug) || $ts <= 0) {
    http_response_code(400);
    echo json_encode(['error' => t('err.invalid_slug')]);
    exit;
}

$version = storage_history_get($slug, $ts);
$current = storage_load_page_content($slug);

if ($version === null) {
    http_response_code(404);
    echo json_encode(['error' => t('err.page_not_found')]);
    exit;
}

echo json_encode(['ok' => true, 'version' => $version, 'current' => $current ?? new stdClass()]);
