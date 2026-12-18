<?php require APP_ROOT . '/include/header.php'; ?>
<section class="user-profile">
    <h1 class="page__title"><?= e($course->getTitle()) ?></h1>

    <?php if (!empty($error)): ?>
        <p class="alert alert--error"><?= e($error) ?></p>
    <?php endif; ?>
    <?php if (!empty($success)): ?>
        <p class="alert alert--error" style="background: #ecfdf3; border-color: #abefc6; color: #067647;">
            <?= e($success) ?>
        </p>
    <?php endif; ?>

    <dl class="user-profile__details">
        <div class="user-profile__row">
            <dt class="user-profile__label">ID курса</dt>
            <dd class="user-profile__value"><?= e($course->getId()) ?></dd>
        </div>
        <div class="user-profile__row">
            <dt class="user-profile__label">Стоимость</dt>
            <dd class="user-profile__value">
                <?= e(number_format($course->getPrice(), 2, ',', ' ')) ?> руб.
            </dd>
        </div>
        <div class="user-profile__row">
            <dt class="user-profile__label">Описание</dt>
            <dd class="user-profile__value">
                <?= $course->getDescription() ? nl2br(e($course->getDescription())) : 'Описание не указано' ?>
            </dd>
        </div>
        <div class="user-profile__row">
            <dt class="user-profile__label">Дата создания</dt>
            <dd class="user-profile__value"><?= e($course->getCreatedAt()) ?></dd>
        </div>
        <div class="user-profile__row">
            <dt class="user-profile__label">Записано студентов</dt>
            <dd class="user-profile__value"><?= count($courseEnrollments) ?></dd>
        </div>
    </dl>

    <form class="auth-form__form" method="post" action="index.php?action=enroll" style="margin-bottom: 20px;">
        <input type="hidden" name="course_id" value="<?= e($course->getId()) ?>">
        <?php if (empty($_SESSION['user_id'])): ?>
            <label class="auth-form__field">
                <span class="auth-form__label">ID пользователя (или войдите в аккаунт)</span>
                <input class="auth-form__input" type="number" name="user_id" min="1" required>
            </label>
        <?php endif; ?>
        <button class="button button--primary" type="submit">Записаться на курс</button>
    </form>

    <p>
        <a class="button button--secondary" href="index.php?action=courses">Назад к списку курсов</a>
    </p>
</section>
<?php require APP_ROOT . '/include/footer.php'; ?>
