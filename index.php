<?php
declare(strict_types=1);
require_once __DIR__ . '/admin/lib/Engine.php';
$engine = new Engine(__DIR__ . '/admin/data');

$page = $engine->loadPage('home');
if (!$page) {
    http_response_code(500);
    echo 'Brak strony głównej. Skontaktuj się z administratorem.';
    exit;
}
$meta = $engine->getPageMeta('home');
require __DIR__ . '/templates/homepage.php';
