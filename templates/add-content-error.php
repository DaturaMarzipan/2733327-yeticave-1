<?php

/** @var array<array{id: int, name: string, code: string}> $categories */
/** @var array $errors */
/** @var array $new_lot */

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

    <form class="form form--add-lot container form--invalid" action="../add.php" method="post" enctype="multipart/form-data">
      <h2>Добавление лота</h2>
      <div class="form__container-two">

        <?php $class = isset($errors['lot-name']) ? ' form__item--invalid' : "" ?>
        <div class="form__item<?= $class ?>">
          <label for="lot-name">Наименование <sup>*</sup></label>
          <input id="lot-name" type="text" name="lot-name" placeholder="Введите наименование лота" value="<?= htmlspecialchars($new_lot['lot-name']) ?>">
            <span class="form__error">
            <?php foreach ($errors['lot-name'] ?? [] as $error):
                echo $error;?> <br>
            <?php endforeach; ?>
        </span>
        </div>

        <?php $class = isset($errors['category']) ? ' form__item--invalid' : "" ?>
        <div class="form__item<?= $class?>">
          <label for="category">Категория <sup>*</sup></label>
          <select id="category" name="category">
              <option selected disabled>Выберите категорию</option>
              <?php foreach ($categories as $category): ?>
                <option value="<?= $category['id'] ?>"><?= htmlspecialchars($category['name']) ?></option>
              <?php endforeach; ?>
          </select>
            <span class="form__error">
            <?php foreach ($errors['category'] ?? [] as $error):
                echo $error;?> <br>
            <?php endforeach; ?>
        </span>
        </div>
      </div>

      <?php $class = isset($errors['message']) ? ' form__item--invalid' : "" ?>
      <div class="form__item form__item--wide<?= $class?>">
        <label for="message">Описание <sup>*</sup></label>
        <textarea id="message" name="message" placeholder="Напишите описание лота" ><?= htmlspecialchars($new_lot['message']) ?></textarea>
          <span class="form__error">
            <?php foreach ($errors['message'] ?? [] as $error):
                echo $error;?> <br>
            <?php endforeach; ?>
        </span>
      </div>

      <?php $class = isset($errors['lot-img']) ? ' form__item--invalid' : "";
            $text = isset($errors['lot-img']) ? $errors['lot-img'][0] : htmlspecialchars($_FILES['lot-img']['name']); ?>
      <div class="form__item form__item--file<?= $class?>">
        <label>Изображение <sup>*</sup></label>
        <div class="form__input-file">
          <input class="visually-hidden" type="file" id="lot-img" name="lot-img" value="<?= htmlspecialchars($_FILES['lot-img']['tmp_name']) ?>">
          <label for="lot-img">
              <?= $text ?>
          </label>
        </div>
      </div>

      <?php $class = isset($errors['lot-rate']) ? ' form__item--invalid' : "" ?>
      <div class="form__container-three">
        <div class="form__item form__item--small<?= $class?>">
          <label for="lot-rate">Начальная цена <sup>*</sup></label>
          <input id="lot-rate" type="text" name="lot-rate" placeholder="0" value="<?= htmlspecialchars($new_lot['lot-rate']) ?>">
            <span class="form__error">
            <?php foreach ($errors['lot-rate'] ?? [] as $error):
                echo $error;?> <br>
            <?php endforeach; ?>
        </span>
        </div>

        <?php $class = isset($errors['lot-step']) ? ' form__item--invalid' : "" ?>
        <div class="form__item form__item--small<?= $class?>">
          <label for="lot-step">Шаг ставки <sup>*</sup></label>
          <input id="lot-step" type="text" name="lot-step" placeholder="0" value="<?= htmlspecialchars($new_lot['lot-step']) ?>">
            <span class="form__error">
            <?php foreach ($errors['lot-step'] ?? [] as $error):
                echo $error;?> <br>
            <?php endforeach; ?>
        </span>
        </div>

        <?php $class = isset($errors['lot-date']) ? ' form__item--invalid' : "" ?>
        <div class="form__item<?= $class?>">
          <label for="lot-date">Дата окончания торгов <sup>*</sup></label>
          <input class="form__input-date" id="lot-date" type="text" name="lot-date" placeholder="Введите дату в формате ГГГГ-ММ-ДД" value="<?= htmlspecialchars($new_lot['lot-date']) ?>">
            <span class="form__error">
            <?php foreach ($errors['lot-date'] ?? [] as $error):
                echo $error;?> <br>
            <?php endforeach; ?>
        </span>
        </div>
      </div>
      <span class="form__error form__error--bottom">Пожалуйста, исправьте ошибки в форме.</span>
      <button type="submit" class="button">Добавить лот</button>
    </form>
