<?php
// admin/lib/bootstrap.php
declare(strict_types=1);

if (!defined('ENGINE_BOOTSTRAPPED')) {
    define('ENGINE_BOOTSTRAPPED', true);

    define('ADMIN_DIR', dirname(__DIR__));
    define('ROOT_DIR', dirname(ADMIN_DIR));
    define('CONFIG_PATH', ADMIN_DIR . '/config.php');
    define('DATA_DIR', ADMIN_DIR . '/data');
    define('PAGES_DIR', DATA_DIR . '/pages');
    define('UPLOADS_DIR', ROOT_DIR . '/uploads');

    // BASE_URL detection — path prefix from document root to install dir.
    // E.g. ROOT_DIR = C:/xampp/htdocs/engine, DOCUMENT_ROOT = C:/xampp/htdocs → BASE_URL = '/engine'
    //      ROOT_DIR = /home/user/public_html, DOCUMENT_ROOT = /home/user/public_html → BASE_URL = ''
    $docRoot = '';
    if (!empty($_SERVER['DOCUMENT_ROOT'])) {
        $docRoot = rtrim(str_replace('\\', '/', (string)$_SERVER['DOCUMENT_ROOT']), '/');
    }
    $rootNorm = rtrim(str_replace('\\', '/', ROOT_DIR), '/');
    $detectedBase = '';
    if ($docRoot !== '' && str_starts_with($rootNorm, $docRoot)) {
        $detectedBase = substr($rootNorm, strlen($docRoot));
        $detectedBase = '/' . trim($detectedBase, '/');
        if ($detectedBase === '/') $detectedBase = '';
    }
    define('BASE_URL',    $detectedBase);
    define('ADMIN_URL',   BASE_URL . '/admin');
    define('UPLOADS_URL', '/uploads'); // root-relative; prepend BASE_URL via url() at render time

    error_reporting(E_ALL);
    ini_set('display_errors', getenv('PHP_DEV') === '1' ? '1' : '0');
    ini_set('log_errors', '1');

    // Session hardening (must be set BEFORE session_start)
    ini_set('session.use_strict_mode', '1');
    ini_set('session.cookie_httponly', '1');
    ini_set('session.cookie_samesite', 'Lax');
    if (BASE_URL !== '') {
        ini_set('session.cookie_path', BASE_URL . '/');
    }
    if (!empty($_SERVER['HTTPS']) || ($_SERVER['SERVER_PORT'] ?? '') === '443') {
        ini_set('session.cookie_secure', '1');
    }
}

function load_config(): array {
    if (!file_exists(CONFIG_PATH)) {
        http_response_code(500);
        echo 'Panel nie skonfigurowany. Uruchom ' . htmlspecialchars(ADMIN_URL . '/setup', ENT_QUOTES, 'UTF-8');
        exit;
    }
    return require CONFIG_PATH;
}

/**
 * Make a URL relative to install root (BASE_URL). Pass-through for absolute URLs and mailto:/tel:.
 * Use everywhere instead of hardcoded paths starting with `/`.
 */
function url(string $path): string {
    if ($path === '') return '';
    if (preg_match('#^https?://#i', $path)) return $path;
    if (str_starts_with($path, 'mailto:') || str_starts_with($path, 'tel:') || str_starts_with($path, '#')) return $path;
    if (!str_starts_with($path, '/')) return $path;
    return BASE_URL . $path;
}
