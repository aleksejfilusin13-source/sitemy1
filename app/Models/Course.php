<?php
declare(strict_types=1);

namespace App\Models;

final class Course
{
    public function __construct(
        private ?int $id,
        private string $title,
        private ?string $description,
        private float $price,
        private ?string $createdAt = null
    ) {}

    public static function fromArray(array $row): self
    {
        return new self(
            isset($row['id']) ? (int) $row['id'] : null,
            (string) $row['title'],
            $row['description'] !== null ? (string) $row['description'] : null,
            (float) $row['price'],
            isset($row['created_at']) ? (string) $row['created_at'] : null
        );
    }

    public function getId(): ?int { return $this->id; }
    public function getTitle(): string { return $this->title; }
    public function getDescription(): ?string { return $this->description; }
    public function getPrice(): float { return $this->price; }
    public function getCreatedAt(): ?string { return $this->createdAt; }
}
