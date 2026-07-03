<?php
declare(strict_types=1);

/**
 * TravelKit SR — Application configuration.
 * Loads .env if present; otherwise falls back to safe defaults.
 * NEVER commit real credentials — .env is gitignored.
 */

// ---------------------------------------------------------------------
// 1. Minimal .env loader (no Composer dependency in Phase 1)
// ---------------------------------------------------------------------
function tksr_load_env(string $path): void {
    if (!is_readable($path)) return;
    foreach (file($path, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES) as $line) {
        $line = trim($line);
        if ($line === '' || str_starts_with($line, '#')) continue;
        if (!str_contains($line, '=')) continue;
        [$key, $value] = array_map('trim', explode('=', $line, 2));
        $value = trim($value, "\"'");
        if (!array_key_exists($key, $_ENV)) {
            $_ENV[$key] = $value;
            putenv("{$key}={$value}");
        }
    }
}

tksr_load_env(dirname(__DIR__) . '/.env');

function tksr_env(string $key, string $default = ''): string {
    $val = $_ENV[$key] ?? getenv($key);
    return ($val === false || $val === '' || $val === null) ? $default : (string)$val;
}

// ---------------------------------------------------------------------
// 2. Site identity
// ---------------------------------------------------------------------
define('TKSR_SITE_NAME',   tksr_env('APP_NAME',    'TravelKit SR'));
define('TKSR_LEGAL_NAME',  tksr_env('COMPANY_LEGAL_NAME', 'TravelKitSR Ltd'));
define('TKSR_TAGLINE',     'Suriname Entry Fee eenvoudig geregeld');

// If APP_URL isn't set in .env, auto-detect from the current request so local
// dev works out of the box. Production must set APP_URL in .env to override.
$tksrDefaultUrl = 'https://travelkitsr.nl';
if (!empty($_SERVER['HTTP_HOST'])) {
    $scheme = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https' : 'http';
    $tksrDefaultUrl = $scheme . '://' . $_SERVER['HTTP_HOST'];
}
define('TKSR_SITE_URL', rtrim(tksr_env('APP_URL', $tksrDefaultUrl), '/'));
unset($tksrDefaultUrl);
define('TKSR_LOCALE',      tksr_env('APP_LOCALE',  'nl_NL'));
define('TKSR_LANGUAGE',    'nl');
define('TKSR_COUNTRY',     'NL');
define('TKSR_TIMEZONE',    tksr_env('APP_TIMEZONE', 'Europe/Amsterdam'));
define('TKSR_CURRENCY',    'EUR');
define('TKSR_PRICE',       59);   // Suriname Entry Fee — service price (EUR)

date_default_timezone_set(TKSR_TIMEZONE);

// ---------------------------------------------------------------------
// 3. Contact channels
// ---------------------------------------------------------------------
define('TKSR_EMAIL',           tksr_env('COMPANY_EMAIL',    'info@travelkitsr.nl'));
define('TKSR_PHONE',           tksr_env('COMPANY_PHONE',    ''));
define('TKSR_WHATSAPP_NUMBER', tksr_env('WHATSAPP_NUMBER',  '31612345678'));
define('TKSR_WHATSAPP_MSG',    tksr_env('WHATSAPP_DEFAULT_MSG',
    'Hallo, ik heb een vraag over mijn Suriname Entry Fee aanvraag.'));

// ---------------------------------------------------------------------
// 4. Company / legal
// ---------------------------------------------------------------------
define('TKSR_ADDRESS', tksr_env('COMPANY_ADDRESS', ''));
define('TKSR_KVK',     tksr_env('COMPANY_KVK', ''));
define('TKSR_VAT',     tksr_env('COMPANY_VAT', ''));

// ---------------------------------------------------------------------
// 5. Marketing / analytics (fill via .env in production)
// ---------------------------------------------------------------------
define('TKSR_GA4_ID',                 tksr_env('GA4_MEASUREMENT_ID', ''));
define('TKSR_GTM_ID',                 tksr_env('GTM_CONTAINER_ID', ''));
define('TKSR_META_PIXEL_ID',          tksr_env('META_PIXEL_ID', ''));
define('TKSR_SEARCH_CONSOLE_VERIFY',  tksr_env('SEARCH_CONSOLE_VERIFY', ''));

// ---------------------------------------------------------------------
// 6. Brand / SEO defaults
// ---------------------------------------------------------------------
define('TKSR_THEME_COLOR', '#0F2C5E');
define('TKSR_OG_DEFAULT',  '/assets/images/og/default.jpg');
define('TKSR_LOGO',        '/assets/images/logo/logo-travelkit-sr.png');

// ---------------------------------------------------------------------
// 7. Runtime
// ---------------------------------------------------------------------
define('TKSR_ENV',       tksr_env('APP_ENV', 'production'));
define('TKSR_DEBUG',     filter_var(tksr_env('APP_DEBUG', 'false'), FILTER_VALIDATE_BOOL));
define('TKSR_CSRF_SALT', tksr_env('CSRF_SALT', 'change-me-in-production'));

if (TKSR_DEBUG) {
    error_reporting(E_ALL);
    ini_set('display_errors', '1');
} else {
    error_reporting(E_ALL & ~E_DEPRECATED & ~E_NOTICE);
    ini_set('display_errors', '0');
    ini_set('log_errors', '1');
    $logPath = dirname(__DIR__) . '/logs/php-errors.log';
    if (is_writable(dirname($logPath))) {
        ini_set('error_log', $logPath);
    }
}

// Session — needed for CSRF token + cookie preferences
if (session_status() === PHP_SESSION_NONE) {
    session_set_cookie_params([
        'lifetime' => 0,
        'path'     => '/',
        'secure'   => !TKSR_DEBUG,
        'httponly' => true,
        'samesite' => 'Lax',
    ]);
    @session_start();
}

// ---------------------------------------------------------------------
// 8. Bring in helper functions
// ---------------------------------------------------------------------
require_once __DIR__ . '/functions.php';
