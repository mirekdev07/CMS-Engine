<?php
// admin/lib/validate.php
declare(strict_types=1);

require_once __DIR__ . '/schema.php';
require_once __DIR__ . '/sanitize.php';
require_once __DIR__ . '/i18n.php';

function validate_page_content(string $templateKey, array $payload): array {
    $tpl = schema_template($templateKey);
    if (!$tpl) {
        return ['ok' => false, 'data' => null, 'errors' => [t('err.unknown_template', ['tpl' => $templateKey])]];
    }
    $fields = $tpl['fields'] ?? [];
    $out = [];
    $errors = [];
    foreach ($fields as $key => $def) {
        $val = $payload[$key] ?? null;
        $r = validate_field((string)$key, $def, $val);
        if (!$r['ok']) {
            $errors = array_merge($errors, $r['errors']);
        } else {
            $out[$key] = $r['value'];
        }
        // Image fields carry a sibling `<key>_alt` text — pass through.
        if (($def['type'] ?? '') === 'image') {
            $altKey = $key . '_alt';
            $altVal = trim((string)($payload[$altKey] ?? ''));
            if ($altVal !== '') {
                $out[$altKey] = mb_substr($altVal, 0, 300);
            }
        }
    }
    return ['ok' => empty($errors), 'data' => $out, 'errors' => $errors];
}

function validate_field(string $key, array $def, mixed $val): array {
    $type = $def['type'] ?? 'text';
    $required = !empty($def['required']);

    if ($type === 'list') {
        if (!is_array($val)) $val = [];
        $items = [];
        $itemFields = $def['fields'] ?? [];
        foreach ($val as $i => $item) {
            if (!is_array($item)) continue;
            $itemOut = [];
            $itemErrors = [];
            foreach ($itemFields as $subKey => $subDef) {
                $r = validate_field("{$key}[{$i}].{$subKey}", $subDef, $item[$subKey] ?? null);
                if (!$r['ok']) {
                    $itemErrors = array_merge($itemErrors, $r['errors']);
                } else {
                    $itemOut[$subKey] = $r['value'];
                }
            }
            if ($itemErrors) {
                return ['ok' => false, 'value' => null, 'errors' => $itemErrors];
            }
            $items[] = $itemOut;
        }
        if ($required && empty($items)) {
            return ['ok' => false, 'value' => null, 'errors' => [t('val.list_min_one', ['key' => $key])]];
        }
        return ['ok' => true, 'value' => $items, 'errors' => []];
    }

    if ($val === null) $val = '';
    if (!is_string($val)) $val = (string)$val;

    if ($required && trim($val) === '') {
        return ['ok' => false, 'value' => null, 'errors' => [t('val.field_required', ['key' => $key])]];
    }

    switch ($type) {
        case 'text':
        case 'textarea':
            return ['ok' => true, 'value' => $val, 'errors' => []];
        case 'url':
            if ($val === '') return ['ok' => true, 'value' => '', 'errors' => []];
            $clean = sanitize_url($val);
            if ($clean === null) {
                return ['ok' => false, 'value' => null, 'errors' => [t('val.url_invalid', ['key' => $key])]];
            }
            return ['ok' => true, 'value' => $clean, 'errors' => []];
        case 'image':
            if ($val !== '' && !preg_match('#^/uploads/[a-zA-Z0-9._-]+$#', $val)) {
                return ['ok' => false, 'value' => null, 'errors' => [t('val.image_path_invalid', ['key' => $key])]];
            }
            return ['ok' => true, 'value' => $val, 'errors' => []];
        case 'richtext':
            return ['ok' => true, 'value' => sanitize_richtext($val), 'errors' => []];
        case 'embed':
            if ($val === '') return ['ok' => true, 'value' => '', 'errors' => []];
            $clean = sanitize_url($val);
            if ($clean === null || !preg_match('#^https?://(www\.|m\.)?(youtube\.com/watch|youtu\.be/|youtube\.com/embed/|vimeo\.com/|player\.vimeo\.com/|google\.[a-z.]+/maps|maps\.google\.[a-z.]+|maps\.app\.goo\.gl/)#i', $clean)) {
                return ['ok' => false, 'value' => null, 'errors' => [t('editor.embed_invalid')]];
            }
            return ['ok' => true, 'value' => $clean, 'errors' => []];
        default:
            return ['ok' => true, 'value' => $val, 'errors' => []];
    }
}
