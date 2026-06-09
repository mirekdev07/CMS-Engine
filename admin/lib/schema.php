<?php
// admin/lib/schema.php
declare(strict_types=1);

require_once __DIR__ . '/storage.php';

function schema_load(): array {
    static $cache = null;
    if ($cache !== null) return $cache;
    $schema = storage_read_json(DATA_DIR . '/schema.json');
    if ($schema === null) {
        throw new RuntimeException('Schema not found at admin/data/schema.json');
    }
    if (!isset($schema['templates']) || !is_array($schema['templates'])) {
        throw new RuntimeException('Invalid schema: missing or invalid "templates"');
    }
    $cache = $schema;
    return $schema;
}

function schema_template(string $key): ?array {
    $s = schema_load();
    return $s['templates'][$key] ?? null;
}

function schema_user_addable_templates(): array {
    $s = schema_load();
    $list = $s['user_addable_templates'] ?? [];
    if (!is_array($list)) return [];
    $out = [];
    foreach ($list as $k) {
        if (is_string($k) && isset($s['templates'][$k])) {
            $out[$k] = $s['templates'][$k]['label'] ?? $k;
        }
    }
    return $out;
}

function schema_template_defaults(string $templateKey): array {
    $tpl = schema_template($templateKey);
    if (!$tpl) return [];
    $out = [];
    foreach (($tpl['fields'] ?? []) as $key => $def) {
        $out[$key] = field_default_value($def);
    }
    return $out;
}

function field_default_value(array $def): mixed {
    return match($def['type'] ?? 'text') {
        'list' => [],
        'image', 'url', 'text', 'textarea', 'richtext' => '',
        default => '',
    };
}
