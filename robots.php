<?php
// robots.php — robots.txt generator with sitemap pointer
declare(strict_types=1);

require_once __DIR__ . '/admin/lib/Engine.php';

header('Content-Type: text/plain; charset=utf-8');

$proto = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https' : 'http';
$host  = $_SERVER['HTTP_HOST'] ?? 'localhost';
$baseUrl = $proto . '://' . $host . BASE_URL;

echo "User-agent: *\n";
echo "Disallow: /admin/\n";
echo "Disallow: /uploads/\n";
echo "\n";
echo "Sitemap: " . $baseUrl . "/sitemap.xml\n";
