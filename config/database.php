<?php
/**
 * Database connection settings; environment variables override local defaults.
 *
 * Set TAS_DB_HOST, TAS_DB_NAME, TAS_DB_USER, and TAS_DB_PASSWORD in the server
 * environment when the project is deployed. The defaults target a standard
 * local XAMPP installation and must be changed if its MySQL credentials differ.
 */

return [
    'host' => getenv('TAS_DB_HOST') ?: '127.0.0.1',
    'database' => getenv('TAS_DB_NAME') ?: 'tas_db',
    'username' => getenv('TAS_DB_USER') ?: 'root',
    'password' => getenv('TAS_DB_PASSWORD') !== false ? getenv('TAS_DB_PASSWORD') : '',
    'charset' => 'utf8mb4',
];
