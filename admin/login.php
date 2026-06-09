<?php
// admin/login.php
declare(strict_types=1);

require_once __DIR__ . '/lib/auth.php';

if (auth_logged_in()) {
    header('Location: ' . ADMIN_URL . '/');
    exit;
}

// Allow ?locale=xx for switching language on login screen
auth_start();
if (isset($_GET['locale']) && in_array($_GET['locale'], I18N_LOCALES, true)) {
    set_locale((string)$_GET['locale']);
    header('Location: ' . ADMIN_URL . '/login');
    exit;
}

$errors = [];
$method = $_SERVER['REQUEST_METHOD'] ?? 'GET';

if ($method === 'POST') {
    if (!csrf_validate()) {
        $errors[] = t('auth.session_expired');
    } else {
        $ip = client_ip();
        if (!throttle_check($ip)) {
            $errors[] = t('auth.too_many_attempts');
        } else {
            $login = trim((string)($_POST['login'] ?? ''));
            $pass = (string)($_POST['password'] ?? '');
            if ($login === '' || $pass === '') {
                $errors[] = t('auth.fill_all');
            } elseif (auth_login($login, $pass)) {
                header('Location: ' . ADMIN_URL . '/');
                exit;
            } else {
                throttle_record_fail($ip);
                $errors[] = t('auth.invalid_credentials');
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="<?= htmlspecialchars(current_locale()) ?>">
<head>
    <meta charset="utf-8">
    <title><?= htmlspecialchars(t('auth.login_title')) ?></title>
    <link rel="stylesheet" href="<?= htmlspecialchars(ADMIN_URL . '/assets/panel.css') ?>">
</head>
<body class="login-page">
<form method="post" class="login-form">
    <div class="lang-switcher">
        <?php foreach (available_locales() as $code => $name): ?>
            <a href="?locale=<?= htmlspecialchars($code) ?>" class="lang-btn<?= current_locale() === $code ? ' active' : '' ?>"><?= strtoupper($code) ?></a>
        <?php endforeach; ?>
    </div>
    <h1><?= htmlspecialchars(t('auth.login_title')) ?></h1>
    <?php foreach ($errors as $e): ?>
        <div class="error"><?= htmlspecialchars($e) ?></div>
    <?php endforeach; ?>
    <?= csrf_field() ?>
    <label><?= htmlspecialchars(t('auth.login_label')) ?></label>
    <input type="text" name="login" required autofocus value="<?= htmlspecialchars($_POST['login'] ?? '') ?>">
    <label><?= htmlspecialchars(t('auth.password_label')) ?></label>
    <input type="password" name="password" required>
    <button type="submit" class="btn-primary"><?= htmlspecialchars(t('btn.login')) ?></button>
</form>
</body>
</html>
