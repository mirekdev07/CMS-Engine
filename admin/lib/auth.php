<?php
// admin/lib/auth.php
declare(strict_types=1);

require_once __DIR__ . '/bootstrap.php';
require_once __DIR__ . '/i18n.php';
require_once __DIR__ . '/csrf.php';

function auth_start(): void {
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }
}

function auth_logged_in(): bool {
    auth_start();
    if (empty($_SESSION['admin'])) return false;
    $config = load_config();
    $timeout = (int)($config['session_timeout'] ?? 14400);
    if (($_SESSION['_last_seen'] ?? 0) + $timeout < time()) {
        auth_destroy();
        return false;
    }
    $_SESSION['_last_seen'] = time();
    return true;
}

function auth_login(string $login, string $password): bool {
    $config = load_config();
    if (!hash_equals((string)($config['admin_login'] ?? ''), $login)) {
        return false;
    }
    if (!password_verify($password, (string)($config['admin_pass_hash'] ?? ''))) {
        return false;
    }
    auth_start();
    session_regenerate_id(true);
    $_SESSION['admin'] = true;
    $_SESSION['_last_seen'] = time();
    $_SESSION['_csrf'] = bin2hex(random_bytes(32));
    return true;
}

function auth_destroy(): void {
    auth_start();
    $_SESSION = [];
    if (ini_get('session.use_cookies')) {
        $params = session_get_cookie_params();
        setcookie(session_name(), '', time() - 42000,
            $params['path'], $params['domain'], $params['secure'], $params['httponly']);
    }
    session_destroy();
}

function auth_require(): void {
    if (!auth_logged_in()) {
        if (str_contains($_SERVER['REQUEST_URI'] ?? '', '/api/')) {
            http_response_code(401);
            header('Content-Type: application/json; charset=utf-8');
            echo json_encode(['error' => t('err.not_authenticated')]);
        } else {
            header('Location: ' . ADMIN_URL . '/login');
        }
        exit;
    }
}

function throttle_check(string $ip): bool {
    $logFile = DATA_DIR . '/.auth-throttle.log';
    $window = 900;
    $maxFails = 5;
    $blockMin = 3600;
    $now = time();
    $fails = 0;
    if (file_exists($logFile)) {
        $lines = @file($logFile, FILE_IGNORE_NEW_LINES) ?: [];
        foreach ($lines as $line) {
            $parts = explode('|', $line, 3);
            if (count($parts) < 2) continue;
            [$ts, $logIp] = $parts;
            $ts = (int)$ts;
            if ($now - $ts > $blockMin) continue;
            if ($logIp === $ip && ($now - $ts) <= $window) $fails++;
        }
    }
    return $fails < $maxFails;
}

function throttle_record_fail(string $ip): void {
    $logFile = DATA_DIR . '/.auth-throttle.log';
    @file_put_contents($logFile, time() . "|$ip|fail\n", FILE_APPEND | LOCK_EX);
}

function client_ip(): string {
    return $_SERVER['HTTP_X_FORWARDED_FOR'] ?? $_SERVER['REMOTE_ADDR'] ?? '0.0.0.0';
}
