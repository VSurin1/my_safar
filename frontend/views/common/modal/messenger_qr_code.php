<?php
use common\models\HeaderContent;

$modelHeader = HeaderContent::find()->one();
?>
<div class="activation-popup">
    <div class="activation__header">
        <?php if (!empty($modelHeader->header_logo)) { ?>
            <img src="<?= $modelHeader->getHeaderLogo(); ?>" alt="Logo" class="activation-logo">
        <?php } ?>
    </div>
    <div class="activation">
        <div class="activation__close close">
            <svg width="19" height="19" viewBox="0 0 19 19" fill="none" xmlns="http://www.w3.org/2000/svg">
                <path d="M1 1L9.5 9.5M18 18L9.5 9.5M9.5 9.5L1 18L18 1" stroke="#C4C4C4"/>
            </svg>
        </div>
        <div class="activation__content">
            <div class="activation__union">
                <div class="activation__block">
                    <h2 class="activation__main_title">
                        <span class="activation__main_name"><b>Имя</b></span>, спасибо за ваш интерес к нашей компании, пожалуйста подтвердите свой
                        профиль в <span class="telegram">Telegram</span> <span class="whats-app">WhatsApp</span>
                    </h2>
                    <h3 class="activation__title">
                        Для подтверждения профиля нужно:
                    </h3>
                    <div class="activation__steps">
                        <div class="activation__step">
                        <span>
                          <span class="line"></span>
                          1
                        </span>
                            <div class="activation__text">
                                Включите камеру на своём телефоне и наведите её на QR-код.
                            </div>
                        </div>
                        <div class="activation__step">
                        <span>
                          <span class="line line_2"></span>
                          2
                        </span>
                            <div class="activation__text">
                                Вы увидите наше приложение (бот). Откройте его.
                            </div>
                        </div>
                        <div class="activation__step activation__step_done">
                            <span>3</span>
                            <div class="activation__text">
                                Система определит, что вы открыли бот, свяжет его с вашим аккаунтом и подтвердит ваш
                                профиль.
                            </div>
                        </div>
                    </div>
                    <!--                    <a href="#" class="activation__change_activation activation__close">Изменить способ-->
                    <!--                        подтверждения</a>-->
                </div>
                <div class="activation__qr_code">
                    <div class="code">
                        <img src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcRksHXkD3EcuHsVe8GEwN-T4hqrznJq-cJktA&s"
                             alt="code">
                    </div>
                    <div class="activation__logos">
                        <img src="https://i.pinimg.com/736x/e6/a1/c6/e6a1c6e60dab7fb4a8673923e5b2ecfa.jpg"
                             alt="Telegram_logo" class="telegram">
                        <img src="https://upload.wikimedia.org/wikipedia/commons/c/cb/Whatsapp_logo.svg"
                             alt="WhatsApp" class="whats-app">
                    </div>
                </div>
            </div>
        </div>
        <div class="activation__info">
            <span class="whats-app"></span>
        </div>
    </div>
    <div class="activation__mark">
        <div class="activation__mark_title">
            Профессиональное туристическое агентство, которое тщательно подходит к своей работе.
            В целях безопасности и качественного обслуживания при регистрации мы просим клиентов подтвердить свою
            личность
            через Telegram или WhatsApp.
        </div>
        <div class="activation__mark_description">
            <svg viewBox="0 0 24 24" width="20" preserveAspectRatio="xMidYMid meet"
                 class="xhslqc4 x9d7mpn x6ikm8r x10wlt62"
                 fill="none"><title>lock-outline</title>
                <path d="M6.793 22.4C6.29767 22.4 5.875 22.2237 5.525 21.8712C5.175 21.5187 5 21.095 5 20.6V11C5 10.505 5.17625 10.0813 5.52875 9.72875C5.88125 9.37625 6.305 9.2 6.8 9.2H7.4V6.8C7.4 5.472 7.86858 4.34 8.80575 3.404C9.74275 2.468 10.8761 2 12.2057 2C13.5352 2 14.6667 2.468 15.6 3.404C16.5333 4.34 17 5.472 17 6.8V9.2H17.6C18.095 9.2 18.5187 9.37625 18.8712 9.72875C19.2237 10.0813 19.4 10.505 19.4 11V20.6C19.4 21.095 19.2237 21.5187 18.871 21.8712C18.5183 22.2237 18.0943 22.4 17.599 22.4H6.793ZM6.8 20.6H17.6V11H6.8V20.6ZM12.2052 17.6C12.7017 17.6 13.125 17.4233 13.475 17.0698C13.825 16.7163 14 16.2913 14 15.7948C14 15.2983 13.8232 14.875 13.4697 14.525C13.1162 14.175 12.6912 14 12.1947 14C11.6982 14 11.275 14.1767 10.925 14.5302C10.575 14.8837 10.4 15.3087 10.4 15.8052C10.4 16.3017 10.5767 16.725 10.9302 17.075C11.2837 17.425 11.7087 17.6 12.2052 17.6ZM9.2 9.2H15.2V6.8C15.2 5.96667 14.9083 5.25833 14.325 4.675C13.7417 4.09167 13.0333 3.8 12.2 3.8C11.3667 3.8 10.6583 4.09167 10.075 4.675C9.49167 5.25833 9.2 5.96667 9.2 6.8V9.2Z"
                      fill="currentColor"></path>
            </svg>
            Ваши данные защищены
        </div>
    </div>
</div>