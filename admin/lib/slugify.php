<?php
// admin/lib/slugify.php
declare(strict_types=1);

function slugify(string $input): string {
    $s = mb_strtolower($input, 'UTF-8');
    $tr = [
        'ą' => 'a', 'ć' => 'c', 'ę' => 'e', 'ł' => 'l', 'ń' => 'n',
        'ó' => 'o', 'ś' => 's', 'ź' => 'z', 'ż' => 'z',
        'ä' => 'a', 'ö' => 'o', 'ü' => 'u', 'ß' => 'ss',
    ];
    $s = strtr($s, $tr);
    $s = preg_replace('/[^a-z0-9]+/', '-', $s) ?? '';
    return trim($s, '-');
}

function slug_is_valid(string $slug): bool {
    if ($slug === '' || $slug === 'home' || $slug === 'admin') return false;
    return (bool)preg_match('/^[a-z0-9-]+$/', $slug);
}
