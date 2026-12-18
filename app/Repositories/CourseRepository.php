<?php
declare(strict_types=1);

namespace App\Repositories;

use App\Models\Course;
use PDO;

final class CourseRepository
{
    public function __construct(private PDO $pdo) {}

    /**
     * @return Course[]
     */
    public function findAll(): array
    {
        $stmt = $this->pdo->query(
            'SELECT id, title, description, price, created_at
             FROM courses
             ORDER BY id DESC'
        );

        return array_map(
            static fn(array $row): Course => Course::fromArray($row),
            $stmt->fetchAll()
        );
    }

    public function findById(int $id): ?Course
    {
        $stmt = $this->pdo->prepare(
            'SELECT id, title, description, price, created_at
             FROM courses
             WHERE id = :id
             LIMIT 1'
        );
        $stmt->execute(['id' => $id]);
        $row = $stmt->fetch();

        return $row ? Course::fromArray($row) : null;
    }

    public function create(string $title, ?string $description, float $price): int
    {
        $stmt = $this->pdo->prepare(
            'INSERT INTO courses (title, description, price)
             VALUES (:title, :description, :price)'
        );
        $stmt->execute([
            'title' => $title,
            'description' => $description,
            'price' => $price,
        ]);

        return (int) $this->pdo->lastInsertId();
    }

    public function update(int $id, string $title, ?string $description, float $price): bool
    {
        $stmt = $this->pdo->prepare(
            'UPDATE courses
             SET title = :title, description = :description, price = :price
             WHERE id = :id'
        );
        $stmt->execute([
            'id' => $id,
            'title' => $title,
            'description' => $description,
            'price' => $price,
        ]);

        return $stmt->rowCount() > 0;
    }

    public function delete(int $id): bool
    {
        $stmt = $this->pdo->prepare('DELETE FROM courses WHERE id = :id');
        $stmt->execute(['id' => $id]);

        return $stmt->rowCount() > 0;
    }
}
