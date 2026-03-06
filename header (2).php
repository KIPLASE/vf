<?php
if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED !== true) die();
?>
<!doctype html>
<html lang="ru">
<head>
    <meta charset="<?= LANG_CHARSET ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php $APPLICATION->ShowTitle(); ?></title>
    <?php $APPLICATION->ShowHead(); ?>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Philosopher:ital,wght@0,400;0,700;1,400;1,700&display=swap" rel="stylesheet">
</head>
<body>
<?php $APPLICATION->ShowPanel(); ?>

<header class="header">
    <div class="topbar">
        <div class="topbar__inner">
            <button class="burger" aria-label="Открыть меню" type="button">
                <span class="burger__lines" aria-hidden="true">
                    <span></span><span></span><span></span>
                </span>
            </button>

            <a class="logo-slot" href="<?= SITE_DIR ?>" aria-label="На главную">
                <img src="<?= SITE_TEMPLATE_PATH ?>/img/logoNEXT.png" alt="Логотип">
            </a>

            <div class="topbar__spacer"></div>

            <div class="topbar__right">
                <form class="search" action="/search/" method="get" role="search" aria-label="Поиск по сайту">
                    <input class="search__input" type="search" name="q">
                    <button class="search__btn" type="submit" aria-label="Найти">
                        <img class="icon-img" src="<?= SITE_TEMPLATE_PATH ?>/icons/search.svg" alt="">
                    </button>
                </form>

                <a class="icon-link icon-link--eye" href="#" aria-label="Версия для слабовидящих">
                    <img class="icon-img icon-img--eye" src="<?= SITE_TEMPLATE_PATH ?>/icons/eye.svg" alt="">
                </a>

                <a class="icon-link icon-link--acc" href="#" aria-label="Доступная среда">
                    <img class="icon-img icon-img--acc" src="<?= SITE_TEMPLATE_PATH ?>/icons/access.svg" alt="">
                </a>

                <a class="login" href="#">Вход</a>
            </div>
        </div>
    </div>

    <nav class="subnav" aria-label="Верхнее меню">
        <ul class="subnav__list">
            <li><a href="#">Новости</a></li>
            <li><a href="#">Личный кабинет Абитуриента</a></li>
            <li><a href="#">Форма связи</a></li>
            <li><a href="#">Контакты</a></li>
        </ul>
    </nav>

    <nav class="mainnav" aria-label="Основное меню">
        <div class="pill">
            <ul class="pill__list">
                <li><a href="#">Главная</a></li>
                <li><a href="#">Об образовательной организации</a></li>
                <li><a href="#">Наука</a></li>
                <li><a href="#">Структура</a></li>
                <li><a href="#">Воспитательная работа</a></li>
            </ul>
        </div>
    </nav>
</header>