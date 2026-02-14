<?php

use common\models\News;
use common\models\modules\ModulesState;
use common\models\modules\ModuleTranslations;
use common\models\modules\ModuleCurrencies;
use common\models\modules\ModuleSettings;
use common\models\HeaderContent;
use common\models\UserTransaction;
use frontend\assets\HeaderAsset;
use frontend\widgets\login\Login;
use frontend\widgets\registry\Registry;
use frontend\widgets\recoverPassword\RecoverPassword;
use frontend\widgets\aboutUsPopup\AboutUsPopup;
use frontend\widgets\popup\ContactsPopup;
use frontend\widgets\infoVisa\InfoVisa;
use frontend\widgets\Call;
use frontend\widgets\IntegrationCall;
use frontend\widgets\popup\QrPopup;
use frontend\helpers\AdminPermission;

$session = Yii::$app->session;
$currency = $session->get('currency') ? $session->get('currency') : 'usd';
$currency = strtoupper($currency);

$modelNews = News::find()->where(['type' => 1])->all();
$modelHeader = HeaderContent::find()->one();

HeaderAsset::register($this);
$moduleStateTranslations = ModulesState::getState(2);
$moduleStateCurrencies = ModulesState::getState(4);
$moduleStateInstallment = ModulesState::getState(1);
$moduleStateBlog = ModulesState::getState(8);
$moduleStateCallButton = ModulesState::getState(5);
$enabledTranslations = ModuleTranslations::find()
    ->select('lang')
    ->where(['enable' => 1])
    ->column();
$enabledCurrencies = ModuleCurrencies::find()
    ->select('currency')
    ->where(['enable' => 1])
    ->column();

$keysForModuleInstallment = ['installment_fix_price', 'first_financing_period', 'first_percentage', 'second_financing_period', 'second_percentage', 'third_financing_period', 'third_percentage'];

$valuesWithKeysForModuleInstallment = ModuleSettings::getValuesByKeys(1, $keysForModuleInstallment);
?>

