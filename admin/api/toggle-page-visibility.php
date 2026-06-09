<?php
// admin/api/toggle-page-visibility.php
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
$found = false;
$nowHidden = false;
foreach ($pages as &$p) {
    if (($p['slug'] ?? null) === $slug) {
        $p['hidden'] = empty($p['hidden']);
        $nowHidden = (bool)$p['hidden'];
        $found = true;
        break;
    }
}
unset($p);

if (!$found) {
    http_response_code(404);
    echo json_encode(['error' => t('err.page_not_found')]);
    exit;
}

if (!storage_save_pages($pages)) {
    http_response_code(500);
    echo json_encode(['error' => t('err.save_failed')]);
    exit;
}

echo json_encode(['ok' => true, 'hidden' => $nowHidden]);
