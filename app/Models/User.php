<?php
declare(strict_types=1);

namespace App\Models;

final class User
{
    public function __construct(
        private ?int $id,
        private string $name,
        private string $email,
        private ?string $passwordHash = null,
        private ?string $phone = null,
        private ?string $city = null,
        private ?string $birthDate = null,
        private ?string $aboutMe = null,
        private ?string $createdAt = null
    ) {}

    public static function fromArray(array $row): self
    {
        return new self(
            isset($row['id']) ? (int) $row['id'] : null,
            (string) $row['name'],
            (string) $row['email'],
            $row['password_hash'] ?? null,
            $row['phone'] ?? null,
            $row['city'] ?? null,
            $row['birth_date'] ?? null,
            $row['about_me'] ?? null,
            $row['created_at'] ?? null
        );
    }

    public function getId(): ?int { return $this->id; }
    public function getName(): string { return $this->name; }
    public function getEmail(): string { return $this->email; }
    public function getPasswordHash(): ?string { return $this->passwordHash; }
    public function getPhone(): ?string { return $this->phone; }
    public function getCity(): ?string { return $this->city; }
    public function getBirthDate(): ?string { return $this->birthDate; }
    public function getAboutMe(): ?string { return $this->aboutMe; }
    public function getCreatedAt(): ?string { return $this->createdAt; }
}
