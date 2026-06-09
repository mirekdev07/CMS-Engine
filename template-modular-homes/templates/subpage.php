<?php
// templates/subpage.php — ModuloHaus subpage
$siteName  = $engine->getSiteName();
$navPages  = $engine->navPages();
$pageTitle = (string)($page['title'] ?? ($meta['label'] ?? ''));
$home      = url('/') === '' ? '/' : url('/');
$metaTitle = trim((string)($page['meta_title'] ?? '')) ?: ($pageTitle . ' · ' . $siteName);
$metaDesc  = trim((string)($page['meta_description'] ?? '')) ?: (string)($page['intro'] ?? '');
?>
<!DOCTYPE html>
<html lang="pl">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= htmlspecialchars($metaTitle, ENT_QUOTES, 'UTF-8') ?></title>
    <meta name="description" content="<?= htmlspecialchars($metaDesc, ENT_QUOTES, 'UTF-8') ?>">
    <?php engine_render_head($engine, $metaTitle, $metaDesc, (string)($page['hero_image'] ?? '')); ?>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Space+Grotesk:wght@300;500;600;700&family=Inter:wght@400;500;600&family=JetBrains+Mono:wght@400;500&display=swap">
    <link rel="stylesheet" href="<?= htmlspecialchars(url('/style.css')) ?>">
</head>
<body>
<header class="site-header">
    <div class="site-header-inner">
        <a href="<?= htmlspecialchars($home) ?>" class="site-brand"><span class="mark"></span><?= htmlspecialchars($siteName) ?></a>
        <nav class="site-nav">
            <?php foreach ($navPages as $p): ?>
                <a href="<?= htmlspecialchars(url('/' . $p['slug'])) ?>"><?= htmlspecialchars($p['label'] ?? '') ?></a>
            <?php endforeach; ?>
            <a href="<?= htmlspecialchars($home) ?>" class="cta">Strona główna</a>
        </nav>
    </div>
</header>

<section class="subpage-hero">
    <div class="subpage-hero-inner">
        <p class="section-eyebrow"><?= htmlspecialchars($meta['label'] ?? 'Podstrona') ?></p>
        <h1><?= htmlspecialchars($pageTitle) ?></h1>
        <?php if (!empty($page['intro'])): ?>
            <p class="intro"><?= htmlspecialchars($page['intro']) ?></p>
        <?php endif; ?>
        <?php if (!empty($page['hero_image'])): ?>
            <img class="hero-image reveal" src="<?= htmlspecialchars(url($page['hero_image'])) ?>" alt="">
        <?php endif; ?>
    </div>
</section>

<?php if (!empty($page['body'])): ?>
    <section class="subpage-body reveal"><?= $page['body'] ?></section>
<?php endif; ?>

<footer class="site-footer">
    <div class="site-footer-inner">
        <div>
            <div class="brand"><span class="mark"></span><?= htmlspecialchars($siteName) ?></div>
            <p>Domy modułowe nowej generacji. Szwedzka technologia, polskie wykonanie.</p>
        </div>
        <div>
            <h4>Strony</h4>
            <ul>
                <li><a href="<?= htmlspecialchars($home) ?>">Strona główna</a></li>
                <?php foreach ($navPages as $p): ?>
                    <li><a href="<?= htmlspecialchars(url('/' . $p['slug'])) ?>"><?= htmlspecialchars($p['label']) ?></a></li>
                <?php endforeach; ?>
            </ul>
        </div>
        <div>
            <h4>Kontakt</h4>
            <ul>
                <li>ul. Szosa Lubicka 90</li>
                <li>87-100 Toruń</li>
                <li><a href="tel:+48566100100">+48 56 610 01 00</a></li>
                <li><a href="mailto:kontakt@modulohaus.pl">kontakt@modulohaus.pl</a></li>
            </ul>
        </div>
    </div>
    <div class="site-footer-bottom">
        © <?= date('Y') ?> <?= htmlspecialchars($siteName) ?>. All rights reserved.
    </div>
</footer>

<script src="<?= htmlspecialchars(url('/animate.js')) ?>" defer></script>
</body>
</html>