<header data-spollers="1280,max" class="header">
    <div class="header__container">
        <a href="/" class="header__logo logo">
            <div class="logo__image-ibg">
                <?php if (!empty($modelHeader->header_logo)) { ?>
                    <img src="<?= $modelHeader->getHeaderLogo(); ?>" alt="logo" loading="lazy">
                <?php } ?>
            </div>
            <div class="logo__image-ibg logo__image-mobile">
                <?php if (!empty($modelHeader->mobile_header_logo)) { ?>
                    <img src="<?= $modelHeader->getMobileHeaderLogo(); ?>" alt="logo">
                <?php } ?>
            </div>
        </a>
        <div class="header__menu menu">
            <nav class="menu__body">
                <div class="menu__top">
                    <h4 class="menu__title"><?= Yii::t('app', 'Навигация') ?></h4>
                    <button class="menu__exit">
                        <svg width="18" height="18" viewBox="0 0 18 18" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path d="M1 1L17.5 17.5" stroke="var(--red-color)" stroke-linejoin="round" />
                            <path d="M17.5 1L1 17.5" stroke="var(--red-color)" stroke-linejoin="round" />
                        </svg>
                    </button>
                </div>
                <ul class="menu__list">
                    <li class="menu__item">
                        <a data-spoller href="/about-us" class="menu__link-title"><span class="_icon-widgets"><?= Yii::t('app', 'О нас') ?></span></a>
                        <div class="sub-menu__body">
                            <ul class="sub-menu__list">
                                <li>
                                    <a href="/about-us" class="menu__link"><?= Yii::t('app', 'О компании') ?></a>
                                </li>
                                <li>
                                    <a href="/faq" class="menu__link"><?= Yii::t('app', 'Вопросы/Ответы') ?></a>
                                </li>
                                <?php if ($moduleStateBlog == 1 && AdminPermission::adminHasAnyPermission(['backend-manage-maximum-subscription', 'backend-manage-unique-subscription'])) { ?>
                                    <li>
                                        <a href="/blog" class="menu__link"><?= Yii::t('app', 'Блог') ?></a>
                                    </li>
                                <?php } ?>
                            </ul>
                        </div>
                    </li>
                    <li class="menu__item" style="display: none;">
                        <a data-spoller href="/agent" class="menu__link-title"><span class="_icon-agents"><?= Yii::t('app', 'Агентам') ?></span></a>
                        <div class="sub-menu__body">
                            <ul class="sub-menu__list">
                                <li>
                                    <a href="/agent" class="menu__link"><?= Yii::t('app', 'Сотрудничество с агентами') ?></a>
                                </li>
                            </ul>
                        </div>
                    </li>
                    <?php if ($moduleStateInstallment == 1 && !empty($valuesWithKeysForModuleInstallment)) { ?>
                        <li class="menu__item menu__item_no-flex fa-solid fa-calculator"><a href="/installment" class="menu__link-title"><span><?= Yii::t('app', 'Рассрочка') ?></span></a></li>
                    <?php } ?>
                    <li class="menu__item menu__item_no-flex _icon-contacts"><a href="#" class="menu__link-title actions-header__contacts menu-btn-contacts-popup"><span><?= Yii::t('app', 'Контакты') ?></span></a></li>
                    <li class="menu__item _icon-partners" style="display: none;"><a href="https://franchise.jazeera.travel/" class="menu__link-title" target="_blank"><span><?= Yii::t('app', 'Франшиза') ?></span></a></li>
                </ul>
                <div class="menu__footer"></div>
            </nav>
            <button type="button" class="menu__button _icon-widgets">
                <span class="_icon-arrow"><?= Yii::t('app', 'Меню') ?></span>
            </button>
        </div>
        <div class="header__information information-header">
            <div class="information-header__left">
                <!-- <button type="button" class="information-header__link-tours link-tours" data-modal-open="#data-modal">
                    <span class="link-tours__count num-count">12</span>
                    <span class="link-tours__text">Ближайшие даты туров</span>
                </button> -->
                <button type="button" class="information-header__button-calendar _icon-calendar" data-modal-open="#data-modal">
                    <span class="information-header__count-calendar num-count">12</span>
                </button>
                <div data-da=".menu__footer, 991.98" class="information-header__actions actions-header">
                    <button type="button" class="actions-header__button _active-icon _icon-notifications">
                        <span class="actions-header__notifications-count"></span>
                    </button>

                    <!-- <div data-select data-selected-close class="currency _icon-language">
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
                                    </li> -->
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
                                <!-- </ul>
                            </div>
                        </div>
                    </div> -->

                    <div class="header__line"></div>
                    <?php if ($moduleStateCurrencies == 1 && !empty($enabledCurrencies)) { ?>
                        <div data-select="value" data-selected-close class="currency">
                            <button data-selected type="button" class="currency__selected currency__selected_usd">USD</button>
                            <div class="currency__items">
                                <div class="currency__top">
                                    <button data-select-close-btn type="button" class="currency__back-button _icon-back-arrow"><?= Yii::t('app', 'Вернуться назад') ?></button>
                                    <picture>
                                        <source srcset="/img/background-image.webp" type="image/webp"><img class="currency__top-bg" src="/img/background-image.jpg" alt="background-image">
                                    </picture>
                                    <div class="currency__top-text"><?= Yii::t('app', 'Выберите валюту') ?></div>
                                </div>
                                <ul class="currency__list">
                                    <?php if (in_array('USD', $enabledCurrencies)): ?>
                                        <li class="currencies_item currency__item" data-currency="USD">
                                            <label class="currency__wrapper">
                                                <input class="inp-hidden" type="radio" name="currency" value="USD">
                                                <span class="currency__content">
													<span>USD</span>
												</span>
                                            </label>
                                        </li>
                                    <?php endif; ?>

                                    <?php if (in_array('KGS', $enabledCurrencies)): ?>
                                        <li class="currencies_item currency__item" data-currency="KGS">
                                            <label class="currency__wrapper">
                                                <input class="inp-hidden" type="radio" name="currency" value="KGS">
                                                <span class="currency__content">
													<span>KGS</span>
												</span>
                                            </label>
                                        </li>
                                    <?php endif; ?>

                                    <?php if (in_array('KZT', $enabledCurrencies)): ?>
                                        <li class="currencies_item currency__item" data-currency="KZT">
                                            <label class="currency__wrapper">
                                                <input class="inp-hidden" type="radio" name="currency" value="KZT">
                                                <span class="currency__content">
                                            <span>KZT</span>
                                        </span>
                                            </label>
                                        </li>
                                    <?php endif; ?>

                                    <?php if (in_array('UZS', $enabledCurrencies)): ?>
                                        <li class="currencies_item currency__item" data-currency="UZS">
                                            <label class="currency__wrapper">
                                                <input class="inp-hidden" type="radio" name="currency" value="UZS">
                                                <span class="currency__content">
                                            <span>UZS</span>
                                        </span>
                                            </label>
                                        </li>
                                    <?php endif; ?>

                                    <?php if (in_array('RUB', $enabledCurrencies)): ?>
                                        <li class="currencies_item currency__item" data-currency="RUB">
                                            <label class="currency__wrapper">
                                                <input class="inp-hidden" type="radio" name="currency" value="RUB">
                                                <span class="currency__content">
													<span>RUB</span>
												</span>
                                            </label>
                                        </li>
                                    <?php endif; ?>
                                </ul>
                            </div>
                        </div>
                        <div class="header__line"></div>
                    <?php } ?>

                    <?php if ($moduleStateTranslations == 1 && !empty($enabledTranslations)) { ?>
                        <div data-select="value" data-selected-close class="language">
                            <button data-selected type="button" class="currency__selected_usd" style="text-transform: uppercase;">
                                <?= $session->get('lang') ?>
                            </button>
                            <div class="language__items">
                                <div class="language__top">
                                    <button data-select-close-btn type="button" class="language__back-button _icon-back-arrow"><?= Yii::t('app', 'Вернуться назад') ?></button>
                                    <picture>
                                        <source srcset="/img/background-image.webp" type="image/webp">
                                        <img class="language__top-bg" src="/img/background-image.jpg" alt="background-image">
                                    </picture>
                                    <div class="language__top-text"><?= Yii::t('app', 'Выберите язык') ?></div>
                                </div>
                                <ul class="language__list">
                                    <?php if (in_array('ru', $enabledTranslations)): ?>
                                        <li class="languages_item language__item">
                                            <label class="languages__wrapper">
                                                <a href="/?lang=ru">
                                            <span class="language__content">
                                                <span>
                                                    <img src="/img/site/common/icons/lang/ru.svg" alt="en" class="langugae__img" width="20">
                                                    <?= Yii::t('app', 'Русский') ?>
                                                </span>
                                            </span>
                                                </a>
                                            </label>
                                        </li>
                                    <?php endif; ?>

                                    <?php if (in_array('en', $enabledTranslations)): ?>
                                        <li class="languages_item language__item">
                                            <label class="languages__wrapper">
                                                <a href="/?lang=en">
                                            <span class="language__content">
                                                <span>
                                                    <img src="/img/site/common/icons/lang/en.svg" alt="en" class="langugae__img" width="20">
                                                    <?= Yii::t('app', 'Английский') ?>
                                                </span>
                                            </span>
                                                </a>
                                            </label>
                                        </li>
                                    <?php endif; ?>

                                    <?php if (in_array('uz', $enabledTranslations)): ?>
                                        <li class="languages_item language__item">
                                            <label class="languages__wrapper">
                                                <a href="/?lang=uz">
                                                    <span class="language__content">
                                                        <span>
                                                            <img src="/img/site/common/icons/lang/uz.svg" alt="uz" class="language__img" width="20">
                                                           <?= Yii::t('app', 'Узбекский') ?>
                                                        </span>
                                                    </span>
                                                </a>
                                            </label>
                                        </li>
                                    <?php endif; ?>

                                    <?php if (in_array('tr', $enabledTranslations)): ?>
                                        <li class="languages_item language__item">
                                            <label class="languages__wrapper">
                                                <a href="/?lang=tr">
                                                    <span class="language__content">
                                                        <span>
                                                            <img src="/img/site/common/icons/lang/tr.svg" alt="tr" class="language__img" width="20">
                                                            <?= Yii::t('app', 'Турецкий') ?>
                                                        </span>
                                                    </span>
                                                </a>
                                            </label>
                                        </li>
                                    <?php endif; ?>

                                    <?php if (in_array('kg', $enabledTranslations)): ?>
                                        <li class="languages_item language__item">
                                            <label class="languages__wrapper">
                                                <a href="/?lang=ky">
                                                    <span class="language__content">
                                                        <span>
                                                            <img src="/img/site/common/icons/lang/kg.svg" alt="ky" class="language__img" width="20">
                                                            <?= Yii::t('app', 'Кыргызский') ?>
                                                        </span>
                                                    </span>
                                                </a>
                                            </label>
                                        </li>
                                    <?php endif; ?>

                                    <?php if (in_array('kk', $enabledTranslations)): ?>
                                        <li class="languages_item language__item">
                                            <label class="languages__wrapper">
                                                <a href="/?lang=kk">
                                                    <span class="language__content">
                                                        <span>
                                                            <img src="/img/site/common/icons/lang/kz.svg" alt="kk" class="language__img" width="20">
                                                            <?= Yii::t('app', 'Казахский') ?>
                                                        </span>
                                                    </span>
                                                </a>
                                            </label>
                                        </li>
                                    <?php endif; ?>
                                </ul>
                            </div>
                        </div>
                        <div class="header__line"></div>
                    <?php } ?>
                </div>
                <?php if (Yii::$app->user->identity) { ?>
                    <a href="/user/index" class="user-balance__block">
                        <div class="user-balance__block-title">
                            Баланс
                        </div>
                        <div class="user-balance__block-total">
                            <?= UserTransaction::getBalance(Yii::$app->user->identity->id) ?> KGS
                        </div>
                    </a>
                <?php } ?>
            </div>
            <?php if (Yii::$app->user->isGuest) { ?>
                <div  class="header__user-no-authorized no-user-authorized">
                    <div class="no-user-authorized__avatar _icon-user"></div>
                    <div class="no-user-authorized__body">
                        <h5 class="no-user-authorized__name"><a href="/site/signup" class="btn-open-popup-registry"><?= Yii::t('app', 'Регистрация') ?></a></h5>
                        <p class="no-user-authorized__description"> <a href="/site/login" class="btn-open-popup-login"><?= Yii::t('app', 'Вход') ?></a> </p>
                    </div>
                </div>
            <?php } else { ?>
                <div class="header__user-authorized user-authorized">
                    <div class="user-authorized__avatar-ibg">
                        <picture>
                            <?php if ( Yii::$app->user->identity->userDetail->img) { ?>
                                <source srcset="/uploads/users/<?= Yii::$app->user->identity->userDetail->img ?>" type="image"><img src="/uploads/users/<?= Yii::$app->user->identity->userDetail->img ?>" alt="user avatar">
                           <?php } else {  ?>
                                <source srcset="/img/no-photo.png" type="image/png"><img src="/img/no-photo.png" alt="user avatar">
                            <?php } ?>

                        </picture>
                    </div>
                    <div class="user-authorized__body">
                        <h5 class="user-authorized__name">
                            <?= Yii::$app->user->identity->userDetail->getFullName() ?>
                        </h5>
                        <p class="user-authorized__description">
                            <?php if (Yii::$app->user->identity && Yii::$app->user->identity->isAgent()) { ?>
                                <?= Yii::t('app', 'Агент') ?>
                            <?php } elseif (Yii::$app->user->identity && Yii::$app->user->identity->isSubAgent()) { ?>
                                <?= Yii::t('app', 'Субагент') ?>
                            <?php } else { ?>
                                <?= Yii::t('app', 'Турист') ?>
                            <?php } ?>
                        </p>
                    </div>
                    <div class="header__user-info info-user">
                        <div class="info-user__header">
                            <div class="info-user__body  user-authorized user-authorized_no-arrow">
                                <div class="user-authorized__avatar-ibg">
                                    <picture>
                                        <?php if ( Yii::$app->user->identity->userDetail->img) { ?>
                                            <source srcset="/uploads/users/<?= Yii::$app->user->identity->userDetail->img ?>" type="image"><img src="/uploads/users/<?= Yii::$app->user->identity->userDetail->img ?>" alt="user avatar">
                                        <?php } else {  ?>
                                            <source srcset="/img/no-photo.png" type="image/png"><img src="/img/no-photo.png" alt="user avatar">
                                        <?php } ?>

                                    </picture>
                                </div>
                                <div class="user-authorized__body user-authorized__body_vissable">
                                    <h5 class="user-authorized__name user-authorized__name_visable">
                                        <?= Yii::$app->user->identity->userDetail->getFullName() ?>
                                    </h5>
                                    <p class="user-authorized__description">
                                        <?php if (Yii::$app->user->identity && Yii::$app->user->identity->isAgent()) { ?>
                                            <?= Yii::t('app', 'Агент') ?>
                                        <?php } elseif (Yii::$app->user->identity && Yii::$app->user->identity->isSubAgent()) { ?>
                                            <?= Yii::t('app', 'Субагент') ?>
                                        <?php } else { ?>
                                            <?= Yii::t('app', 'Турист') ?>
                                        <?php } ?>
                                    </p>
                                </div>
                                <button type="button" class="user-authorized__button-exit"> <a href="/site/logout" class="btn-open-popup-logout"><?= Yii::t('app', 'Выход') ?></a> </button>
                            </div>
                            <picture>
                                <source srcset="/img/background-image.webp" type="image/webp"><img src="/img/background-image.jpg" alt="bg" class="info-user__image">
                            </picture>
                        </div>
                        <div class="info-user__navigation navigation-user">
                            <div class="navigation-user__title"><?= Yii::t('app', 'Навигация') ?></div>
                            <nav class="navigation-user__menu">
                                <ul class="navigation-user__list">
                                	<li class="navigation-user__item">
                                        <a href="/user/index" class="navigation-user__link"><?= Yii::t('app', 'Перейти в кабинет') ?></a>
                                    </li>
                                    <li class="navigation-user__item">
                                        <a href="/user/requests" class="navigation-user__link"><?= Yii::t('app', 'Заказы') ?></a>
                                        <span class="navigation-user__count num-count num-count_brand-color">+1</span>
                                    </li>
                                    <li class="navigation-user__item">
                                        <a href="/user-transaction" class="navigation-user__link"><?= Yii::t('app', 'Баланс') ?></a>
                                    </li>
                                    <li class="navigation-user__item">
                                        <a href="/user/settings" class="navigation-user__link"><?= Yii::t('app', 'Настройки') ?></a>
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
        <h4 class="aside__title"><?= Yii::t('app', 'Что нового?') ?></h4>
        <button type="button" class="aside__exit">
            <svg width="18" height="18" viewBox="0 0 18 18" fill="none" xmlns="http://www.w3.org/2000/svg">
                <path d="M1 1L17 17" stroke="white" stroke-width="2" stroke-linejoin="round" />
                <path d="M17 1L1 17" stroke="white" stroke-width="2" stroke-linejoin="round" />
            </svg>

        </button>
    </div>
    <div class="aside__content">
        <?php foreach ($modelNews as $news)  { ?>
            <article class="aside__item item-card" style="min-width: 93%">
                <div class="item-card__top">
                    <div class="item-card__label"><?= Yii::t('app', 'Новости') ?></div>
                    <time class="item-card__date" datetime="<?=$news->created_at?>"><?php
                        $createdDate = new \DateTime($news->created_at);
                        $formattedDate = $createdDate->format('F Y');
                        echo $formattedDate; ?></time>
                </div>
                <h3 class="item-card__title"><?= $news->title ?></h3>
                <a href="#" class="item-card__image-ibg">
                    <picture><source srcset="<?= $news->getImage() ?>" type="image/webp"><img src="<?= $news->getImage() ?>" alt="image" loading="lazy"></picture>
                </a>
                <div class="item-card__text">
                    <p><?= $news->small_desc ?></p>
                </div>
            </article>
        <?php } ?>
    </div>
</aside>

<script>
    const currency = '<?= $currency; ?>';
    const input = document.querySelector('input[value=' + currency + ']');

    input.checked = true;

    const button = document.querySelector('.currency__selected_usd');
    button.textContent = currency;
</script>

<style>
    .header {
        padding: 0;
    }
    .item-card__label {
        background-color: var(--red-color);
    }

    .loading-bar-container #loadingBar {
        width: 0;
        height: 3px;
        background: #d5d5d5;
    }
</style>

<?= Login::widget() ?>
<?= Registry::widget() ?>
<?= RecoverPassword::widget() ?>
<?= AboutUsPopup::widget() ?>
<?= ContactsPopup::widget() ?>
<?= InfoVisa::widget() ?>

<?php if ($moduleStateCallButton == 1) { ?>
    <?php
        $pageTourClass = '';

        if (Yii::$app->controller->id == 'tour') {
            $pageTourClass = 'tour-call__btn';
        }

        echo Call::widget(['tourPageWidgetClass' => $pageTourClass]);
    ?>
<?php } ?>
<?= IntegrationCall::widget() ?>
<?= QrPopup::widget() ?>

<?php Yii::$app->view->registerJsFile(
        "https://cdnjs.cloudflare.com/ajax/libs/jquery-cookie/1.4.1/jquery.cookie.min.js",
        [
            'depends' => [
                \yii\web\JqueryAsset::className()
            ]
        ],
        'jquery-cookie'
); ?>
