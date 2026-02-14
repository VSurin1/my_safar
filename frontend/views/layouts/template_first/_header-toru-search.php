<?php

use yii\bootstrap4\Html;

$this->registerCssFile("@web/css/header.css");
$this->registerJsFile("@web/js/app.js");
$this->registerJsFile("@web/js/header.js");

$currency = Yii::$app->session->get('currency') ? Yii::$app->session->get('currency') : 'usd';
$currency = strtoupper($currency);
?>


<header data-spollers="1280,max" class="header">
    <div class="header__container">
        <a href="/" class="header__logo logo">
            <div class="logo__image-ibg">
                <img src="/img/logo.svg" alt="logo">
            </div>
            <span class="logo__text logo__text_hidden">Safar Travel</span>
        </a>
        <div class="header__menu menu">
            <nav class="menu__body">
                <div class="menu__top">
                    <h4 class="menu__title">Навигация</h4>
                    <button class="menu__exit">
                        <svg width="18" height="18" viewBox="0 0 18 18" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path d="M1 1L17.5 17.5" stroke="#104050" stroke-linejoin="round" />
                            <path d="M17.5 1L1 17.5" stroke="#104050" stroke-linejoin="round" />
                        </svg>
                    </button>
                </div>
                <ul class="menu__list">
                    <li class="menu__item">
                        <a data-spoller href="#" class="menu__link-title menu-btn-about-us-popup"><span class="_icon-widgets">О нас</span></a>
                        <div class="sub-menu__body">
                            <ul class="sub-menu__list">
                                <li>
                                    <a href="#" class="menu__link">Категория 1</a>
                                </li>
                                <li>
                                    <a href="#" class="menu__link">Категория 2</a>
                                </li>
                                <li>
                                    <a href="#" class="menu__link">Категория 3</a>
                                </li>
                                <li>
                                    <a href="#" class="menu__link">Категория 4</a>
                                </li>
                            </ul>
                        </div>
                    </li>
                    <li class="menu__item">
                        <a data-spoller href="/partner" class="menu__link-title"><span class="_icon-partners">Партнерам</span></a>
                        <div class="sub-menu__body">
                            <ul class="sub-menu__list">
                                <li>
                                    <a href="#" class="menu__link">Категория 1</a>
                                </li>
                                <li>
                                    <a href="#" class="menu__link">Категория 2</a>
                                </li>
                                <li>
                                    <a href="#" class="menu__link">Категория 3</a>
                                </li>
                                <li>
                                    <a href="#" class="menu__link">Категория 4</a>
                                </li>
                            </ul>
                        </div>
                    </li>
                    <li class="menu__item">
                        <a data-spoller href="/agent" class="menu__link-title"><span class="_icon-agents">Агентам</span></a>
                        <div class="sub-menu__body">
                            <ul class="sub-menu__list">
                                <li>
                                    <a href="#" class="menu__link">Категория 1</a>
                                </li>
                                <li>
                                    <a href="#" class="menu__link">Категория 2</a>
                                </li>
                                <li>
                                    <a href="#" class="menu__link">Категория 3</a>
                                </li>
                                <li>
                                    <a href="#" class="menu__link">Категория 4</a>
                                </li>
                            </ul>
                        </div>
                    </li>
                    <li class="menu__item menu__item_no-flex _icon-contacts"><a href="#" class="menu__link-title actions-header__contacts _icon-call menu-btn-contacts-popup"><span>Контакты</span></a></li>
                </ul>
                <div class="menu__footer"></div>
            </nav>
            <button type="button" class="menu__button _icon-widgets">
                <span class="_icon-arrow">Меню</span>
            </button>
        </div>
        <div class="header__information information-header">
            <div class="information-header__left">
                <button type="button" class="information-header__link-tours link-tours">
                    <span class="link-tours__count num-count">12</span>
                    <span class="header__nearest link-tours__text">Ближайшие даты туров</span>
                </button>
                <button type="button" class="information-header__button-calendar _icon-calendar">
                    <span class="information-header__count-calendar num-count">12</span>
                </button>
                <div data-da=".menu__footer, 991.98" class="information-header__actions actions-header">
                    <button type="button" class="actions-header__button _active-icon _icon-notifications">
                        <span class="actions-header__notifications-count"></span>
                    </button>

                    <div data-select data-selected-close class="currency _icon-language">
                        <button data-selected type="button" class="currency__selected"></button>
                        <div class="currency__items currency__items_language">
                            <div class="currency__body">
                                <div class="currency__top">
                                    <button data-select-close-btn type="button" class="currency__back-button _icon-back-arrow">Вернуться назад</button>
                                    <picture>
                                        <source srcset="/img/background-image.webp" type="image/webp"><img class="currency__top-bg" src="/img/background-image.jpg" alt="background-image">
                                    </picture>
                                    <div class="currency__top-text">Выберите язык</div>
                                </div>
                                <ul class="currency__list">
                                    <li class="currency__item">
                                        <label class="currency__wrapper">
                                            <input class="inp-hidden" type="radio" name="currency" checked value="RU">
                                            <span class="currency__content">
														<span class="currency__icon">
															<img src="/img/currency/russia.svg" alt="Russia">
														</span>
														<span>Русский</span>
													</span>
                                        </label>
                                    </li>
                                    <!--                                    <li class="currency__item">-->
                                    <!--                                        <label class="currency__wrapper">-->
                                    <!--                                            <input class="inp-hidden" type="radio" name="currency" value="ENG">-->
                                    <!--                                            <span class="currency__content">-->
                                    <!--														<span class="currency__icon">-->
                                    <!--															<img src="/img/currency/america.svg" alt="English">-->
                                    <!--														</span>-->
                                    <!--														<span>Английский</span>-->
                                    <!--													</span>-->
                                    <!--                                        </label>-->
                                    <!--                                    </li>-->
                                </ul>
                            </div>
                        </div>
                    </div>

                    <div data-select="value" data-selected-close class="currency">
                        <button data-selected type="button" class="currency__selected currency__selected_usd">USD</button>
                        <div class="currency__items">
                            <div class="currency__top">
                                <button data-select-close-btn type="button" class="currency__back-button _icon-back-arrow">Вернуться назад</button>
                                <picture>
                                    <source srcset="/img/background-image.webp" type="image/webp"><img class="currency__top-bg" src="/img/background-image.jpg" alt="background-image">
                                </picture>
                                <div class="currency__top-text">Выберите валюту</div>
                            </div>
                            <ul class="currency__list">
                                <li class="currencies_item currency__item" data-currency="USD">
                                    <label class="currency__wrapper">
                                        <input class="inp-hidden" type="radio" name="currency" value="USD">
                                        <span class="currency__content">
													<span class="currency__icon">
														<img src="/img/currency/america.svg" alt="USD">
													</span>
													<span>USD</span>
												</span>
                                    </label>
                                </li>
                                <li class="currencies_item currency__item" data-currency="KGS">
                                    <label class="currency__wrapper">
                                        <input class="inp-hidden" type="radio" name="currency" value="KGS">
                                        <span class="currency__content">
													<span class="currency__icon">
														<img src="/img/currency/america.svg" alt="KGS">
													</span>
													<span>KGS</span>
												</span>
                                    </label>
                                </li>
                                <li class="currencies_item currency__item" data-currency="KZT">
                                    <label class="currency__wrapper">
                                        <input class="inp-hidden" type="radio" name="currency" value="KZT">
                                        <span class="currency__content">
                                            <span class="currency__icon">
                                                <img src="/img/currency/america.svg" alt="KZT">
                                            </span>
                                            <span>KZT</span>
                                        </span>
                                    </label>
                                </li>
                                <li class="currencies_item currency__item" data-currency="UZS">
                                    <label class="currency__wrapper">
                                        <input class="inp-hidden" type="radio" name="currency" value="UZS">
                                        <span class="currency__content">
                                            <span class="currency__icon">
                                                <img src="/img/currency/america.svg" alt="UZS">
                                            </span>
                                            <span>UZS</span>
                                        </span>
                                    </label>
                                </li>
                                <li class="currencies_item currency__item" data-currency="RUB">
                                    <label class="currency__wrapper">
                                        <input class="inp-hidden" type="radio" name="currency" value="RUB">
                                        <span class="currency__content">
													<span class="currency__icon">
														<img src="/img/currency/america.svg" alt="RUB">
													</span>
													<span>RUB</span>
												</span>
                                    </label>
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
            <div class="header__line"></div>
            <?php if (Yii::$app->user->isGuest) { ?>
                <div class="header__user-no-authorized no-user-authorized">
                    <div class="no-user-authorized__avatar _icon-user"></div>
                    <div class="no-user-authorized__body">
                        <h5 class="no-user-authorized__name"><?= Html::a('Регистрация', ['site/signup'], ['class' => 'btn-open-popup-registry']) ?></h5>
                        <p class="no-user-authorized__description"><?= Html::a('Вход', ['site/login'], ['class' => 'btn-open-popup-login']) ?></p>
                    </div>
                </div>
            <?php } else { ?>
                <div class="header__user-authorized user-authorized">
                    <div class="user-authorized__avatar-ibg">
                        <picture>
                            <?php if ( Yii::$app->user->identity->userDetail->img) { ?>
                                <source srcset="/uploads/users/<?= Yii::$app->user->identity->userDetail->img ?>" type="image"><img src="/uploads/users/<?= Yii::$app->user->identity->userDetail->img ?>" alt="user avatar">
                            <?php } else {  ?>
                                <source srcset="/img/users/profile/img_not_found.png" type="image/png"><img src="/img/users/profile/img_not_found.png" alt="user avatar">
                            <?php } ?>
                        </picture>
                    </div>
                    <div class="user-authorized__body">
                        <h5 class="user-authorized__name">
                            <?= Yii::$app->user->identity->userDetail->getFullName() ?>
                        </h5>
                        <p class="user-authorized__description"><?= Yii::$app->user->identity->isAgent() ? 'Агент' : 'Турист' ?></p>
                    </div>
                    <div class="header__user-info info-user">
                        <div class="info-user__header">
                            <div class="info-user__body  user-authorized user-authorized_no-arrow">
                                <div class="user-authorized__avatar-ibg">
                                    <picture>
                                        <?php if ( Yii::$app->user->identity->userDetail->img) { ?>
                                            <source srcset="/uploads/users/<?= Yii::$app->user->identity->userDetail->img ?>" type="image"><img src="/uploads/users/<?= Yii::$app->user->identity->userDetail->img ?>" alt="user avatar">
                                        <?php } else {  ?>
                                            <source srcset="/img/users/profile/img_not_found.png" type="image/png"><img src="/img/users/profile/img_not_found.png" alt="user avatar">
                                        <?php } ?>
                                    </picture>
                                </div>
                                <div class="user-authorized__body user-authorized__body_vissable">
                                    <h5 class="user-authorized__name user-authorized__name_visable">
                                        <?= Yii::$app->user->identity->userDetail->getFullName() ?>
                                    </h5>
                                    <p class="user-authorized__description"><?= Yii::$app->user->identity->isAgent() ? 'Агент' : 'Турист' ?></p>
                                </div>
                                <button type="button" class="user-authorized__button-exit"> <?= Html::a('Выход', ['site/logout']) ?></button>
                            </div>
                            <picture>
                                <source srcset="/img/background-image.webp" type="image/webp"><img src="/img/background-image.jpg" alt="bg" class="info-user__image">
                            </picture>
                        </div>
                        <div class="info-user__navigation navigation-user">
                            <div class="navigation-user__title">Навигация</div>
                            <nav class="navigation-user__menu">
                                <ul class="navigation-user__list">
                                    <li class="navigation-user__item">
                                        <a href="/user/requests" class="navigation-user__link">Заказы</a>
                                        <span class="navigation-user__count num-count num-count_brand-color">+1</span>
                                    </li>
                                    <li class="navigation-user__item">
                                        <a href="/user-transaction" class="navigation-user__link">Баланс</a>
                                    </li>
                                    <li class="navigation-user__item">
                                        <a href="/user/settings" class="navigation-user__link">Настройки</a>
                                    </li>
                                </ul>
                            </nav>
                        </div>
                    </div>
                </div>
            <?php } ?>
        </div>
    </div>
