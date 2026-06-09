<?php
// templates/homepage.php — ModuloHaus
$siteName  = $engine->getSiteName();
$navPages  = $engine->navPages();
$home      = url('/') === '' ? '/' : url('/');
$metaTitle = trim((string)($page['meta_title'] ?? '')) ?: $siteName;
$metaDesc  = trim((string)($page['meta_description'] ?? '')) ?: (string)($page['hero_subtitle'] ?? '');

/** Replace _italic_ markers in headline with <em>italic</em> */
function emph(string $s): string {
    $escaped = htmlspecialchars($s, ENT_QUOTES, 'UTF-8');
    return preg_replace('/_(.+?)_/u', '<em>$1</em>', $escaped);
}

/** Parse "250+" → ['250', '+']; "25 lat" → ['25', ' lat']; "abc" → ['', 'abc']. */
function split_stat(string $s): array {
    if (preg_match('/^(\d+)(.*)$/u', $s, $m)) {
        return [$m[1], $m[2]];
    }
    return ['', $s];
}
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
            <?php if (!empty($page['cta_url']) && !empty($page['cta_text'])): ?>
                <a href="<?= htmlspecialchars(url($page['cta_url'])) ?>" class="cta"><?= htmlspecialchars($page['cta_text']) ?></a>
            <?php endif; ?>
        </nav>
    </div>
</header>

<section class="hero">
    <div class="hero-inner">
        <div class="hero-text">
            <?php if (!empty($page['hero_eyebrow'])): ?>
                <span class="hero-eyebrow"><?= htmlspecialchars($page['hero_eyebrow']) ?></span>
            <?php endif; ?>
            <h1><?= emph((string)($page['hero_headline'] ?? '')) ?></h1>
            <?php if (!empty($page['hero_subtitle'])): ?>
                <p class="subtitle"><?= htmlspecialchars($page['hero_subtitle']) ?></p>
            <?php endif; ?>
            <?php if (!empty($page['cta_text']) && !empty($page['cta_url'])): ?>
                <div class="hero-cta-row">
                    <a href="<?= htmlspecialchars(url($page['cta_url'])) ?>" class="btn btn-primary">
                        <?= htmlspecialchars($page['cta_text']) ?>
                        <span class="arrow" aria-hidden="true">→</span>
                    </a>
                    <?php if ($navPages): $first = $navPages[0]; ?>
                        <a href="<?= htmlspecialchars(url('/' . $first['slug'])) ?>" class="btn btn-ghost"><?= htmlspecialchars($first['label']) ?></a>
                    <?php endif; ?>
                </div>
            <?php endif; ?>
        </div>
        <div class="hero-visual">
            <?php if (!empty($page['hero_image'])): ?>
                <img src="<?= htmlspecialchars(url($page['hero_image'])) ?>" alt="">
            <?php else: ?>
                <div class="hero-visual-placeholder"></div>
            <?php endif; ?>
            <div class="badge">
                <span><?= date('Y') ?> · ModuloHaus</span>
                <span>v.<?= date('y.m') ?></span>
            </div>
        </div>
    </div>
</section>

<?php if (!empty($page['stats']) && is_array($page['stats'])): ?>
<section class="stats">
    <div class="stats-inner">
        <?php foreach ($page['stats'] as $stat):
            [$num, $rest] = split_stat((string)($stat['value'] ?? ''));
        ?>
            <div class="stat reveal">
                <div class="stat-value">
                    <?php if ($num !== ''): ?>
                        <span data-counter="<?= htmlspecialchars($num) ?>" data-suffix="<?= htmlspecialchars($rest) ?>"><?= htmlspecialchars($num . $rest) ?></span>
                    <?php else: ?>
                        <span><?= htmlspecialchars($rest) ?></span>
                    <?php endif; ?>
                </div>
                <div class="stat-label"><?= htmlspecialchars($stat['label'] ?? '') ?></div>
            </div>
        <?php endforeach; ?>
    </div>
</section>
<?php endif; ?>

