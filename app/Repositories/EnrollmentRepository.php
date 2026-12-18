<?php
declare(strict_types=1);

namespace App\Repositories;

use App\Models\Enrollment;
use InvalidArgumentException;
use PDO;
use PDOException;
use RuntimeException;

final class EnrollmentRepository
{
    private const ALLOWED_STATUSES = ['active', 'completed', 'cancelled'];

    public function __construct(private PDO $pdo) {}

    public function create(int $userId, int $courseId): int
    {
        if (!$this->recordExists('users', $userId)) {
            throw new InvalidArgumentException('Пользователь не найден.');
        }
        if (!$this->recordExists('courses', $courseId)) {
            throw new InvalidArgumentException('Курс не найден.');
        }

        try {
            $stmt = $this->pdo->prepare(
                'INSERT INTO enrollments (user_id, course_id, status)
                 VALUES (:user_id, :course_id, :status)'
            );
            $stmt->execute([
                'user_id' => $userId,
                'course_id' => $courseId,
                'status' => 'active',
            ]);

            return (int) $this->pdo->lastInsertId();
        } catch (PDOException $exception) {
            if ($exception->getCode() === '23000') {
                throw new RuntimeException('Пользователь уже записан на этот курс.');
            }
            throw $exception;
        }
    }

    public function findById(int $id): ?Enrollment
    {
        $stmt = $this->pdo->prepare(
            'SELECT id, user_id, course_id, enrolled_at, status
             FROM enrollments
             WHERE id = :id
             LIMIT 1'
        );
        $stmt->execute(['id' => $id]);
        $row = $stmt->fetch();

        return $row ? Enrollment::fromArray($row) : null;
    }

    /**
     * @return Enrollment[]
     */
    public function findByUserId(int $userId): array
    {
        $stmt = $this->pdo->prepare(
            'SELECT id, user_id, course_id, enrolled_at, status
             FROM enrollments
             WHERE user_id = :user_id
             ORDER BY id DESC'
        );
        $stmt->execute(['user_id' => $userId]);

        return array_map(
            static fn(array $row): Enrollment => Enrollment::fromArray($row),
            $stmt->fetchAll()
        );
    }

    /**
     * @return Enrollment[]
     */
    public function findByCourseId(int $courseId): array
    {
        $stmt = $this->pdo->prepare(
            'SELECT id, user_id, course_id, enrolled_at, status
             FROM enrollments
             WHERE course_id = :course_id
             ORDER BY id DESC'
        );
        $stmt->execute(['course_id' => $courseId]);

        return array_map(
            static fn(array $row): Enrollment => Enrollment::fromArray($row),
            $stmt->fetchAll()
        );
    }

    /**
     * Дополнительное задание: получение записей пользователя вместе с названиями курсов через JOIN
     * @return array<int, array{enrollment: Enrollment, course_title: string, course_price: float}>
     */
    public function findDetailsByUserId(int $userId): array
    {
        $stmt = $this->pdo->prepare(
            'SELECT e.id, e.user_id, e.course_id, e.enrolled_at, e.status,
                    c.title AS course_title, c.price AS course_price
             FROM enrollments e
             JOIN courses c ON c.id = e.course_id
             WHERE e.user_id = :user_id
             ORDER BY e.id DESC'
        );
        $stmt->execute(['user_id' => $userId]);

        $result = [];
        foreach ($stmt->fetchAll() as $row) {
            $result[] = [
                'enrollment' => Enrollment::fromArray($row),
                'course_title' => (string) $row['course_title'],
                'course_price' => (float) $row['course_price'],
            ];
        }

        return $result;
    }

    public function updateStatus(int $id, string $status): bool
    {
        if (!in_array($status, self::ALLOWED_STATUSES, true)) {
            throw new InvalidArgumentException('Недопустимый статус записи.');
        }

        $stmt = $this->pdo->prepare(
            'UPDATE enrollments SET status = :status WHERE id = :id'
        );
        $stmt->execute([
            'id' => $id,
            'status' => $status,
        ]);

        return $stmt->rowCount() > 0;
    }

    public function delete(int $id): bool
    {
        $stmt = $this->pdo->prepare('DELETE FROM enrollments WHERE id = :id');
        $stmt->execute(['id' => $id]);

        return $stmt->rowCount() > 0;
    }

    private function recordExists(string $table, int $id): bool
    {
        $stmt = $this->pdo->prepare("SELECT 1 FROM {$table} WHERE id = :id LIMIT 1");
        $stmt->execute(['id' => $id]);

        return (bool) $stmt->fetchColumn();
    }
}
