<?php
// admin/lib/Engine.php
declare(strict_types=1);

require_once __DIR__ . '/bootstrap.php';

/**
 * Helper for site templates to read content saved by the panel.
 *
 * Usage:
 *   require_once __DIR__ . '/admin/lib/Engine.php';
 *   $engine = new Engine(__DIR__ . '/admin/data');
 *   $page = $engine->loadPage('home');
 */
class Engine {
    private string $dataDir;
    private ?array $schema = null;
    private ?array $pages = null;
    private ?array $siteSettings = null;

    public function __construct(string $dataDir) {
        $this->dataDir = rtrim(str_replace('\\', '/', $dataDir), '/');
    }

    public function loadPage(string $slug): ?array {
        if (!preg_match('/^[a-z0-9-]+$/', $slug)) return null;
        $path = $this->dataDir . '/pages/' . $slug . '.json';
        if (!file_exists($path)) return null;
        $raw = @file_get_contents($path);
        if ($raw === false) return null;
        $data = json_decode($raw, true);
        return is_array($data) ? $data : null;
    }

    public function listPages(): array {
        if ($this->pages !== null) return $this->pages;
        $path = $this->dataDir . '/pages.json';
        if (!file_exists($path)) return $this->pages = [];
        $raw = @file_get_contents($path);
        $data = json_decode((string)$raw, true);
        return $this->pages = is_array($data) ? $data : [];
    }

    public function pageExists(string $slug): bool {
        foreach ($this->listPages() as $p) {
            if (($p['slug'] ?? null) === $slug) return true;
        }
        return false;
    }

    public function getTemplate(string $slug): ?string {
        foreach ($this->listPages() as $p) {
            if (($p['slug'] ?? null) === $slug) return (string)($p['template'] ?? '');
        }
        return null;
    }

    public function getPageMeta(string $slug): ?array {
        foreach ($this->listPages() as $p) {
            if (($p['slug'] ?? null) === $slug) return $p;
        }
        return null;
    }

    public function getSchema(): array {
        if ($this->schema !== null) return $this->schema;
        $path = $this->dataDir . '/schema.json';
        if (!file_exists($path)) return $this->schema = [];
        $raw = @file_get_contents($path);
        $data = json_decode((string)$raw, true);
        return $this->schema = is_array($data) ? $data : [];
    }

    public function getSiteSettings(): array {
        if ($this->siteSettings !== null) return $this->siteSettings;
        $path = $this->dataDir . '/site.json';
        if (!file_exists($path)) return $this->siteSettings = [];
        $raw = @file_get_contents($path);
        $data = json_decode((string)$raw, true);
        return $this->siteSettings = is_array($data) ? $data : [];
    }

    public function getSiteName(): string {
        $s = $this->getSiteSettings();
        if (!empty($s['name'])) return (string)$s['name'];
        return (string)($this->getSchema()['site']['name'] ?? '');
    }

    public function getFavicon(): string  { return (string)($this->getSiteSettings()['favicon']   ?? ''); }
    public function getOgImage(): string  { return (string)($this->getSiteSettings()['og_image']  ?? ''); }
    public function getAnalytics(): string { return (string)($this->getSiteSettings()['analytics'] ?? ''); }
    public function getCustomCss(): string { return (string)($this->getSiteSettings()['custom_css'] ?? ''); }

    /**
     * Returns pages suitable for a navigation menu (excludes home and pages flagged hidden).
     */
    public function navPages(): array {
        $out = [];
        foreach ($this->listPages() as $p) {
            if (($p['slug'] ?? '') === 'home') continue;
            if (!empty($p['hidden'])) continue;
            $out[] = $p;
        }
        return $out;
    }
}

/**
 * Helper to render the standard <head> additions (favicon, OG image, analytics)
 * inside any site template. Pass it your $engine instance + meta values.
 */
function engine_render_head(Engine $engine, string $metaTitle, string $metaDesc, string $pageOgImage = ''): void {
    $favicon  = $engine->getFavicon();
    $og       = $pageOgImage !== '' ? $pageOgImage : $engine->getOgImage();
    $analyics = $engine->getAnalytics();
    $url      = ($_SERVER['REQUEST_SCHEME'] ?? 'http') . '://' . ($_SERVER['HTTP_HOST'] ?? 'localhost') . ($_SERVER['REQUEST_URI'] ?? '/');

    if ($favicon !== '') {
        $faviconUrl = function_exists('url') ? url($favicon) : $favicon;
        echo '<link rel="icon" href="' . htmlspecialchars($faviconUrl, ENT_QUOTES, 'UTF-8') . '">' . "\n";
    }
    if ($og !== '') {
        $ogUrl = function_exists('url') ? url($og) : $og;
        // Make absolute if root-relative (Facebook needs absolute)
        if (str_starts_with($ogUrl, '/')) {
            $ogUrl = ($_SERVER['REQUEST_SCHEME'] ?? 'http') . '://' . ($_SERVER['HTTP_HOST'] ?? 'localhost') . $ogUrl;
        }
        echo '<meta property="og:image" content="' . htmlspecialchars($ogUrl, ENT_QUOTES, 'UTF-8') . '">' . "\n";
    }
    echo '<meta property="og:title" content="' . htmlspecialchars($metaTitle, ENT_QUOTES, 'UTF-8') . '">' . "\n";
    echo '<meta property="og:description" content="' . htmlspecialchars($metaDesc, ENT_QUOTES, 'UTF-8') . '">' . "\n";
    echo '<meta property="og:url" content="' . htmlspecialchars($url, ENT_QUOTES, 'UTF-8') . '">' . "\n";
    echo '<meta name="twitter:card" content="summary_large_image">' . "\n";
    if ($analyics !== '') {
        // Trusted: client/dev pasted it via panel; we render verbatim.
        echo "\n" . $analyics . "\n";
    }
    $customCss = $engine->getCustomCss();
    if ($customCss !== '') {
        echo '<style id="site-custom-css">' . $customCss . '</style>' . "\n";
    }
}
