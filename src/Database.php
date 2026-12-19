<?php

declare(strict_types=1);

namespace App;

use PDO;
use RuntimeException;

final class Database
{
    private const string ENV_VARIABLE = 'DATABASE_URL';
    private const string DEFAULT_URL = 'postgres://postgres@127.0.0.1:5432/page_analyzer';
    private const int DEFAULT_PORT = 5432;
    private const string DSN_TEMPLATE = 'pgsql:host=%s;port=%d;dbname=%s';
    private const string ERROR_MESSAGE = 'DATABASE_URL is not set or invalid';

    public static function connect(): PDO
    {
        $url = $_ENV[self::ENV_VARIABLE] ?? getenv(self::ENV_VARIABLE);

        if (!is_string($url) || $url === '') {
            $url = self::DEFAULT_URL;
        }

        $parts = parse_url($url);

        if ($parts === false || !isset($parts['host'])) {
            throw new RuntimeException(self::ERROR_MESSAGE);
        }

        $dsn = sprintf(
            self::DSN_TEMPLATE,
            $parts['host'],
            $parts['port'] ?? self::DEFAULT_PORT,
            ltrim($parts['path'] ?? '', '/')
        );

        $user = isset($parts['user']) ? urldecode($parts['user']) : '';
        $password = isset($parts['pass']) ? urldecode($parts['pass']) : '';

        return new PDO(
            $dsn,
            $user,
            $password,
            [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            ]
        );
    }
}
