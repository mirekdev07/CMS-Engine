<?php
// admin/api/upload.php
declare(strict_types=1);

require_once __DIR__ . '/../lib/auth.php';
require_once __DIR__ . '/../lib/image.php';

auth_require();
csrf_require();

header('Content-Type: application/json; charset=utf-8');

if (($_SERVER['REQUEST_METHOD'] ?? '') !== 'POST') {
    http_response_code(405);
    echo json_encode(['error' => t('err.method_not_allowed')]);
    exit;
}

if (!isset($_FILES['image'])) {
    http_response_code(400);
    echo json_encode(['error' => t('err.no_file')]);
    exit;
}

$config = load_config();
$maxMb = (int)($config['max_upload_mb'] ?? 5);
$allowed = (array)($config['allowed_image_ext'] ?? ['jpg', 'jpeg', 'png', 'webp', 'gif', 'svg']);

$result = image_save_uploaded($_FILES['image'], $maxMb, $allowed);

if (!$result['ok']) {
    http_response_code(400);
    echo json_encode(['error' => $result['error']]);
    exit;
}

echo json_encode(['ok' => true, 'path' => $result['path']]);
