<?php
// admin/lib/form-renderer.php
declare(strict_types=1);

require_once __DIR__ . '/schema.php';
require_once __DIR__ . '/i18n.php';

function render_form(string $templateKey, array $content): string {
    $tpl = schema_template($templateKey);
    if (!$tpl) {
        return '<p>' . htmlspecialchars(t('err.unknown_template', ['tpl' => $templateKey])) . '</p>';
    }
    $html = '';
    foreach (($tpl['fields'] ?? []) as $key => $def) {
        $val = $content[$key] ?? null;
        $altVal = ($def['type'] ?? '') === 'image' ? (string)($content[$key . '_alt'] ?? '') : '';
        $html .= render_field((string)$key, $def, $val, $altVal);
    }
    return $html;
}

function render_field(string $name, array $def, mixed $val, string $altVal = ''): string {
    $type = $def['type'] ?? 'text';
    $label = $def['label'] ?? $name;
    $required = !empty($def['required']);
    $help = $def['help'] ?? '';

    $reqMark = $required ? ' <span class="req">' . htmlspecialchars(t('editor.required_marker')) . '</span>' : '';
    $idAttr = 'f_' . preg_replace('/[^a-zA-Z0-9_]/', '_', $name);
    $labelHtml = '<label for="' . htmlspecialchars($idAttr) . '">'
        . htmlspecialchars($label)
        . $reqMark
        . '</label>';
    $helpHtml = $help ? '<p class="help">' . htmlspecialchars($help) . '</p>' : '';

    return match($type) {
        'text', 'url' => render_input($name, $idAttr, $type, (string)($val ?? ''), $required, $labelHtml, $helpHtml),
        'textarea'    => render_textarea($name, $idAttr, (string)($val ?? ''), $required, $labelHtml, $helpHtml),
        'richtext'    => render_richtext($name, $idAttr, (string)($val ?? ''), $required, $labelHtml, $helpHtml),
        'image'       => render_image_field($name, $idAttr, (string)($val ?? ''), $required, $labelHtml, $helpHtml, $def, $altVal),
        'embed'       => render_embed_field($name, $idAttr, (string)($val ?? ''), $required, $labelHtml, $helpHtml),
        'list'        => render_list_field($name, (array)($val ?? []), $def, $labelHtml, $helpHtml),
        default       => '<!-- unknown field type: ' . htmlspecialchars($type) . ' -->',
    };
}

function render_input(string $name, string $id, string $type, string $val, bool $required, string $labelHtml, string $helpHtml): string {
    $req = $required ? ' required' : '';
    // For 'url' fields use text input + inputmode hint — browser type="url" rejects relative paths like /kontakt
    $inputType  = $type === 'url' ? 'text' : $type;
    $extraAttrs = $type === 'url' ? ' inputmode="url" data-url-field="1"' : '';
    return '<div class="field">'
        . $labelHtml
        . '<input type="' . htmlspecialchars($inputType) . '" id="' . htmlspecialchars($id) . '" name="' . htmlspecialchars($name) . '" value="' . htmlspecialchars($val) . '"' . $req . $extraAttrs . '>'
        . $helpHtml
        . '</div>';
}

function render_textarea(string $name, string $id, string $val, bool $required, string $labelHtml, string $helpHtml): string {
    $req = $required ? ' required' : '';
    return '<div class="field">'
        . $labelHtml
        . '<textarea id="' . htmlspecialchars($id) . '" name="' . htmlspecialchars($name) . '" rows="4"' . $req . '>'
        . htmlspecialchars($val) . '</textarea>'
        . $helpHtml
        . '</div>';
}

function render_richtext(string $name, string $id, string $val, bool $required, string $labelHtml, string $helpHtml): string {
    return '<div class="field field-richtext" data-richtext-name="' . htmlspecialchars($name) . '">'
        . $labelHtml
        . '<div class="quill-host" data-initial="' . htmlspecialchars($val) . '"></div>'
        . '<input type="hidden" name="' . htmlspecialchars($name) . '" value="' . htmlspecialchars($val) . '">'
        . $helpHtml
        . '</div>';
}

