<?php
// admin/lib/sanitize.php
declare(strict_types=1);

function sanitize_richtext(string $html): string {
    require_once dirname(__DIR__) . '/vendor/htmlpurifier/library/HTMLPurifier.auto.php';
    static $purifier = null;
    if ($purifier === null) {
        $cfg = HTMLPurifier_Config::createDefault();
        $cfg->set('Cache.DefinitionImpl', null);
        $cfg->set('HTML.Allowed',
            'p,br,strong,em,u,a[href|target|rel],ul,ol,li,h2,h3,blockquote');
        $cfg->set('Attr.AllowedFrameTargets', ['_blank']);
        $cfg->set('AutoFormat.AutoParagraph', false);
        $cfg->set('Core.Encoding', 'UTF-8');
        $cfg->set('HTML.TargetBlank', true);
        $cfg->set('HTML.Nofollow', true);
        $purifier = new HTMLPurifier($cfg);
    }
    return $purifier->purify($html);
}

function sanitize_url(string $url): ?string {
    $url = trim($url);
    if ($url === '') return '';
    if (str_starts_with($url, '/') && !str_starts_with($url, '//')) {
        return $url;
    }
    $parts = parse_url($url);
    if (!$parts || !isset($parts['scheme'])) return null;
    if (!in_array($parts['scheme'], ['http', 'https', 'mailto', 'tel'], true)) return null;
    return $url;
}
