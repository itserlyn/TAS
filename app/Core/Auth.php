<?php
/**
 * Exposes simple authentication and role checks backed by the session helper.
 */

declare(strict_types=1);

namespace App\Core;

final class Auth
{
    public static function check(): bool
    {
        return Session::check();
    }

    public static function user(): ?array
    {
        return Session::user();
    }

    public static function hasRole(string $role): bool
    {
        return (self::user()['role'] ?? null) === $role;
    }

    public static function login(array $user): void
    {
        Session::login($user);
    }

    public static function logout(): void
    {
        Session::logout();
    }
}
