<?php require APP_ROOT . '/include/header.php'; ?>
<section class="user-profile">
    <h1 class="page__title">Карточка товара</h1>
    <dl class="user-profile__details">
        <div class="user-profile__row">
            <dt class="user-profile__label">ID</dt>
            <dd class="user-profile__value"><?= e($product->getId()) ?></dd>
        </div>
        <div class="user-profile__row">
            <dt class="user-profile__label">Название</dt>
            <dd class="user-profile__value"><?= e($product->getTitle()) ?></dd>
        </div>
        <div class="user-profile__row">
            <dt class="user-profile__label">Цена</dt>
            <dd class="user-profile__value"><?= number_format($product->getPrice(), 2, '.', ' ') ?> ₽</dd>
        </div>
        <div class="user-profile__row">
            <dt class="user-profile__label">Описание</dt>
            <dd class="user-profile__value">
                <?= $product->getDescription() ? nl2br(e($product->getDescription())) : 'Описание не указано' ?>
            </dd>
        </div>
        <div class="user-profile__row">
            <dt class="user-profile__label">Дата добавления</dt>
            <dd class="user-profile__value"><?= e($product->getCreatedAt()) ?></dd>
        </div>
    </dl>
    <p>
        <a class="button button--secondary" href="index.php?action=products">Назад к товарам</a>
    </p>
</section>
<?php require APP_ROOT . '/include/footer.php'; ?>
