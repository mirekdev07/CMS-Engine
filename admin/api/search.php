<?php
// admin/api/search.php — search across all page contents
declare(strict_types=1);

require_once __DIR__ . '/../lib/auth.php';
require_once __DIR__ . '/../lib/storage.php';

auth_require();

header('Content-Type: application/json; charset=utf-8');

$q = trim((string)($_GET['q'] ?? ''));
if ($q === '' || mb_strlen($q) < 2) {
    echo json_encode(['ok' => true, 'results' => []]);
    exit;
}

$qLower = mb_strtolower($q, 'UTF-8');
$results = [];

foreach (storage_load_pages() as $page) {
    $slug = (string)($page['slug'] ?? '');
    if ($slug === '') continue;

    $hits = [];
    // Match label
    $label = (string)($page['label'] ?? $slug);
    if (str_contains(mb_strtolower($label, 'UTF-8'), $qLower)) {
        $hits[] = ['field' => 'label', 'snippet' => snippet($label, $q)];
    }

    // Match content fields
    $content = storage_load_page_content($slug);
    if (is_array($content)) {
        scan_content($content, $qLower, $q, '', $hits);
    }

    if ($hits) {
        $results[] = [
            'slug'   => $slug,
            'label'  => $label,
            'hits'   => array_slice($hits, 0, 5),
        ];
    }
}

echo json_encode(['ok' => true, 'results' => $results]);

function scan_content(array $data, string $needleLower, string $needle, string $path, array &$hits): void {
    foreach ($data as $key => $value) {
        $newPath = $path === '' ? (string)$key : $path . '.' . $key;
        if (is_array($value)) {
            scan_content($value, $needleLower, $needle, $newPath, $hits);
        } elseif (is_string($value) && $value !== '') {
            // Strip HTML tags from richtext for cleaner matching
            $plain = trim(strip_tags($value));
            if ($plain === '') continue;
            if (str_contains(mb_strtolower($plain, 'UTF-8'), $needleLower)) {
                $hits[] = [
                    'field'   => $newPath,
                    'snippet' => snippet($plain, $needle),
                ];
            }
        }
    }
}

function snippet(string $text, string $needle, int $contextChars = 60): string {
    $textLower = mb_strtolower($text, 'UTF-8');
    $needleLower = mb_strtolower($needle, 'UTF-8');
    $pos = mb_strpos($textLower, $needleLower);
    if ($pos === false) return mb_substr($text, 0, $contextChars * 2) . (mb_strlen($text) > $contextChars * 2 ? '…' : '');

    $start = max(0, $pos - $contextChars);
    $end   = min(mb_strlen($text), $pos + mb_strlen($needle) + $contextChars);
    $prefix = $start > 0 ? '…' : '';
    $suffix = $end < mb_strlen($text) ? '…' : '';
    return $prefix . mb_substr($text, $start, $end - $start) . $suffix;
}
