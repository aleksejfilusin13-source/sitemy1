<?php require APP_ROOT . '/include/header.php'; ?>
<section class="user-profile">
    <h1 class="page__title">Записи пользователя: <?= e($user->getName()) ?></h1>
    <p class="page__lead" style="color: #475467; margin-top: -8px;"><?= e($user->getEmail()) ?></p>

    <?php if (!empty($error)): ?>
        <p class="alert alert--error"><?= e($error) ?></p>
    <?php endif; ?>
    <?php if (!empty($success)): ?>
        <p class="alert alert--success"><?= e($success) ?></p>
    <?php endif; ?>

    <h2 style="font-size: 1.2rem; margin: 24px 0 12px;">Курсы пользователя</h2>

    <?php if (empty($enrollmentDetails)): ?>
        <p>Пользователь ещё не записан ни на один курс.</p>
    <?php else: ?>
        <div class="user-profile__details">
            <?php foreach ($enrollmentDetails as $item): ?>
                <?php $enrollment = $item['enrollment']; ?>
                <div class="user-profile__row" style="display: flex; flex-wrap: wrap; justify-content: space-between; align-items: center; gap: 12px;">
                    <div style="display: flex; flex-wrap: wrap; align-items: center; gap: 12px;">
                        <a href="index.php?action=course&id=<?= e($enrollment->getCourseId()) ?>">
                            <strong><?= e($item['course_title']) ?></strong>
                        </a>
                        <span><?= e(number_format($item['course_price'], 2, ',', ' ')) ?> руб.</span>
                        <span style="color: #475467;">Статус: <?= e($enrollment->getStatus()) ?></span>
                        <span style="color: #475467;"><?= e($enrollment->getEnrolledAt()) ?></span>
                    </div>

                    <div style="display: flex; gap: 8px; flex-wrap: wrap;">
                        <form method="post" action="index.php?action=enrollment_status" style="margin: 0;">
                            <input type="hidden" name="enrollment_id" value="<?= e($enrollment->getId()) ?>">
                            <input type="hidden" name="user_id" value="<?= e($user->getId()) ?>">
                            <input type="hidden" name="status" value="completed">
                            <button class="button button--secondary" type="submit">Завершить</button>
                        </form>

                        <form method="post" action="index.php?action=enrollment_status" style="margin: 0;">
                            <input type="hidden" name="enrollment_id" value="<?= e($enrollment->getId()) ?>">
                            <input type="hidden" name="user_id" value="<?= e($user->getId()) ?>">
                            <input type="hidden" name="status" value="cancelled">
                            <button class="button button--secondary" type="submit">Отменить</button>
                        </form>

                        <form method="post" action="index.php?action=enrollment_delete" style="margin: 0;">
                            <input type="hidden" name="enrollment_id" value="<?= e($enrollment->getId()) ?>">
                            <input type="hidden" name="user_id" value="<?= e($user->getId()) ?>">
                            <button class="button button--secondary" type="submit">Удалить</button>
                        </form>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>

    <h2 style="font-size: 1.2rem; margin: 28px 0 12px;">Записать на курс</h2>

    <form class="auth-form__form" method="post" action="index.php?action=enroll" style="margin-bottom: 24px;">
        <input type="hidden" name="user_id" value="<?= e($user->getId()) ?>">
        <input type="hidden" name="redirect_to" value="user_enrollments">

        <label class="auth-form__field">
            <span class="auth-form__label">Курс</span>
            <select class="auth-form__input" name="course_id" required>
                <?php foreach ($allCourses as $course): ?>
                    <option value="<?= e($course->getId()) ?>">
                        <?= e($course->getTitle()) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </label>

        <div class="auth-form__actions">
            <button class="button button--primary" type="submit">Записать</button>
        </div>
    </form>

    <p>
        <a class="button button--secondary" href="index.php">Назад к списку пользователей</a>
    </p>
</section>
<?php require APP_ROOT . '/include/footer.php'; ?>
