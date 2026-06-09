<?php
// templates/subpage.php — universal salon subpage with optional pricing table + booking form
$siteName  = $engine->getSiteName();
$navPages  = $engine->navPages();
$pageTitle = (string)($page['title'] ?? ($meta['label'] ?? ''));
$home      = url('/') === '' ? '/' : url('/');
$metaTitle = trim((string)($page['meta_title'] ?? '')) ?: ($pageTitle . ' · ' . $siteName);
$metaDesc  = trim((string)($page['meta_description'] ?? '')) ?: (string)($page['intro'] ?? '');
$pricing   = isset($page['pricing']) && is_array($page['pricing']) ? $page['pricing'] : [];
$showBooking = mb_strtolower(trim((string)($page['show_booking_form'] ?? ''))) === 'tak';
$embedUrl  = trim((string)($page['embed_url'] ?? ''));

function sf_emph(string $s): string {
    $escaped = htmlspecialchars($s, ENT_QUOTES, 'UTF-8');
    return preg_replace('/_(.+?)_/u', '<em>$1</em>', $escaped);
}

function sf_embed_html(string $url): string {
    if (preg_match('#(?:youtube\.com/watch\?v=|youtu\.be/|youtube\.com/embed/)([\w-]{11})#', $url, $m)) {
        return '<div class="embed-frame"><iframe src="https://www.youtube.com/embed/' . $m[1] . '" allowfullscreen frameborder="0"></iframe></div>';
    }
    if (preg_match('#vimeo\.com/(?:video/)?(\d+)#', $url, $m)) {
        return '<div class="embed-frame"><iframe src="https://player.vimeo.com/video/' . $m[1] . '" allowfullscreen frameborder="0"></iframe></div>';
    }
    if (preg_match('#google\.[a-z.]+/maps|maps\.google\.[a-z.]+|maps\.app\.goo\.gl#i', $url)) {
        return '<div class="embed-frame"><iframe src="' . htmlspecialchars($url, ENT_QUOTES, 'UTF-8') . '" allowfullscreen frameborder="0"></iframe></div>';
    }
    return '';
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
            <a href="<?= htmlspecialchars(url('/rezerwacja')) ?>" class="cta">Zarezerwuj wizytę</a>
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
        <a href="<?= htmlspecialchars(url('/rezerwacja')) ?>" class="cta">Zarezerwuj wizytę</a>
    </nav>
</aside>

<section class="subpage-hero">
    <div class="subpage-hero-inner">
        <p class="section-eyebrow"><?= htmlspecialchars($meta['label'] ?? 'Podstrona') ?></p>
        <h1><?= sf_emph($pageTitle) ?></h1>
        <?php if (!empty($page['intro'])): ?>
            <p class="intro"><?= htmlspecialchars($page['intro']) ?></p>
        <?php endif; ?>
        <?php if (!empty($page['hero_image'])): ?>
            <img class="hero-image reveal" src="<?= htmlspecialchars(url($page['hero_image'])) ?>" alt="<?= htmlspecialchars((string)($page['hero_image_alt'] ?? '')) ?>">
        <?php endif; ?>
    </div>
</section>

<?php if (!empty($page['body'])): ?>
    <section class="subpage-body reveal"><?= $page['body'] ?></section>
<?php endif; ?>

<?php if ($pricing): ?>
<section class="pricing-table-wrap reveal">
    <table class="pricing-table">
        <tbody>
        <?php foreach ($pricing as $row): ?>
            <tr>
                <td><?= htmlspecialchars($row['name'] ?? '') ?></td>
                <td><?= htmlspecialchars($row['duration'] ?? '') ?></td>
                <td><?= htmlspecialchars($row['price'] ?? '') ?></td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
</section>
<?php endif; ?>

<?php if ($embedUrl !== ''):
    $embed = sf_embed_html($embedUrl);
    if ($embed): ?>
    <section class="subpage-body reveal" style="margin-top:0;padding-top:0;">
        <?= $embed ?>
    </section>
<?php endif; endif; ?>

<?php if ($showBooking): ?>
<section class="booking-form-wrap reveal">
    <form class="booking-form" method="post" action="<?= htmlspecialchars(url('/admin/api/submit-message')) ?>">
        <input type="hidden" name="_page" value="<?= htmlspecialchars($meta['slug'] ?? '') ?>">
        <input type="hidden" name="_t" value="<?= time() ?>">
        <div class="bf-honeypot" aria-hidden="true"><label>Leave empty<input type="text" name="_hp" tabindex="-1" autocomplete="off"></label></div>

        <h2>Rezerwacja online</h2>

        <div class="bf-row">
            <label>Imię i nazwisko *<input type="text" name="name" required></label>
            <label>Telefon *<input type="tel" name="phone" required></label>
        </div>
        <label>E-mail<input type="email" name="email"></label>

        <label>Usługa
            <select name="service">
                <option value="">— wybierz usługę —</option>
                <option value="Strzyżenie damskie">Strzyżenie damskie</option>
                <option value="Strzyżenie męskie">Strzyżenie męskie</option>
                <option value="Koloryzacja jednolita">Koloryzacja jednolita</option>
                <option value="Refleksy / pasemka">Refleksy / pasemka</option>
                <option value="Balayage / ombre">Balayage / ombre</option>
                <option value="Regeneracja Olaplex">Regeneracja Olaplex</option>
                <option value="Upięcie ślubne">Upięcie ślubne</option>
                <option value="Inna — opisz w wiadomości">Inna — opisz w wiadomości</option>
            </select>
        </label>

        <label>Preferowany termin<input type="date" name="preferred_date"></label>

        <label>Dodatkowe informacje<textarea name="message" rows="4" placeholder="Długość włosów, oczekiwany efekt, alergie, godzina dnia, itp."></textarea></label>

        <div class="bf-actions">
            <button type="submit" class="btn btn-primary">Wyślij rezerwację<span class="arrow" aria-hidden="true">→</span></button>
            <span class="bf-status" data-bf-status></span>
        </div>
    </form>
</section>
<?php endif; ?>

<footer class="site-footer">
    <div class="site-footer-inner">
        <div>
            <div class="brand"><?= htmlspecialchars($siteName) ?></div>
            <p>Profesjonalny salon fryzjerski w sercu Gdyni. Wella · L'Oréal Professionnel · Olaplex.</p>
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
