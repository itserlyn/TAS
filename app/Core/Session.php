<?php
/**
 * Centralizes secure session startup, authentication data, flash messages, and old input.
 */

declare(strict_types=1);

namespace App\Core;

use InvalidArgumentException;

final class Session
{
    public static function start(): void
    {
        if (session_status() === PHP_SESSION_ACTIVE) {
            return;
        }

        session_set_cookie_params([
            'httponly' => true,
            'secure' => (bool) (app_config('session_secure') ?? false) || (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off'),
            'samesite' => 'Lax',
            'path' => '/',
        ]);
        session_start();

        $_SESSION['_flash_current'] = $_SESSION['_flash_next'] ?? [];
        unset($_SESSION['_flash_next']);
    }

    public static function login(array $user): void
    {
        self::start();
        $role = $user['role'] ?? null;
        if (!array_key_exists('id', $user) || !in_array($role, ['teacher', 'admin'], true)) {
            throw new InvalidArgumentException('A signed-in user must have an ID and a supported role.');
        }

        session_regenerate_id(true);
        $_SESSION['authenticated_user'] = [
            'id' => $user['id'],
            'name' => (string) ($user['name'] ?? ''),
            'email' => (string) ($user['email'] ?? ''),
            'role' => $role,
        ];
    }

    public static function logout(): void
    {
        self::start();
        $_SESSION = [];
        session_regenerate_id(true);
        $_SESSION['_flash_current'] = [];
        $_SESSION['_flash_next'] = [];
    }

    public static function user(): ?array
    {
        self::start();
        $user = $_SESSION['authenticated_user'] ?? null;
        return is_array($user) ? $user : null;
    }

    public static function check(): bool
    {
        return self::user() !== null;
    }

    public static function flash(string $key, mixed $value): void
    {
        self::start();
        $_SESSION['_flash_next'][$key] = $value;
    }

    public static function flashAppend(string $key, mixed $value): void
    {
        self::start();
        $values = $_SESSION['_flash_next'][$key] ?? [];
        if (!is_array($values)) {
            $values = [$values];
        }
        $values[] = $value;
        $_SESSION['_flash_next'][$key] = $values;
    }

    public static function flashed(string $key, mixed $default = null): mixed
    {
        self::start();
        return $_SESSION['_flash_current'][$key] ?? $default;
    }

    public static function pullFlashed(string $key, mixed $default = null): mixed
    {
        self::start();
        $value = $_SESSION['_flash_current'][$key] ?? $default;
        unset($_SESSION['_flash_current'][$key]);
        return $value;
    }

    public static function old(string $key, mixed $default = ''): mixed
    {
        $values = self::flashed('old', []);
        return is_array($values) ? ($values[$key] ?? $default) : $default;
    }

    public static function remember(string $key, mixed $value): void
    {
        self::start();
        $_SESSION[$key] = $value;
    }

    public static function remembered(string $key, mixed $default = null): mixed
    {
        self::start();
        return $_SESSION[$key] ?? $default;
    }
}
