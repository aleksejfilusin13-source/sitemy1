<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Repositories\ProductRepository;

final class ProductController
{
    public function __construct(private ProductRepository $products) {}

    public function index(): void
    {
        $products = $this->products->findAll();
        require APP_ROOT . '/app/Views/products/index.php';
    }

    public function show(int $id): void
    {
        $product = $this->products->findById($id);
        if ($product === null) {
            http_response_code(404);
            echo 'Товар не найден';
            return;
        }

        require APP_ROOT . '/app/Views/products/show.php';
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

            if ($title === '' || mb_strlen($title) > 150) {
                $errors[] = 'Введите название товара (не более 150 символов).';
            }
            if ($priceInput === '' || !is_numeric($priceInput) || (float) $priceInput < 0) {
                $errors[] = 'Укажите корректную неотрицательную цену.';
            }

            if (!$errors) {
                $this->products->create(
                    $title,
                    (float) $priceInput,
                    $description === '' ? null : $description
                );
                header('Location: index.php?action=products');
                exit;
            }

            $price = $priceInput;
        }

        require APP_ROOT . '/app/Views/products/create.php';
    }
}
