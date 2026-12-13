<?php

declare(strict_types=1);

namespace App;

use PDO;
use RuntimeException;

// final не наследуется!
final class Database
{
    public static function connect(): PDO
    {
        // Прочитать строку подключения к БД из суперглобального массива $_ENV или из переменных окружения
        $url = $_ENV['DATABASE_URL'] ?? getenv('DATABASE_URL');

        // Проверить, что $url существует и не пустая строка
        // В противном случае выбросить RuntimeException
        if (!is_string($url) || $url === '') {
            throw new RuntimeException('DATABASE_URL is not set or invalid');
        }

        // Разобрать строку URL на компоненты:
        // ["host" => "string", "port" => "int", "user" => "string", "pass" => "string", "path" => "string"]
        $parts = parse_url($url);

        // Проверить успешность разбора URL и наличие ключа host
        // В противном случае выбросить RuntimeException
        if ($parts === false || !isset($parts['host'])) {
            throw new RuntimeException('DATABASE_URL is not set or invalid');
        }

        // Сформировать строку подключения DSN для PostgreSQL
        $dsn = sprintf(
            // Шаблон DSN: протокол pgsql, хост, порт, имя БД
            'pgsql:host=%s;port=%d;dbname=%s',
            $parts['host'],
            // По умолчанию 5432 (стандартный порт PostgreSQL)
            $parts['port'] ?? 5432,
            // Имя БД из пути URL, обрезая начальный слеш
            ltrim($parts['path'] ?? '', '/')
        );

        $user = isset($parts['user']) ? urldecode($parts['user']) : '';
        $password = isset($parts['pass']) ? urldecode($parts['pass']) : '';

        // Создаёт и возвращает соединение PDO
        return new PDO(
            $dsn,
            $user,
            $password,
            // Настройки соединения PDO
            [
                // Режим обработки ошибок: выброс исключений при ошибках БД
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                // Режим выборки данных по умолчанию: ассоциативный массив
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            ]
        );
    }
}
