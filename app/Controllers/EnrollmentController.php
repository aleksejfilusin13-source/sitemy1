<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Repositories\CourseRepository;
use App\Repositories\EnrollmentRepository;
use App\Repositories\UserRepository;
use InvalidArgumentException;
use RuntimeException;

final class EnrollmentController
{
    public function __construct(
        private EnrollmentRepository $enrollments,
        private UserRepository $users,
        private CourseRepository $courses
    ) {}

    public function enroll(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: index.php?action=courses');
            exit;
        }

        $courseId = max(0, (int) ($_POST['course_id'] ?? 0));
        $userId = max(0, (int) ($_POST['user_id'] ?? ($_SESSION['user_id'] ?? 0)));
        $redirectTo = $_POST['redirect_to'] ?? 'course';

        if ($userId <= 0) {
            $_SESSION['flash_error'] = 'Для записи на курс войдите в аккаунт или укажите ID пользователя.';
            header('Location: index.php?action=course&id=' . $courseId);
            exit;
        }

        try {
            $this->enrollments->create($userId, $courseId);
            $_SESSION['flash_success'] = 'Пользователь успешно записан на курс!';
        } catch (InvalidArgumentException | RuntimeException $e) {
            $_SESSION['flash_error'] = $e->getMessage();
        }

        if ($redirectTo === 'user_enrollments') {
            header('Location: index.php?action=user_enrollments&id=' . $userId);
        } else {
            header('Location: index.php?action=course&id=' . $courseId);
        }
        exit;
    }

    public function updateStatus(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: index.php');
            exit;
        }

        $enrollmentId = max(0, (int) ($_POST['enrollment_id'] ?? 0));
        $userId = max(0, (int) ($_POST['user_id'] ?? 0));
        $status = (string) ($_POST['status'] ?? '');

        try {
            $this->enrollments->updateStatus($enrollmentId, $status);
            $_SESSION['flash_success'] = 'Статус записи обновлён.';
        } catch (InvalidArgumentException $e) {
            $_SESSION['flash_error'] = $e->getMessage();
        }

        header('Location: index.php?action=user_enrollments&id=' . $userId);
        exit;
    }

    public function delete(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: index.php');
            exit;
        }

        $enrollmentId = max(0, (int) ($_POST['enrollment_id'] ?? 0));
        $userId = max(0, (int) ($_POST['user_id'] ?? 0));

        $this->enrollments->delete($enrollmentId);
        $_SESSION['flash_success'] = 'Запись на курс удалена.';

        header('Location: index.php?action=user_enrollments&id=' . $userId);
        exit;
    }

    public function userEnrollments(int $userId): void
    {
        $user = $this->users->findById($userId);
        if ($user === null) {
            http_response_code(404);
            echo 'Пользователь не найден';
            return;
        }

        $enrollmentDetails = $this->enrollments->findDetailsByUserId($userId);
        $allCourses = $this->courses->findAll();

        $error = $_SESSION['flash_error'] ?? null;
        $success = $_SESSION['flash_success'] ?? null;
        unset($_SESSION['flash_error'], $_SESSION['flash_success']);

        require APP_ROOT . '/app/Views/users/enrollments.php';
    }
}
