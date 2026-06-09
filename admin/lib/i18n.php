<?php
// admin/lib/i18n.php
declare(strict_types=1);

require_once __DIR__ . '/bootstrap.php';

const I18N_LOCALES = ['pl', 'en', 'de'];
const I18N_DEFAULT = 'pl';

function available_locales(): array {
    return [
        'pl' => 'Polski',
        'en' => 'English',
        'de' => 'Deutsch',
    ];
}

function current_locale(): string {
    if (session_status() === PHP_SESSION_ACTIVE && !empty($_SESSION['_locale'])) {
        $sessionLoc = (string)$_SESSION['_locale'];
        if (in_array($sessionLoc, I18N_LOCALES, true)) return $sessionLoc;
    }
    if (!empty($_COOKIE['panel_locale'])) {
        $cookieLoc = (string)$_COOKIE['panel_locale'];
        if (in_array($cookieLoc, I18N_LOCALES, true)) return $cookieLoc;
    }
    $accept = (string)($_SERVER['HTTP_ACCEPT_LANGUAGE'] ?? '');
    foreach (preg_split('/[,;]/', $accept) ?: [] as $part) {
        $code = strtolower(substr(trim($part), 0, 2));
        if (in_array($code, I18N_LOCALES, true)) return $code;
    }
    return I18N_DEFAULT;
}

function set_locale(string $locale): bool {
    if (!in_array($locale, I18N_LOCALES, true)) return false;
    if (session_status() === PHP_SESSION_NONE) {
        @session_start();
    }
    $_SESSION['_locale'] = $locale;
    setcookie('panel_locale', $locale, [
        'expires'  => time() + 86400 * 365,
        'path'     => '/',
        'httponly' => true,
        'samesite' => 'Lax',
        'secure'   => !empty($_SERVER['HTTPS']),
    ]);
    return true;
}

function load_translations(string $locale): array {
    static $cache = [];
    if (isset($cache[$locale])) return $cache[$locale];
    $file = __DIR__ . '/i18n/' . $locale . '.php';
    if (!file_exists($file)) {
        $file = __DIR__ . '/i18n/' . I18N_DEFAULT . '.php';
    }
    $data = require $file;
    if (!is_array($data)) $data = [];
    return $cache[$locale] = $data;
}

function t(string $key, array $params = []): string {
    static $fallback = null;
    $locale = current_locale();
    $strings = load_translations($locale);
    if (!isset($strings[$key])) {
        if ($fallback === null) $fallback = load_translations(I18N_DEFAULT);
        $value = $strings[$key] ?? $fallback[$key] ?? $key;
    } else {
        $value = $strings[$key];
    }
    if (!empty($params)) {
        foreach ($params as $k => $v) {
            $value = str_replace('{' . $k . '}', (string)$v, $value);
        }
    }
    return $value;
}

function te(string $key, array $params = []): void {
    echo htmlspecialchars(t($key, $params), ENT_QUOTES, 'UTF-8');
}
