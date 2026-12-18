<?php require APP_ROOT . '/include/header.php'; ?>
<section class="user-profile">
    <h1 class="page__title">Карточка пользователя</h1>
    <dl class="user-profile__details">
        <div class="user-profile__row">
            <dt class="user-profile__label">ID</dt>
            <dd class="user-profile__value"><?= e($user->getId()) ?></dd>
        </div>
        <div class="user-profile__row">
            <dt class="user-profile__label">Имя</dt>
            <dd class="user-profile__value"><?= e($user->getName()) ?></dd>
        </div>
        <div class="user-profile__row">
            <dt class="user-profile__label">Email</dt>
            <dd class="user-profile__value"><?= e($user->getEmail()) ?></dd>
        </div>
    </dl>
    <p style="display: flex; gap: 12px;">
        <a class="button button--primary" href="index.php?action=user_enrollments&id=<?= e($user->getId()) ?>">
            Записи на курсы
        </a>
        <a class="button button--secondary" href="index.php">Назад к списку</a>
    </p>
</section>
<?php require APP_ROOT . '/include/footer.php'; ?>
