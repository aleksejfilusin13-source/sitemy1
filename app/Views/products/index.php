<?php require APP_ROOT . '/include/header.php'; ?>
<section class="products-list">
    <h1 class="page__title">Каталог товаров</h1>
    <p>
        <a class="button button--primary" href="index.php?action=product_create">Добавить товар</a>
    </p>

    <?php if (empty($products)): ?>
        <p>Товаров пока нет.</p>
    <?php else: ?>
        <ul class="user-profile__details">
            <?php foreach ($products as $product): ?>
                <li class="user-profile__row">
                    <a href="index.php?action=product&id=<?= e($product->getId()) ?>">
                        <?= e($product->getTitle()) ?>
                    </a>
                    <span><?= number_format($product->getPrice(), 2, '.', ' ') ?> ₽</span>
                </li>
            <?php endforeach; ?>
        </ul>
    <?php endif; ?>
</section>
<?php require APP_ROOT . '/include/footer.php'; ?>
