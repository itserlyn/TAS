<?php
/**
 * Defines small global helpers for URLs, views, sessions, and safe HTML output.
 */

declare(strict_types=1);

use App\Core\Session;
use App\Core\View;

function app_config(?string $key = null): mixed
{
    static $config;
    $config ??= require dirname(__DIR__, 2) . '/config/app.php';
    return $key === null ? $config : ($config[$key] ?? null);
}

function base_path(string $path = ''): string
{
    $root = dirname(__DIR__, 2);
    return $path === '' ? $root : $root . DIRECTORY_SEPARATOR . ltrim($path, '\\/');
}

function url(string $path = ''): string
{
    $scriptDirectory = str_replace('\\', '/', dirname((string) ($_SERVER['SCRIPT_NAME'] ?? '/')));
    $base = $scriptDirectory === '/' || $scriptDirectory === '.' ? '' : rtrim($scriptDirectory, '/');
    return $base . '/' . ltrim($path, '/');
}

function asset(string $path): string
{
    return url($path);
}

function redirect(string $path, int $status = 303): void
{
    header('Location: ' . url($path), true, $status);
    exit;
}

function view(string $name, array $data = [], ?string $layout = 'layouts/main'): string
{
    return View::render($name, $data, $layout);
}

function old(string $key, mixed $default = ''): mixed
{
    return Session::old($key, $default);
}

function session(?string $key = null, mixed $default = null): mixed
{
    return $key === null ? Session::user() : Session::remembered($key, $default);
}

function escape(mixed $value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function csrf_token(): string
{
    $token = (string) Session::remembered('_csrf_token', '');
    if ($token === '') {
        $token = bin2hex(random_bytes(32));
        Session::remember('_csrf_token', $token);
    }

    return $token;
}
