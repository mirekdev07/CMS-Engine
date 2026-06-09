<?php
// templates/homepage.php — Studio Fryzur Aneta Proć
$siteName  = $engine->getSiteName();
$navPages  = $engine->navPages();
$home      = url('/') === '' ? '/' : url('/');
$metaTitle = trim((string)($page['meta_title'] ?? '')) ?: $siteName;
$metaDesc  = trim((string)($page['meta_description'] ?? '')) ?: (string)($page['hero_subtitle'] ?? '');

function emph(string $s): string {
    $escaped = htmlspecialchars($s, ENT_QUOTES, 'UTF-8');
    return preg_replace('/_(.+?)_/u', '<em>$1</em>', $escaped);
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
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Fraunces:ital,opsz,wght@0,9..144,300;0,9..144,400;0,9..144,500;1,9..144,300;1,9..144,400&family=Inter:wght@400;500;600&display=swap">
    <link rel="stylesheet" href="<?= htmlspecialchars(url('/style.css')) ?>">
</head>
<body>
<header class="site-header">
    <div class="site-header-inner">
        <a href="<?= htmlspecialchars($home) ?>" class="site-brand">
            <img src="<?= htmlspecialchars(url('/uploads/sf-logo.webp')) ?>" alt="" class="logo">
            <span class="site-brand-text">
                Aneta Proć
                <small>Studio Fryzur</small>
            </span>
        </a>
        <nav class="site-nav site-nav-desktop">
            <?php foreach ($navPages as $p): ?>
                <a href="<?= htmlspecialchars(url('/' . $p['slug'])) ?>"><?= htmlspecialchars($p['label'] ?? '') ?></a>
            <?php endforeach; ?>
            <?php if (!empty($page['cta_url']) && !empty($page['cta_text'])): ?>
                <a href="<?= htmlspecialchars(url($page['cta_url'])) ?>" class="cta"><?= htmlspecialchars($page['cta_text']) ?></a>
            <?php endif; ?>
        </nav>
        <button type="button" class="hamburger-btn" id="hamburger-btn" aria-label="Menu" aria-expanded="false" aria-controls="mobile-drawer">
            <span></span><span></span><span></span>
        </button>
    </div>
</header>

<div class="mobile-drawer-backdrop" id="mobile-drawer-backdrop" aria-hidden="true"></div>
<aside class="mobile-drawer" id="mobile-drawer" aria-hidden="true" aria-label="Menu nawigacji">
    <nav class="mobile-nav">
        <a href="<?= htmlspecialchars($home) ?>">Strona główna</a>
        <?php foreach ($navPages as $p): ?>
            <a href="<?= htmlspecialchars(url('/' . $p['slug'])) ?>"><?= htmlspecialchars($p['label'] ?? '') ?></a>
        <?php endforeach; ?>
        <?php if (!empty($page['cta_url']) && !empty($page['cta_text'])): ?>
            <a href="<?= htmlspecialchars(url($page['cta_url'])) ?>" class="cta"><?= htmlspecialchars($page['cta_text']) ?></a>
        <?php endif; ?>
    </nav>
</aside>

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
                <img src="<?= htmlspecialchars(url($page['hero_image'])) ?>" alt="<?= htmlspecialchars((string)($page['hero_image_alt'] ?? '')) ?>">
            <?php endif; ?>
        </div>
    </div>
</section>

<?php if (!empty($page['about_body'])): ?>
<section class="about">
    <div class="about-inner">
        <div class="reveal">
            <?php if (!empty($page['about_eyebrow'])): ?>
                <p class="section-eyebrow"><?= htmlspecialchars($page['about_eyebrow']) ?></p>
            <?php endif; ?>
            <h2 class="section-heading"><?= emph((string)($page['about_heading'] ?? '')) ?></h2>
            <div class="about-body"><?= $page['about_body'] ?></div>
        </div>
        <div class="about-image reveal reveal-delay-2">
            <?php if (!empty($page['about_image'])): ?>
                <img src="<?= htmlspecialchars(url($page['about_image'])) ?>" alt="<?= htmlspecialchars((string)($page['about_image_alt'] ?? '')) ?>">
            <?php endif; ?>
        </div>
    </div>
</section>
<?php endif; ?>

<?php if (!empty($page['services']) && is_array($page['services'])): ?>
<section class="services">
    <div class="services-inner">
        <header class="services-header reveal">
            <?php if (!empty($page['services_eyebrow'])): ?>
                <p class="section-eyebrow"><?= htmlspecialchars($page['services_eyebrow']) ?></p>
            <?php endif; ?>
            <h2 class="section-heading"><?= emph((string)($page['services_heading'] ?? '')) ?></h2>
            <?php if (!empty($page['services_intro'])): ?>
                <p><?= htmlspecialchars($page['services_intro']) ?></p>
            <?php endif; ?>
        </header>
        <div class="services-grid">
            <?php foreach ($page['services'] as $i => $svc): ?>
                <article class="service reveal reveal-delay-<?= ($i % 4) + 1 ?>">
                    <div class="service-icon"><?= htmlspecialchars($svc['icon_letter'] ?? mb_substr($svc['name'] ?? '?', 0, 1)) ?></div>
                    <h3><?= htmlspecialchars($svc['name'] ?? '') ?></h3>
                    <p><?= htmlspecialchars($svc['description'] ?? '') ?></p>
                </article>
            <?php endforeach; ?>
        </div>
    </div>
</section>
<?php endif; ?>

<?php if (!empty($page['gallery']) && is_array($page['gallery'])): ?>
<section class="gallery">
    <div class="gallery-inner">
        <header class="gallery-header reveal">
            <?php if (!empty($page['gallery_eyebrow'])): ?>
                <p class="section-eyebrow"><?= htmlspecialchars($page['gallery_eyebrow']) ?></p>
            <?php endif; ?>
            <h2 class="section-heading"><?= emph((string)($page['gallery_heading'] ?? '')) ?></h2>
            <?php if (!empty($page['gallery_intro'])): ?>
                <p><?= htmlspecialchars($page['gallery_intro']) ?></p>
            <?php endif; ?>
        </header>
        <div class="gallery-grid">
            <?php foreach ($page['gallery'] as $i => $item): ?>
                <figure class="gallery-item reveal reveal-delay-<?= ($i % 6) + 1 ?>">
                    <?php if (!empty($item['image'])): ?>
                        <img src="<?= htmlspecialchars(url($item['image'])) ?>" alt="<?= htmlspecialchars((string)($item['caption'] ?? '')) ?>" loading="lazy">
                    <?php endif; ?>
                    <?php if (!empty($item['caption'])): ?>
                        <figcaption class="caption"><?= htmlspecialchars($item['caption']) ?></figcaption>
                    <?php endif; ?>
                </figure>
            <?php endforeach; ?>
        </div>
    </div>
</section>
<?php endif; ?>

<?php if (!empty($page['testimonials']) && is_array($page['testimonials'])): ?>
<section class="testimonials">
    <div class="testimonials-inner">
        <header class="testimonials-header reveal">
            <h2 class="section-heading"><?= emph((string)($page['testimonials_heading'] ?? '')) ?></h2>
        </header>
        <div class="testimonials-grid">
            <?php foreach ($page['testimonials'] as $i => $t): ?>
                <article class="testimonial reveal reveal-delay-<?= ($i % 3) + 1 ?>">
                    <p class="testimonial-quote"><?= htmlspecialchars($t['quote'] ?? '') ?></p>
                    <p class="testimonial-author"><?= htmlspecialchars($t['author'] ?? '') ?></p>
                </article>
            <?php endforeach; ?>
        </div>
    </div>
</section>
<?php endif; ?>

<?php if (!empty($page['cta_banner_heading'])): ?>
<section class="cta-banner">
    <div class="cta-banner-inner reveal">
        <h2><?= htmlspecialchars($page['cta_banner_heading']) ?></h2>
        <?php if (!empty($page['cta_banner_text'])): ?>
            <p><?= htmlspecialchars($page['cta_banner_text']) ?></p>
        <?php endif; ?>
        <?php if (!empty($page['cta_banner_btn']) && !empty($page['cta_banner_url'])): ?>
            <a href="<?= htmlspecialchars(url($page['cta_banner_url'])) ?>" class="btn btn-primary">
                <?= htmlspecialchars($page['cta_banner_btn']) ?>
                <span class="arrow" aria-hidden="true">→</span>
            </a>
        <?php endif; ?>
    </div>
</section>
<?php endif; ?>

<footer class="site-footer">
    <div class="site-footer-inner">
        <div>
            <div class="brand"><?= htmlspecialchars($siteName) ?></div>
            <p>Profesjonalny salon fryzjerski w sercu Gdyni. Strzyżenia, koloryzacja, regeneracja Olaplex, upięcia ślubne. Wella · L'Oréal Professionnel · Olaplex.</p>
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
                <li>ul. Świętojańska 45/3</li>
                <li>81-393 Gdynia</li>
                <li><a href="tel:+48600100200">+48 600 100 200</a></li>
                <li><a href="mailto:kontakt@studioaneta.pl">kontakt@studioaneta.pl</a></li>
            </ul>
        </div>
    </div>
    <div class="site-footer-bottom">
        © <?= date('Y') ?> <?= htmlspecialchars($siteName) ?>. Wszystkie prawa zastrzeżone.
    </div>
</footer>

<script src="<?= htmlspecialchars(url('/animate.js')) ?>" defer></script>
</body>
</html>
