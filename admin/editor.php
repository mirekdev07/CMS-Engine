<?php
// admin/editor.php
declare(strict_types=1);

// Disable HTTP caching of admin pages — assets are still cached via filemtime query strings.
header('Cache-Control: no-store, must-revalidate');
header('Pragma: no-cache');

require_once __DIR__ . '/lib/auth.php';
require_once __DIR__ . '/lib/storage.php';
require_once __DIR__ . '/lib/schema.php';
require_once __DIR__ . '/lib/site-settings.php';
require_once __DIR__ . '/lib/form-renderer.php';

auth_require();

$slug = (string)($_GET['slug'] ?? '');
if (!preg_match('/^[a-z0-9-]+$/', $slug)) {
    http_response_code(400);
    echo htmlspecialchars(t('err.invalid_slug'));
    exit;
}
$page = storage_find_page($slug);
if (!$page) {
    http_response_code(404);
    echo htmlspecialchars(t('err.page_not_found'));
    exit;
}

$tplKey = (string)($page['template'] ?? '');
$tpl = schema_template($tplKey);
if (!$tpl) {
    http_response_code(500);
    echo htmlspecialchars(t('err.unknown_template', ['tpl' => $tplKey]));
    exit;
}

$content = storage_load_page_content($slug) ?? schema_template_defaults($tplKey);
$publicPath = $slug === 'home' ? '/' : '/' . $slug;
$publicUrl = url($publicPath);
if ($publicUrl === '') $publicUrl = '/';

$activeSection = 'editor';
$activeSlug = $slug;
$sidebarPages = storage_load_pages();

$jsI18n = [
    'editor.upload_too_large'    => t('editor.upload_too_large'),
    'editor.upload_success'      => t('editor.upload_success'),
    'editor.upload_error'        => t('editor.upload_error'),
    'editor.network_error'       => t('editor.network_error'),
    'editor.list_remove_confirm' => t('editor.list_remove_confirm'),
    'editor.list_new_item'       => t('editor.list_new_item'),
    'editor.image_empty'         => t('editor.image_empty'),
    'editor.unsaved_warning'     => t('editor.unsaved_warning'),
    'editor.dirty_indicator'     => t('editor.dirty_indicator'),
    'editor.versions_empty'      => t('editor.versions_empty'),
    'editor.versions_restore'    => t('editor.versions_restore'),
    'editor.versions_restored'   => t('editor.versions_restored'),
    'editor.versions_confirm'    => t('editor.versions_confirm'),
    'image.library_title'        => t('image.library_title'),
    'image.library_empty'        => t('image.library_empty'),
    'dashboard.delete_confirm'   => t('dashboard.delete_confirm'),
    'status.saving'              => t('status.saving'),
    'status.saved'               => t('status.saved'),
    'status.error'               => t('status.error'),
    'search.no_results'          => t('search.no_results'),
    'search.results_count'       => t('search.results_count'),
];
?>
<!DOCTYPE html>
<html lang="<?= htmlspecialchars(current_locale()) ?>">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= htmlspecialchars(engine_site_name()) ?> · <?= htmlspecialchars($page['label'] ?? $slug) ?></title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@500;600&family=Inter:wght@400;500;600;700&display=swap">
    <link rel="stylesheet" href="<?= htmlspecialchars(ADMIN_URL . '/assets/panel.css') ?>?v=<?= filemtime(ADMIN_DIR . '/assets/panel.css') ?>">
    <link rel="stylesheet" href="<?= htmlspecialchars(ADMIN_URL . '/vendor/quill/quill.snow.css') ?>">
</head>
<body class="panel-page" data-slug="<?= htmlspecialchars($slug) ?>">

<?php require __DIR__ . '/lib/sidebar.php'; ?>

