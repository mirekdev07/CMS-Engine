<?php
// admin/lib/csrf.php
declare(strict_types=1);

require_once __DIR__ . '/i18n.php';

function csrf_token(): string {
    if (session_status() !== PHP_SESSION_ACTIVE) {
        @session_start();
    }
    if (empty($_SESSION['_csrf'])) {
        $_SESSION['_csrf'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['_csrf'];
}

function csrf_field(): string {
    $tok = htmlspecialchars(csrf_token(), ENT_QUOTES, 'UTF-8');
    return '<input type="hidden" name="_csrf" value="' . $tok . '">';
}

function csrf_validate(): bool {
    $sent = $_POST['_csrf'] ?? $_SERVER['HTTP_X_CSRF_TOKEN'] ?? '';
    $stored = $_SESSION['_csrf'] ?? '';
    if (!is_string($sent) || $sent === '' || !is_string($stored) || $stored === '') return false;
    return hash_equals($stored, $sent);
}

function csrf_require(): void {
    if (!csrf_validate()) {
        http_response_code(403);
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode(['error' => t('err.csrf_invalid')]);
        exit;
    }
}