</header>


<aside class="aside">
    <div class="aside__header">
        <h4 class="aside__title">Что нового?</h4>
        <button type="button" class="aside__exit">
            <svg width="18" height="18" viewBox="0 0 18 18" fill="none" xmlns="http://www.w3.org/2000/svg">
                <path d="M1 1L17 17" stroke="white" stroke-width="2" stroke-linejoin="round" />
                <path d="M17 1L1 17" stroke="white" stroke-width="2" stroke-linejoin="round" />
            </svg>

        </button>
    </div>
    <div class="aside__content">
        <article class="aside__item item-card">
            <div class="item-card__top">
                <div class="item-card__label">Новости</div>
                <time class="item-card__date" datetime="2021-05-11">11 Мая 2021</time>
            </div>
            <h3 class="item-card__title">Новости</h3>
            <a href="#" class="item-card__image-ibg">
                <picture><source srcset="/img/blog/photo01.webp" type="image/webp"><img src="/img/blog/photo01.jpg" alt="image"></picture>
            </a>
            <div class="item-card__text">
                <p>Lorem ipsum dolor sit amet consectetur adipisicing elit. Dolorem nesciunt repellat alias porro molestiae sit fugit sunt laudantium dignissimos facilis!</p>
            </div>
        </article>
        <article class="aside__item item-card">
            <div class="item-card__top">
                <div class="item-card__label">Новости</div>
                <time class="item-card__date" datetime="2021-05-11">11 Мая 2021</time>
            </div>
            <h3 class="item-card__title">Новости Новости Новости Новости</h3>
            <a href="#" class="item-card__image-ibg">
                <picture><source srcset="/img/blog/photo01.webp" type="image/webp"><img src="/img/blog/photo01.jpg" alt="image"></picture>
            </a>
            <div class="item-card__text">
                <p>Lorem ipsum dolor sit amet consectetur adipisicing elit. Dolorem nesciunt repellat alias porro molestiae sit fugit sunt laudantium dignissimos facilis!</p>
            </div>
        </article>
        <article class="aside__item item-card">
            <div class="item-card__top">
                <div class="item-card__label">Новости</div>
                <time class="item-card__date" datetime="2021-05-11">11 Мая 2021</time>
            </div>
            <h3 class="item-card__title">Новости</h3>
            <a href="#" class="item-card__image-ibg">
                <picture><source srcset="/img/blog/photo01.webp" type="image/webp"><img src="/img/blog/photo01.jpg" alt="image"></picture>
            </a>
            <div class="item-card__text">
                <p>Lorem ipsum dolor sit amet consectetur adipisicing elit. Dolorem nesciunt repellat alias porro molestiae sit fugit sunt laudantium dignissimos facilis!</p>
                <p>Lorem ipsum dolor sit amet consectetur adipisicing elit. Dolorem nesciunt repellat alias porro molestiae sit fugit sunt laudantium dignissimos facilis!</p>
            </div>
        </article>
        <article class="aside__item item-card">
            <div class="item-card__top">
                <div class="item-card__label">Новости</div>
                <time class="item-card__date" datetime="2021-05-11">11 Мая 2021</time>
            </div>
            <h3 class="item-card__title">Новости</h3>
            <a href="#" class="item-card__image-ibg">
                <picture><source srcset="/img/blog/photo01.webp" type="image/webp"><img src="/img/blog/photo01.jpg" alt="image"></picture>
            </a>
            <div class="item-card__text">
                <p>Lorem ipsum dolor sit amet consectetur adipisicing elit. Dolorem nesciunt repellat alias porro molestiae sit fugit sunt laudantium dignissimos facilis!</p>
            </div>
        </article>
    </div>
</aside>

<div style="display: none">
    <?= $this->params['tourHeaderFilter'] ?? '' ?>
</div>

<script>
    const currency = '<?= $currency; ?>';
    const input = document.querySelector('input[value=' + currency + ']');

    input.checked = true;

    const button = document.querySelector('.currency__selected_usd');
    button.textContent = currency;
</script>

