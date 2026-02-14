<?php

use yii\bootstrap4\Html;
?>

<link rel="stylesheet" href="/css/template_first/style-search-tours">

<header class="header-action">
    <div class="container">
        <div class="header__union">
            <a href="/" class="header__logo">
                <img src="/img/icons/logo-white.svg" alt="logo">
            </a>
            <ul class="header__navigation">
                <li class="navigation__link aLink">
                    <a href="/" class="aLink">Туры 2024
                        <svg width="8" height="9" viewBox="0 0 8 9" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path
                                    d="M6.4932 0.9178C6.4478 0.645415 6.19019 0.461405 5.9178 0.506802L1.47903 1.2466C1.20664 1.292 1.02263 1.54961 1.06803 1.82199C1.11343 2.09438 1.37104 2.27839 1.64343 2.23299L5.589 1.5754L6.2466 5.52097C6.292 5.79336 6.54961 5.97737 6.822 5.93197C7.09438 5.88657 7.27839 5.62896 7.23299 5.35657L6.4932 0.9178ZM1.40687 8.29062L6.40687 1.29062L5.59313 0.70938L0.593133 7.70938L1.40687 8.29062Z"
                                    fill="white" />
                        </svg>
                    </a>
                </li>
                <li class="navigation__link aLink">
                    <a href="/visa" class="aLink">Виза
                        <svg width="8" height="9" viewBox="0 0 8 9" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path
                                    d="M6.4932 0.9178C6.4478 0.645415 6.19019 0.461405 5.9178 0.506802L1.47903 1.2466C1.20664 1.292 1.02263 1.54961 1.06803 1.82199C1.11343 2.09438 1.37104 2.27839 1.64343 2.23299L5.589 1.5754L6.2466 5.52097C6.292 5.79336 6.54961 5.97737 6.822 5.93197C7.09438 5.88657 7.27839 5.62896 7.23299 5.35657L6.4932 0.9178ZM1.40687 8.29062L6.40687 1.29062L5.59313 0.70938L0.593133 7.70938L1.40687 8.29062Z"
                                    fill="white" />
                        </svg>
                    </a>
                </li>
                <li class="navigation__link aLink">
                    <a href="/transfer" class="aLink">Трансфер
                        <svg width="8" height="9" viewBox="0 0 8 9" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path
                                    d="M6.4932 0.9178C6.4478 0.645415 6.19019 0.461405 5.9178 0.506802L1.47903 1.2466C1.20664 1.292 1.02263 1.54961 1.06803 1.82199C1.11343 2.09438 1.37104 2.27839 1.64343 2.23299L5.589 1.5754L6.2466 5.52097C6.292 5.79336 6.54961 5.97737 6.822 5.93197C7.09438 5.88657 7.27839 5.62896 7.23299 5.35657L6.4932 0.9178ZM1.40687 8.29062L6.40687 1.29062L5.59313 0.70938L0.593133 7.70938L1.40687 8.29062Z"
                                    fill="white" />
                        </svg>
                    </a>
                </li>
                <li class="navigation__link">
                    <a href="#" class="aLink menu-btn-about-us-popup">О нас
                        <svg width="8" height="9" viewBox="0 0 8 9" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path
                                    d="M6.4932 0.9178C6.4478 0.645415 6.19019 0.461405 5.9178 0.506802L1.47903 1.2466C1.20664 1.292 1.02263 1.54961 1.06803 1.82199C1.11343 2.09438 1.37104 2.27839 1.64343 2.23299L5.589 1.5754L6.2466 5.52097C6.292 5.79336 6.54961 5.97737 6.822 5.93197C7.09438 5.88657 7.27839 5.62896 7.23299 5.35657L6.4932 0.9178ZM1.40687 8.29062L6.40687 1.29062L5.59313 0.70938L0.593133 7.70938L1.40687 8.29062Z"
                                    fill="white" />
                        </svg>
                    </a>
                </li>
                <li class="navigation__link">
                    <a href="#" class="aLink menu-btn-contacts-popup">Контакты
                        <svg width="8" height="9" viewBox="0 0 8 9" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path
                                    d="M6.4932 0.9178C6.4478 0.645415 6.19019 0.461405 5.9178 0.506802L1.47903 1.2466C1.20664 1.292 1.02263 1.54961 1.06803 1.82199C1.11343 2.09438 1.37104 2.27839 1.64343 2.23299L5.589 1.5754L6.2466 5.52097C6.292 5.79336 6.54961 5.97737 6.822 5.93197C7.09438 5.88657 7.27839 5.62896 7.23299 5.35657L6.4932 0.9178ZM1.40687 8.29062L6.40687 1.29062L5.59313 0.70938L0.593133 7.70938L1.40687 8.29062Z"
                                    fill="white" />
                        </svg>
                    </a>
                </li>
            </ul>
            <div class="header__box">
                <div class="header__profile">
                  <span class="aLink"><i class="fa fa-user" aria-hidden="true"></i>
                    <?php if (Yii::$app->user->isGuest || empty(Yii::$app->user->identity->userDetail->full_name)) { ?>
                        <span class="profile__text">Профиль</span>
                    <?php } else { ?>
                        <span class="profile__text"><?= Yii::$app->user->identity->userDetail->full_name ?></span>
                    <?php } ?>
                  </span>
                    <div class="profile__items">
                        <div class="close"><i class="fa fa-times" aria-hidden="true"></i></div>
                        <?php if (Yii::$app->user->isGuest): ?>
                            <div class="profile__item">
                                <?= Html::a('Вход', ['site/login'], ['class' => 'btn-open-popup-login']) ?>
                            </div>
                            <div class="profile__item">
                                <?= Html::a('Регистрация', ['site/signup'], ['class' => 'btn-open-popup-registry']) ?>
                            </div>
                        <?php else: ?>
                            <div class="profile__item">
                                <?= Html::a('Мой кабинет', ['user/index']) ?>
                            </div>
                            <div class="profile__item">
                                <?= Html::a('Настройки', ['user/settings']) ?>
                            </div>
                            <div class="profile__item">
                                <?= Html::a('Выход', ['site/logout']) ?>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
                <div class="header__currencies">
                    <?php
                    $currency = Yii::$app->session->get('currency') ? Yii::$app->session->get('currency') : 'usd';
                    $currencyValue = 'USD';
                    if ($currency == 'kzt') {
                        $currencyValue = 'KZT';
                    } elseif ($currency == 'kgs') {
                        $currencyValue = 'KGS';
                    } elseif ($currency == 'uzs') {
                        $currencyValue = 'UZS';
                    } elseif ($currency == 'rub') {
                        $currencyValue = 'RUB';
                    }
                    ?>
                    <span class="aLink">
                        <?= $currencyValue; ?>
                    </span>
                    <div class="header__currencies_items select-currency">
                        <div class="close"><i class="fa fa-times" aria-hidden="true"></i>
                        </div>
                        <div class="currencies_item" data-currency="KGS">
                            <span>KGS</span>
                        </div>
                        <div class="currencies_item" data-currency="KZT">
                            <span>KZT</span>
                        </div>
                        <div class="currencies_item" data-currency="UZS">
                            <span>UZS</span>
                        </div>
                        <div class="currencies_item" data-currency="RUB">
                            <span>RUB</span>
                        </div>
                        <div class="currencies_item" data-currency="USD">
                            <span>USD</span>
                        </div>
                    </div>
                </div>
                <div class="header__languages select-lang">
                    <span class="aLink">RU</span>
                    <div class="header__languages_box">
                        <div class="close"><i class="fa fa-times" aria-hidden="true"></i></div>
                        <div class="custom-select__body mCustomScrollbar _mCS_2" style="display: block;">
                            <div id="mCSB_2" class="mCustomScrollBox mCS-light mCSB_vertical mCSB_inside"
                                 style="max-height: 49.8906px;" tabindex="0">
                                <div id="mCSB_2_container" class="mCSB_container"
                                     style="position:relative; top:0; left:0;"
                                     dir="ltr">
                                    <div id="google_translate_element"></div>
                                </div>
                                <div id="mCSB_2_scrollbar_vertical"
                                     class="mCSB_scrollTools mCSB_2_scrollbar mCS-light mCSB_scrollTools_vertical"
                                     style="display: block;">
                                    <div class="mCSB_draggerContainer">
                                        <div id="mCSB_2_dragger_vertical" class="mCSB_dragger"
                                             style="position: absolute; min-height: 30px; top: 0px; display: block; height: 50px; max-height: 39.8828px;">
                                            <div class="mCSB_dragger_bar" style="line-height: 30px;"></div>
                                            <div class="mCSB_draggerRail"></div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="header__nearest aLink">Ближайшие даты</div>
                <div class="header__menu_mobile">
                    <i class="fa fa-bars" aria-hidden="true"></i>
                    <div class="header__menu_box">
                        <div class="close close-mobile"><i class="fa fa-times" aria-hidden="true"></i>
                        </div>
                        <ul>
                            <li>
                                <a href="/" class="aLink">Туры</a>
                            </li>
                            <li>
                                <a href="/visa" class="aLink">Виза</a>
                            </li>
                            <li>
                                <a href="/transfer" class="aLink">Трансфер</a>
                            </li>
                            <li>
                                <a href="#" class="aLink menu-btn-about-us-popup">О нас</a>
                            </li>
                            <li>
                                <a href="#" class="aLink menu-btn-contacts-popup">Контакты</a>
                            </li>
                        </ul>
                        <div class="header__languages">
                            <span class="aLink">RU</span>
                            <div class="header__languages_box">
                                <div class="close"><i class="fa fa-times" aria-hidden="true"></i>
                                </div>

                            </div>
                        </div>
                        <div class="header__currencies">
                            <span class="aLink">USD</span>
                            <div class="header__currencies_items">
                                <div class="close"><i class="fa fa-times" aria-hidden="true"></i>
                                </div>
                                <div class="currencies_item">
                                    <span>KGS</span>
                                </div>
                                <div class="currencies_item">
                                    <span>KZT</span>
                                </div>
                                <div class="currencies_item">
                                    <span>UZS</span>
                                </div>
                                <div class="currencies_item">
                                    <span>RUB</span>
                                </div>
                                <div class="currencies_item">
                                    <span>USD</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <?= $this->params['tourHeaderFilter'] ?? '' ?>
    </div>
</header>
