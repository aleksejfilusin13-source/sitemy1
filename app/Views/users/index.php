<?php require APP_ROOT . '/include/header.php'; ?>
<section class="users-list">
    <h1 class="page__title">Список пользователей</h1>
    <p>
        <a class="button button--primary" href="?action=create">Добавить пользователя</a>
    </p>
    <ul class="user-profile__details">
        <?php foreach ($users as $user): ?>
            <li class="user-profile__row">
                <a href="?action=show&id=<?= e($user->getId()) ?>">
                    <?= e($user->getName()) ?>
                </a>
                <span><?= e($user->getEmail()) ?></span>
            </li>
        <?php endforeach; ?>
    </ul>
</section>
<?php require APP_ROOT . '/include/footer.php'; ?>
