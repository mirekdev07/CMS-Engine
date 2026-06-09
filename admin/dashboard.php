<?php
// admin/dashboard.php
declare(strict_types=1);

require_once __DIR__ . '/lib/auth.php';
require_once __DIR__ . '/lib/storage.php';
require_once __DIR__ . '/lib/schema.php';
require_once __DIR__ . '/lib/site-settings.php';

auth_require();

$pages = storage_load_pages();
$addable = schema_user_addable_templates();

$activeSection = 'pages';
$sidebarPages = $pages;

// Stats
$pageCount = count($pages);
$imageCount = 0;
$uploadsBytes = 0;
if (is_dir(UPLOADS_DIR)) {
    foreach (@scandir(UPLOADS_DIR) ?: [] as $f) {
        if ($f === '.' || $f === '..' || ($f[0] ?? '') === '.') continue;
        $path = UPLOADS_DIR . '/' . $f;
        if (!is_file($path)) continue;
        $ext = strtolower(pathinfo($f, PATHINFO_EXTENSION));
        if (in_array($ext, ['jpg', 'jpeg', 'png', 'webp', 'gif', 'svg'], true)) {
            $imageCount++;
            $uploadsBytes += filesize($path) ?: 0;
        }
    }
}
$lastEditTs = 0;
foreach ($pages as $p) {
    if (!empty($p['modified_at']) && (int)$p['modified_at'] > $lastEditTs) {
        $lastEditTs = (int)$p['modified_at'];
    }
}

function format_bytes(int $bytes): string {
    if ($bytes < 1024) return $bytes . ' B';
    if ($bytes < 1024 * 1024) return number_format($bytes / 1024, 1, ',', ' ') . ' KB';
    return number_format($bytes / 1024 / 1024, 1, ',', ' ') . ' MB';
}

function format_relative_time(int $ts): string {
    if ($ts <= 0) return t('dashboard.never');
    $diff = time() - $ts;
    if ($diff < 60) return $diff . 's';
    if ($diff < 3600) return floor($diff / 60) . 'm';
    if ($diff < 86400) return floor($diff / 3600) . 'h';
    if ($diff < 86400 * 30) return floor($diff / 86400) . 'd';
    return date('Y-m-d', $ts);
}

