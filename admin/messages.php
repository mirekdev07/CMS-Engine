<?php
// admin/messages.php — contact form messages inbox
declare(strict_types=1);

require_once __DIR__ . '/lib/auth.php';
require_once __DIR__ . '/lib/storage.php';
require_once __DIR__ . '/lib/schema.php';
require_once __DIR__ . '/lib/site-settings.php';

auth_require();

$activeSection = 'messages';
$sidebarPages = storage_load_pages();

$jsI18n = [
    'editor.network_error'        => t('editor.network_error'),
    'status.error'                => t('status.error'),
    'messages.empty'              => t('messages.empty'),
    'messages.unread_badge'       => t('messages.unread_badge'),
    'messages.btn_mark_read'      => t('messages.btn_mark_read'),
    'messages.btn_mark_unread'    => t('messages.btn_mark_unread'),
    'messages.btn_delete'         => t('messages.btn_delete'),
    'messages.confirm_delete'     => t('messages.confirm_delete'),
];
?>
<!DOCTYPE html>
<html lang="<?= htmlspecialchars(current_locale()) ?>">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= htmlspecialchars(engine_site_name()) ?> · <?= htmlspecialchars(t('messages.heading')) ?></title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@500;600&family=Inter:wght@400;500;600;700&display=swap">
    <link rel="stylesheet" href="<?= htmlspecialchars(ADMIN_URL . '/assets/panel.css') ?>?v=<?= filemtime(ADMIN_DIR . '/assets/panel.css') ?>">
</head>
<body class="panel-page">

<?php require __DIR__ . '/lib/sidebar.php'; ?>

<main class="main">
    <header class="main-header">
        <h1><?= htmlspecialchars(t('messages.heading')) ?></h1>
    </header>

    <div class="main-content">
        <div id="messages-list" class="media-list-loading">…</div>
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