<?php if (!empty($page['projects']) && is_array($page['projects'])): ?>
<section class="projects">
    <div class="projects-inner">
        <header class="projects-header reveal">
            <?php if (!empty($page['projects_eyebrow'])): ?>
                <p class="section-eyebrow"><?= htmlspecialchars($page['projects_eyebrow']) ?></p>
            <?php endif; ?>
            <h2 class="section-heading"><?= emph((string)($page['projects_heading'] ?? '')) ?></h2>
            <?php if (!empty($page['projects_intro'])): ?>
                <p><?= htmlspecialchars($page['projects_intro']) ?></p>
            <?php endif; ?>
        </header>
        <div class="projects-grid">
            <?php foreach ($page['projects'] as $i => $proj): ?>
                <article class="project reveal reveal-delay-<?= ($i % 3) + 1 ?>">
                    <div class="project-image">
                        <?php if (!empty($proj['image'])): ?>
                            <img src="<?= htmlspecialchars(url($proj['image'])) ?>" alt="">
                        <?php else: ?>
                            <div class="project-image-placeholder"></div>
                        <?php endif; ?>
                    </div>
                    <div class="project-body">
                        <div class="project-meta">
                            <span><?= htmlspecialchars($proj['area'] ?? '') ?></span>
                            <span class="price"><?= htmlspecialchars($proj['price_from'] ?? '') ?></span>
                        </div>
                        <h3><?= htmlspecialchars($proj['name'] ?? '') ?></h3>
                        <p><?= htmlspecialchars($proj['description'] ?? '') ?></p>
                    </div>
                </article>
            <?php endforeach; ?>
        </div>
    </div>
</section>
<?php endif; ?>

<?php if (!empty($page['process']) && is_array($page['process'])): ?>
<section class="process">
    <div class="process-inner">
        <header class="process-header reveal">
            <?php if (!empty($page['process_eyebrow'])): ?>
                <p class="section-eyebrow"><?= htmlspecialchars($page['process_eyebrow']) ?></p>
            <?php endif; ?>
            <h2 class="section-heading"><?= emph((string)($page['process_heading'] ?? '')) ?></h2>
            <?php if (!empty($page['process_intro'])): ?>
                <p><?= htmlspecialchars($page['process_intro']) ?></p>
            <?php endif; ?>
        </header>
        <ol class="process-list">
            <?php foreach ($page['process'] as $i => $step): ?>
                <li class="process-step reveal reveal-delay-<?= ($i % 4) + 1 ?>">
                    <span class="process-step-num"><?= sprintf('%02d', $i + 1) ?></span>
                    <div>
                        <h3><?= htmlspecialchars($step['title'] ?? '') ?></h3>
                        <p><?= htmlspecialchars($step['description'] ?? '') ?></p>
                    </div>
                </li>
            <?php endforeach; ?>
        </ol>
    </div>
</section>
<?php endif; ?>

<?php if (!empty($page['about_body'])): ?>
<section class="about">
    <div class="about-inner reveal">
        <?php if (!empty($page['about_eyebrow'])): ?>
            <p class="section-eyebrow"><?= htmlspecialchars($page['about_eyebrow']) ?></p>
        <?php endif; ?>
        <h2 class="section-heading"><?= emph((string)($page['about_heading'] ?? '')) ?></h2>
        <div class="about-body"><?= $page['about_body'] ?></div>
    </div>
</section>
<?php endif; ?>

<?php if (!empty($page['cta_text']) && !empty($page['cta_url'])): ?>
<section class="cta-banner">
    <div class="cta-banner-inner reveal">
        <h2>Twój dom czeka. Postaw pierwszy krok.</h2>
        <p>Bezpłatna konsultacja, wycena w 48 godzin. Bez zobowiązań.</p>
        <a href="<?= htmlspecialchars(url($page['cta_url'])) ?>" class="btn btn-primary">
            <?= htmlspecialchars($page['cta_text']) ?>
            <span class="arrow" aria-hidden="true">→</span>
        </a>
    </div>
</section>
<?php endif; ?>

<footer class="site-footer">
    <div class="site-footer-inner">
        <div>
            <div class="brand"><span class="mark"></span><?= htmlspecialchars($siteName) ?></div>
            <p>Domy modułowe nowej generacji. Szwedzka technologia, polskie wykonanie. Klasa energetyczna A+, gwarancja 25 lat.</p>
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
