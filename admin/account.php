<?php
// admin/account.php
declare(strict_types=1);

require_once __DIR__ . '/lib/auth.php';
require_once __DIR__ . '/lib/storage.php';
require_once __DIR__ . '/lib/schema.php';
require_once __DIR__ . '/lib/site-settings.php';

auth_require();

$activeSection = 'account';
$sidebarPages = storage_load_pages();
$zipAvailable = class_exists('ZipArchive');

$jsI18n = [
    'editor.network_error'       => t('editor.network_error'),
    'status.error'               => t('status.error'),
    'status.saving'              => t('status.saving'),
    'account.password_changed'   => t('account.password_changed'),
    'backup.error'               => t('backup.error'),
    'search.no_results'          => t('search.no_results'),
    'search.results_count'       => t('search.results_count'),
];
?>
<!DOCTYPE html>
<html lang="<?= htmlspecialchars(current_locale()) ?>">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= htmlspecialchars(engine_site_name()) ?> · <?= htmlspecialchars(t('account.heading')) ?></title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@500;600&family=Inter:wght@400;500;600;700&display=swap">
    <link rel="stylesheet" href="<?= htmlspecialchars(ADMIN_URL . '/assets/panel.css') ?>?v=<?= filemtime(ADMIN_DIR . '/assets/panel.css') ?>">
</head>
<body class="panel-page">

<?php require __DIR__ . '/lib/sidebar.php'; ?>

<main class="main">
    <header class="main-header">
        <h1><?= htmlspecialchars(t('account.heading')) ?></h1>
    </header>

    <div class="main-content">
        <div class="account-cards">
            <section class="card">
                <h2 class="card-title"><?= htmlspecialchars(t('account.change_password')) ?></h2>
                <form id="change-password-form">
                    <?= csrf_field() ?>
                    <div class="field">
                        <label for="cp_current"><?= htmlspecialchars(t('account.current_password')) ?></label>
                        <input type="password" id="cp_current" name="current" required autocomplete="current-password">
                    </div>
                    <div class="field">
                        <label for="cp_new"><?= htmlspecialchars(t('account.new_password')) ?></label>
                        <input type="password" id="cp_new" name="new" required minlength="8" autocomplete="new-password">
                    </div>
                    <div class="field">
                        <label for="cp_confirm"><?= htmlspecialchars(t('account.confirm_password')) ?></label>
                        <input type="password" id="cp_confirm" name="confirm" required minlength="8" autocomplete="new-password">
                    </div>
                    <div class="form-row">
                        <button type="submit" class="btn-primary"><?= htmlspecialchars(t('account.btn_save_password')) ?></button>
                        <span class="form-status" id="cp-status"></span>
                    </div>
                </form>
            </section>

            <section class="card">
                <h2 class="card-title"><?= htmlspecialchars(t('backup.title')) ?></h2>
                <p class="card-desc"><?= htmlspecialchars(t('backup.description')) ?></p>
                <?php if ($zipAvailable): ?>
                    <a href="<?= htmlspecialchars(ADMIN_URL . '/api/backup') ?>" class="btn-primary">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" width="14" height="14"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><polyline points="7 10 12 15 17 10"/><line x1="12" y1="15" x2="12" y2="3"/></svg>
                        <?= htmlspecialchars(t('backup.btn_download')) ?>
                    </a>
                <?php else: ?>
                    <p class="form-status error"><?= htmlspecialchars(t('backup.zip_unavailable')) ?></p>
                <?php endif; ?>
            </section>
        </div>
    </div>
</main>

<script>
window.PANEL_CSRF  = <?= json_encode(csrf_token()) ?>;
window.BASE_URL    = <?= json_encode(BASE_URL) ?>;
window.ADMIN_URL   = <?= json_encode(ADMIN_URL) ?>;
window.PANEL_I18N  = <?= json_encode($jsI18n, JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) ?>;
</script>
<script src="<?= htmlspecialchars(ADMIN_URL . '/assets/panel.js') ?>?v=<?= time() ?>" defer></script>
</body>
</html>
