<?php
// admin/api/delete-images.php — bulk delete uploaded images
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

$names = $_POST['names'] ?? [];
if (!is_array($names)) {
    http_response_code(400);
    echo json_encode(['error' => 'Invalid request']);
    exit;
}

$deleted = 0;
$failed  = [];

foreach ($names as $name) {
    if (!is_string($name)) continue;
    // Filename must be just basename (no slashes, no dot-prefix)
    if (!preg_match('/^[a-zA-Z0-9._-]+$/', $name) || $name[0] === '.') {
        $failed[] = $name;
        continue;
    }
    $path = UPLOADS_DIR . '/' . $name;
    if (!is_file($path)) {
        $failed[] = $name;
        continue;
    }
    if (@unlink($path)) {
        $deleted++;
    } else {
        $failed[] = $name;
    }
}

echo json_encode(['ok' => true, 'deleted' => $deleted, 'failed' => $failed]);
