<?php
// sitemap.php — auto-generated XML sitemap from pages.json
declare(strict_types=1);

require_once __DIR__ . '/admin/lib/Engine.php';
$engine = new Engine(__DIR__ . '/admin/data');

header('Content-Type: application/xml; charset=utf-8');

$proto = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https' : 'http';
$host  = $_SERVER['HTTP_HOST'] ?? 'localhost';
$baseUrl = $proto . '://' . $host . BASE_URL;

echo '<?xml version="1.0" encoding="UTF-8"?>' . "\n";
echo '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">' . "\n";

foreach ($engine->listPages() as $p) {
    if (!empty($p['hidden']) && ($p['slug'] ?? '') !== 'home') continue;
    $slug = (string)($p['slug'] ?? '');
    if ($slug === '') continue;
    $loc = $baseUrl . ($slug === 'home' ? '/' : '/' . $slug);
    $lastmod = !empty($p['modified_at']) ? date('Y-m-d', (int)$p['modified_at']) : '';
    echo "  <url>\n";
    echo "    <loc>" . htmlspecialchars($loc, ENT_QUOTES, 'UTF-8') . "</loc>\n";
    if ($lastmod) {
        echo "    <lastmod>" . $lastmod . "</lastmod>\n";
    }
    echo "    <changefreq>weekly</changefreq>\n";
    echo "  </url>\n";
}

echo '</urlset>' . "\n";
