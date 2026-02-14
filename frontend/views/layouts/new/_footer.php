<?php
$this->registerCssFile("@web/css/footer.css");

?>

    <footer data-spollers="420,max" class="footer">

        <div class="footer__contacts contacts-footer">
            <div class="contacts-footer__container">
                <div class="contacts-footer__help">
                    <h4 class="contacts-footer__title">Нужна помощь?</h4>
                    <p class="contacts-footer__text">Мы доступны 24/7</p>
                </div>
                <ul class="contacts-footer__list">
                    <li class="contacts-footer__item">
                        <div class="contacts-footer__icon-ibg">
                            <img src="/img/contacts-icons/phone.svg" alt="icon phone">
                        </div>
                        <div class="contacts-footer__body">
                            <p class="contacts-footer__label">Позвоните нам</p>
                            <a href="tel:996 999 337722" class="contacts-footer__link">+996 999 337722</a>
                        </div>

                    </li>
                    <li class="contacts-footer__item">
                        <div class="contacts-footer__icon-ibg">
                            <img src="/img/contacts-icons/mail.svg" alt="icon mail">
                        </div>
                        <div class="contacts-footer__body">
                            <p class="contacts-footer__label">Или напишите нам</p>
                            <a href="mailto:sales@ourtest.wts.online" class="contacts-footer__link">sales@ourtest.wts.online</a>
                        </div>

                    </li>
                    <li class="contacts-footer__item">
                        <div class="contacts-footer__icon-ibg">
                            <img src="/img/contacts-icons/viber.svg" alt="icon viber">
                        </div>
                        <div class="contacts-footer__body">
                            <p class="contacts-footer__label">Или напишите нам у WhatsApp</p>
                            <a href="https://wa.me/996999337722" class="contacts-footer__link">+996 999 337722</a>
                        </div>

                    </li>
                </ul>
            </div>
        </div>
        <div class="footer__main main-footer">
            <div class="main-footer__container">
                <div class="main-footer__wrapper">
                    <a href="#" class="main-footer__logo logo">
                        <div class="logo__image-ibg">
                            <img src="/img/logo.svg" alt="logo">
                        </div>
                        <span class="logo__text">Safar Travel</span>
                    </a>
                    <div class="main-footer__column main-footer__column_main">
                        <button class="main-footer__title" type="button" data-spoller>Основное</button>
                        <div class="main-footer__body">
                            <ul class="main-footer__list">
                                <li class="main-footer__item">
                                    <a class="main-footer__link menu-btn-about-us-popup" href="#">О нас</a>
                                </li>
                                <li class="main-footer__item">
                                    <a class="main-footer__link" href="/agent">Агентам</a>
                                </li>
                            </ul>
                        </div>
                    </div>
                    <div class="main-footer__column main-footer__column_support">
                        <button class="main-footer__title" type="button" data-spoller>Поддержка</button>
                        <div class="main-footer__body">
                            <ul class="main-footer__list">
                                <li class="main-footer__item">
                                    <a class="main-footer__link actions-header__contacts menu-btn-contacts-popup" href="#">Связаться с нами</a>
                                </li>
                                <li class="main-footer__item">
                                    <a class="main-footer__link" href="faq">Частые вопросы</a>
                                </li>
                            </ul>
                        </div>
                    </div>
                    <div class="main-footer__column main-footer__column_help">
                        <button class="main-footer__title" type="button" data-spoller>Помощь</button>
                        <div class="main-footer__body">
                            <ul class="main-footer__list">
                                <?php if (Yii::$app->user->isGuest) { ?>
                                    <li class="main-footer__item">
                                        <a href="/site/login" class="main-footer__link btn-open-popup-login">Вход</a>
                                    </li>
                                    <li class="main-footer__item">
                                        <a href="/site/signup" class="main-footer__link btn-open-popup-registry">Регистрация</a>
                                    </li>
                                    <li class="main-footer__item">
                                        <a class="main-footer__link btn-open-popup-recover-password" href="#">Сбросить пароль</a>
                                    </li>
                                <?php } else { ?>
                                    <li class="main-footer__item">
                                        <a class="main-footer__link" href="/user/index">Мой кабинет</a>
                                    </li>
                                <?php } ?>

                            </ul>
                        </div>
                    </div>
                    <div class="main-footer__column main-footer__column_rules">
                        <button class="main-footer__title" type="button" data-spoller>Правила</button>
                        <div class="main-footer__body">
                            <ul class="main-footer__list">
                                <li class="main-footer__item">
                                    <a class="main-footer__link btn-privacy-polucy" target="_blank" href="#">Политика конфиденциальности</a>
                                </li>
                                <li class="main-footer__item">
                                    <a class="main-footer__link btn-offerta" target="_blank" href="#">Оферта</a>
                                </li>
                            </ul>
                        </div>
                    </div>
                    <div class="main-footer__column main-footer__column_socials">
                        <button class="main-footer__title main-footer__title_hidden" type="button" data-spoller>Соц.сети</button>
                        <div class="main-footer__body">
                            <ul class="main-footer__list">
                                <li class="main-footer__item">
                                    <a href="#" class="main-footer__icon-ibg">
                                        <img src="/img/social-icons/facebook.svg" alt="facebook icon">
                                    </a>
                                    <a class="main-footer__link" href="#">Facebook</a>
                                </li>
                                <li class="main-footer__item">
                                    <a href="#" class="main-footer__icon-ibg">
                                        <img src="/img/social-icons/instagram.svg" alt="instagram icon">
                                    </a>
                                    <a class="main-footer__link" href="#">Instagram</a>
                                </li>
                                <li class="main-footer__item">
                                    <a href="#" class="main-footer__icon-ibg">
                                        <img src="/img/social-icons/viber.svg" alt="whatsapp icon">
                                    </a>
                                    <a class="main-footer__link" href="https://wa.me/996999337722">WhatsApp</a>
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>
                <div class="main-footer__bottom bottom-footer">
                    <p class="bottom-footer__copyright"><?= date('Y') ?> - Все права защищены © </p>
                    <div class="bottom-footer__payments payments">
                        <div class="payments__item-ibg">
                            <img src="/img/payment/mastercard.svg" alt="mastercard icon">
                        </div>
                        <div class="payments__item-ibg">
                            <img src="/img/payment/maestro.svg" alt="maestro icon">
                        </div>
                        <div class="payments__item-ibg">
                            <img src="/img/payment/visa.svg" alt="visa icon">
                        </div>
                        <div class="payments__item-ibg">
                            <img src="/img/payment/elcart.svg" alt="elcart icon">
                        </div>
                        <div class="payments__item-ibg">
                            <img src="/img/payment/balance.svg" alt="balance icon">
                        </div>
                        <div class="payments__item-ibg">
                            <img src="/img/payment/mbank.svg" alt="mbank icon">
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </footer>
<?= $this->render('../template_first/partials/popup/privacy-polucy') ?>
<?= $this->render('../template_first/partials/popup/offer') ?>