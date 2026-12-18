<?php require APP_ROOT . '/include/header.php'; ?>
<section class="courses-list">
    <h1 class="page__title">Каталог учебных курсов</h1>
    <p>
        <a class="button button--primary" href="index.php?action=course_create">Добавить курс</a>
    </p>

    <?php if (empty($courses)): ?>
        <p>Курсов пока нет.</p>
    <?php else: ?>
        <div class="user-profile__details">
            <?php foreach ($courses as $course): ?>
                <article class="user-profile__row">
                    <div>
                        <h2 style="margin: 0 0 6px; font-size: 1.1rem;">
                            <a href="index.php?action=course&id=<?= e($course->getId()) ?>">
                                <?= e($course->getTitle()) ?>
                            </a>
                        </h2>
                        <?php if ($course->getDescription()): ?>
                            <p style="margin: 0; color: #475467;">
                                <?= e($course->getDescription()) ?>
                            </p>
                        <?php endif; ?>
                    </div>
                    <div>
                        <strong><?= e(number_format($course->getPrice(), 2, ',', ' ')) ?> руб.</strong>
                    </div>
                </article>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</section>
<?php require APP_ROOT . '/include/footer.php'; ?>
