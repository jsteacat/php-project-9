<?php

declare(strict_types=1);

namespace App;

use PDO;

final class UrlRepository
{
    public function __construct(private PDO $pdo)
    {
    }

    /**
     * @return list<array{id:int, name:string, created_at:string, last_check_at:string|null}>
     */
    public function all(): array
    {
        $statement = $this->pdo->prepare(
            "SELECT
                urls.id,
                urls.name,
                to_char(urls.created_at, 'YYYY-MM-DD HH24:MI:SS') AS created_at,
                to_char(MAX(url_checks.created_at), 'YYYY-MM-DD HH24:MI:SS') AS last_check_at
            FROM urls
            LEFT JOIN url_checks ON url_checks.url_id = urls.id
            GROUP BY urls.id
            ORDER BY urls.created_at DESC, urls.id DESC"
        );
        $statement->execute();

        return array_map(
            static fn (array $row): array => [
                'id' => (int) $row['id'],
                'name' => (string) $row['name'],
                'created_at' => (string) $row['created_at'],
                'last_check_at' => $row['last_check_at'] !== null ? (string) $row['last_check_at'] : null,
            ],
            $statement->fetchAll()
        );
    }

    /**
     * @return array{id:int, name:string, created_at:string}|null
     */
    public function find(int $id): ?array
    {
        $statement = $this->pdo->prepare(
            "SELECT id, name, to_char(created_at, 'YYYY-MM-DD HH24:MI:SS') AS created_at
            FROM urls
            WHERE id = :id"
        );
        $statement->execute([':id' => $id]);
        $row = $statement->fetch();

        if ($row === false) {
            return null;
        }

        return [
            'id' => (int) $row['id'],
            'name' => (string) $row['name'],
            'created_at' => (string) $row['created_at'],
        ];
    }

    public function exists(string $name): bool
    {
        $statement = $this->pdo->prepare('SELECT 1 FROM urls WHERE name = :name LIMIT 1');
        $statement->execute([':name' => $name]);

        return $statement->fetchColumn() !== false;
    }

    public function create(string $name): int
    {
        $statement = $this->pdo->prepare('INSERT INTO urls (name) VALUES (:name) RETURNING id');
        $statement->execute([':name' => $name]);

        return (int) $statement->fetchColumn();
    }

    /**
     * @return list<array{id:int, created_at:string}>
     */
    public function checks(int $urlId): array
    {
        $statement = $this->pdo->prepare(
            "SELECT id, to_char(created_at, 'YYYY-MM-DD HH24:MI:SS') AS created_at
            FROM url_checks
            WHERE url_id = :url_id
            ORDER BY id DESC"
        );
        $statement->execute([':url_id' => $urlId]);

        return array_map(
            static fn (array $row): array => [
                'id' => (int) $row['id'],
                'created_at' => (string) $row['created_at'],
            ],
            $statement->fetchAll()
        );
    }

    public function createCheck(int $urlId): int
    {
        $statement = $this->pdo->prepare(
            'INSERT INTO url_checks (url_id) VALUES (:url_id) RETURNING id'
        );
        $statement->execute([':url_id' => $urlId]);

        return (int) $statement->fetchColumn();
    }
}
