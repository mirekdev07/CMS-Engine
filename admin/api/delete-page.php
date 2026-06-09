<?php
// admin/api/delete-page.php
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
if (!preg_match('/^[a-z0-9-]+$/', $slug)) {
    http_response_code(400);
    echo json_encode(['error' => t('err.invalid_slug')]);
    exit;
}

$pages = storage_load_pages();
$found = null;
$keep = [];
foreach ($pages as $p) {
    if (($p['slug'] ?? null) === $slug) {
        $found = $p;
        continue;
    }
    $keep[] = $p;
}
if (!$found) {
    http_response_code(404);
    echo json_encode(['error' => t('err.page_not_found')]);
    exit;
}
if (empty($found['deletable'])) {
    http_response_code(403);
    echo json_encode(['error' => t('err.delete_protected')]);
    exit;
}

if (!storage_save_pages($keep)) {
    http_response_code(500);
    echo json_encode(['error' => t('err.save_failed')]);
    exit;
}
storage_delete_page_content($slug);
storage_history_delete($slug);

echo json_encode(['ok' => true]);
