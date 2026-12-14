<?php
/**
 * Provides one reusable PDO connection using the database settings.
 */

declare(strict_types=1);

namespace App\Core;

use PDO;
use PDOException;
use RuntimeException;

final class Database
{
    private static ?PDO $connection = null;

    private function __construct()
    {
    }

    /**
     * Returns the shared PDO connection, creating it on first use.
     *
     * Call prepare() on the returned PDO object for every value-bearing query.
     */
    public static function getConnection(): PDO
    {
        if (self::$connection instanceof PDO) {
            return self::$connection;
        }

        $config = require dirname(__DIR__, 2) . '/config/database.php';
        $host = (string) ($config['host'] ?? '');
        $database = (string) ($config['database'] ?? '');
        $username = (string) ($config['username'] ?? '');
        $password = (string) ($config['password'] ?? '');
        $charset = (string) ($config['charset'] ?? 'utf8mb4');

        if ($host === '' || $database === '' || !preg_match('/^[a-zA-Z0-9_]+$/', $charset)) {
            throw new RuntimeException('Database configuration is incomplete or invalid.');
        }

        $dsn = sprintf('mysql:host=%s;dbname=%s;charset=%s', $host, $database, $charset);
        $options = [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false,
        ];

        try {
            self::$connection = new PDO($dsn, $username, $password, $options);
        } catch (PDOException $exception) {
            error_log('Database connection failed: ' . $exception->getMessage());
            throw new RuntimeException('The database is currently unavailable. Please try again later.');
        }

        return self::$connection;
    }
}
