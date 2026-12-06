<?php
declare(strict_types=1);

/** Échappement HTML (protection XSS). */
function e(mixed $v): string { return htmlspecialchars((string) $v, ENT_QUOTES, 'UTF-8'); }

function url(string $route = '', array $params = []): string
{
    return 'index.php?' . http_build_query(['r' => $route] + $params);
}

function redirect(string $route, array $params = []): never
{
    header('Location: ' . url($route, $params));
    exit;
}

function csrf_token(): string { return $_SESSION['csrf'] ??= bin2hex(random_bytes(32)); }

function csrf_field(): string { return '<input type="hidden" name="csrf" value="' . csrf_token() . '">'; }

function flash(string $message, string $type = 'success'): void { $_SESSION['flash'] = [$message, $type]; }

function price(float|string $v): string { return number_format((float) $v, 3, ',', ' ') . ' DT'; }

function current_user(): ?array { return $_SESSION['user'] ?? null; }

function is_admin(): bool { return (current_user()['role'] ?? '') === 'admin'; }

/** Lit un champ texte POST en toute sécurité. */
function post(string $key): string
{
    $v = $_POST[$key] ?? '';
    return is_string($v) ? trim($v) : '';
}

/** Nom de la boutique : réglable avec APP_NAME dans .env. */
function shop_name(): string { return getenv('APP_NAME') ?: 'eShop'; }
