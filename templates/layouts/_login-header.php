<?php

?>
<div class="main-header__container container">
    <h1 class="visually-hidden">YetiCave</h1>
    <a class="main-header__logo" href="../../index.php">
        <img src="../../img/logo.svg" width="160" height="39" alt="Логотип компании YetiCave">
    </a>
    <form class="main-header__search" method="get" action="https://echo.htmlacademy.ru" autocomplete="off">
        <input type="search" name="search" placeholder="Поиск лота">
        <input class="main-header__search-btn" type="submit" name="find" value="Найти">
    </form>

    <nav class="user-menu">
            <ul class="user-menu__list">
                <li class="user-menu__item">
                    <a href="/sign-up.php">Регистрация</a>
                </li>
                <li class="user-menu__item">
                    <a href="/login.php">Вход</a>
                </li>
            </ul>
    </nav>
</div>
