<?php
// admin/lib/image.php
declare(strict_types=1);

require_once __DIR__ . '/bootstrap.php';
require_once __DIR__ . '/slugify.php';
require_once __DIR__ . '/i18n.php';

function image_save_uploaded(array $file, int $maxMb, array $allowedExt): array {
    if (!isset($file['error']) || $file['error'] !== UPLOAD_ERR_OK) {
        return ['ok' => false, 'path' => null, 'error' => t('err.upload_failed') . ' (code ' . ($file['error'] ?? '?') . ')'];
    }
    $size = (int)($file['size'] ?? 0);
    if ($size > $maxMb * 1024 * 1024) {
        return ['ok' => false, 'path' => null, 'error' => t('err.file_too_large', ['mb' => $maxMb])];
    }

    $tmp = $file['tmp_name'] ?? '';
    if (!is_uploaded_file($tmp)) {
        return ['ok' => false, 'path' => null, 'error' => t('err.upload_failed')];
    }

    $origName = (string)($file['name'] ?? 'image');
    $ext = strtolower(pathinfo($origName, PATHINFO_EXTENSION));
    if (!in_array($ext, $allowedExt, true)) {
        return ['ok' => false, 'path' => null, 'error' => t('err.bad_extension')];
    }
    if ($ext === 'jpeg') $ext = 'jpg';

    $finfo = new finfo(FILEINFO_MIME_TYPE);
    $mime = (string)$finfo->file($tmp);
    $mimeAllowed = ['image/jpeg', 'image/png', 'image/webp', 'image/gif', 'image/svg+xml'];
    if (!in_array($mime, $mimeAllowed, true)) {
        return ['ok' => false, 'path' => null, 'error' => t('err.bad_mime', ['mime' => $mime])];
    }

    if (!is_dir(UPLOADS_DIR) && !@mkdir(UPLOADS_DIR, 0755, true) && !is_dir(UPLOADS_DIR)) {
        return ['ok' => false, 'path' => null, 'error' => t('err.cannot_create_dir')];
    }

    if ($ext === 'svg') {
        $svg = @file_get_contents($tmp);
        if ($svg === false) {
            return ['ok' => false, 'path' => null, 'error' => t('err.cannot_save_file')];
        }
        $svg = strip_svg_scripts($svg);
        $stem = slugify(pathinfo($origName, PATHINFO_FILENAME)) ?: 'image';
        $filename = $stem . '-' . time() . '.svg';
        if (@file_put_contents(UPLOADS_DIR . '/' . $filename, $svg, LOCK_EX) === false) {
            return ['ok' => false, 'path' => null, 'error' => t('err.cannot_save_file')];
        }
        return ['ok' => true, 'path' => UPLOADS_URL . '/' . $filename, 'error' => null];
    }

    $info = @getimagesize($tmp);
    if (!$info) {
        return ['ok' => false, 'path' => null, 'error' => t('err.not_image')];
    }

    $stem = slugify(pathinfo($origName, PATHINFO_FILENAME)) ?: 'image';
    $filename = $stem . '-' . time() . '.' . $ext;
    if (!@move_uploaded_file($tmp, UPLOADS_DIR . '/' . $filename)) {
        return ['ok' => false, 'path' => null, 'error' => t('err.cannot_save_file')];
    }
    return ['ok' => true, 'path' => UPLOADS_URL . '/' . $filename, 'error' => null];
}

function strip_svg_scripts(string $svg): string {
    $svg = preg_replace('#<script\b[^>]*>.*?</script>#is', '', $svg) ?? '';
    $svg = preg_replace('#\s+on\w+\s*=\s*"[^"]*"#i', '', $svg) ?? '';
    $svg = preg_replace("#\s+on\w+\s*=\s*'[^']*'#i", '', $svg) ?? '';
    $svg = preg_replace('#javascript:#i', '', $svg) ?? '';
    return $svg;
}