<main class="main">
    <header class="main-header">
        <h1>
            <a href="<?= htmlspecialchars(ADMIN_URL . '/dashboard') ?>"><?= htmlspecialchars(t('dashboard.pages_heading')) ?></a>
            <span class="sep">/</span>
            <?= htmlspecialchars($page['label'] ?? $slug) ?>
            <span class="dirty-dot" id="dirty-dot" hidden title="<?= htmlspecialchars(t('editor.dirty_indicator')) ?>"></span>
        </h1>
        <div class="actions">
            <button type="button" class="btn-secondary" id="versions-btn" title="<?= htmlspecialchars(t('editor.versions_heading')) ?>">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" width="14" height="14"><path d="M3 12a9 9 0 1 0 9-9 9.75 9.75 0 0 0-6.74 2.74L3 8"/><path d="M3 3v5h5"/><path d="M12 7v5l4 2"/></svg>
                <?= htmlspecialchars(t('editor.versions_heading')) ?>
            </button>
            <a href="<?= htmlspecialchars($publicUrl) ?>" target="_blank" rel="noopener" class="btn-secondary"><?= htmlspecialchars(t('btn.preview')) ?> ↗</a>
        </div>
    </header>

    <div class="main-content">
        <form id="editor-form" method="post" action="<?= htmlspecialchars(ADMIN_URL . '/api/save') ?>" onsubmit="event.preventDefault(); return false;">
            <?= csrf_field() ?>
            <input type="hidden" name="_slug" value="<?= htmlspecialchars($slug) ?>">
            <?= render_form($tplKey, $content) ?>
            <div class="form-actions">
                <button type="button" id="editor-save-btn" class="btn-primary" onclick="if(window.PanelSave){window.PanelSave();}else{console.error('PanelSave not loaded — refresh page');}"><?= htmlspecialchars(t('btn.save')) ?></button>
                <span class="form-status" id="save-status"></span>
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

<dialog id="versions-dialog">
    <h3><?= htmlspecialchars(t('editor.versions_heading')) ?></h3>
    <div id="versions-list" class="versions-list"></div>
    <p id="versions-empty" class="image-library-empty" hidden><?= htmlspecialchars(t('editor.versions_empty')) ?></p>
    <div class="dialog-actions">
        <button type="button" class="btn-secondary" id="versions-close"><?= htmlspecialchars(t('btn.cancel')) ?></button>
    </div>
</dialog>

<script>
// Inline save — defined first, isolated, runs immediately, not cached.
(function() {
    var saveInFlight = false;
    window.PanelSave = function() {
        if (saveInFlight) return;
        var form = document.getElementById('editor-form');
        if (!form) return;
        saveInFlight = true;
        var status = document.getElementById('save-status');
        if (status) { status.textContent = 'Zapisuję...'; status.className = 'form-status'; }
        document.querySelectorAll('.field-richtext').forEach(function(field) {
            var ed = field._quill;
            if (!ed) return;
            var name = field.dataset.richtextName;
            if (!name) return;
            var safe = (window.CSS && CSS.escape) ? CSS.escape(name) : name;
            var hidden = field.querySelector('input[type=hidden][name="' + safe + '"]');
            if (hidden) hidden.value = ed.root.innerHTML;
        });
        var fd = new FormData(form);
        fetch(form.action, { method: 'POST', body: fd, credentials: 'same-origin' })
            .then(function(r) { return r.json(); })
            .then(function(data) {
                if (data && data.ok) {
                    if (status) { status.textContent = '✓ Zapisano'; status.className = 'form-status success'; }
                    if (typeof window.PanelClearDirty === 'function') window.PanelClearDirty();
                } else {
                    if (status) { status.textContent = '✗ ' + ((data && data.error) || 'Błąd'); status.className = 'form-status error'; }
                    console.warn('Save failed:', data);
                }
            })
            .catch(function(err) {
                console.error('Save network error:', err);
                if (status) { status.textContent = '✗ Błąd sieci'; status.className = 'form-status error'; }
            })
            .finally(function() { saveInFlight = false; });
    };
})();
</script>

<script>
window.PANEL_CSRF  = <?= json_encode(csrf_token()) ?>;
window.BASE_URL    = <?= json_encode(BASE_URL) ?>;
window.ADMIN_URL   = <?= json_encode(ADMIN_URL) ?>;
window.PANEL_SLUG  = <?= json_encode($slug) ?>;
window.PANEL_PAGES = <?= json_encode(array_map(fn($p) => ['slug' => $p['slug'] ?? '', 'label' => $p['label'] ?? ($p['slug'] ?? '')], $pages), JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) ?>;
window.PANEL_I18N  = <?= json_encode($jsI18n, JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) ?>;
</script>
<script src="<?= htmlspecialchars(ADMIN_URL . '/vendor/sortable.min.js') ?>" defer></script>
<script src="<?= htmlspecialchars(ADMIN_URL . '/vendor/quill/quill.js') ?>" defer></script>
<script src="<?= htmlspecialchars(ADMIN_URL . '/assets/panel.js') ?>?v=<?= time() ?>" defer></script>
</body>
</html>
