<?php
// admin/settings.php — site settings
declare(strict_types=1);

require_once __DIR__ . '/lib/auth.php';
require_once __DIR__ . '/lib/storage.php';
require_once __DIR__ . '/lib/schema.php';
require_once __DIR__ . '/lib/site-settings.php';
require_once __DIR__ . '/lib/form-renderer.php';

auth_require();

$activeSection = 'settings';
$sidebarPages = storage_load_pages();
$current = site_settings_load();
$schema = schema_load();
$schemaName = (string)($schema['site']['name'] ?? '');

$jsI18n = [
    'editor.network_error'      => t('editor.network_error'),
    'editor.upload_too_large'   => t('editor.upload_too_large'),
    'editor.upload_success'     => t('editor.upload_success'),
    'editor.upload_error'       => t('editor.upload_error'),
    'editor.image_empty'        => t('editor.image_empty'),
    'image.library_title'       => t('image.library_title'),
    'image.library_empty'       => t('image.library_empty'),
    'status.saving'             => t('status.saving'),
    'status.saved'              => t('status.saved'),
    'status.error'              => t('status.error'),
    'settings.saved'            => t('settings.saved'),
];
?>
<!DOCTYPE html>
<html lang="<?= htmlspecialchars(current_locale()) ?>">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= htmlspecialchars(engine_site_name()) ?> · <?= htmlspecialchars(t('settings.heading')) ?></title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@500;600&family=Inter:wght@400;500;600;700&display=swap">
    <link rel="stylesheet" href="<?= htmlspecialchars(ADMIN_URL . '/assets/panel.css') ?>?v=<?= filemtime(ADMIN_DIR . '/assets/panel.css') ?>">
</head>
<body class="panel-page">

<?php require __DIR__ . '/lib/sidebar.php'; ?>

<main class="main">
    <header class="main-header">
        <h1><?= htmlspecialchars(t('settings.heading')) ?></h1>
    </header>

    <div class="main-content">
        <form id="settings-form" class="account-cards">
            <?= csrf_field() ?>

            <section class="card">
                <h2 class="card-title"><?= htmlspecialchars(t('settings.site_section')) ?></h2>

                <div class="field">
                    <label for="setting_name"><?= htmlspecialchars(t('settings.site_name')) ?></label>
                    <input type="text" id="setting_name" name="name"
                           value="<?= htmlspecialchars((string)($current['name'] ?? '')) ?>"
                           placeholder="<?= htmlspecialchars($schemaName) ?>">
                    <p class="help"><?= htmlspecialchars(t('settings.site_name_help')) ?></p>
                </div>

                <?= render_field('favicon',  ['type' => 'image', 'label' => t('settings.favicon'),  'help' => t('settings.favicon_help')],  (string)($current['favicon']  ?? '')) ?>
                <?= render_field('og_image', ['type' => 'image', 'label' => t('settings.og_image'), 'help' => t('settings.og_image_help')], (string)($current['og_image'] ?? '')) ?>

                <div class="field">
                    <label for="setting_analytics"><?= htmlspecialchars(t('settings.analytics')) ?></label>
                    <textarea id="setting_analytics" name="analytics" rows="6" style="font-family:'SFMono-Regular',Consolas,monospace;font-size:0.85rem;"><?= htmlspecialchars((string)($current['analytics'] ?? '')) ?></textarea>
                    <p class="help"><?= t('settings.analytics_help') ?></p>
                </div>

                <div class="field">
                    <label for="setting_custom_css"><?= htmlspecialchars(t('settings.custom_css')) ?></label>
                    <textarea id="setting_custom_css" name="custom_css" rows="8" style="font-family:'SFMono-Regular',Consolas,monospace;font-size:0.85rem;"><?= htmlspecialchars((string)($current['custom_css'] ?? '')) ?></textarea>
                    <p class="help"><?= t('settings.custom_css_help') ?></p>
                </div>
            </section>

            <div class="form-actions">
                <button type="submit" class="btn-primary"><?= htmlspecialchars(t('settings.btn_save')) ?></button>
                <span class="form-status" id="settings-status"></span>
            </div>
        </form>
    </div>
</main>

<dialog id="image-library-dialog">
    <h3><?= htmlspecialchars(t('image.library_title')) ?></h3>
    <div class="image-library-grid" id="image-library-grid"></div>
    <p class="image-library-empty" id="image-library-empty" hidden><?= htmlspecialchars(t('image.library_empty')) ?></p>
    <div class="dialog-actions">
        <button type="button" class="btn-secondary" id="image-library-cancel"><?= htmlspecialchars(t('btn.cancel')) ?></button>
    </div>
</dialog>

<script>
window.PANEL_CSRF  = <?= json_encode(csrf_token()) ?>;
window.BASE_URL    = <?= json_encode(BASE_URL) ?>;
window.ADMIN_URL   = <?= json_encode(ADMIN_URL) ?>;
window.PANEL_I18N  = <?= json_encode($jsI18n, JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) ?>;
</script>
<script src="<?= htmlspecialchars(ADMIN_URL . '/assets/panel.js') ?>?v=<?= time() ?>" defer></script>
</body>
</html>
