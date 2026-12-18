<?php require APP_ROOT . '/include/header.php'; ?>
<section class="auth-form">
    <h1 class="page__title">Добавить товар</h1>

    <?php foreach ($errors as $error): ?>
        <p class="alert alert--error"><?= e($error) ?></p>
    <?php endforeach; ?>

    <form class="auth-form__form" method="post" action="index.php?action=product_create">
        <label class="auth-form__field">
            <span class="auth-form__label">Название товара *</span>
            <input class="auth-form__input" type="text" name="title"
                   maxlength="150" value="<?= e($title) ?>" required>
        </label>
        <label class="auth-form__field">
            <span class="auth-form__label">Цена (₽) *</span>
            <input class="auth-form__input" type="number" name="price"
                   step="0.01" min="0" value="<?= e($price) ?>" required>
        </label>
        <label class="auth-form__field">
            <span class="auth-form__label">Описание</span>
            <textarea class="auth-form__input" name="description"
                      rows="4"><?= e($description) ?></textarea>
        </label>
        <div class="auth-form__actions">
            <button class="button button--primary" type="submit">Сохранить</button>
            <a class="button" href="index.php?action=products">Отмена</a>
        </div>
    </form>
</section>
<?php require APP_ROOT . '/include/footer.php'; ?>
