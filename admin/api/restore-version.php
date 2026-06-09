<?php
// admin/api/restore-version.php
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

$slug = (string)($_POST['slug'] ?? '');
$ts   = (int)($_POST['ts'] ?? 0);
if (!preg_match('/^[a-z0-9-]+$/', $slug) || $ts <= 0) {
    http_response_code(400);
    echo json_encode(['error' => t('err.invalid_slug')]);
    exit;
}

$content = storage_history_get($slug, $ts);
if ($content === null) {
    http_response_code(404);
    echo json_encode(['error' => t('err.page_not_found')]);
    exit;
}

// Snapshot current content into history before restoring (so restore is also undoable)
$current = storage_load_page_content($slug);
if (is_array($current)) {
    storage_history_push($slug, $current);
}

if (!storage_save_page_content($slug, $content)) {
    http_response_code(500);
    echo json_encode(['error' => t('err.save_failed')]);
    exit;
}
storage_touch_page($slug);

echo json_encode(['ok' => true, 'message' => t('editor.versions_restored')]);
