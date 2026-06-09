<?php
// admin/api/duplicate-page.php
declare(strict_types=1);

require_once __DIR__ . '/../lib/auth.php';
require_once __DIR__ . '/../lib/storage.php';
require_once __DIR__ . '/../lib/slugify.php';

auth_require();
csrf_require();

header('Content-Type: application/json; charset=utf-8');

if (($_SERVER['REQUEST_METHOD'] ?? '') !== 'POST') {
    http_response_code(405);
    echo json_encode(['error' => t('err.method_not_allowed')]);
    exit;
}

$slug = (string)($_POST['slug'] ?? '');
$src = storage_find_page($slug);
if (!$src) {
    http_response_code(404);
    echo json_encode(['error' => t('err.page_not_found')]);
    exit;
}

// Generate unique copy slug
$suffix = t('page.copy_suffix');
$base = $slug . '-' . slugify($suffix);
$newSlug = $base;
$i = 2;
while (storage_find_page($newSlug) !== null) {
    $newSlug = $base . '-' . $i;
    $i++;
}

$newPage = $src;
$newPage['slug'] = $newSlug;
$newPage['label'] = ($src['label'] ?? $slug) . ' (' . $suffix . ')';
$newPage['deletable'] = true;
$newPage['modified_at'] = time();

$pages = storage_load_pages();
// Insert right after the source page for nicer ordering
$out = [];
foreach ($pages as $p) {
    $out[] = $p;
    if (($p['slug'] ?? null) === $slug) {
        $out[] = $newPage;
    }
}

if (!storage_save_pages($out)) {
    http_response_code(500);
    echo json_encode(['error' => t('err.save_failed')]);
    exit;
}

// Copy content too
$srcContent = storage_load_page_content($slug);
if (is_array($srcContent)) {
    storage_save_page_content($newSlug, $srcContent);
}

echo json_encode(['ok' => true, 'slug' => $newSlug]);
