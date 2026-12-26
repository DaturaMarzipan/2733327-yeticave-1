<?php

/** @var array<array{id: int, name: string, code: string}> $categories */
/** @var array<array{string, string[]}> $errors */
/** @var array $user */

?>
<nav class="nav">
    <ul class="nav__list container">
        <?php foreach ($categories as $category) : ?>
            <li class="nav__item">
                <a href="/pages/all-lots.html"><?= htmlspecialchars ($category['name']) ?></a>
            </li>
        <?php endforeach; ?>
    </ul>
</nav>
<form class="form container form--invalid" action="../sign-up.php" method="post" autocomplete="off">
    <h2>Регистрация нового аккаунта</h2>
    <?php $class = isset($errors['email']) ? ' form__item--invalid' : '' ?>
    <div class="form__item<?= $class ?>">
        <label for="email">E-mail <sup>*</sup></label>
        <input id="email" type="text" name="email" placeholder="Введите e-mail" value="<?= htmlspecialchars($user['email']) ?>">
        <span class="form__error">
            <?php foreach ($errors['email'] as $error):
                echo $error;?> <br>
            <?php endforeach; ?>
        </span>
    </div>
    <?php $class = isset($errors['password']) ? ' form__item--invalid' : '' ?>
    <div class="form__item<?= $class ?>">
        <label for="password">Пароль <sup>*</sup></label>
        <input id="password" type="password" name="password" placeholder="Введите пароль" value="<?= htmlspecialchars($user['password']) ?>">
        <span class="form__error">
            <?php foreach ($errors['password'] as $error):
            echo $error;?> <br>
            <?php endforeach; ?>
        </span>
    </div>
    <?php $class = isset($errors['name']) ? ' form__item--invalid' : '' ?>
    <div class="form__item<?= $class ?>">
        <label for="name">Имя <sup>*</sup></label>
        <input id="name" type="text" name="name" placeholder="Введите имя" value="<?= htmlspecialchars($user['name']) ?>">
        <span class="form__error">
            <?php foreach ($errors['name'] as $error):
                echo $error;?> <br>
            <?php endforeach; ?>
        </span>
    </div>
    <?php $class = isset($errors['message']) ? ' form__item--invalid' : '' ?>
    <div class="form__item<?= $class ?>">
        <label for="message">Контактные данные <sup>*</sup></label>
        <textarea id="message" name="message" placeholder="Напишите как с вами связаться" ><?= htmlspecialchars($user['message']) ?></textarea>
        <span class="form__error">
            <?php foreach ($errors['message'] as $error):
                echo $error;?> <br>
            <?php endforeach; ?>
        </span>
    </div>
    <span class="form__error form__error--bottom">Пожалуйста, исправьте ошибки в форме.</span>
    <button type="submit" class="button">Зарегистрироваться</button>
    <a class="text-link" href="#">Уже есть аккаунт</a>
</form>
