<?php

declare(strict_types=1);

namespace App;

use PDO;

final class UrlRepository
{
    private const int FIELD_LENGTH = 255;

    public function __construct(private readonly PDO $pdo)
    {
    }

    /**
     * @return list<array{id:int, name:string, created_at:string, last_check_at:string|null, last_status_code:int|null}>
     */
    public function all(): array
    {
        $statement = $this->pdo->prepare(
            "SELECT
                urls.id,
                urls.name,
                to_char(urls.created_at, 'YYYY-MM-DD HH24:MI:SS') AS created_at,
                to_char(last_check.created_at, 'YYYY-MM-DD HH24:MI:SS') AS last_check_at,
                last_check.status_code AS last_status_code
            FROM urls
            LEFT JOIN LATERAL (
                SELECT created_at, status_code
                FROM url_checks
                WHERE url_checks.url_id = urls.id
                ORDER BY created_at DESC, id DESC
                LIMIT 1
            ) AS last_check ON true
            ORDER BY urls.created_at DESC, urls.id DESC"
        );
        $statement->execute();

        return array_map(
            static fn (array $row): array => [
                'id' => (int) $row['id'],
                'name' => (string) $row['name'],
                'created_at' => (string) $row['created_at'],
                'last_check_at' => $row['last_check_at'] !== null ? (string) $row['last_check_at'] : null,
                'last_status_code' => $row['last_status_code'] !== null ? (int) $row['last_status_code'] : null,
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

    public function findIdByName(string $name): ?int
    {
        $statement = $this->pdo->prepare('SELECT id FROM urls WHERE name = :name LIMIT 1');
        $statement->execute([':name' => $name]);
        $id = $statement->fetchColumn();

        return $id === false ? null : (int) $id;
    }

    public function create(string $name): int
    {
        $statement = $this->pdo->prepare('INSERT INTO urls (name) VALUES (:name) RETURNING id');
        $statement->execute([':name' => $name]);

        return (int) $statement->fetchColumn();
    }

    /**
     * @return list<array{
     *     id: int,
     *     status_code: int|null,
     *     h1: ?string,
     *     title: ?string,
     *     description: ?string,
     *     created_at: string
     * }>
     */
    public function checks(int $urlId): array
    {
        $statement = $this->pdo->prepare(
            "SELECT
                id,
                status_code,
                h1,
                title,
                description,
                to_char(created_at, 'YYYY-MM-DD HH24:MI:SS') AS created_at
            FROM url_checks
            WHERE url_id = :url_id
            ORDER BY id DESC"
        );
        $statement->execute([':url_id' => $urlId]);

        return array_map(
            static fn (array $row): array => [
                'id' => (int) $row['id'],
                'status_code' => $row['status_code'] !== null ? (int) $row['status_code'] : null,
                'h1' => $row['h1'] !== null ? (string) $row['h1'] : null,
                'title' => $row['title'] !== null ? (string) $row['title'] : null,
                'description' => $row['description'] !== null ? (string) $row['description'] : null,
                'created_at' => (string) $row['created_at'],
            ],
            $statement->fetchAll()
        );
    }

    public function createCheck(
        int $urlId,
        int $statusCode,
        ?string $h1,
        ?string $title,
        ?string $description
    ): int {
        $statement = $this->pdo->prepare(
            'INSERT INTO url_checks (url_id, status_code, h1, title, description)
            VALUES (:url_id, :status_code, :h1, :title, :description)
            RETURNING id'
        );
        $statement->execute([
            ':url_id' => $urlId,
            ':status_code' => $statusCode,
            ':h1' => $this->fit($h1, self::FIELD_LENGTH),
            ':title' => $this->fit($title, self::FIELD_LENGTH),
            ':description' => $description,
        ]);

        return (int) $statement->fetchColumn();
    }

    private function fit(?string $value, int $limit): ?string
    {
        if ($value === null || mb_strlen($value) <= $limit) {
            return $value;
        }

        return mb_substr($value, 0, $limit);
    }
}
