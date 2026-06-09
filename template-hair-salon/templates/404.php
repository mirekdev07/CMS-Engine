<?php
$siteName = $engine->getSiteName();
$home = url('/') === '' ? '/' : url('/');
?>
<!DOCTYPE html>
<html lang="pl">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>404 · <?= htmlspecialchars($siteName, ENT_QUOTES, 'UTF-8') ?></title>
    <?php engine_render_head($engine, '404 · ' . $siteName, ''); ?>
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
        <nav class="site-nav">
            <a href="<?= htmlspecialchars($home) ?>" class="cta">Strona główna</a>
        </nav>
    </div>
</header>
<main class="notfound">
    <div class="code">404</div>
    <h1>Strona nie znaleziona</h1>
    <p>Strona, której szukasz, nie istnieje albo została przeniesiona.</p>
    <a href="<?= htmlspecialchars($home) ?>" class="btn btn-primary">
        Wróć na stronę główną
        <span class="arrow" aria-hidden="true">→</span>
    </a>
</main>
</body>
</html>
