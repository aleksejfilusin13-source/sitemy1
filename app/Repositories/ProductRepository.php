<?php
declare(strict_types=1);

namespace App\Repositories;

use App\Models\Product;
use PDO;

final class ProductRepository
{
    public function __construct(private PDO $pdo) {}

    /**
     * @return Product[]
     */
    public function findAll(): array
    {
        $stmt = $this->pdo->query(
            'SELECT id, title, price, description, created_at
             FROM products
             ORDER BY id DESC'
        );

        return array_map(
            static fn(array $row): Product => Product::fromArray($row),
            $stmt->fetchAll()
        );
    }

    public function findById(int $id): ?Product
    {
        $stmt = $this->pdo->prepare(
            'SELECT id, title, price, description, created_at
             FROM products
             WHERE id = :id
             LIMIT 1'
        );
        $stmt->execute(['id' => $id]);
        $row = $stmt->fetch();

        return $row ? Product::fromArray($row) : null;
    }

    public function create(string $title, float $price, ?string $description = null): int
    {
        $stmt = $this->pdo->prepare(
            'INSERT INTO products (title, price, description)
             VALUES (:title, :price, :description)'
        );
        $stmt->execute([
            'title' => $title,
            'price' => $price,
            'description' => $description,
        ]);

        return (int) $this->pdo->lastInsertId();
    }
}
