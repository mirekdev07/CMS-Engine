<?php
// admin/lib/parse-post.php
declare(strict_types=1);

/**
 * Normalizes $_POST data for a given template. PHP already parses array notation
 * (services[0][name]) into nested arrays. This function:
 *   - Re-indexes list arrays to be 0-based dense.
 *   - Returns only keys that match template fields.
 *   - Recurses into list fields' sub-fields.
 */
function parse_post_for_template(array $tpl, array $post): array {
    $out = [];
    foreach (($tpl['fields'] ?? []) as $key => $def) {
        $type = $def['type'] ?? 'text';
        if ($type === 'list') {
            $rawList = $post[$key] ?? [];
            if (!is_array($rawList)) $rawList = [];
            $list = array_values($rawList);
            $itemTpl = ['fields' => $def['fields'] ?? []];
            $items = [];
            foreach ($list as $rawItem) {
                if (!is_array($rawItem)) continue;
                $items[] = parse_post_for_template($itemTpl, $rawItem);
            }
            $out[$key] = $items;
        } else {
            $out[$key] = $post[$key] ?? '';
            // Image fields have a sibling `<key>_alt` text input
            if ($type === 'image') {
                $altKey = $key . '_alt';
                $out[$altKey] = $post[$altKey] ?? '';
            }
        }
    }
    return $out;
}
