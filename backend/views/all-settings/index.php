<?php

use common\models\RBAC;
use yii\helpers\Html;
use yii\helpers\Url;
use yii\bootstrap\Tabs;

$this->registerCssFile('@web/css/all-settings/ionicons.min.css');
$this->registerCssFile("@web/css/all-settings/style.css", [
    'depends' => [\backend\assets\AppAsset::class],
]);

$this->registerJsFile("@web/js/all-settings/script.js", [
    'depends' => [\backend\assets\AppAsset::class],
]);

$this->title = 'Настройки';
$this->params['breadcrumbs'][] = $this->title;
?>

<div class="all-settings-index">

    <div id="flash-message" style="display:none;"></div>

    <h1><?= Html::encode($this->title) ?></h1>

    <div class="card card-primary card-outline">
        <div class="card-header">
            <h3 class="card-title">
                <i class="fas fa-edit"></i>
                Главные настройки
            </h3>
        </div>
        <div class="indicator-body">
            <div id="loading-indicator" class="loading-line"></div>
        </div>
        <div class="card-body">
            <div class="row">
                <div class="card card-primary card-outline card-tabs"
                     style=" border-top: 0px solid #007bff; box-shadow: 0 0 0px rgba(0, 0, 0, .125), 0 0px 0px rgba(0, 0, 0, .2); ">
                    <div class="card-header p-0 pt-1 border-bottom-0">
                        <ul class="nav nav-tabs" id="custom-tabs-three-tab" role="tablist">
                            <li class="nav-item">
                                <a class="nav-link active" id="custom-tabs-three-home-tab" data-toggle="pill"
                                   href="#tab-content-1" role="tab" aria-controls="custom-tabs-three-home"
                                   aria-selected="false">Редактирование контента</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" id="custom-tabs-three-profile-tab" data-toggle="pill"
                                   href="#tab-content-2" role="tab" aria-controls="custom-tabs-three-profile"
                                   aria-selected="true">Дополнительные модули</a>
                            </li>
                            <li class="nav-item hidden"> <!-- Скрыто -->
                                <a class="nav-link news" id="custom-tabs-three-news-tab" data-toggle="pill"
                                   href="#tab-content-3" role="tab" aria-controls="custom-tabs-three-messages"
                                   aria-selected="false">Публикация новостей</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link slider" id="custom-tabs-three-main-slider-tab" data-toggle="pill"
                                   href="#tab-content-4" role="tab" aria-controls="custom-tabs-three-settings"
                                   aria-selected="false">Главный слайдер</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link contacts" id="custom-tabs-three-contacts-tab" data-toggle="pill"
                                   href="#tab-content-5" role="tab" aria-controls="custom-tabs-three-settings"
                                   aria-selected="false">Контакты</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link faq" id="custom-tabs-three-question-answer-tab" data-toggle="pill"
                                   href="#tab-content-6" role="tab" aria-controls="custom-tabs-three-settings"
                                   aria-selected="false">Вопросы/Ответы</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link seo" id="custom-tabs-three-seo-tab" data-toggle="pill"
                                   href="#tab-content-7" role="tab" aria-controls="custom-tabs-three-seo"
                                   aria-selected="false">SEO</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link api" id="custom-tabs-three-api-tab" data-toggle="pill"
                                   href="#tab-content-9" role="tab" aria-controls="custom-tabs-three-api"
                                   aria-selected="false">API</a>
                            </li>
                            <?php if (Yii::$app->user->can(RBAC::PERMISSION_BACKEND_MANAGE_AVERAGE_SUBSCRIPTION) || Yii::$app->user->can(RBAC::PERMISSION_BACKEND_MANAGE_MAXIMUM_SUBSCRIPTION) || Yii::$app->user->can(RBAC::PERMISSION_BACKEND_MANAGE_UNIQUE_SUBSCRIPTION)) { ?>
                                <li class="nav-item">
                                    <a class="nav-link styles" id="custom-tabs-three-styles-tab" data-toggle="pill"
                                       href="#tab-content-8" role="tab" aria-controls="custom-tabs-three-styles"
                                       aria-selected="false">Стили</a>
                                </li>
                            <?php } ?>
                        </ul>
                    </div>
                    <div class="card-body">
                        <div class="tab-content box-content" id="custom-tabs-three-tabContent">
                            <div class="tab-pane fade" id="tab-content-1" role="tabpanel"
                                 aria-labelledby="custom-tabs-three-home-tab">
                                <div class="card-body" style="margin:0px 0px; padding: 10px 0 0 0;">
                                    <ul class="nav nav-tabs list-content" id="custom-content-below-tab" role="tablist">
                                        <li class="nav-item">
                                            <a class="nav-link unique-tab active"
                                               style="padding: 3px 0px;border: 0px;margin-right: 20px;margin-bottom: 10px;"
                                               id="custom-content-below-home-tab"
                                               data-toggle="pill" href="#home" role="tab"
                                               aria-controls="custom-content-below-home" aria-selected="true">Главная
                                                </a>
                                        </li>
                                        <li class="nav-item">
                                            <a class="nav-link unique-tab"
                                               style="padding: 3px 0px;border: 0px;margin-right: 20px;margin-bottom: 10px;"
                                               id="custom-content-below-about-tab" data-toggle="pill"
                                               href="#about-us" role="tab"
                                               aria-controls="custom-content-below-profile" aria-selected="false">О
                                                нас
                                                </a>
                                        </li>
                                        <li class="nav-item">
                                            <a class="nav-link unique-tab"
                                               style="padding: 3px 0px;border: 0px;margin-right: 20px;margin-bottom: 10px;"
                                               id="custom-content-below-agent-tab"
                                               data-toggle="pill" href="#agent" role="tab"
                                               aria-controls="custom-content-below-messages" aria-selected="false">Агентам
                                                </a>
                                        </li>
                                        <li class="nav-item">
                                            <a class="nav-link unique-tab"
                                               style="padding: 3px 0px;border: 0px;margin-right: 20px;margin-bottom: 10px;"
                                               id="custom-content-below-installment-tab"
                                               data-toggle="pill" href="#installment" role="tab"
                                               aria-controls="custom-content-below-messages" aria-selected="false">Рассрочка
                                                </a>
                                        </li>
                                        <li class="nav-item">
                                            <a class="nav-link unique-tab"
                                               style="padding: 3px 0px;border: 0px;margin-right: 20px;margin-bottom: 10px;"
                                               id="custom-content-below-offerta-tab"
                                               data-toggle="pill" href="#offerta" role="tab"
                                               aria-controls="custom-content-below-settings" aria-selected="false">
                                                Оферта
                                            </a>
                                        </li>
                                        <li class="nav-item">
                                            <a class="nav-link unique-tab"
                                               style="padding: 3px 0px;border: 0px;margin-right: 20px;margin-bottom: 10px;"
                                               id="custom-content-below-privacy-policy-tab"
                                               data-toggle="pill" href="#privacy-policy" role="tab"
                                               aria-controls="custom-content-below-settings" aria-selected="false">
                                                Политика конфиденциальности
                                            </a>
                                        </li>
                                        <li class="nav-item">
                                            <a class="nav-link unique-tab"
                                               style="padding: 3px 0px;border: 0px;margin-right: 20px;margin-bottom: 10px;"
                                               id="custom-content-below-rules-using-site-tab"
                                               data-toggle="pill" href="#rules-using-site" role="tab"
                                               aria-controls="custom-content-below-settings" aria-selected="false">
                                                Правилами пользования сайта
                                            </a>
                                        </li>
                                        <li class="nav-item" style="display:none;">
                                            <a class="nav-link unique-tab"
                                               style="padding: 3px 0px;border: 0px;margin-right: 20px;margin-bottom: 10px;"
                                               id="custom-content-below-ticket-registration-tab"
                                               data-toggle="pill" href="#ticket-registration" role="tab"
                                               aria-controls="custom-content-below-settings" aria-selected="false">
                                                Условия оформления авиабилета
                                            </a>
                                        </li>
                                        <li class="nav-item">
                                            <a class="nav-link unique-tab"
                                               style="padding: 3px 0px;border: 0px;margin-right: 20px;margin-bottom: 10px;"
                                               id="custom-content-below-partnership-agreement-tab"
                                               data-toggle="pill" href="#partnership-agreement" role="tab"
                                               aria-controls="custom-content-below-settings" aria-selected="false">
                                                Договор с партнерами и агентами
                                            </a>
                                        </li>
                                        <li class="nav-item">
                                            <a class="nav-link unique-tab"
                                               style="padding: 3px 0px;border: 0px;margin-right: 20px;margin-bottom: 10px;"
                                               id="custom-content-below-payment-procedure-tab"
                                               data-toggle="pill" href="#payment-procedure" role="tab"
                                               aria-controls="custom-content-below-settings" aria-selected="false">
                                                Процедура оплаты с помощью банковских карт
                                            </a>
                                        </li>
                                        <li class="nav-item">
                                            <a class="nav-link unique-tab"
                                               style="padding: 3px 0px;border: 0px;margin-right: 20px;margin-bottom: 10px;"
                                               id="custom-content-below-header-tab"
                                               data-toggle="pill" href="#header" role="tab"
                                               aria-controls="custom-content-below-settings" aria-selected="false">
                                                Header (контент)
                                            </a>
                                        </li>
                                        <li class="nav-item">
                                            <a class="nav-link unique-tab"
                                               style="padding: 3px 0px;border: 0px;margin-right: 20px;margin-bottom: 10px;"
                                               id="custom-content-below-footer-tab"
                                               data-toggle="pill" href="#footer" role="tab"
                                               aria-controls="custom-content-below-settings" aria-selected="false">
                                                Footer (контент)
                                            </a>
                                        </li>
                                    </ul>
                                    <div class="tab-content unique-tabs-content" id="custom-content-below-tabContent">
                                        <div class="tab-pane fade active" id="home" role="tabpanel" aria-labelledby="custom-content-below-home-tab">
                                            <div id="home-content"></div>
                                        </div>
                                        <div class="tab-pane fade" id="about-us" role="tabpanel" aria-labelledby="custom-content-below-about-tab">
                                            <div id="about-us-content"></div>
                                        </div>
                                        <div class="tab-pane fade" id="agent" role="tabpanel" aria-labelledby="custom-content-below-agent-tab">
                                            <div id="agent-content"></div>
                                        </div>
                                        <div class="tab-pane fade" id="installment" role="tabpanel" aria-labelledby="custom-content-below-installment-tab">
                                            <div id="installment-content"></div>
                                        </div>
                                        <div class="tab-pane fade" id="offerta" role="tabpanel" aria-labelledby="custom-content-below-offerta-tab">
                                            <div id="offerta-content"></div>
                                        </div>
                                        <div class="tab-pane fade" id="privacy-policy" role="tabpanel" aria-labelledby="custom-content-below-privacy-policy-tab">
                                            <div id="privacy-policy-content"></div>
                                        </div>
                                        <div class="tab-pane fade" id="rules-using-site" role="tabpanel" aria-labelledby="custom-content-below-rules-using-site-tab">
                                            <div id="rules-using-site-content"></div>
                                        </div>
                                        <div class="tab-pane fade" id="ticket-registration" role="tabpanel" aria-labelledby="custom-content-below-ticket-registration-tab">
                                            <div id="ticket-registration-content"></div>
                                        </div>
                                        <div class="tab-pane fade" id="partnership-agreement" role="tabpanel" aria-labelledby="custom-content-below-partnership-agreement-tab">
                                            <div id="partnership-agreement-content"></div>
                                        </div>
                                        <div class="tab-pane fade" id="payment-procedure" role="tabpanel" aria-labelledby="custom-content-below-payment-procedure-tab">
                                            <div id="payment-procedure-content"></div>
                                        </div>
                                        <div class="tab-pane fade" id="header" role="tabpanel" aria-labelledby="custom-content-below-header-tab">
                                            <div id="header-content"></div>
                                        </div>
                                        <div class="tab-pane fade" id="footer" role="tabpanel" aria-labelledby="custom-content-below-footer-tab">
                                            <div id="footer-content"></div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="tab-pane fade" id="tab-content-2" role="tabpanel"
                                 aria-labelledby="custom-tabs-three-profile-tab">
                                <div class="card-body card-body-modul new-modules" style="padding: 0;">
                                    <h4 style="margin-bottom: 20px;">Выберите модуль для редактирования</h4>
                                    <ul class="nav nav-tabs" id="custom-content-below-tabs" role="tablist">
                                        <li class="nav-item active">
                                            <a class="nav-link module-link" id="custom-content-below-home-tab-1"
                                               data-toggle="pill" href="#installment-plan" role="tab"
                                               aria-controls="custom-content-below-home" aria-selected="true">
                                                <div class="info-box">
                                        <span class="info-box-icon bg-info">
                                          <i class="ion ion-pie-graph"></i>
                                        </span>
                                                    <div class="info-box-content">
                                                        <span class="info-box-text">Рассрочка</span>
                                                        <span class="info-box-number">Стандарт пакет</span>
                                                    </div>
                                                </div>
                                            </a>
                                        </li>
                                        <li class="nav-item">
                                            <a class="nav-link module-link" id="custom-content-below-profile-tab-2"
                                               data-toggle="pill" href="#translations" role="tab"
                                               aria-controls="custom-content-below-profile" aria-selected="false">
                                                <div class="info-box">
                                                    <span class="info-box-icon bg-info"><i
                                                                class="ion ion-clipboard"></i></span>
                                                    <div class="info-box-content">
                                                        <span class="info-box-text">Переводы</span>
                                                        <span class="info-box-number">Стандарт пакет</span>
                                                    </div>
                                                </div>
                                            </a>
                                        </li>
                                        <li class="nav-item hidden">
                                            <a class="nav-link module-link" id="custom-content-below-messages-tab-3"
                                               data-toggle="pill" href="#newsletter" role="tab"
                                               aria-controls="custom-content-below-messages" aria-selected="false">
                                                <div class="info-box">
                                                        <span class="info-box-icon bg-info"><i
                                                                    class="far fa-envelope"></i></span>
                                                    <div class="info-box-content">
                                                        <span class="info-box-text">Рассылка</span>
                                                        <span class="info-box-number">Стандарт пакет</span>
                                                    </div>
                                                </div>
                                            </a>
                                        </li>
                                        <li class="nav-item">
                                            <a class="nav-link module-link" id="custom-content-below-settings-tab-4"
                                               data-toggle="pill" href="#currencies" role="tab"
                                               aria-controls="custom-content-below-settings" aria-selected="false">
                                                <div class="info-box">
                                                    <span class="info-box-icon bg-info">
                                                        <i class="ion ion-cash"></i>
                                                    </span>
                                                    <div class="info-box-content">
                                                        <span class="info-box-text">Валюты</span>
                                                        <span class="info-box-number">Стандарт пакет</span>
                                                    </div>
                                                </div>
                                            </a>
                                        </li>
                                        <li class="nav-item">
                                            <a class="nav-link module-link" id="custom-content-below-settings-tab-5"
                                               data-toggle="pill" href="#button-social" role="tab"
                                               aria-controls="custom-content-below-settings" aria-selected="false">
                                                <div class="info-box">
                                                    <span class="info-box-icon bg-info">
                                                        <i class="ion ion-thumbsup"></i>
                                                    </span>
                                                    <div class="info-box-content">
                                                        <span class="info-box-text">Кнопка связи</span>
                                                        <span class="info-box-number">Стандарт пакет</span>
                                                    </div>
                                                </div>
                                            </a>
                                        </li>
                                        <li class="nav-item">
                                            <a class="nav-link module-link" id="custom-content-below-settings-tab-6"
                                               data-toggle="pill" href="#online-paymant" role="tab"
                                               aria-controls="custom-content-below-settings" aria-selected="false">
                                                <div class="info-box">
                                                    <span class="info-box-icon bg-info">
                                                        <i class="ion ion-card"></i>
                                                    </span>
                                                    <div class="info-box-content">
                                                        <span class="info-box-text">Онлайн оплата</span>
                                                        <span class="info-box-number">Стандарт пакет</span>
                                                    </div>
                                                </div>
                                            </a>
                                        </li>
                                        <li class="nav-item">
                                            <a class="nav-link module-link" id="custom-content-below-settings-tab-6"
                                               data-toggle="pill" href="#additional-services" role="tab"
                                               aria-controls="custom-content-below-settings" aria-selected="false">
                                                <div class="info-box">
                                                    <span class="info-box-icon bg-info">
                                                        <i class="ion ion-plus"></i>
                                                    </span>
                                                    <div class="info-box-content">
                                                        <span class="info-box-text">Дополнительные услуги</span>
                                                        <span class="info-box-number">Стандарт пакет</span>
                                                    </div>
                                                </div>
                                            </a>
                                        </li>
                                        <?php if (Yii::$app->user->can(RBAC::PERMISSION_BACKEND_MANAGE_MAXIMUM_SUBSCRIPTION) || Yii::$app->user->can(RBAC::PERMISSION_BACKEND_MANAGE_UNIQUE_SUBSCRIPTION)) { ?>
                                            <li class="nav-item">
                                                <a class="nav-link module-link" id="custom-content-below-settings-tab-6"
                                                   data-toggle="pill" href="#blog" role="tab"
                                                   aria-controls="custom-content-below-settings" aria-selected="false">
                                                    <div class="info-box">
                                                    <span class="info-box-icon bg-info">
                                                        <i class="ion ion-document"></i>
                                                    </span>
                                                        <div class="info-box-content">
                                                            <span class="info-box-text">Блог</span>
                                                            <span class="info-box-number">Стандарт пакет</span>
                                                        </div>
                                                    </div>
                                                </a>
                                            </li>
                                            <li class="nav-item" style="display:none;">
                                                <a class="nav-link module-link" id="custom-content-below-settings-tab-6"
                                                   data-toggle="pill" href="#bonus" role="tab"
                                                   aria-controls="custom-content-below-settings" aria-selected="false">
                                                    <div class="info-box">
                                                    <span class="info-box-icon bg-info">
                                                        <i class="ion ion-social-usd"></i>
                                                    </span>
                                                        <div class="info-box-content">
                                                            <span class="info-box-text">Бонусы</span>
                                                            <span class="info-box-number">Стандарт пакет</span>
                                                        </div>
                                                    </div>
                                                </a>
                                            </li>
                                        <?php } ?>
                                        <li class="nav-item hidden">
                                            <a class="nav-link module-link" id="custom-content-below-settings-tab-6"
                                               data-toggle="pill" href="#weather" role="tab"
                                               aria-controls="custom-content-below-settings" aria-selected="false">
                                                <div class="info-box">
                                                    <span class="info-box-icon bg-info">
                                                        <i class="ion ion-cloud"></i>
                                                    </span>
                                                    <div class="info-box-content">
                                                        <span class="info-box-text">Погода</span>
                                                        <span class="info-box-number">Стандарт пакет</span>
                                                    </div>
                                                </div>
                                            </a>
                                        </li>
                                    </ul>
                                    <div class="tab-content modules-content" id="custom-content-below-tabContent-1">
                                        <div class="tab-pane fade active in" id="installment-plan" role="tabpanel"
                                             aria-labelledby="custom-content-below-home-tab">
                                            <h3 style="margin: 10px 0px">Рассрочка</h3>
                                            <div class="module-content"></div>
                                            <br>
                                        </div>
                                        <div class="tab-pane fade" id="translations" role="tabpanel"
                                             aria-labelledby="custom-content-below-profile-tab">
                                            <h3 style="margin: 20px 0px;">Переводы</h3>
                                            <div class="module-content"></div>
                                        </div>
                                        <div class="tab-pane fade" id="newsletter" role="tabpanel"
                                             aria-labelledby="custom-content-below-messages-tab">
                                            <h3 style="margin: 20px 0px;">Рассылка</h3>
                                            <div class="module-content"></div>
                                        </div>
                                        <div class="tab-pane fade" id="currencies" role="tabpanel"
                                             aria-labelledby="custom-content-below-settings-tab">
                                            <h3 style="margin: 20px 0px;">Валюты</h3>
                                            <div class="module-content"></div>
                                        </div>
                                        <div class="tab-pane fade" id="button-social" role="tabpanel"
                                             aria-labelledby="custom-content-below-settings-tab">
                                            <h3 style="margin: 20px 0px;">Кнопка связи</h3>
                                            <div class="module-content"></div>
                                        </div>
                                        <div class="tab-pane fade" id="online-paymant" role="tabpanel"
                                             aria-labelledby="custom-content-below-settings-tab">
                                            <h3 style="margin: 20px 0px;">Онлайн оплата</h3>
                                            <div class="module-content"></div>
                                        </div>
                                        <div class="tab-pane fade" id="additional-services" role="tabpanel"
                                             aria-labelledby="custom-content-below-settings-tab">
                                            <h3 style="margin: 20px 0px;">Дополнительные услуги</h3>
                                            <div class="module-content"></div>
                                        </div>
                                        <?php if (Yii::$app->user->can(RBAC::PERMISSION_BACKEND_MANAGE_MAXIMUM_SUBSCRIPTION) || Yii::$app->user->can(RBAC::PERMISSION_BACKEND_MANAGE_UNIQUE_SUBSCRIPTION)) { ?>
                                            <div class="tab-pane fade" id="blog" role="tabpanel"
                                                 aria-labelledby="custom-content-below-settings-tab">
                                                <h3 style="margin: 20px 0px;">Блог</h3>
                                                <div class="module-content"></div>
                                            </div>
                                            <div class="tab-pane fade" id="bonus" role="tabpanel"
                                                 aria-labelledby="custom-content-below-settings-tab">
                                                <h3 style="margin: 20px 0px;">Бонусы</h3>
                                                <div class="module-content"></div>
                                            </div>
                                        <?php } ?>
                                        <div class="tab-pane fade" id="weather" role="tabpanel"
                                             aria-labelledby="custom-content-below-settings-tab">
                                            <h3 style="margin: 20px 0px;">Погода</h3>
                                            <div class="module-content"></div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="tab-pane fade" id="tab-content-3" role="tabpanel"
                                 aria-labelledby="custom-tabs-three-news-tab">
                                <div class="content-news"></div>
                            </div>
                            <div class="tab-pane fade" id="tab-content-4" role="tabpanel"
                                 aria-labelledby="custom-tabs-three-main-slider-tab">
                                <div class="content-slider"></div>
                            </div>
                            <div class="tab-pane fade" id="tab-content-5" role="tabpanel"
                                 aria-labelledby="custom-tabs-three-contacts-tab">
                                <div class="content-contacts"></div>
                            </div>
                            <div class="tab-pane fade" id="tab-content-6" role="tabpanel"
                                 aria-labelledby="custom-tabs-three-question-answer-tab">
                                <div class="content-faq"></div>
                            </div>
                            <div class="tab-pane fade" id="tab-content-7" role="tabpanel"
                                 aria-labelledby="custom-tabs-three-seo-tab">
                                <div class="content-seo"></div>
                            </div>
                            <div class="tab-pane fade" id="tab-content-9" role="tabpanel"
                                 aria-labelledby="custom-tabs-three-api-tab">
                                <div class="content-api"></div>
                            </div>
                            <?php if (Yii::$app->user->can(RBAC::PERMISSION_BACKEND_MANAGE_AVERAGE_SUBSCRIPTION) || Yii::$app->user->can(RBAC::PERMISSION_BACKEND_MANAGE_MAXIMUM_SUBSCRIPTION) || Yii::$app->user->can(RBAC::PERMISSION_BACKEND_MANAGE_UNIQUE_SUBSCRIPTION)) { ?>
                                <div class="tab-pane fade" id="tab-content-8" role="tabpanel"
                                     aria-labelledby="custom-tabs-three-styles-tab">
                                    <div class="content-styles"></div>
                                </div>
                            <?php } ?>
                        </div>
                    </div>
                    <!-- /.card -->
                </div>
            </div>
        </div>
    </div>
</div>