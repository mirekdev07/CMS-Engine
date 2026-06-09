<?php
declare(strict_types=1);
require_once __DIR__ . '/admin/lib/Engine.php';
$engine = new Engine(__DIR__ . '/admin/data');

$slug = (string)($_GET['slug'] ?? '');
if (!preg_match('/^[a-z0-9-]+$/', $slug) || $slug === 'home') {
    http_response_code(404);
    require __DIR__ . '/templates/404.php';
    exit;
}
$meta = $engine->getPageMeta($slug);
if (!$meta) {
    http_response_code(404);
    require __DIR__ . '/templates/404.php';
    exit;
}
$page = $engine->loadPage($slug) ?: [];
$template = (string)($meta['template'] ?? '');
$tplFile = __DIR__ . '/templates/' . $template . '.php';
if (!file_exists($tplFile)) {
    http_response_code(500);
    echo 'Template file missing: ' . htmlspecialchars($template, ENT_QUOTES, 'UTF-8');
    exit;
}
require $tplFile;
