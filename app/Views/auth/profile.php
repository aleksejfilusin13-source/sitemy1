<?php require APP_ROOT . '/include/header.php'; ?>
<section class="user-profile">
    <h1 class="page__title">Личный кабинет</h1>
    <p class="page__lead">Вы вошли в систему.</p>

    <?php if (!empty($success)): ?>
        <div class="alert alert--success" role="status">
            <?= e($success) ?>
        </div>
    <?php endif; ?>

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
            <dt class="user-profile__label">E-mail</dt>
            <dd class="user-profile__value"><?= e($user->getEmail()) ?></dd>
        </div>
        <div class="user-profile__row">
            <dt class="user-profile__label">Телефон</dt>
            <dd class="user-profile__value">
                <?= $user->getPhone() ? e($user->getPhone()) : 'Не указан' ?>
            </dd>
        </div>
        <div class="user-profile__row">
            <dt class="user-profile__label">Город</dt>
            <dd class="user-profile__value">
                <?= $user->getCity() ? e($user->getCity()) : 'Не указан' ?>
            </dd>
        </div>
        <div class="user-profile__row">
            <dt class="user-profile__label">Дата рождения</dt>
            <dd class="user-profile__value">
                <?= $user->getBirthDate() ? e($user->getBirthDate()) : 'Не указана' ?>
            </dd>
        </div>
        <div class="user-profile__row">
            <dt class="user-profile__label">О себе</dt>
            <dd class="user-profile__value">
                <?= $user->getAboutMe() ? nl2br(e($user->getAboutMe())) : 'Информация не заполнена' ?>
            </dd>
        </div>
        <div class="user-profile__row">
            <dt class="user-profile__label">Дата регистрации</dt>
            <dd class="user-profile__value"><?= e($user->getCreatedAt()) ?></dd>
        </div>
    </dl>

    <div class="user-profile__actions">
        <a href="index.php?action=edit_profile" class="button button--primary">Редактировать профиль</a>
    </div>
</section>
<?php require APP_ROOT . '/include/footer.php'; ?>
