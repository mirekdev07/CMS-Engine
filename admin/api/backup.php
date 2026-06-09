<?php
// admin/api/backup.php
declare(strict_types=1);

require_once __DIR__ . '/../lib/auth.php';
require_once __DIR__ . '/../lib/schema.php';

auth_require();

if (!class_exists('ZipArchive')) {
    http_response_code(500);
    header('Content-Type: text/plain; charset=utf-8');
    echo t('backup.zip_unavailable');
    exit;
}

$siteName = '';
try {
    $schema = schema_load();
    $siteName = (string)($schema['site']['name'] ?? '');
} catch (Throwable $e) {
    // ignore — fall back to default name below
}
$slug = preg_replace('/[^a-z0-9]+/', '-', mb_strtolower($siteName, 'UTF-8'));
$slug = trim((string)$slug, '-') ?: 'backup';
$filename = $slug . '-' . date('Y-m-d-His') . '.zip';

$tmpFile = tempnam(sys_get_temp_dir(), 'engine-backup-');
if ($tmpFile === false) {
    http_response_code(500);
    echo t('backup.error');
    exit;
}

$zip = new ZipArchive();
if ($zip->open($tmpFile, ZipArchive::OVERWRITE) !== true) {
    @unlink($tmpFile);
    http_response_code(500);
    echo t('backup.error');
    exit;
}

addDirToZip($zip, DATA_DIR, 'data');
if (is_dir(UPLOADS_DIR)) {
    addDirToZip($zip, UPLOADS_DIR, 'uploads');
}

$zip->close();

header('Content-Type: application/zip');
header('Content-Disposition: attachment; filename="' . $filename . '"');
header('Content-Length: ' . filesize($tmpFile));
header('Cache-Control: no-store');
readfile($tmpFile);
@unlink($tmpFile);
exit;

function addDirToZip(ZipArchive $zip, string $dir, string $localPrefix): void {
    if (!is_dir($dir)) return;
    $iterator = new RecursiveIteratorIterator(
        new RecursiveDirectoryIterator($dir, RecursiveDirectoryIterator::SKIP_DOTS),
        RecursiveIteratorIterator::SELF_FIRST
    );
    foreach ($iterator as $file) {
        $relativePath = substr($file->getPathname(), strlen($dir) + 1);
        $relativePath = str_replace('\\', '/', $relativePath);
        if ($relativePath === '') continue;
        $base = basename($file->getPathname());

        // Skip hidden / housekeeping files
        if ($base === '.htaccess') continue;
        if (str_starts_with($base, '.auth-throttle')) continue;
        if (str_contains($base, '.tmp.')) continue;
        if ($base === '.gitkeep') continue;

        if ($file->isDir()) {
            $zip->addEmptyDir($localPrefix . '/' . $relativePath);
        } else {
            $zip->addFile($file->getPathname(), $localPrefix . '/' . $relativePath);
        }
    }
}
