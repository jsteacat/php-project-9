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
     * @return list<array{id:int, name:string, created_at:string}>
     */
    public function all(): array
    {
        $statement = $this->pdo->prepare(
            "SELECT id, name, to_char(created_at, 'YYYY-MM-DD HH24:MI:SS') AS created_at
            FROM urls
            ORDER BY created_at DESC, id DESC"
        );
        $statement->execute();

        return array_map(
            static fn (array $row): array => [
                'id' => (int) $row['id'],
                'name' => (string) $row['name'],
                'created_at' => (string) $row['created_at'],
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
}
