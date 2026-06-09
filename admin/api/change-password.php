<?php
// admin/api/change-password.php
declare(strict_types=1);

require_once __DIR__ . '/../lib/auth.php';

auth_require();
csrf_require();

header('Content-Type: application/json; charset=utf-8');

if (($_SERVER['REQUEST_METHOD'] ?? '') !== 'POST') {
    http_response_code(405);
    echo json_encode(['error' => t('err.method_not_allowed')]);
    exit;
}

$current = (string)($_POST['current'] ?? '');
$new     = (string)($_POST['new'] ?? '');
$confirm = (string)($_POST['confirm'] ?? '');

if ($new === '' || $current === '') {
    http_response_code(400);
    echo json_encode(['error' => t('auth.fill_all')]);
    exit;
}
if (strlen($new) < 8) {
    http_response_code(400);
    echo json_encode(['error' => t('account.password_short')]);
    exit;
}
if ($new !== $confirm) {
    http_response_code(400);
    echo json_encode(['error' => t('account.passwords_mismatch')]);
    exit;
}

$config = load_config();
if (!password_verify($current, (string)($config['admin_pass_hash'] ?? ''))) {
    http_response_code(403);
    echo json_encode(['error' => t('account.wrong_current')]);
    exit;
}

$config['admin_pass_hash'] = password_hash($new, PASSWORD_DEFAULT);

$tmp = CONFIG_PATH . '.tmp.' . bin2hex(random_bytes(4));
$php = "<?php\nreturn " . var_export($config, true) . ";\n";
if (@file_put_contents($tmp, $php, LOCK_EX) === false) {
    http_response_code(500);
    echo json_encode(['error' => t('setup.cannot_save_config')]);
    exit;
}
if (!@rename($tmp, CONFIG_PATH)) {
    @unlink($tmp);
    http_response_code(500);
    echo json_encode(['error' => t('setup.cannot_save_config')]);
    exit;
}

echo json_encode(['ok' => true, 'message' => t('account.password_changed')]);
