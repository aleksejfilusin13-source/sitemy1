<?php
declare(strict_types=1);

namespace App\Models;

final class Product
{
    public function __construct(
        private ?int $id,
        private string $title,
        private float $price,
        private ?string $description = null,
        private ?string $createdAt = null
    ) {}

    public static function fromArray(array $row): self
    {
        return new self(
            isset($row['id']) ? (int) $row['id'] : null,
            (string) $row['title'],
            (float) $row['price'],
            $row['description'] ?? null,
            $row['created_at'] ?? null
        );
    }

    public function getId(): ?int { return $this->id; }
    public function getTitle(): string { return $this->title; }
    public function getPrice(): float { return $this->price; }
    public function getDescription(): ?string { return $this->description; }
    public function getCreatedAt(): ?string { return $this->createdAt; }
}
