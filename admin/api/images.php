<?php
// admin/api/images.php — list all images in /uploads/ with usage info
declare(strict_types=1);

require_once __DIR__ . '/../lib/auth.php';
require_once __DIR__ . '/../lib/storage.php';

auth_require();

header('Content-Type: application/json; charset=utf-8');

$dir = UPLOADS_DIR;
$urlBase = '/uploads';
$images = [];

if (is_dir($dir)) {
    $entries = @scandir($dir) ?: [];
    foreach ($entries as $f) {
        if ($f === '.' || $f === '..' || ($f[0] ?? '') === '.') continue;
        $ext = strtolower(pathinfo($f, PATHINFO_EXTENSION));
        if (!in_array($ext, ['jpg', 'jpeg', 'png', 'webp', 'gif', 'svg'], true)) continue;
        $path = $dir . '/' . $f;
        if (!is_file($path)) continue;
        $images[] = [
            'name'  => $f,
            'path'  => $urlBase . '/' . $f,
            'size'  => filesize($path),
            'mtime' => filemtime($path),
        ];
    }
}

usort($images, fn($a, $b) => ($b['mtime'] ?? 0) <=> ($a['mtime'] ?? 0));

// Compute usage if requested (heavier — scans all page contents).
if (!empty($_GET['with_usage'])) {
    $usageMap = build_usage_map();
    foreach ($images as &$img) {
        $key = $img['path'];
        $img['used_in'] = $usageMap[$key] ?? [];
    }
    unset($img);
}

echo json_encode(['ok' => true, 'images' => $images]);

/** Map: image_path => list of pages using it. */
function build_usage_map(): array {
    $map = [];
    foreach (storage_load_pages() as $p) {
        $slug = (string)($p['slug'] ?? '');
        if ($slug === '') continue;
        $label = (string)($p['label'] ?? $slug);
        $content = storage_load_page_content($slug);
        if (!is_array($content)) continue;
        $foundDict = [];
        find_image_paths($content, $foundDict);
        foreach (array_keys($foundDict) as $path) {
            if (!isset($map[$path])) $map[$path] = [];
            // Avoid duplicates per page (e.g. when same image appears in multiple fields)
            $already = false;
            foreach ($map[$path] as $entry) {
                if (($entry['slug'] ?? null) === $slug) { $already = true; break; }
            }
            if (!$already) {
                $map[$path][] = ['slug' => $slug, 'label' => $label];
            }
        }
    }
    // Also check site.json (favicon, og_image)
    $site = storage_read_json(DATA_DIR . '/site.json') ?? [];
    foreach (['favicon', 'og_image'] as $k) {
        $v = (string)($site[$k] ?? '');
        if ($v !== '' && str_starts_with($v, '/uploads/')) {
            if (!isset($map[$v])) $map[$v] = [];
            $map[$v][] = ['slug' => '__site__', 'label' => $k];
        }
    }
    return $map;
}

function find_image_paths(array $data, array &$found): void {
    foreach ($data as $value) {
        if (is_array($value)) {
            find_image_paths($value, $found);
        } elseif (is_string($value) && str_starts_with($value, '/uploads/')) {
            $found[$value] = true; // dict-by-path for dedup
        }
    }
}
