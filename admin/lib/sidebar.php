<?php
// admin/lib/sidebar.php — shared sidebar partial.
// Caller must define before include:
//   $activeSection: 'pages'|'media'|'settings'|'account'|'editor'
//   $activeSlug:    string|null  (slug of current page in editor)
//   $sidebarPages:  array        (storage_load_pages() output) — required when $activeSection in {'pages','editor'}

declare(strict_types=1);

require_once __DIR__ . '/auth.php';
require_once __DIR__ . '/schema.php';
require_once __DIR__ . '/site-settings.php';
require_once __DIR__ . '/storage.php';

$activeSection = $activeSection ?? 'pages';
$activeSlug    = $activeSlug    ?? null;
$sidebarPages  = $sidebarPages  ?? [];

$siteName    = engine_site_name();
$siteInitial = mb_strtoupper(mb_substr($siteName, 0, 1) ?: 'P');
$unreadMessages = storage_messages_unread_count();
?>
<aside class="sidebar">
    <a href="<?= htmlspecialchars(ADMIN_URL . '/dashboard') ?>" class="sidebar-brand">
        <span class="mark"><?= htmlspecialchars($siteInitial) ?></span>
        <?= htmlspecialchars($siteName) ?>
    </a>

    <form class="sidebar-search" id="sidebar-search-form" autocomplete="off">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="search-icon"><circle cx="11" cy="11" r="7"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
        <input type="search" id="sidebar-search-input" placeholder="<?= htmlspecialchars(t('nav.search_placeholder')) ?>">
    </form>

    <a href="<?= htmlspecialchars(url('/') ?: '/') ?>" target="_blank" rel="noopener" class="nav-item view-site-link" title="<?= htmlspecialchars(t('nav.view_site')) ?>">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M18 13v6a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h6"/><polyline points="15 3 21 3 21 9"/><line x1="10" y1="14" x2="21" y2="3"/></svg>
        <?= htmlspecialchars(t('nav.view_site')) ?>
    </a>

    <div class="sidebar-section-label"><?= htmlspecialchars(t('nav.section_main')) ?></div>
    <nav class="sidebar-nav">
        <a href="<?= htmlspecialchars(ADMIN_URL . '/dashboard') ?>" class="nav-item<?= in_array($activeSection, ['pages', 'editor'], true) ? ' active' : '' ?>">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/></svg>
            <?= htmlspecialchars(t('nav.dashboard')) ?>
        </a>
        <?php if ($activeSection === 'editor' && !empty($sidebarPages)): ?>
            <?php foreach ($sidebarPages as $p):
                $isActive = ($p['slug'] ?? '') === $activeSlug;
                $hidden = !empty($p['hidden']);
            ?>
                <a href="<?= htmlspecialchars(ADMIN_URL . '/editor?slug=' . urlencode($p['slug'])) ?>" class="nav-item nav-sub<?= $isActive ? ' active' : '' ?>">
                    <span class="nav-bullet"<?= $hidden ? ' style="opacity:.4"' : '' ?>>•</span>
                    <span><?= htmlspecialchars($p['label'] ?? $p['slug']) ?></span>
                </a>
            <?php endforeach; ?>
        <?php endif; ?>
        <a href="<?= htmlspecialchars(ADMIN_URL . '/media') ?>" class="nav-item<?= $activeSection === 'media' ? ' active' : '' ?>">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="3" width="18" height="18" rx="2"/><circle cx="8.5" cy="8.5" r="1.5"/><polyline points="21 15 16 10 5 21"/></svg>
            <?= htmlspecialchars(t('nav.media')) ?>
        </a>
        <a href="<?= htmlspecialchars(ADMIN_URL . '/messages') ?>" class="nav-item<?= $activeSection === 'messages' ? ' active' : '' ?>">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"/><polyline points="22,6 12,13 2,6"/></svg>
            <?= htmlspecialchars(t('nav.messages')) ?>
            <?php if ($unreadMessages > 0): ?>
                <span class="nav-badge"><?= $unreadMessages ?></span>
            <?php endif; ?>
        </a>
        <a href="<?= htmlspecialchars(ADMIN_URL . '/settings') ?>" class="nav-item<?= $activeSection === 'settings' ? ' active' : '' ?>">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="3"/><path d="M19.4 15a1.65 1.65 0 0 0 .33 1.82l.06.06a2 2 0 0 1 0 2.83 2 2 0 0 1-2.83 0l-.06-.06a1.65 1.65 0 0 0-1.82-.33 1.65 1.65 0 0 0-1 1.51V21a2 2 0 0 1-4 0v-.09A1.65 1.65 0 0 0 9 19.4a1.65 1.65 0 0 0-1.82.33l-.06.06a2 2 0 0 1-2.83 0 2 2 0 0 1 0-2.83l.06-.06a1.65 1.65 0 0 0 .33-1.82 1.65 1.65 0 0 0-1.51-1H3a2 2 0 0 1 0-4h.09A1.65 1.65 0 0 0 4.6 9a1.65 1.65 0 0 0-.33-1.82l-.06-.06a2 2 0 0 1 0-2.83 2 2 0 0 1 2.83 0l.06.06a1.65 1.65 0 0 0 1.82.33H9a1.65 1.65 0 0 0 1-1.51V3a2 2 0 0 1 4 0v.09a1.65 1.65 0 0 0 1 1.51 1.65 1.65 0 0 0 1.82-.33l.06-.06a2 2 0 0 1 2.83 0 2 2 0 0 1 0 2.83l-.06.06a1.65 1.65 0 0 0-.33 1.82V9a1.65 1.65 0 0 0 1.51 1H21a2 2 0 0 1 0 4h-.09a1.65 1.65 0 0 0-1.51 1z"/></svg>
            <?= htmlspecialchars(t('nav.settings')) ?>
        </a>
    </nav>

    <div class="sidebar-section-label"><?= htmlspecialchars(t('nav.section_account')) ?></div>
    <nav class="sidebar-nav">
        <a href="<?= htmlspecialchars(ADMIN_URL . '/account') ?>" class="nav-item<?= $activeSection === 'account' ? ' active' : '' ?>">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="7" r="4"/><path d="M5.5 21a6.5 6.5 0 0 1 13 0"/></svg>
            <?= htmlspecialchars(t('nav.account')) ?>
        </a>
    </nav>

    <div class="sidebar-footer">
        <div class="lang-switcher">
            <?php foreach (available_locales() as $code => $name): ?>
                <button type="button" data-locale="<?= htmlspecialchars($code) ?>" class="lang-btn<?= current_locale() === $code ? ' active' : '' ?>"><?= strtoupper($code) ?></button>
            <?php endforeach; ?>
        </div>
        <a href="<?= htmlspecialchars(ADMIN_URL . '/logout') ?>" class="nav-item danger">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/><polyline points="16 17 21 12 16 7"/><line x1="21" y1="12" x2="9" y2="12"/></svg>
            <?= htmlspecialchars(t('btn.logout')) ?>
        </a>
    </div>
