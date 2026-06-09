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
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Space+Grotesk:wght@300;500;600;700&family=Inter:wght@400;500;600&family=JetBrains+Mono:wght@400;500&display=swap">
    <link rel="stylesheet" href="<?= htmlspecialchars(url('/style.css')) ?>">
</head>
<body>
<header class="site-header">
    <div class="site-header-inner">
        <a href="<?= htmlspecialchars($home) ?>" class="site-brand"><span class="mark"></span><?= htmlspecialchars($siteName) ?></a>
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
