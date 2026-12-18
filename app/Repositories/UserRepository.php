<?php
declare(strict_types=1);

namespace App\Repositories;

use App\Models\User;
use PDO;

final class UserRepository
{
    public function __construct(private PDO $pdo) {}

    /**
     * @return User[]
     */
    public function findAll(): array
    {
        $stmt = $this->pdo->query(
            'SELECT id, name, email, phone, city, birth_date, about_me, created_at
             FROM users
             ORDER BY id DESC'
        );

        return array_map(
            static fn(array $row): User => User::fromArray($row),
            $stmt->fetchAll()
        );
    }

    public function findById(int $id): ?User
    {
        $stmt = $this->pdo->prepare(
            'SELECT id, name, email, password_hash, phone, city, birth_date, about_me, created_at
             FROM users
             WHERE id = :id
             LIMIT 1'
        );
        $stmt->execute(['id' => $id]);
        $row = $stmt->fetch();

        return $row ? User::fromArray($row) : null;
    }

    public function findByEmail(string $email): ?User
    {
        $stmt = $this->pdo->prepare(
            'SELECT id, name, email, password_hash, phone, city, birth_date, about_me, created_at
             FROM users
             WHERE email = :email
             LIMIT 1'
        );
        $stmt->execute(['email' => $email]);
        $row = $stmt->fetch();

        return $row ? User::fromArray($row) : null;
    }

    public function create(string $name, string $email, string $passwordHash = ''): int
    {
        $stmt = $this->pdo->prepare(
            'INSERT INTO users (name, email, password_hash)
             VALUES (:name, :email, :password_hash)'
        );
        $stmt->execute([
            'name' => $name,
            'email' => $email,
            'password_hash' => $passwordHash,
        ]);

        return (int) $this->pdo->lastInsertId();
    }

    public function update(int $id, string $name, string $email): bool
    {
        $stmt = $this->pdo->prepare(
            'UPDATE users SET name = :name, email = :email WHERE id = :id'
        );
        $stmt->execute([
            'id' => $id,
            'name' => $name,
            'email' => $email,
        ]);

        return $stmt->rowCount() > 0;
    }

    public function delete(int $id): bool
    {
        $stmt = $this->pdo->prepare('DELETE FROM users WHERE id = :id');
        $stmt->execute(['id' => $id]);

        return $stmt->rowCount() > 0;
    }

    public function updatePasswordHash(int $id, string $passwordHash): void
    {
        $stmt = $this->pdo->prepare(
            'UPDATE users SET password_hash = :password_hash WHERE id = :id'
        );
        $stmt->execute([
            'password_hash' => $passwordHash,
            'id' => $id,
        ]);
    }

    public function updateProfile(
        int $id,
        string $name,
        ?string $phone,
        ?string $city,
        ?string $birthDate,
        ?string $aboutMe
    ): void {
        $stmt = $this->pdo->prepare(
            'UPDATE users
             SET name = :name,
                 phone = :phone,
                 city = :city,
                 birth_date = :birth_date,
                 about_me = :about_me
             WHERE id = :id'
        );
        $stmt->execute([
            'name' => $name,
            'phone' => $phone,
            'city' => $city,
            'birth_date' => $birthDate,
            'about_me' => $aboutMe,
            'id' => $id,
        ]);
    }
}