</aside>

<!-- Universal search dialog -->
<dialog id="search-dialog">
    <h3><?= htmlspecialchars(t('search.heading')) ?></h3>
    <div id="search-dialog-results" class="search-results"></div>
    <div class="dialog-actions">
        <button type="button" class="btn-secondary" id="search-dialog-close"><?= htmlspecialchars(t('btn.cancel')) ?></button>
    </div>
</dialog>

<!-- Keyboard shortcuts dialog -->
<dialog id="shortcuts-dialog">
    <h3><?= htmlspecialchars(t('shortcuts.heading')) ?></h3>
    <table class="shortcuts-table">
        <tr><td><kbd>Ctrl</kbd> + <kbd>P</kbd></td><td><?= htmlspecialchars(t('shortcuts.preview')) ?></td></tr>
        <tr><td><kbd>Ctrl</kbd> + <kbd>/</kbd></td><td><?= htmlspecialchars(t('shortcuts.help')) ?></td></tr>
        <tr><td><kbd>Esc</kbd></td><td><?= htmlspecialchars(t('shortcuts.close')) ?></td></tr>
    </table>
    <div class="dialog-actions">
        <button type="button" class="btn-secondary" id="shortcuts-close"><?= htmlspecialchars(t('btn.cancel')) ?></button>
    </div>
</dialog>

<!-- Image lightbox dialog -->
<dialog id="lightbox-dialog" class="lightbox-dialog">
    <button type="button" class="lightbox-close" id="lightbox-close" aria-label="<?= htmlspecialchars(t('image.zoom_close')) ?>">×</button>
    <img id="lightbox-image" alt="">
</dialog>

<!-- Internal link picker -->
<dialog id="link-picker-dialog">
    <h3><?= htmlspecialchars(t('editor.link_pick_btn')) ?></h3>
    <div id="link-picker-list" class="link-picker-list"></div>
    <div class="dialog-actions">
        <button type="button" class="btn-secondary" id="link-picker-cancel"><?= htmlspecialchars(t('btn.cancel')) ?></button>
    </div>
</dialog>
