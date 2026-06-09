<?php
// admin/api/reorder-pages.php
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

$slugs = $_POST['slugs'] ?? [];
if (!is_array($slugs)) {
    http_response_code(400);
    echo json_encode(['error' => t('err.invalid_slug')]);
    exit;
}

$pages = storage_load_pages();
$bySlug = [];
foreach ($pages as $p) {
    if (isset($p['slug']) && is_string($p['slug'])) {
        $bySlug[$p['slug']] = $p;
    }
}

$reordered = [];
foreach ($slugs as $s) {
    if (!is_string($s)) continue;
    if (isset($bySlug[$s])) {
        $reordered[] = $bySlug[$s];
        unset($bySlug[$s]);
    }
}
// Append any pages not in the submitted list, preserving original order among them.
foreach ($pages as $p) {
    if (isset($p['slug']) && isset($bySlug[$p['slug']])) {
        $reordered[] = $bySlug[$p['slug']];
        unset($bySlug[$p['slug']]);
    }
}

if (!storage_save_pages($reordered)) {
    http_response_code(500);
    echo json_encode(['error' => t('err.save_failed')]);
    exit;
}

echo json_encode(['ok' => true]);
