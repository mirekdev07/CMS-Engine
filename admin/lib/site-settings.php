<?php
// admin/lib/site-settings.php — client-editable site config (overrides schema.json defaults).
declare(strict_types=1);

require_once __DIR__ . '/storage.php';
require_once __DIR__ . '/schema.php';

const SITE_SETTINGS_FILE = 'site.json';

function site_settings_load(): array {
    static $cache = null;
    if ($cache !== null) return $cache;
    $data = storage_read_json(DATA_DIR . '/' . SITE_SETTINGS_FILE) ?? [];
    return $cache = is_array($data) ? $data : [];
}

function site_settings_save(array $settings): bool {
    return storage_write_json(DATA_DIR . '/' . SITE_SETTINGS_FILE, $settings);
}

/** Effective site name — site.json override falls back to schema.json's site.name. */
function engine_site_name(): string {
    $settings = site_settings_load();
    if (!empty($settings['name'])) return (string)$settings['name'];
    try {
        $schema = schema_load();
        return (string)($schema['site']['name'] ?? 'Panel');
    } catch (Throwable $e) {
        return 'Panel';
    }
}

function engine_site_favicon(): string {
    $s = site_settings_load();
    return (string)($s['favicon'] ?? '');
}

function engine_site_og_image(): string {
    $s = site_settings_load();
    return (string)($s['og_image'] ?? '');
}

function engine_site_analytics(): string {
    $s = site_settings_load();
    return (string)($s['analytics'] ?? '');
}

function engine_site_custom_css(): string {
    $s = site_settings_load();
    return (string)($s['custom_css'] ?? '');
}
