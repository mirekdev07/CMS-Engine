<?php
// admin/setup.php
declare(strict_types=1);

require_once __DIR__ . '/lib/bootstrap.php';
require_once __DIR__ . '/lib/i18n.php';

if (file_exists(CONFIG_PATH)) {
    if (PHP_SAPI === 'cli') {
        echo t('setup.already_configured') . "\n";
    } else {
        http_response_code(403);
        echo htmlspecialchars(t('setup.already_configured'), ENT_QUOTES, 'UTF-8');
    }
    exit(1);
}

// Allow ?locale=xx for setup screen language switching (no session yet for non-CLI before form submit)
if (PHP_SAPI !== 'cli' && isset($_GET['locale']) && in_array($_GET['locale'], I18N_LOCALES, true)) {
    set_locale((string)$_GET['locale']);
    header('Location: ' . ADMIN_URL . '/setup');
    exit;
}

$errors = [];
$result = null;

if (PHP_SAPI === 'cli') {
    echo t('setup.heading') . "\n";
    echo str_repeat('-', mb_strlen(t('setup.heading'))) . "\n";
    $login = readline_or_prompt(t('setup.login_label') . ': ');
    $pass1 = read_password(t('setup.password_label') . ': ');
    $pass2 = read_password(t('setup.password_confirm') . ': ');
    if ($pass1 !== $pass2) {
        echo "❌ " . t('setup.passwords_mismatch') . "\n";
        exit(1);
    }
    if (strlen($pass1) < 8) {
        echo "❌ " . t('setup.password_short') . "\n";
        exit(1);
    }
    $result = run_setup($login, $pass1);
    print_setup_result($result);
    exit($result['ok'] ? 0 : 1);
}

$method = $_SERVER['REQUEST_METHOD'] ?? 'GET';
if ($method === 'POST') {
    $login = trim((string)($_POST['login'] ?? ''));
    $pass1 = (string)($_POST['password'] ?? '');
    $pass2 = (string)($_POST['password_confirm'] ?? '');
    if ($login === '' || $pass1 === '') {
        $errors[] = t('setup.fill_all');
    } elseif ($pass1 !== $pass2) {
        $errors[] = t('setup.passwords_mismatch');
    } elseif (strlen($pass1) < 8) {
        $errors[] = t('setup.password_short');
    } else {
        $result = run_setup($login, $pass1);
        if (!$result['ok']) {
            $errors = array_merge($errors, $result['errors']);
        }
    }
}

function run_setup(string $login, string $password): array {
    $errors = [];
    $checks = [];
    if (!file_exists(DATA_DIR . '/schema.json')) {
        $errors[] = t('setup.check_schema_missing');
    } else {
        $checks[] = t('setup.check_schema_ok');
    }
    if (!file_exists(DATA_DIR . '/pages.json')) {
        $errors[] = t('setup.check_pages_missing');
    } else {
        $checks[] = t('setup.check_pages_ok');
    }
    if (!is_writable(DATA_DIR)) {
        $errors[] = t('setup.check_data_unwritable');
    } else {
        $checks[] = t('setup.check_data_writable');
    }
    if (!is_dir(UPLOADS_DIR)) {
        @mkdir(UPLOADS_DIR, 0755, true);
    }
    if (!is_writable(UPLOADS_DIR)) {
        $errors[] = t('setup.check_uploads_unwritable');
    } else {
        $checks[] = t('setup.check_uploads_writable');
    }
    if ($errors) return ['ok' => false, 'errors' => $errors, 'checks' => $checks];

    $hash = password_hash($password, PASSWORD_DEFAULT);
    $config = [
        'admin_login'       => $login,
        'admin_pass_hash'   => $hash,
        'session_timeout'   => 14400,
        'site_url'          => detect_site_url(),
        'max_upload_mb'     => 5,
        'allowed_image_ext' => ['jpg', 'jpeg', 'png', 'webp', 'gif', 'svg'],
    ];
    $php = "<?php\nreturn " . var_export($config, true) . ";\n";
    if (file_put_contents(CONFIG_PATH, $php, LOCK_EX) === false) {
        return ['ok' => false, 'errors' => [t('setup.cannot_save_config')], 'checks' => $checks];
    }
    $checks[] = t('setup.check_config_saved');
    return ['ok' => true, 'errors' => [], 'checks' => $checks];
}

function detect_site_url(): string {
    $proto = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https' : 'http';
    $host = $_SERVER['HTTP_HOST'] ?? 'localhost';
    return $proto . '://' . $host;
}

function readline_or_prompt(string $prompt): string {
    if (function_exists('readline')) return (string)readline($prompt);
    echo $prompt;
    return trim((string)fgets(STDIN));
}

function read_password(string $prompt): string {
    echo $prompt;
    if (PHP_OS_FAMILY === 'Windows') {
        return trim((string)fgets(STDIN));
    }
    @system('stty -echo');
    $pw = trim((string)fgets(STDIN));
    @system('stty echo');
    echo PHP_EOL;
    return $pw;
}

function print_setup_result(array $result): void {
    foreach ($result['checks'] as $c) echo "✓ $c\n";
    if ($result['ok']) {
        echo "\n✓ " . t('setup.success') . "\n";
        echo t('setup.remember_remove') . "\n";
    } else {
        foreach ($result['errors'] as $e) echo "✗ $e\n";
    }
}

?>
<!DOCTYPE html>
<html lang="<?= htmlspecialchars(current_locale()) ?>">
<head>
    <meta charset="utf-8">
    <title><?= htmlspecialchars(t('setup.title')) ?></title>
    <link rel="stylesheet" href="<?= htmlspecialchars(ADMIN_URL . '/assets/panel.css') ?>">
</head>
<body class="setup-page">
<div class="setup-container">
    <div class="lang-switcher">
        <?php foreach (available_locales() as $code => $name): ?>
            <a href="?locale=<?= htmlspecialchars($code) ?>" class="lang-btn<?= current_locale() === $code ? ' active' : '' ?>"><?= strtoupper($code) ?></a>
        <?php endforeach; ?>
    </div>
    <h1><?= htmlspecialchars(t('setup.heading')) ?></h1>
    <?php if ($result && $result['ok']): ?>
        <div class="success">
            <strong>✓ <?= htmlspecialchars(t('setup.success')) ?></strong>
            <ul class="checks">
                <?php foreach ($result['checks'] as $c): ?>
                    <li>✓ <?= htmlspecialchars($c) ?></li>
                <?php endforeach; ?>
            </ul>
            <p><?= htmlspecialchars(t('setup.remember_remove')) ?></p>
            <p><a href="<?= htmlspecialchars(ADMIN_URL . '/login') ?>"><?= htmlspecialchars(t('setup.go_to_login')) ?></a></p>
        </div>
    <?php else: ?>
        <?php foreach ($errors as $e): ?>
            <div class="error">✗ <?= htmlspecialchars($e) ?></div>
        <?php endforeach; ?>
        <form method="post">
            <label><?= htmlspecialchars(t('setup.login_label')) ?></label>
            <input type="text" name="login" required value="<?= htmlspecialchars($_POST['login'] ?? 'admin') ?>">
            <label><?= htmlspecialchars(t('setup.password_label')) ?></label>
            <input type="password" name="password" required minlength="8">
            <label><?= htmlspecialchars(t('setup.password_confirm')) ?></label>
            <input type="password" name="password_confirm" required>
            <p><button type="submit" class="btn-primary"><?= htmlspecialchars(t('setup.btn')) ?></button></p>
        </form>
    <?php endif; ?>
</div>
</body>
</html>
