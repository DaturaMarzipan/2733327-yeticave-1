<?php

/** @var array<array{name: string, code: string}> $categories */
/** @var array<array{name: string,
 *      image_path: string,
 *      cat: string,
 *      starting_bid: int,
 *      expire_time: string,
 *      current_price: int }> $lots */

?>
<main class="container">
<section class="promo">
    <h2 class="promo__title">Нужен стафф для катки?</h2>
    <p class="promo__text">На нашем интернет-аукционе ты найдёшь самое эксклюзивное сноубордическое и горнолыжное снаряжение.</p>
    <ul class="promo__list">

        <?php foreach ($categories as $category): ?>
            <li class="promo__item promo__item--"<?= htmlspecialchars($category['code']) ?>>
                <a class="promo__link" href="pages/all-lots.html"><?= htmlspecialchars ($category['name']) ?></a>
            </li>
        <?php endforeach; ?>

    </ul>
</section>
<section class="lots">
    <div class="lots__header">
        <h2>Открытые лоты</h2>
    </div>
    <ul class="lots__list">

        <?php foreach ($lots as $lot): ?>
            <li class="lots__item lot">
                <div class="lot__image">
                    <img src="<?= htmlspecialchars($lot['image_path']) ?>" width="350" height="260" alt="">
                </div>
                <div class="lot__info">
                    <span class="lot__category"><?= htmlspecialchars($lot['cat']) ?></span>
                    <h3 class="lot__title"><a class="text-link" href="lot.php?tab=<?= ($lot['id']) ?>"><?= htmlspecialchars($lot['name']) ?></a></h3>
                    <div class="lot__state">
                        <div class="lot__rate">
                            <span class="lot__amount"><?= format_price($lot['starting_bid']) ?></span>
                            <span class="lot__cost">
                                <?= format_price($lot['current_price']) ?></span>
                        </div>
                        <?php if (count_time($lot['expire_time'])['hours'] === '00'):?>
                            <div class="lot-item__timer timer timer--finishing">
                                <span><?= count_time($lot['expire_time'])['hours'] ?> : <?= count_time($lot['expire_time'])['minutes'] ?></span>
                            </div>
                        <?php else:?>
                            <div class="lot-item__timer timer">
                                <span><?= count_time($lot['expire_time'])['hours'] ?> : <?= count_time($lot['expire_time'])['minutes'] ?></span>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </li>
        <?php endforeach;?>

    </ul>
</section>
</main>