$jsI18n = [
    'editor.upload_too_large'    => t('editor.upload_too_large'),
    'editor.upload_success'      => t('editor.upload_success'),
    'editor.upload_error'        => t('editor.upload_error'),
    'editor.network_error'       => t('editor.network_error'),
    'editor.list_remove_confirm' => t('editor.list_remove_confirm'),
    'editor.list_new_item'       => t('editor.list_new_item'),
    'editor.image_empty'         => t('editor.image_empty'),
    'editor.drag_to_reorder'     => t('editor.drag_to_reorder'),
    'dashboard.delete_confirm'   => t('dashboard.delete_confirm'),
    'image.library_title'        => t('image.library_title'),
    'image.library_empty'        => t('image.library_empty'),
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
    <title><?= htmlspecialchars(engine_site_name()) ?> · <?= htmlspecialchars(t('dashboard.pages_heading')) ?></title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@500;600&family=Inter:wght@400;500;600;700&display=swap">
    <link rel="stylesheet" href="<?= htmlspecialchars(ADMIN_URL . '/assets/panel.css') ?>?v=<?= filemtime(ADMIN_DIR . '/assets/panel.css') ?>">
</head>
<body class="panel-page">

<?php require __DIR__ . '/lib/sidebar.php'; ?>

<main class="main">
    <header class="main-header">
        <h1><?= htmlspecialchars(t('dashboard.pages_heading')) ?></h1>
        <div class="actions">
            <?php if (!empty($addable)): ?>
                <button type="button" class="btn-primary" id="add-page-btn"><?= htmlspecialchars(t('btn.add_page')) ?></button>
            <?php endif; ?>
        </div>
    </header>

    <div class="main-content">
        <section class="stats-grid">
            <div class="stat-card">
                <div class="stat-card-label"><?= htmlspecialchars(t('dashboard.stat_pages')) ?></div>
                <div class="stat-card-value"><?= $pageCount ?></div>
            </div>
            <div class="stat-card">
                <div class="stat-card-label"><?= htmlspecialchars(t('dashboard.stat_images')) ?></div>
                <div class="stat-card-value"><?= $imageCount ?></div>
            </div>
            <div class="stat-card">
                <div class="stat-card-label"><?= htmlspecialchars(t('dashboard.stat_uploads_size')) ?></div>
                <div class="stat-card-value"><?= htmlspecialchars(format_bytes($uploadsBytes)) ?></div>
            </div>
            <div class="stat-card">
                <div class="stat-card-label"><?= htmlspecialchars(t('dashboard.stat_last_edit')) ?></div>
                <div class="stat-card-value"><?= htmlspecialchars(format_relative_time($lastEditTs)) ?></div>
            </div>
        </section>

        <?php
        // Recent activity — last 6 modified pages
        $recent = $pages;
        usort($recent, fn($a, $b) => ((int)($b['modified_at'] ?? 0)) <=> ((int)($a['modified_at'] ?? 0)));
        $recent = array_slice(array_filter($recent, fn($p) => !empty($p['modified_at'])), 0, 6);
        ?>
        <?php if (!empty($recent)): ?>
            <section class="recent-activity">
                <h3><?= htmlspecialchars(t('dashboard.recent_activity')) ?></h3>
                <ul>
                    <?php foreach ($recent as $p): ?>
                        <li>
                            <a href="<?= htmlspecialchars(ADMIN_URL . '/editor?slug=' . urlencode($p['slug'])) ?>"><?= htmlspecialchars($p['label'] ?? $p['slug']) ?></a>
                            <span class="when"><?= htmlspecialchars(format_relative_time((int)$p['modified_at'])) ?></span>
                        </li>
                    <?php endforeach; ?>
                </ul>
            </section>
        <?php endif; ?>

        <?php if (empty($pages)): ?>
            <div class="empty-state">
                <h3><?= htmlspecialchars(t('dashboard.pages_heading')) ?></h3>
                <p>—</p>
            </div>
        <?php else: ?>
            <div class="pages-table-wrap">
                <table class="pages-table">
                    <thead><tr>
                        <th class="col-handle"></th>
                        <th><?= htmlspecialchars(t('dashboard.col_name')) ?></th>
                        <th><?= htmlspecialchars(t('dashboard.col_type')) ?></th>
                        <th><?= htmlspecialchars(t('dashboard.col_url')) ?></th>
                        <th><?= htmlspecialchars(t('dashboard.col_modified')) ?></th>
                        <th></th>
                    </tr></thead>
                    <tbody id="pages-tbody">
                    <?php foreach ($pages as $p):
                        $tplKey = (string)($p['template'] ?? '');
                        $tpl = schema_template($tplKey);
                        $tplLabel = $tpl['label'] ?? $tplKey;
                        $publicPath = ($p['slug'] ?? '') === 'home' ? '/' : '/' . $p['slug'];
                        $publicUrl = url($publicPath);
                        if ($publicUrl === '') $publicUrl = '/';
                        $isHidden = !empty($p['hidden']);
                    ?>
                        <tr data-slug="<?= htmlspecialchars($p['slug']) ?>" data-hidden="<?= $isHidden ? '1' : '0' ?>">
                            <td class="col-handle"><span class="row-drag-handle" title="<?= htmlspecialchars(t('editor.drag_to_reorder')) ?>">⋮⋮</span></td>
                            <td class="col-name">
                                <?= htmlspecialchars($p['label'] ?? $p['slug']) ?>
                                <?php if ($isHidden): ?>
                                    <span class="hidden-badge"><?= htmlspecialchars(t('page.hidden_badge')) ?></span>
                                <?php endif; ?>
                            </td>
                            <td class="col-type"><?= htmlspecialchars($tplLabel) ?></td>
                            <td class="col-url"><a href="<?= htmlspecialchars($publicUrl) ?>" target="_blank" rel="noopener"><?= htmlspecialchars($publicPath) ?></a></td>
                            <td class="col-modified"><?= htmlspecialchars(format_relative_time((int)($p['modified_at'] ?? 0))) ?></td>
                            <td class="col-actions">
                                <a href="<?= htmlspecialchars(ADMIN_URL . '/editor?slug=' . urlencode($p['slug'])) ?>" class="btn-secondary btn-sm"><?= htmlspecialchars(t('btn.edit')) ?></a>
                                <button type="button" class="btn-ghost btn-sm duplicate-page-btn" data-slug="<?= htmlspecialchars($p['slug']) ?>" title="<?= htmlspecialchars(t('btn.duplicate')) ?>">
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" width="14" height="14"><rect x="9" y="9" width="13" height="13" rx="2"/><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"/></svg>
                                </button>
                                <?php if (($p['slug'] ?? '') !== 'home'): ?>
                                <button type="button" class="btn-ghost btn-sm toggle-visibility-btn" data-slug="<?= htmlspecialchars($p['slug']) ?>" title="<?= htmlspecialchars($isHidden ? t('btn.show') : t('btn.hide')) ?>">
                                    <?php if ($isHidden): ?>
                                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" width="14" height="14"><path d="M2 12s3-7 10-7 10 7 10 7-3 7-10 7-10-7-10-7Z"/><circle cx="12" cy="12" r="3"/></svg>
                                    <?php else: ?>
                                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" width="14" height="14"><path d="M9.88 9.88a3 3 0 1 0 4.24 4.24"/><path d="M10.73 5.08A10.43 10.43 0 0 1 12 5c7 0 10 7 10 7a13.16 13.16 0 0 1-1.67 2.68"/><path d="M6.61 6.61A13.526 13.526 0 0 0 2 12s3 7 10 7a9.74 9.74 0 0 0 5.39-1.61"/><line x1="2" y1="2" x2="22" y2="22"/></svg>
                                    <?php endif; ?>
                                </button>
                                <?php endif; ?>
                                <?php if (!empty($p['deletable'])): ?>
                                    <button type="button" class="btn-danger btn-sm delete-page-btn" data-slug="<?= htmlspecialchars($p['slug']) ?>"><?= htmlspecialchars(t('btn.delete')) ?></button>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </div>
</main>

<?php if (!empty($addable)): ?>
<dialog id="add-page-dialog">
    <form method="post" id="add-page-form">
        <h3><?= htmlspecialchars(t('add_page.title')) ?></h3>
        <?= csrf_field() ?>
        <label><?= htmlspecialchars(t('add_page.label')) ?></label>
        <input type="text" name="label" required autofocus>
        <label><?= htmlspecialchars(t('add_page.slug')) ?></label>
        <input type="text" name="slug" pattern="[a-z0-9-]+" placeholder="<?= htmlspecialchars(t('add_page.slug_placeholder')) ?>">
        <?php if (count($addable) === 1):
            $only = array_keys($addable)[0]; ?>
            <input type="hidden" name="template" value="<?= htmlspecialchars($only) ?>">
        <?php else: ?>
            <label><?= htmlspecialchars(t('add_page.template')) ?></label>
            <select name="template">
                <?php foreach ($addable as $k => $lbl): ?>
                    <option value="<?= htmlspecialchars($k) ?>"><?= htmlspecialchars($lbl) ?></option>
                <?php endforeach; ?>
            </select>
        <?php endif; ?>
        <div class="dialog-actions">
            <button type="button" class="btn-secondary" id="add-page-cancel"><?= htmlspecialchars(t('btn.cancel')) ?></button>
            <button type="submit" class="btn-primary"><?= htmlspecialchars(t('btn.create')) ?></button>
        </div>
        <p class="form-error" id="add-page-error" hidden></p>
    </form>
</dialog>
<?php endif; ?>

<script>
window.PANEL_CSRF  = <?= json_encode(csrf_token()) ?>;
window.BASE_URL    = <?= json_encode(BASE_URL) ?>;
window.ADMIN_URL   = <?= json_encode(ADMIN_URL) ?>;
window.PANEL_I18N  = <?= json_encode($jsI18n, JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) ?>;
</script>
<script src="<?= htmlspecialchars(ADMIN_URL . '/vendor/sortable.min.js') ?>" defer></script>
<script src="<?= htmlspecialchars(ADMIN_URL . '/assets/panel.js') ?>?v=<?= time() ?>" defer></script>
</body>
</html>
