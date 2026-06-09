<?php
// admin/lib/storage.php
declare(strict_types=1);

require_once __DIR__ . '/bootstrap.php';

function storage_read_json(string $path): ?array {
    if (!file_exists($path)) return null;
    $raw = @file_get_contents($path);
    if ($raw === false) return null;
    $data = json_decode($raw, true);
    if (!is_array($data)) return null;
    return $data;
}

/** Atomic write: tmp file + rename. */
function storage_write_json(string $path, array $data): bool {
    $dir = dirname($path);
    if (!is_dir($dir)) {
        if (!@mkdir($dir, 0755, true) && !is_dir($dir)) return false;
    }
    $tmp = $path . '.tmp.' . bin2hex(random_bytes(4));
    $json = json_encode($data, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
    if ($json === false) return false;
    if (@file_put_contents($tmp, $json, LOCK_EX) === false) return false;
    if (!@rename($tmp, $path)) {
        @unlink($tmp);
        return false;
    }
    return true;
}

function storage_load_pages(): array {
    return storage_read_json(DATA_DIR . '/pages.json') ?? [];
}

function storage_save_pages(array $pages): bool {
    return storage_write_json(DATA_DIR . '/pages.json', array_values($pages));
}

function storage_load_page_content(string $slug): ?array {
    if (!preg_match('/^[a-z0-9-]+$/', $slug)) return null;
    return storage_read_json(PAGES_DIR . '/' . $slug . '.json');
}

function storage_save_page_content(string $slug, array $content): bool {
    if (!preg_match('/^[a-z0-9-]+$/', $slug)) return false;
    return storage_write_json(PAGES_DIR . '/' . $slug . '.json', $content);
}

function storage_delete_page_content(string $slug): bool {
    if (!preg_match('/^[a-z0-9-]+$/', $slug)) return false;
    $f = PAGES_DIR . '/' . $slug . '.json';
    return file_exists($f) ? @unlink($f) : true;
}

function storage_find_page(string $slug): ?array {
    foreach (storage_load_pages() as $p) {
        if (($p['slug'] ?? null) === $slug) return $p;
    }
    return null;
}

/** Update the modified-at timestamp on a page entry inside pages.json. */
function storage_touch_page(string $slug): bool {
    $pages = storage_load_pages();
    $touched = false;
    foreach ($pages as &$p) {
        if (($p['slug'] ?? null) === $slug) {
            $p['modified_at'] = time();
            $touched = true;
            break;
        }
    }
    unset($p);
    if (!$touched) return false;
    return storage_save_pages($pages);
}

/* ─────────────────────────────────────────────────────────
   Version history (per page)
   ───────────────────────────────────────────────────────── */
const HISTORY_MAX = 10;

function storage_history_path(string $slug): ?string {
    if (!preg_match('/^[a-z0-9-]+$/', $slug)) return null;
    return DATA_DIR . '/history/' . $slug . '.json';
}

function storage_history_load(string $slug): array {
    $path = storage_history_path($slug);
    if ($path === null) return [];
    return storage_read_json($path) ?? [];
}

/** Push given content into history (capped at HISTORY_MAX). Call BEFORE writing new content. */
function storage_history_push(string $slug, array $content): bool {
    $path = storage_history_path($slug);
    if ($path === null) return false;
    $history = storage_history_load($slug);
    array_unshift($history, [
        'ts'      => time(),
        'content' => $content,
    ]);
    if (count($history) > HISTORY_MAX) {
        $history = array_slice($history, 0, HISTORY_MAX);
    }
    return storage_write_json($path, $history);
}

function storage_history_get(string $slug, int $ts): ?array {
    foreach (storage_history_load($slug) as $entry) {
        if ((int)($entry['ts'] ?? 0) === $ts) {
            return is_array($entry['content'] ?? null) ? $entry['content'] : null;
        }
    }
    return null;
}

function storage_history_delete(string $slug): bool {
    $path = storage_history_path($slug);
    if ($path === null) return false;
    return file_exists($path) ? @unlink($path) : true;
}

/* ─────────────────────────────────────────────────────────
   Form messages (contact form submissions)
   ───────────────────────────────────────────────────────── */
function storage_messages_dir(): string {
    return DATA_DIR . '/messages';
}

function storage_messages_list(): array {
    $dir = storage_messages_dir();
    if (!is_dir($dir)) return [];
    $out = [];
    foreach (@scandir($dir) ?: [] as $f) {
        if (!preg_match('/^msg-([0-9]+)-([a-f0-9]+)\.json$/', $f, $m)) continue;
        $msg = storage_read_json($dir . '/' . $f);
        if (!is_array($msg)) continue;
        $msg['_file'] = $f;
        $msg['_id']   = $m[1] . '-' . $m[2];
        $out[] = $msg;
    }
    usort($out, fn($a, $b) => ($b['ts'] ?? 0) <=> ($a['ts'] ?? 0));
    return $out;
}

function storage_messages_unread_count(): int {
    $count = 0;
    foreach (storage_messages_list() as $m) {
        if (empty($m['read'])) $count++;
    }
    return $count;
}

function storage_message_save(array $message): bool {
    $dir = storage_messages_dir();
    if (!is_dir($dir) && !@mkdir($dir, 0755, true) && !is_dir($dir)) return false;
    $id = time() . '-' . bin2hex(random_bytes(4));
    $message['ts']   = $message['ts']   ?? time();
    $message['read'] = $message['read'] ?? false;
    return storage_write_json($dir . '/msg-' . $id . '.json', $message);
}

function storage_message_update_read(string $id, bool $read): bool {
    if (!preg_match('/^[0-9]+-[a-f0-9]+$/', $id)) return false;
    $path = storage_messages_dir() . '/msg-' . $id . '.json';
    $data = storage_read_json($path);
    if (!is_array($data)) return false;
    $data['read'] = $read;
    return storage_write_json($path, $data);
}

function storage_message_delete(string $id): bool {
    if (!preg_match('/^[0-9]+-[a-f0-9]+$/', $id)) return false;
    $path = storage_messages_dir() . '/msg-' . $id . '.json';
    return file_exists($path) ? @unlink($path) : true;
}
