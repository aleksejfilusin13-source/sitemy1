<?php require APP_ROOT . '/include/header.php'; ?>
<section class="auth-form">
    <h1 class="page__title">Добавить пользователя</h1>

    <?php foreach ($errors as $error): ?>
        <p class="alert alert--error"><?= e($error) ?></p>
    <?php endforeach; ?>

    <form class="auth-form__form" method="post" action="?action=create">
        <label class="auth-form__field">
            <span class="auth-form__label">Имя</span>
            <input class="auth-form__input" type="text" name="name" value="<?= e($name) ?>" required>
        </label>
        <label class="auth-form__field">
            <span class="auth-form__label">Email</span>
            <input class="auth-form__input" type="email" name="email" value="<?= e($email) ?>" required>
        </label>
        <div class="auth-form__actions">
            <button class="button button--primary" type="submit">Сохранить</button>
            <a class="button" href="index.php">Отмена</a>
        </div>
    </form>
</section>
<?php require APP_ROOT . '/include/footer.php'; ?>