function render_image_field(string $name, string $id, string $val, bool $required, string $labelHtml, string $helpHtml, array $def, string $altVal = ''): string {
    $maxMb = (int)($def['max_size_mb'] ?? 5);
    $accept = ['image/jpeg', 'image/png', 'image/webp', 'image/gif', 'image/svg+xml'];
    $emptyText    = htmlspecialchars(t('editor.image_empty'));
    $removeText   = htmlspecialchars(t('btn.remove'));
    $libraryText  = htmlspecialchars(t('btn.from_library'));
    $altLabel     = htmlspecialchars(t('editor.image_alt_label'));
    $altHelp      = htmlspecialchars(t('editor.image_alt_help'));
    $altInputName = $name . '_alt';
    return '<div class="field field-image" data-image-name="' . htmlspecialchars($name) . '" data-max-mb="' . $maxMb . '">'
        . $labelHtml
        . '<div class="image-preview" data-drop-target="1" tabindex="0">'
        . ($val !== '' ? '<img src="' . htmlspecialchars(url($val)) . '" alt="">' : '<span class="empty">' . $emptyText . '</span>')
        . '</div>'
        . '<div class="image-controls">'
        .   '<input type="file" accept="' . htmlspecialchars(implode(',', $accept)) . '" class="image-file-input">'
        .   '<button type="button" class="image-library-btn btn-secondary btn-sm">' . $libraryText . '</button>'
        .   '<button type="button" class="image-remove btn-ghost btn-sm">' . $removeText . '</button>'
        . '</div>'
        . '<input type="hidden" name="' . htmlspecialchars($name) . '" value="' . htmlspecialchars($val) . '">'
        . '<div class="field-image-alt">'
        .   '<label class="image-alt-label">' . $altLabel . '</label>'
        .   '<input type="text" class="image-alt-input" name="' . htmlspecialchars($altInputName) . '" value="' . htmlspecialchars($altVal) . '" placeholder="' . $altHelp . '">'
        . '</div>'
        . $helpHtml
        . '</div>';
}

function render_embed_field(string $name, string $id, string $val, bool $required, string $labelHtml, string $helpHtml): string {
    $req = $required ? ' required' : '';
    $help = $helpHtml ?: '<p class="help">' . htmlspecialchars(t('editor.embed_help')) . '</p>';
    return '<div class="field field-embed" data-embed-name="' . htmlspecialchars($name) . '">'
        . $labelHtml
        . '<input type="url" id="' . htmlspecialchars($id) . '" name="' . htmlspecialchars($name) . '" value="' . htmlspecialchars($val) . '"' . $req . ' placeholder="https://www.youtube.com/watch?v=…">'
        . '<div class="embed-preview" hidden></div>'
        . $help
        . '</div>';
}

function render_list_field(string $name, array $items, array $def, string $labelHtml, string $helpHtml): string {
    $itemFields = $def['fields'] ?? [];
    $labelField = $def['item_label_field'] ?? null;
    $template = render_list_item_template($name, $itemFields);

    $itemsHtml = '';
    foreach ($items as $i => $item) {
        $itemsHtml .= render_list_item($name, (int)$i, $itemFields, (array)$item, $labelField);
    }

    $addText = htmlspecialchars(t('btn.add_item'));
    return '<div class="field field-list" data-list-name="' . htmlspecialchars($name) . '" data-label-field="' . htmlspecialchars((string)$labelField) . '">'
        . $labelHtml
        . '<div class="list-items">' . $itemsHtml . '</div>'
        . '<button type="button" class="list-add btn-secondary">' . $addText . '</button>'
        . '<template class="list-item-template">' . $template . '</template>'
        . $helpHtml
        . '</div>';
}

function render_list_item(string $listName, int $idx, array $itemFields, array $item, ?string $labelField): string {
    $headerLabel = htmlspecialchars((string)($item[$labelField] ?? t('editor.list_new_item')));
    $body = '';
    foreach ($itemFields as $key => $def) {
        $fullKey = $listName . '[' . $idx . '][' . $key . ']';
        $val = $item[$key] ?? null;
        $body .= render_field($fullKey, $def, $val);
    }
    $dragTitle = htmlspecialchars(t('editor.drag_to_reorder'));
    $removeTitle = htmlspecialchars(t('btn.remove'));
    return '<div class="list-item" data-idx="' . $idx . '">'
        . '<div class="list-item-header">'
        . '<span class="drag-handle" title="' . $dragTitle . '">⋮⋮</span>'
        . '<span class="list-item-label">' . $headerLabel . '</span>'
        . '<button type="button" class="list-item-toggle">▼</button>'
        . '<button type="button" class="list-item-remove" title="' . $removeTitle . '">×</button>'
        . '</div>'
        . '<div class="list-item-body">' . $body . '</div>'
        . '</div>';
}

function render_list_item_template(string $listName, array $itemFields): string {
    $body = '';
    foreach ($itemFields as $key => $def) {
        $fullKey = $listName . '[__IDX__][' . $key . ']';
        $body .= render_field($fullKey, $def, null);
    }
    $newLabel = htmlspecialchars(t('editor.list_new_item'));
    $dragTitle = htmlspecialchars(t('editor.drag_to_reorder'));
    $removeTitle = htmlspecialchars(t('btn.remove'));
    return '<div class="list-item" data-idx="__IDX__">'
        . '<div class="list-item-header">'
        . '<span class="drag-handle" title="' . $dragTitle . '">⋮⋮</span>'
        . '<span class="list-item-label">' . $newLabel . '</span>'
        . '<button type="button" class="list-item-toggle">▼</button>'
        . '<button type="button" class="list-item-remove" title="' . $removeTitle . '">×</button>'
        . '</div>'
        . '<div class="list-item-body">' . $body . '</div>'
        . '</div>';
}
