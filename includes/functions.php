<?php
declare(strict_types=1);

/**
 * TravelKit SR — Reusable helper functions.
 * All names prefixed `tksr_` to avoid global collisions.
 */

// ---------------------------------------------------------------------
// URL / slug helpers
// ---------------------------------------------------------------------

function tksr_url(string $path = ''): string {
    return TKSR_SITE_URL . '/' . ltrim($path, '/');
}

function tksr_asset(string $path): string {
    return TKSR_SITE_URL . '/assets/' . ltrim($path, '/');
}

function tksr_current_url(): string {
    $scheme = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https' : 'http';
    $host   = $_SERVER['HTTP_HOST'] ?? parse_url(TKSR_SITE_URL, PHP_URL_HOST);
    $uri    = strtok($_SERVER['REQUEST_URI'] ?? '/', '?');
    return rtrim($scheme . '://' . $host . $uri, '/');
}

function tksr_current_path(): string {
    $uri = strtok($_SERVER['REQUEST_URI'] ?? '/', '?');
    return '/' . trim($uri, '/');
}

function tksr_current_page(): string {
    $path = tksr_current_path();
    if ($path === '/' || $path === '') return 'home';
    $slug = basename($path, '.php');
    return $slug !== '' ? $slug : 'home';
}

function tksr_is_current(string $slug): bool {
    return tksr_current_page() === $slug;
}

function tksr_slugify(string $text): string {
    $text = mb_strtolower(trim($text), 'UTF-8');
    $text = preg_replace('/[^\p{L}\p{N}\s-]/u', '', $text) ?? '';
    $text = preg_replace('/[\s-]+/', '-', $text) ?? '';
    return trim($text, '-');
}

// ---------------------------------------------------------------------
// Security — sanitisation, escaping, CSRF
// ---------------------------------------------------------------------

function tksr_e(string|int|float|null $value): string {
    return htmlspecialchars((string)($value ?? ''), ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function tksr_attr(string|int|float|null $value): string {
    return htmlspecialchars((string)($value ?? ''), ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function tksr_clean_input(string $value): string {
    $value = trim($value);
    $value = strip_tags($value);
    return htmlspecialchars_decode($value, ENT_QUOTES);
}

function tksr_csrf_token(): string {
    if (empty($_SESSION['csrf'])) {
        $_SESSION['csrf'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf'];
}

function tksr_csrf_check(?string $token): bool {
    return is_string($token) && !empty($_SESSION['csrf']) && hash_equals($_SESSION['csrf'], $token);
}

// ---------------------------------------------------------------------
// WhatsApp deep link
// ---------------------------------------------------------------------

function tksr_whatsapp_link(string $message = ''): string {
    $msg = $message !== '' ? $message : TKSR_WHATSAPP_MSG;
    return 'https://wa.me/' . TKSR_WHATSAPP_NUMBER . '?text=' . rawurlencode($msg);
}

// ---------------------------------------------------------------------
// Formatting
// ---------------------------------------------------------------------

function tksr_year(): string {
    return date('Y');
}

function tksr_price(int|float $amount = TKSR_PRICE): string {
    return '€ ' . number_format((float)$amount, 2, ',', '.');
}

// ---------------------------------------------------------------------
// Rendering — include a component or partial with scoped props
// ---------------------------------------------------------------------

function tksr_component(string $name, array $props = []): void {
    $file = dirname(__DIR__) . '/components/' . $name . '.php';
    if (!is_file($file)) {
        if (TKSR_DEBUG) echo "<!-- component missing: {$name} -->";
        return;
    }
    extract($props, EXTR_SKIP);
    include $file;
}

function tksr_include(string $name, array $props = []): void {
    $file = __DIR__ . '/' . $name . '.php';
    if (!is_file($file)) return;
    extract($props, EXTR_SKIP);
    include $file;
}
