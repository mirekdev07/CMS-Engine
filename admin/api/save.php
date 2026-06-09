<?php
// admin/api/save.php
declare(strict_types=1);

require_once __DIR__ . '/../lib/auth.php';
require_once __DIR__ . '/../lib/storage.php';
require_once __DIR__ . '/../lib/schema.php';
require_once __DIR__ . '/../lib/validate.php';
require_once __DIR__ . '/../lib/parse-post.php';

auth_require();
csrf_require();

header('Content-Type: application/json; charset=utf-8');

if (($_SERVER['REQUEST_METHOD'] ?? '') !== 'POST') {
    http_response_code(405);
    echo json_encode(['error' => t('err.method_not_allowed')]);
    exit;
}

$slug = (string)($_POST['_slug'] ?? '');
if (!preg_match('/^[a-z0-9-]+$/', $slug)) {
    http_response_code(400);
    echo json_encode(['error' => t('err.invalid_slug')]);
    exit;
}

$page = storage_find_page($slug);
if (!$page) {
    http_response_code(404);
    echo json_encode(['error' => t('err.page_not_found')]);
    exit;
}

$tplKey = (string)($page['template'] ?? '');
$tpl = schema_template($tplKey);
if (!$tpl) {
    http_response_code(500);
    echo json_encode(['error' => t('err.unknown_template', ['tpl' => $tplKey])]);
    exit;
}

$payload = parse_post_for_template($tpl, $_POST);
$result = validate_page_content($tplKey, $payload);

if (!$result['ok']) {
    http_response_code(400);
    echo json_encode(['error' => t('err.save_failed'), 'details' => $result['errors']]);
    exit;
}

// Snapshot existing content into history BEFORE overwriting (skip on first save).
$prev = storage_load_page_content($slug);
if (is_array($prev)) {
    storage_history_push($slug, $prev);
}

if (!storage_save_page_content($slug, $result['data'])) {
    http_response_code(500);
    echo json_encode(['error' => t('err.save_failed')]);
    exit;
}
storage_touch_page($slug);

echo json_encode(['ok' => true]);
