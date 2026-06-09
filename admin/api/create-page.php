<?php
// admin/api/create-page.php
declare(strict_types=1);

require_once __DIR__ . '/../lib/auth.php';
require_once __DIR__ . '/../lib/storage.php';
require_once __DIR__ . '/../lib/schema.php';
require_once __DIR__ . '/../lib/slugify.php';

auth_require();
csrf_require();

header('Content-Type: application/json; charset=utf-8');

if (($_SERVER['REQUEST_METHOD'] ?? '') !== 'POST') {
    http_response_code(405);
    echo json_encode(['error' => t('err.method_not_allowed')]);
    exit;
}

$label = trim((string)($_POST['label'] ?? ''));
$slug = trim((string)($_POST['slug'] ?? ''));
$template = (string)($_POST['template'] ?? '');

if ($label === '') {
    http_response_code(400);
    echo json_encode(['error' => t('add_page.error_label_required')]);
    exit;
}
if ($slug === '') $slug = slugify($label);
if (!slug_is_valid($slug)) {
    http_response_code(400);
    echo json_encode(['error' => t('add_page.error_invalid_slug')]);
    exit;
}

$addable = schema_user_addable_templates();
if (!isset($addable[$template])) {
    http_response_code(400);
    echo json_encode(['error' => t('add_page.error_template')]);
    exit;
}

$pages = storage_load_pages();
foreach ($pages as $p) {
    if (($p['slug'] ?? null) === $slug) {
        http_response_code(409);
        echo json_encode(['error' => t('add_page.error_duplicate')]);
        exit;
    }
}

$pages[] = [
    'slug'      => $slug,
    'template'  => $template,
    'label'     => $label,
    'deletable' => true,
];
if (!storage_save_pages($pages)) {
    http_response_code(500);
    echo json_encode(['error' => t('err.save_failed')]);
    exit;
}

$defaults = schema_template_defaults($template);
if (!storage_save_page_content($slug, $defaults)) {
    http_response_code(500);
    echo json_encode(['error' => t('err.save_failed')]);
    exit;
}

echo json_encode(['ok' => true, 'slug' => $slug]);
