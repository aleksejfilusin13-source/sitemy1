<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Repositories\CourseRepository;
use App\Repositories\EnrollmentRepository;

final class CourseController
{
    public function __construct(
        private CourseRepository $courses,
        private EnrollmentRepository $enrollments
    ) {}

    public function index(): void
    {
        $courses = $this->courses->findAll();
        require APP_ROOT . '/app/Views/courses/index.php';
    }

    public function show(int $id): void
    {
        $course = $this->courses->findById($id);
        if ($course === null) {
            http_response_code(404);
            echo 'Курс не найден';
            return;
        }

        $courseEnrollments = $this->enrollments->findByCourseId($id);
        $error = $_SESSION['flash_error'] ?? null;
        $success = $_SESSION['flash_success'] ?? null;
        unset($_SESSION['flash_error'], $_SESSION['flash_success']);

        require APP_ROOT . '/app/Views/courses/show.php';
    }

    public function create(): void
    {
        $errors = [];
        $title = '';
        $price = '';
        $description = '';

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $title = trim((string) ($_POST['title'] ?? ''));
            $priceInput = str_replace(',', '.', trim((string) ($_POST['price'] ?? '')));
            $description = trim((string) ($_POST['description'] ?? ''));

            if ($title === '' || mb_strlen($title) > 120) {
                $errors[] = 'Введите название курса (не более 120 символов).';
            }
            if ($priceInput === '' || !is_numeric($priceInput) || (float) $priceInput < 0) {
                $errors[] = 'Укажите корректную неотрицательную стоимость.';
            }

            if (!$errors) {
                $this->courses->create(
                    $title,
                    $description === '' ? null : $description,
                    (float) $priceInput
                );
                header('Location: index.php?action=courses');
                exit;
            }

            $price = $priceInput;
        }

        require APP_ROOT . '/app/Views/courses/create.php';
    }
}
