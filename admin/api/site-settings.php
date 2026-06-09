<?php
// admin/api/site-settings.php — save site-level settings (name/favicon/og/analytics)
declare(strict_types=1);

require_once __DIR__ . '/../lib/auth.php';
require_once __DIR__ . '/../lib/site-settings.php';

auth_require();
csrf_require();

header('Content-Type: application/json; charset=utf-8');

if (($_SERVER['REQUEST_METHOD'] ?? '') !== 'POST') {
    http_response_code(405);
    echo json_encode(['error' => t('err.method_not_allowed')]);
    exit;
}

$existing = site_settings_load();

$name      = trim((string)($_POST['name'] ?? ''));
$favicon   = trim((string)($_POST['favicon'] ?? ''));
$ogImage   = trim((string)($_POST['og_image'] ?? ''));
$analytics = (string)($_POST['analytics'] ?? '');
$customCss = (string)($_POST['custom_css'] ?? '');

// Validate image-paths must point at /uploads/
foreach (['favicon' => $favicon, 'og_image' => $ogImage] as $key => $val) {
    if ($val !== '' && !preg_match('#^/uploads/[a-zA-Z0-9._-]+$#', $val)) {
        http_response_code(400);
        echo json_encode(['error' => t('val.image_path_invalid', ['key' => $key])]);
        exit;
    }
}

// Strip closing </style> tag from custom CSS to prevent breaking out
$customCss = preg_replace('#</\s*style\s*>#i', '', $customCss);

$settings = [
    'name'       => $name,
    'favicon'    => $favicon,
    'og_image'   => $ogImage,
    'analytics'  => $analytics,
    'custom_css' => $customCss,
];

if (!site_settings_save($settings)) {
    http_response_code(500);
    echo json_encode(['error' => t('err.save_failed')]);
    exit;
}

echo json_encode(['ok' => true, 'message' => t('settings.saved')]);
