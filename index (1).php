<?php
require($_SERVER["DOCUMENT_ROOT"]."/bitrix/header.php");
$APPLICATION->SetTitle("Главная");
?>

<main class="home">
    <section class="hero">
        <div class="hero__band"></div>

        <div class="home__inner">
            <div class="slider" data-slider="home" aria-label="Слайдер">
                <button class="slider__nav slider__nav--prev" type="button" aria-label="Предыдущий слайд">
                    <svg viewBox="0 0 24 24" aria-hidden="true">
                        <path d="M14.5 5.5 8 12l6.5 6.5" fill="none" stroke="currentColor" stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round"></path>
                    </svg>
                </button>

                <div class="slider__viewport">
                    <a class="slider__slide is-active" href="#" data-slide>
                        <img src="<?= SITE_TEMPLATE_PATH ?>/slides/S1.png" alt="">
                    </a>
                    <a class="slider__slide" href="#" data-slide>
                        <img src="<?= SITE_TEMPLATE_PATH ?>/slides/S2.png" alt="">
                    </a>
                    <a class="slider__slide" href="#" data-slide>
                        <img src="<?= SITE_TEMPLATE_PATH ?>/slides/S3.png" alt="">
                    </a>
                    <a class="slider__slide" href="#" data-slide>
                        <img src="<?= SITE_TEMPLATE_PATH ?>/slides/S4.png" alt="">
                    </a>
                </div>

                <button class="slider__nav slider__nav--next" type="button" aria-label="Следующий слайд">
                    <svg viewBox="0 0 24 24" aria-hidden="true">
                        <path d="M9.5 5.5 16 12l-6.5 6.5" fill="none" stroke="currentColor" stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round"></path>
                    </svg>
                </button>

                <div class="slider__dots" role="tablist" aria-label="Переключение слайдов">
                    <button class="slider__dot is-active" type="button" aria-label="Слайд 1"></button>
                    <button class="slider__dot" type="button" aria-label="Слайд 2"></button>
                    <button class="slider__dot" type="button" aria-label="Слайд 3"></button>
                    <button class="slider__dot" type="button" aria-label="Слайд 4"></button>
                </div>
            </div>

            <div class="intro">
                <div class="intro__title">Волжский филиал Волгоградского Государственного Университета</div>
                <div class="intro__subtitle">От слова - к делу!</div>
            </div>

           <section class="tiles" aria-label="Блоки">
    <div class="tiles__row tiles__row--top">
        <a class="tile" href="#" aria-label="Абитуриенту">
            <img src="/buttonsnext/abiterient.jpg" alt="Абитуриенту">
        </a>

        <a class="tile" href="#" aria-label="Студенту">
            <img src="/buttonsnext/student.jpg" alt="Студенту">
        </a>

        <a class="tile" href="#" aria-label="Сотруднику">
            <img src="/buttonsnext/sotrud.jpg" alt="Сотруднику">
        </a>
    </div>

    <div class="tiles__row tiles__row--bottom">
        <a class="tile" href="#" aria-label="Выпускнику">
            <img src="/buttonsnext/vipusk.jpg" alt="Выпускнику">
        </a>

        <a class="tile" href="#" aria-label="Партнёру">
            <img src="/buttonsnext/partner.jpg" alt="Партнёру">
        </a>

        <a class="tile" href="#" aria-label="Дополнительное образование">
            <img src="/buttonsnext/dopobr.jpg" alt="Дополнительное образование">
        </a>
    </div>
</section>

            <section class="quick" aria-label="Быстрые кнопки">
                <a class="quick__item" href="#" aria-label="Быстрая кнопка 1">
                    <img src="<?= SITE_TEMPLATE_PATH ?>/images/quick/1.png" alt="">
                </a>
                <a class="quick__item" href="#" aria-label="Быстрая кнопка 2">
                    <img src="<?= SITE_TEMPLATE_PATH ?>/images/quick/2.png" alt="">
                </a>
                <a class="quick__item" href="#" aria-label="Быстрая кнопка 3">
                    <img src="<?= SITE_TEMPLATE_PATH ?>/images/quick/3.png" alt="">
                </a>
                <a class="quick__item" href="#" aria-label="Быстрая кнопка 4">
                    <img src="<?= SITE_TEMPLATE_PATH ?>/images/quick/4.png" alt="">
                </a>
                <a class="quick__item" href="#" aria-label="Быстрая кнопка 5">
                    <img src="<?= SITE_TEMPLATE_PATH ?>/images/quick/5.png" alt="">
                </a>
                <a class="quick__item" href="#" aria-label="Быстрая кнопка 6">
                    <img src="<?= SITE_TEMPLATE_PATH ?>/images/quick/6.png" alt="">
                </a>
            </section>

            <section class="social" aria-label="Мы в соц сетях">
                <div class="social__title">Мы в соц сетях</div>

                <div class="social__grid">
                    <a class="social__item" href="#" aria-label="Соцсеть 1">
                        <div class="social__logo">
                            <img src="<?= SITE_TEMPLATE_PATH ?>/icons/vf.png" alt="">
                        </div>
                        <div class="social__caption">Волжский филиал<br>ВолГУ</div>
                    </a>

                    <a class="social__item" href="#" aria-label="Соцсеть 2">
                        <div class="social__logo">
                            <img src="<?= SITE_TEMPLATE_PATH ?>/icons/so.png" alt="">
                        </div>
                        <div class="social__caption">Совет<br>обучающихся</div>
                    </a>

                    <a class="social__item" href="#" aria-label="Соцсеть 3">
                        <div class="social__logo">
                            <img src="<?= SITE_TEMPLATE_PATH ?>/icons/po.png" alt="">
                        </div>
                        <div class="social__caption">Профсоюзная<br>организация</div>
                    </a>

                    <a class="social__item" href="#" aria-label="Соцсеть 4">
                        <div class="social__logo">
                            <img src="<?= SITE_TEMPLATE_PATH ?>/icons/vc.png" alt="">
                        </div>
                        <div class="social__caption">Волонтерская<br>организация</div>
                    </a>
                </div>
            </section>
        </div>
    </section>
</main>

<script src="<?= SITE_TEMPLATE_PATH ?>/slider.js" defer></script>

<?php
require($_SERVER["DOCUMENT_ROOT"]."/bitrix/footer.php");
?>