<?php

/** @var array<array{id: int, name: string, code: string}> $categories */
/** @var array<array{string, string[]}> $errors */
/** @var array $user */

?>

<nav class="nav">
    <ul class="nav__list container">
        <?php foreach ($categories as $category): ?>
            <li class="nav__item">
                <a href="../pages/all-lots.html"><?= htmlspecialchars ($category['name']) ?></a>
            </li>
        <?php endforeach; ?>
    </ul>
</nav>
<form class="form container form--invalid" action="/login.php" method="post">
    <h2>Вход</h2>
    <?php $class = isset($errors['email']) ? ' form__item--invalid' : '' ?>
    <div class="form__item<?= $class ?>">
        <label for="email">E-mail <sup>*</sup></label>
        <input id="email" type="text" name="email" placeholder="Введите e-mail" value="<?= htmlspecialchars($user['email']) ?>">
        <span class="form__error">
            <?php foreach ($errors['email'] ?? [] as $error):
                echo $error;?> <br>
            <?php endforeach; ?>
        </span>
    </div>
    <?php $class = isset($errors['password']) ? ' form__item--invalid' : '' ?>
    <div class="form__item form__item--last<?= $class ?>">
        <label for="password">Пароль <sup>*</sup></label>
        <input id="password" type="password" name="password" placeholder="Введите пароль">
        <span class="form__error">
            <?php foreach ($errors['password'] ?? [] as $error):
                echo $error;?> <br>
            <?php endforeach; ?>
        </span>
    </div>
    <button type="submit" class="button">Войти</button>
</form>
