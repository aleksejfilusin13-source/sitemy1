<?php
declare(strict_types=1);

use App\Controllers\AuthController;
use App\Controllers\CourseController;
use App\Controllers\EnrollmentController;
use App\Controllers\ProductController;
use App\Controllers\UserController;
use App\Repositories\CourseRepository;
use App\Repositories\EnrollmentRepository;
use App\Repositories\ProductRepository;
use App\Repositories\UserRepository;

require_once dirname(__DIR__) . '/core.php';

$userRepository = new UserRepository($pdo);
$productRepository = new ProductRepository($pdo);
$courseRepository = new CourseRepository($pdo);
$enrollmentRepository = new EnrollmentRepository($pdo);

$userController = new UserController($userRepository);
$authController = new AuthController($userRepository);
$productController = new ProductController($productRepository);
$courseController = new CourseController($courseRepository, $enrollmentRepository);
$enrollmentController = new EnrollmentController($enrollmentRepository, $userRepository, $courseRepository);

$action = $_GET['action'] ?? 'index';

switch ($action) {
    case 'show':
        $userController->show(max(0, (int) ($_GET['id'] ?? 0)));
        break;
    case 'create':
        $userController->create();
        break;
    case 'user_enrollments':
        $enrollmentController->userEnrollments(max(0, (int) ($_GET['id'] ?? 0)));
        break;
    case 'courses':
        $courseController->index();
        break;
    case 'course':
        $courseController->show(max(0, (int) ($_GET['id'] ?? 0)));
        break;
    case 'course_create':
        $courseController->create();
        break;
    case 'enroll':
        $enrollmentController->enroll();
        break;
    case 'enrollment_status':
        $enrollmentController->updateStatus();
        break;
    case 'enrollment_delete':
        $enrollmentController->delete();
        break;
    case 'products':
        $productController->index();
        break;
    case 'product':
        $productController->show(max(0, (int) ($_GET['id'] ?? 0)));
        break;
    case 'product_create':
        $productController->create();
        break;
    case 'register':
        $authController->register();
        break;
    case 'login':
        $authController->login();
        break;
    case 'logout':
        $authController->logout();
        break;
    case 'profile':
        $authController->profile();
        break;
    case 'edit_profile':
        $authController->editProfile();
        break;
    case 'change_password':
        $authController->changePassword();
        break;
    default:
        $userController->index();
}
