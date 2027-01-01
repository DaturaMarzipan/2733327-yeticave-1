<?php

/** @var array $lot_inf */
/** @var array $bids */
/** @var int $bids_amount */
/** @var int $new_bid */
/** @var array $categories */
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
        <section class="lot-item container">
            <h2><?= htmlspecialchars($lot_inf['name']) ?></h2>
            <div class="lot-item__content">
                <div class="lot-item__left">
                    <div class="lot-item__image">
                        <img src="../<?= htmlspecialchars($lot_inf['image_path']) ?>" width="730" height="548" alt="Сноуборд">
                    </div>
                    <p class="lot-item__category">Категория: <span><?= htmlspecialchars($lot_inf['cat']) ?></span></p>
                    <p class="lot-item__description"><?= htmlspecialchars($lot_inf['description']) ?></p>
                </div>
                <?php if (isset($_SESSION['user'])) :?>
                    <div class="lot-item__right">
                        <div class="lot-item__state">
                            <?php if (count_time($lot_inf['expire_time'])['hours'] === '00'):?>
                                <div class="lot-item__timer timer timer--finishing">
                                    <span><?= count_time($lot_inf['expire_time'])['hours'] ?> : <?= count_time($lot_inf['expire_time'])['minutes'] ?></span>
                                </div>
                            <?php else:?>
                                <div class="lot-item__timer timer">
                                    <span><?= count_time($lot_inf['expire_time'])['hours'] ?> : <?= count_time($lot_inf['expire_time'])['minutes'] ?></span>
                                </div>
                            <?php endif; ?>
                            <div class="lot-item__cost-state">
                                <div class="lot-item__rate">
                                    <span class="lot-item__amount">Текущая цена</span>
                                    <span class="lot-item__cost"><?= format_price($lot_inf['current_price']) ?></span>
                                </div>
                                <div class="lot-item__min-cost">
                                    Мин. ставка <span><?= format_price($new_bid) ?></span>
                                </div>
                            </div>
                            <form class="lot-item__form" action="https://echo.htmlacademy.ru" method="post" autocomplete="off">
                                <p class="lot-item__form-item form__item form__item--invalid">
                                    <label for="cost">Ваша ставка</label>
                                    <input id="cost" type="text" name="cost" placeholder="<?= $new_bid ?>">
                                    <span class="form__error">Введите ставку</span>
                                </p>
                                <button type="submit" class="button">Сделать ставку</button>
                            </form>
                        </div>
                    <?php endif; ?>
                    <div class="history">
                        <h3>История ставок (<span><?= $bids_amount ?></span>)</h3>
                        <table class="history__list">
                            <?php if ($bids) : foreach ($bids as $bid): ?>
                                <tr class="history__item">
                                    <td class="history__name"><?= htmlspecialchars($bid['username']) ?></td>
                                    <td class="history__price"><?= format_price($bid['price']) ?></td>
                                    <td class="history__time"><?= count_bid_time($bid['placing_time'] ) ?></td>
                                </tr>
                                <?php endforeach;endif ?>

                        </table>
                    </div>
                </div>
            </div>
        </section>

