<?php
declare(strict_types=1);

namespace App\Models;

final class Enrollment
{
    public function __construct(
        private ?int $id,
        private int $userId,
        private int $courseId,
        private string $status = 'active',
        private ?string $enrolledAt = null
    ) {}

    public static function fromArray(array $row): self
    {
        return new self(
            isset($row['id']) ? (int) $row['id'] : null,
            (int) $row['user_id'],
            (int) $row['course_id'],
            (string) ($row['status'] ?? 'active'),
            isset($row['enrolled_at']) ? (string) $row['enrolled_at'] : null
        );
    }

    public function getId(): ?int { return $this->id; }
    public function getUserId(): int { return $this->userId; }
    public function getCourseId(): int { return $this->courseId; }
    public function getStatus(): string { return $this->status; }
    public function getEnrolledAt(): ?string { return $this->enrolledAt; }
}
