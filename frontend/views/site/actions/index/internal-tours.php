<?php

/* @var $this View */
/* @var $model TourForm */

use frontend\assets\TourAsset;
use frontend\assets\InternalAsset;
use frontend\models\form\TourForm;
use kartik\form\ActiveForm;
use kartik\select2\Select2;
use yii\bootstrap4\Html;
use yii\web\View;
use common\models\Resort;
use common\models\Country;
use common\models\TourCore;

$this->title = 'Туры онлайн - Паломнические туры';
$this->params['header-btn'] = Html::a(
    Html::tag('i', '', ['class' => 'travel_ico']) . Html::tag('span', 'Найти тур') . Html::tag('i', '', ['class' => 'right_arrow_ico']),
    '#searchinfoModal', [
    'class' => 'header_mobile_search',
    'data' => [
        'toggle' => 'modal',
    ],
]);
$this->params['is-main-page'] = true;

$this->params['modals'][] = $this->render('../../_tour-modal', ['model' => $model, 'action' => ['tour/index']]);
TourAsset::register($this);
InternalAsset::register($this);
?>


<div class="mob-menu">
    <div class="mob-menu__bg">
    </div>
    <div class="container mob-menu__container">
        <div class="mob-menu__top"></div>
        <div class="mob-menu__content"></div>
    </div>
</div>
<main class="main-page">
    <section class="find full-section 100vh" style="background-image: url('/img/internal/bg_1.jpg');">
        <div class="container">
            <div class="full-section__wrapper">
                <h3 class="find-tour__title section-title">Найти Внутренний тур</h3>
                <div class="find-tour__wrapper">
                    <?php $form = ActiveForm::begin([
                        'action' => ['tour/index'],
                        'id' => 'tour',
                        'method' => 'GET',
                    ]); ?>
                        <div class="find-tour__row find-tour__row_top">
                            <?php if ($model->scenario != TourForm::SCENARIO_WITHOUT_FLIGHTS) {
                                echo $form->field($model, "from_country")->widget(Select2::class, [
                                    'theme' => Select2::THEME_DEFAULT,
                                    'data' => Country::getArrivalCountriesForDropdown(Country::$types['inside_from']),
                                    'options' => [
                                        'placeholder' => 'Страна отправления',
                                    ],
                                ])->label(false);
                            } ?>
                            <?= $form->field($model, "from_city")->widget(Select2::class, [
                                'theme' => Select2::THEME_DEFAULT,
                                'data' => $model->from_country ? City::getArrayDeparturesForDropdown($model->from_country) : [],
                                'options' => [
                                    'placeholder' => 'Город',
                                ],
                            ])->label(false) ?>
                            <?= $form->field($model, "country")->widget(Select2::class, [
                                'theme' => Select2::THEME_DEFAULT,
                                'data' => Country::getArrivalCountriesForDropdown(Country::$types['inside_to']),
                                'options' => [
                                    'placeholder' => 'Страна',
                                ],
                            ])->label(false) ?>
                            <?= $form->field($model, "resort")->widget(Select2::class, [
                                'theme' => Select2::THEME_DEFAULT,
                                'data' => Resort::getArrayForDropdown($model->country),
                                'options' => [
                                    'placeholder' => 'Город прибытия',
                                ],
                            ])->label(false) ?>
                            <?= $form->field($model, "hotel")->widget(Select2::class, [
                                'theme' => Select2::THEME_DEFAULT,
                                'options' => [
                                    'placeholder' => 'Отель',
                                ],
                            ])->label(false) ?>
                        </div>
                        <div class="find-tour__row find-tour__row_bottom">
                            <?= $form->field($model, "transfer_type")->widget(Select2::class, [
                                'theme' => Select2::THEME_DEFAULT,
                                'options' => [
                                    'placeholder' => 'Трансфер',
                                ],
                            ])->label(false) ?>

                            <?= $form->field($model, 'number_of_nights')->textInput([
                                'type' => 'number',
                                'min' => 1,
                                'placeholder' => 'Ночей',
                            ])->label(false) ?>

                            <div class="form-group find-tour__select input-date" data-text="Заполните поле">
                                <input id="calendar-date" required name="TourForm[start_date]" type="text" autocomplete="off" placeholder="Начало тура">
                                <div class="input-date__icon">
                                    <img src="/img/icon/calendar.svg" alt="calendar">
                                </div>
                                <div class="input-date__calendar calendar">
                                    <div class="calendar__header">
                                        <div class="calendar__selects">
                                            <div id="months" class="custom-select custom-select__calendar">
                                                <div class="custom-select__header">
                                                <span class="custom-select__val">
                                                  Январь
                                                </span>
                                                    <div class="select_arrow">
                                                        <svg class="">
                                                            <use xlink:href="/img/icons/icons.svg#arrow"></use>
                                                        </svg>
                                                    </div>
                                                </div>
                                                <div class="custom-select__body">
                                                </div>
                                            </div>
                                            <div id="year" class="custom-select custom-select__calendar">
                                                <div class="custom-select__header">
                                                <span class="custom-select__val">
                                                  <?= date('Y'); ?>
                                                </span>
                                                    <div class="select_arrow">
                                                        <svg class="">
                                                            <use xlink:href="/img/icons/icons.svg#arrow"></use>
                                                        </svg>
                                                    </div>
                                                </div>
                                                <div class="custom-select__body">
                                                </div>
                                            </div>
                                        </div>
                                        <div class="calendar__weeks calendar-grid">
                                            <div class="calendar-grid__item">Пн</div>
                                            <div class="calendar-grid__item">Вт</div>
                                            <div class="calendar-grid__item">Ср</div>
                                            <div class="calendar-grid__item">Чт</div>
                                            <div class="calendar-grid__item">Пт</div>
                                            <div class="calendar-grid__item">Сб</div>
                                            <div class="calendar-grid__item">Вс</div>
                                        </div>
                                    </div>
                                    <div class="calendar__body">
                                        <div class="calendar-grid calendar__days"></div>
                                    </div>
                                </div>
                            </div>

                            <div id="place-dropdown"
                                 class="dropdown custom-select form-select filed<?= (($model->hasErrors('number_of_adults') || $model->hasErrors('number_of_children')) ? ' has-error' : '') ?>">
                                <button class="dropdown-toggle custom-select__btn" type="button" data-toggle="dropdown"
                                        aria-haspopup="true" aria-expanded="false">Взрослых  <span
                                        id="number_of_adults-label"><?= $model->number_of_adults ?></span> / 
                                        <span id="number_of_children-label"><?= $model->number_of_children ?></span> детей
                                </button>
                                <div class="help-block invalid-feedback">Значение «Взрослых / детей»
                                    некорректно.
                                </div>
                                <div class="dropdown-menu" id="place-input">
                                    <div id="number_of_adults-container"
                                         class="dropdown-item<?= ($model->hasErrors('number_of_adults') ? ' has-error' : '') ?>">
                                        <div class="d-flex justify-content-between align-items-center">
                                            <span class="number-input-span">Взрослыe</span>
                                            <div class="items-search-form__numbers-spinner m-0">
                                                <?= $form->field($model, 'number_of_adults', [
                                                    'showHints' => false,
                                                    'template' => "{label}\n{input}\n{hint}",
                                                    'options' => [
                                                        'class' => 'd-flex justify-content-end'
                                                    ],
                                                    'selectors' => [
                                                        'container' => '#number_of_adults-container',
                                                    ],
                                                ])->textInput([
                                                    'type' => 'number',
                                                    'min' => 1,
                                                ])->label(false) ?>
                                            </div>
                                        </div>
                                        <div class="help-block invalid-feedback"><?= $model->getFirstError('number_of_adults') ?></div>
                                    </div>
                                    <div id="number_of_children-container"
                                         class="dropdown-item<?= ($model->hasErrors('number_of_children') ? ' has-error' : '') ?>">
                                        <div class="d-flex justify-content-between align-items-center">
                                            <span class="number-input-span">Детей</span>
                                            <div class="items-search-form__numbers-spinner m-0">
                                                <?= $form->field($model, 'number_of_children', [
                                                    'showHints' => false,
                                                    'template' => "{label}\n{input}\n{hint}",
                                                    'options' => [
                                                        'class' => 'd-flex justify-content-end'
                                                    ],
                                                    'selectors' => [
                                                        'container' => '#number_of_children-container',
                                                    ],
                                                ])->textInput([
                                                    'type' => 'number',
                                                    'min' => 0,
                                                    'max' => 3
                                                ])->label(false) ?>
                                            </div>
                                        </div>
                                        <div class="help-block invalid-feedback"><?= $model->getFirstError('number_of_children') ?></div>
                                    </div>
                                    <div id="age_of_children-container">
                                        <div class="d-flex justify-content-between align-items-center dropdown-item age_of_children-1"<?= $model->number_of_children < 1 ? ' hidden' : '' ?>>
                                            <span class="number-input-span">Возраст детей</span>
                                            <div class="items-search-form__numbers-spinner m-0">
                                                <?= $form->field($model, 'age_of_children[0]', [
                                                    'showHints' => false,
                                                    'template' => "{label}\n{input}\n{hint}",
                                                    'options' => [
                                                        'class' => 'd-flex justify-content-end'
                                                    ],
                                                    'selectors' => [
                                                        'container' => '#age_of_children-container',
                                                    ],
                                                ])->textInput([
                                                    'type' => 'number',
                                                    'min' => 0,
                                                    'max' => 13
                                                ])->label(false) ?>
                                            </div>
                                        </div>
                                        <div class="d-flex justify-content-between align-items-center dropdown-item age_of_children-2"<?= $model->number_of_children < 2 ? ' hidden' : '' ?>>
                                            <span class="number-input-span"></span>
                                            <div class="items-search-form__numbers-spinner m-0">
                                                <?= $form->field($model, 'age_of_children[1]', [
                                                    'showHints' => false,
                                                    'template' => "{label}\n{input}\n{hint}",
                                                    'options' => [
                                                        'class' => 'd-flex justify-content-end'
                                                    ],
                                                    'selectors' => [
                                                        'container' => '#age_of_children-container',
                                                    ],
                                                ])->textInput([
                                                    'type' => 'number',
                                                    'min' => 0,
                                                    'max' => 13
                                                ])->label(false) ?>
                                            </div>
                                        </div>
                                        <div class="d-flex justify-content-between align-items-center dropdown-item age_of_children-3"<?= $model->number_of_children < 3 ? ' hidden' : '' ?>>
                                            <span class="number-input-span"></span>
                                            <div class="items-search-form__numbers-spinner m-0">
                                                <?= $form->field($model, 'age_of_children[2]', [
                                                    'showHints' => false,
                                                    'template' => "{label}\n{input}\n{hint}",
                                                    'options' => [
                                                        'class' => 'd-flex justify-content-end'
                                                    ],
                                                    'selectors' => [
                                                        'container' => '#age_of_children-container',
                                                    ],
                                                ])->textInput([
                                                    'type' => 'number',
                                                    'min' => 0,
                                                    'max' => 13
                                                ])->label(false) ?>
                                            </div>
                                        </div>
                                        <div class="help-block invalid-feedback"><?= $model->getFirstError('age_of_children') ?></div>
                                    </div>
                                </div>
                            </div>
                            <button id="serch-btn" type="submit" class="find-tour__btn btn">Найти тур</button>
                        </div>
                            <div class="find-tour__checkbox">
                                <label class="control control-group__item control-checkbox">
                                    <div class="contol-group__text">
                                        Нужен гид
                                    </div>
                                    <input type="checkbox" name="<?= $model::className() . '[has_guide]' ?>" value="1">
                                    <div class="control_indicator"></div>
                                </label>
                            </div>
                    <?= $form->field($model, 'type_tour')->hiddenInput(['value' => TourCore::TYPE_TOUR_INSIDE])->label(false); ?>
                    <?php ActiveForm::end(); ?>
                </div>
            </div>
            <?= $this->render('calendar'); ?>
        </div>
        <div class="partners">
            <div class="container">
                <div class="partners__wrapper">
                    <div class="partners__item">
                        <img src="/img/partners/logo_1.svg" alt="Kompas">
                    </div>
                    <div class="partners__item">
                        <img src="/img/partners/logo_2.svg" alt="Voyager">
                    </div>
                    <div class="partners__item">
                        <img src="/img/partners/logo_3.svg" alt="Touristalia">
                    </div>
                    <div class="partners__item">
                        <img src="/img/partners/logo_4.svg" alt="Pegas">
                    </div>
                    <div class="partners__item">
                        <img src="/img/partners/logo_5.svg" alt="CIP">
                    </div>
                    <div class="partners__item">
                        <img src="/img/partners/logo_6.svg" alt="Best Service">
                    </div>
                    <div class="partners__item">
                        <img src="/img/partners/logo_7.svg" alt="Best Service">
                    </div>
                </div>
            </div>
        </div>
    </section>
    <section class="text-section full-section" style="background-image:url('/img/internal/bg_2.jpg')">
        <div class="container">
            <div class="text-section__wrapper">
                <div class="text-section__content">
                    <h2 class="text-section__title section-title">14 лет на турестическом рынке</h2>
                    <div class="text-section__text">
                        <p>Имея многолетний опыт работы на рынке, туристическое агентство постоянно
                            совершенствует сервисное обслуживание и алгоритм взаимодействия с
                            клиентами.
                            С нами приобрести тур проще, чем собрать чемодан.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <section class="text-section full-section" style="background-image:url('/img/internal/bg_3.jpg')">
        <div class="container">
            <div class="text-section__wrapper text-section__wrapper_right">
                <div class="text-section__content text-section__content_right">
                    <h2 class="text-section__title section-title">Почему выбирают нас</h2>
                    <div class="text-section__text">
                        <p>«Jazeera» — Ежегодно наша турфирма организовывает отдых для тысяч туристов,
                            желающих провести отдых за границей, познакомиться с новыми странами и
                            городами. Сотрудничая с ведущими туристическими операторами мира, мы на
                            постоянной основе улучшаем внутренний сервис, чтобы предлагать клиентам
                            максимально качественные услуги и самые выгодные цены.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <section class="gallery" style="background-image:url('/img/internal/bg_7.jpg')">
        <div class="container">
            <h2 class="section-title gallery__title">Что вам нужно знать о Jazeeral travel</h2>
            <div class="gallery-statistic">
                <div class="gallery-statistic__item">
                    <div class="gallery-statistic__value">14</div>
                    <div class="gallery-statistic__label">лет на рынке</div>
                </div>
                <div class="gallery-statistic__item">
                    <div class="gallery-statistic__value">344194</div>
                    <div class="gallery-statistic__label">участников</div>
                </div>
                <div class="gallery-statistic__item">
                    <div class="gallery-statistic__value">7497</div>
                    <div class="gallery-statistic__label">постоянных клиентов</div>
                </div>
            </div>
            <div class="gallery-banner">
                <div class="gallery-banner__title ">галерея</div>
                <div class="gallery-banner__count">238</div>
                <div class="gallery-banner__icons-left">
                    <div class="gallery-banner__fly-photo fly-icon_1">
                        <img src="/img/fly_icon/photo_1.png" alt="">
                    </div>
                    <div class="gallery-banner__fly-photo fly-icon_2">
                        <img src="/img/fly_icon/photo_2.png" alt="">
                    </div>
                    <div class="gallery-banner__fly-photo fly-icon_3">
                        <img src="/img/fly_icon/photo_3.png" alt="">
                    </div>
                    <div class="gallery-banner__fly-photo fly-icon_4">
                        <img src="/img/fly_icon/photo_4.png" alt="">
                    </div>
                    <div class="gallery-banner__fly-photo fly-icon_5">
                        <img src="/img/fly_icon/photo_5.png" alt="">
                    </div>
                    <div class="gallery-banner__fly-photo fly-icon_6">
                        <img src="/img/fly_icon/photo_6.png" alt="">
                    </div>
                </div>
                <div class="gallery-banner__icons-right">
                    <div class="gallery-banner__fly-photo fly-icon_7">
                        <img src="/img/fly_icon/photo_7.png" alt="">
                    </div>
                    <div class="gallery-banner__fly-photo fly-icon_8">
                        <img src="/img/fly_icon/photo_8.png" alt="">
                    </div>
                    <div class="gallery-banner__fly-photo fly-icon_9">
                        <img src="/img/fly_icon/photo_9.png" alt="">
                    </div>
                    <div class="gallery-banner__fly-photo fly-icon_10">
                        <img src="/img/fly_icon/photo_10.png" alt="">
                    </div>
                    <div class="gallery-banner__fly-photo fly-icon_11">
                        <img src="/img/fly_icon/photo_11.png" alt="">
                    </div>
                    <div class="gallery-banner__fly-photo fly-icon_12">
                        <img src="/img/fly_icon/photo_12.png" alt="">
                    </div>
                </div>
            </div>
            <div class="gallery-tabs">
                <a href="#" class="gallery-tabs__tab active" data-gallery="#gallery-photo">Фото</a>
                <a href="#" class="gallery-tabs__tab" data-gallery="#gallery-video">Видео</a>
            </div>
            <div id="gallery-photo" class="gallery-tabs__body popup-gallery">
                <div class="gallery-tabs__wrapper"><div class="gallery-tabs__photo">
                        <a href="/img/gallery/photo/1.jpeg" title="">
                            <img src="/img/gallery/photo/1.jpeg">
                        </a>
                    </div><div class="gallery-tabs__photo">
                        <a href="/img/gallery/photo/2.jpeg" title="">
                            <img src="/img/gallery/photo/2.jpeg">
                        </a>
                    </div><div class="gallery-tabs__photo">
                        <a href="/img/gallery/photo/3.png" title="">
                            <img src="/img/gallery/photo/3.png">
                        </a>
                    </div><div class="gallery-tabs__photo">
                        <a href="/img/gallery/photo/4.jpeg" title="">
                            <img src="/img/gallery/photo/4.jpeg">
                        </a>
                    </div><div class="gallery-tabs__photo">
                        <a href="/img/gallery/photo/5.jpg" title="">
                            <img src="/img/gallery/photo/5.jpg">
                        </a>
                    </div><div class="gallery-tabs__photo">
                        <a href="/img/gallery/photo/6.jpg" title="">
                            <img src="/img/gallery/photo/6.jpg">
                        </a>
                    </div><div class="gallery-tabs__photo">
                        <a href="/img/gallery/photo/7.jpeg" title="">
                            <img src="/img/gallery/photo/7.jpeg">
                        </a>
                    </div><div class="gallery-tabs__photo">
                        <a href="/img/gallery/photo/8.jpeg" title="">
                            <img src="/img/gallery/photo/8.jpeg">
                        </a>
                    </div><div class="gallery-tabs__photo">
                        <a href="/img/gallery/photo/9.jpeg" title="">
                            <img src="/img/gallery/photo/9.jpeg">
                        </a>
                    </div><div class="gallery-tabs__photo">
                        <a href="/img/gallery/photo/10.jpeg" title="">
                            <img src="/img/gallery/photo/10.jpeg">
                        </a>
                    </div><div class="gallery-tabs__photo">
                        <a href="/img/gallery/photo/11.jpeg" title="">
                            <img src="/img/gallery/photo/11.jpeg">
                        </a>
                    </div></div>
                <div class="gallery-tabs__pagination">
                    <div class="sliders__handle">
                        <button id="prev-btn" type="button" class="reviews-slider__btn btn-reset prev-btn">
                            <svg class="">
                                <use xlink:href="./img/icons/icons.svg#arrow-slide"></use>
                            </svg>
                        </button>
                        <div class="reviews-slider__count">
                            <span id="start-count" class="reviews-slider__count-item">1</span>
                            <span id="end-count" class="reviews-slider__count-item">1</span>
                        </div>
                        <button id="next-btn" type="button" class="reviews-slider__btn btn-reset next-btn">
                            <svg class="">
                                <use xlink:href="./img/icons/icons.svg#arrow-slide"></use>
                            </svg>
                        </button>
                    </div>
                </div>
            </div>
            <div id="gallery-video" class="gallery-tabs__body popup-gallery">
                <div class="gallery-video__wrapper">

                    <div class="gallery-tabs__photo">
                        <a href="/img/gallery/video/1.mp4" class="video">
                            <img src="/img/gallery/photo/1.jpeg">
                        </a>
                    </div><div class="gallery-tabs__photo">
                        <a href="/img/gallery/video/2.mp4" class="video">
                            <img src="/img/gallery/photo/2.jpeg">
                        </a>
                    </div><div class="gallery-tabs__photo">
                        <a href="/img/gallery/video/3.mp4" class="video">
                            <img src="/img/gallery/photo/3.png">
                        </a>
                    </div><div class="gallery-tabs__photo">
                        <a href="/img/gallery/video/4.mp4" class="video">
                            <img src="/img/gallery/photo/4.jpeg">
                        </a>
                    </div><div class="gallery-tabs__photo">
                        <a href="/img/gallery/video/5.mp4" class="video">
                            <img src="/img/gallery/photo/5.jpg">
                        </a>
                    </div><div class="gallery-tabs__photo">
                        <a href="/img/gallery/video/6.mp4" class="video">
                            <img src="/img/gallery/photo/6.jpg">
                        </a>
                    </div><div class="gallery-tabs__photo">
                        <a href="/img/gallery/video/7.mp4" class="video">
                            <img src="/img/gallery/photo/7.jpeg">
                        </a>
                    </div></div>
                <div class="gallery-tabs__pagination">
                    <div class="sliders__handle">
                        <button id="prev-btn_video" type="button" class="reviews-slider__btn btn-reset prev-btn ">
                            <svg class="">
                                <use xlink:href="/img/icons/icons.svg#arrow-slide"></use>
                            </svg>
                        </button>
                        <div class="reviews-slider__count">
                            <span id="start-count_videos" class="reviews-slider__count-item">1</span>
                            <span id="end-count_videos" class="reviews-slider__count-item">1</span>
                        </div>
                        <button id="next-btn_video" type="button" class="reviews-slider__btn btn-reset next-btn ">
                            <svg class="">
                                <use xlink:href="/img/icons/icons.svg#arrow-slide"></use>
                            </svg>
                        </button>
                    </div>
                </div>
            </div>

            <div class="gallery-benefits">
                <div class="gallery-benefits__item">
                    <div class="gallery-benefits__text">Лучшая компания, работающая
                        по всему СНГ</div>
                    <div class="gallery-benefits__count">1</div>
                </div>
                <div class="gallery-benefits__item">
                    <div class="gallery-benefits__text">100+ человек в команде работает на результат</div>
                    <div class="gallery-benefits__count">2</div>
                </div>
                <div class="gallery-benefits__item">
                    <div class="gallery-benefits__text">Человеческий теплый подход
                        ко всем клиентам</div>
                    <div class="gallery-benefits__count">3</div>
                </div>
                <div class="gallery-benefits__item">
                    <div class="gallery-benefits__text">Только лучшие туры с лучшими гидами</div>
                    <div class="gallery-benefits__count">4</div>
                </div>
                <div class="gallery-benefits__item">
                    <div class="gallery-benefits__text">Более 14 лет на рынке и в сфере туризма</div>
                    <div class="gallery-benefits__count">5</div>
                </div>
                <div class="gallery-benefits__item">
                    <div class="gallery-benefits__text">Наша цель - незабываемые впечатления для наших клиентов</div>
                    <div class="gallery-benefits__count">6</div>
                </div>
            </div>
        </div>
    </section>
    <section class="reviews full-section" style="background-image:url('/img/internal/bg_4.jpg'); display: none;">
        <div class="container">
            <div class="full-section__wrapper">
                <div class="reviews__content">
                    <h3 class="section-title reviews__title">Отзывы</h3>
                    <div class="reviews__slider swiper swiper-initialized swiper-horizontal swiper-pointer-events swiper-backface-hidden">
                        <div class="swiper-wrapper" id="swiper-wrapper-794b75c810be5ae46" aria-live="polite">
                            <div class="reviews-slide swiper-slide swiper-slide-active" role="group" aria-label="1 / 8" style="width: 836px; margin-right: 30px;">
                                <div class="reviews-slide__header">
                                    <div class="reviews-slide__name">Виктор</div>
                                    <div class="reviews-slide__date">12 февраля 2022</div>
                                </div>
                                <div class="reviews-slide__body">
                                    <div class="reviews-slide__text">
                                        <p>Очень благодарны Виктору, за организованный тур для нашей компании (16 чел).
                                            На связи 24/7,все вопросы решались в один момент, приятно были удивлены
                                            скидкой. Все следующие поездки только с Вами. Спасибо большое.</p>
                                    </div>
                                </div>
                            </div>
                            <div class="reviews-slide swiper-slide swiper-slide-next" role="group" aria-label="2 / 8" style="width: 836px; margin-right: 30px;">
                                <div class="reviews-slide__header">
                                    <div class="reviews-slide__name">Семен Иванов</div>
                                    <div class="reviews-slide__date">11 февраля 2022</div>
                                </div>
                                <div class="reviews-slide__body">
                                    <div class="reviews-slide__text">
                                        <p>Подбирал тур с помощью вашей компании, попал на крайне адекватного человека,
                                            который на всех этапах подбора тура предоставлял максимально нужную
                                            информацию, без воды, буквально вёл по каждому шагу и интересующему вопросу,
                                            видно что человек держит в голове задачу и не концентрируется на ненужном,
                                            все чётенько, когда обращаюсь за помощью хочу получать таких специалистов,
                                            которые видят запрос и находят лучшие варианты исходя из своего опыта.</p>
                                    </div>
                                </div>
                            </div>
                            <div class="reviews-slide swiper-slide" role="group" aria-label="3 / 8" style="width: 836px; margin-right: 30px;">
                                <div class="reviews-slide__header">
                                    <div class="reviews-slide__name">Наталия</div>
                                    <div class="reviews-slide__date">9 февраля 2022</div>
                                </div>
                                <div class="reviews-slide__body">
                                    <div class="reviews-slide__text">
                                        <p>Доброго времени суток! Организовывала наш отдых менеджер Ира. Очень
                                            благодарны ей за организацию. Подготовила нам все документы. В самолёте и в
                                            аэропорте мы не тратили времени на заполнение бумаг. Она их подготовила
                                            заранее, чего не делали менеджеры предыдущих агенств. Спасибо!</p>
                                    </div>
                                </div>
                            </div>
                            <div class="reviews-slide swiper-slide" role="group" aria-label="4 / 8" style="width: 836px; margin-right: 30px;">
                                <div class="reviews-slide__header">
                                    <div class="reviews-slide__name">Виолетта</div>
                                    <div class="reviews-slide__date">9 сентября 2022</div>
                                </div>
                                <div class="reviews-slide__body">
                                    <div class="reviews-slide__text">
                                        <p>Хочу выразить благодарность менеджеру Ире! Спасибо, что подобрали нам
                                            идеальный тур. Учли все наши пожелания, мы очень довольны</p>
                                    </div>
                                </div>
                            </div>
                            <div class="reviews-slide swiper-slide" role="group" aria-label="5 / 8" style="width: 836px; margin-right: 30px;">
                                <div class="reviews-slide__header">
                                    <div class="reviews-slide__name">Эдуард</div>
                                    <div class="reviews-slide__date">24 сентября 2022
                                    </div>
                                </div>
                                <div class="reviews-slide__body">
                                    <div class="reviews-slide__text">
                                        <p>Спасибо большое менеджеру за качественный, оперативный, подбор тура и помощь
                                            на всех этапах. Тур соответствовал тому что обещали, без подводных камней и
                                            нюансов. Отдыхом остались довольны, будем и дальше сотрудничать!</p>
                                    </div>
                                </div>
                            </div>
                            <div class="reviews-slide swiper-slide" role="group" aria-label="6 / 8" style="width: 836px; margin-right: 30px;">
                                <div class="reviews-slide__header">
                                    <div class="reviews-slide__name">Олександр</div>
                                    <div class="reviews-slide__date">21 сентября 2022
                                    </div>
                                </div>
                                <div class="reviews-slide__body">
                                    <div class="reviews-slide__text">
                                        <p>Пользуемся услугами агенства на протяжении многих лет, в частности,
                                            менеджера Марины. Оперативность и качество ее работы - на высшем уровне).
                                            Благодарим и рекомендуем !!!</p>
                                    </div>
                                </div>
                            </div>
                            <div class="reviews-slide swiper-slide" role="group" aria-label="7 / 8" style="width: 836px; margin-right: 30px;">
                                <div class="reviews-slide__header">
                                    <div class="reviews-slide__name">Юлия</div>
                                    <div class="reviews-slide__date">15 сентября 2022
                                    </div>
                                </div>
                                <div class="reviews-slide__body">
                                    <div class="reviews-slide__text">
                                        <p>Путешествовать всегда прекрасно,а путешествовать с комфортом и заботой ещё
                                            лучше!Остались очень довольны путешествием!Сотрудницы турагентства очень
                                            внимательные и дружелюбные! Обязательно в следующий раз обратимся именно в
                                            это Турагенство!</p>
                                    </div>
                                </div>
                            </div>
                            <div class="reviews-slide swiper-slide" role="group" aria-label="8 / 8" style="width: 836px; margin-right: 30px;">
                                <div class="reviews-slide__header">
                                    <div class="reviews-slide__name">Алена</div>
                                    <div class="reviews-slide__date">15 сентября 2022
                                    </div>
                                </div>
                                <div class="reviews-slide__body">
                                    <div class="reviews-slide__text">
                                        <p>Хочу выразить благодарность Светлане за профессионализм и отличную работу.
                                            Были учтены все наши пожелания. Спасибо, что помогли воплотить мечту в
                                            реальность!</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <span class="swiper-notification" aria-live="assertive" aria-atomic="true"></span></div>
                    <div class="sliders__handle">
                        <button id="reviews-slider__prev" type="button" class="reviews-slider__btn btn-reset">
                            <svg class="">
                                <use xlink:href="/img/icons/icons.svg#arrow-slide"></use>
                            </svg>
                        </button>
                        <div class="reviews-slider__count">
                            <span id="start-slide" class="reviews-slider__count-item">1</span>
                            <span id="end-slide" class="reviews-slider__count-item">8</span>
                        </div>
                        <button id="reviews-slider__next" type="button" class="reviews-slider__btn btn-reset">
                            <svg class="">
                                <use xlink:href="/img/icons/icons.svg#arrow-slide"></use>
                            </svg>
                        </button>
                    </div>
                    <div class="reviews-videos">
                        <div class="reviews-videos__slider swiper swiper-initialized swiper-horizontal swiper-pointer-events swiper-backface-hidden">
                            <div class="swiper-wrapper" id="swiper-wrapper-6bb5e7b1dd7f52a2" aria-live="polite">
                                <div class="reviews-videos__video swiper-slide swiper-slide-active" role="group" aria-label="1 / 3" style="width: 547.333px; margin-right: 30px;">
                                    <video src="/video/review_1.mp4" controls=""></video>
                                </div>
                                <div class="reviews-videos__video swiper-slide swiper-slide-next" role="group" aria-label="2 / 3" style="width: 547.333px; margin-right: 30px;">
                                    <video src="/video/reviews_2.mp4" controls=""></video>
                                </div>
                                <div class="reviews-videos__video swiper-slide" role="group" aria-label="3 / 3" style="width: 547.333px; margin-right: 30px;">
                                    <iframe width="560" height="315" src="https://www.youtube.com/embed/fr7X3eNtyyo" title="YouTube video player" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" allowfullscreen=""></iframe>
                                </div>
                            </div>
                            <span class="swiper-notification" aria-live="assertive" aria-atomic="true"></span></div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <section class="gids full-section" style="background-image:url('/img/internal/bg_5.jpg'); display: none;">
        <div class="container">
            <h3 class="section-title gids__title">Наши гиды</h3>
            <div class="gids-slide swiper swiper-initialized swiper-horizontal swiper-pointer-events swiper-backface-hidden">
                <div class="swiper-wrapper" id="swiper-wrapper-e7e9613a683f1f8d" aria-live="polite" style="transform: translate3d(0px, 0px, 0px);">
                    <div class="gids-item swiper-slide swiper-slide-active" role="group" aria-label="1 / 8" style="width: 547.333px; margin-right: 30px;">
                        <div class="gids-item__header">
                            <div class="gids-item__name">Айдана Камчыбек казы</div>
                            <div class="gids-item__rating">
                                <div class="gids-item__rating-label">Рейтинг</div>
                                <div class="gids-item__rating-val">
                                    <span class="rating-score">10</span>
                                    <span>10</span>
                                </div>
                            </div>
                        </div>
                        <div class="gids-item__body">
                            <img src="/img/gids/gid_1.jpg" alt="gid">
                        </div>
                        <div class="gids-item__footer">
                            <a class="gids-item__btn btn-blue popup-youtube" href="http://www.youtube.com/watch?v=5qap5aO4i9A">
                                Смотреть ролик
                            </a>
                        </div>
                    </div>
                    <div class="gids-item swiper-slide swiper-slide-next" role="group" aria-label="2 / 8" style="width: 547.333px; margin-right: 30px;">
                        <div class="gids-item__header">
                            <div class="gids-item__name">Айдар Байсаков</div>
                            <div class="gids-item__rating">
                                <div class="gids-item__rating-label">Рейтинг</div>
                                <div class="gids-item__rating-val">
                                    <span class="rating-score">10</span>
                                    <span>10</span>
                                </div>
                            </div>
                        </div>
                        <div class="gids-item__body">
                            <img src="/img/gids/gid_2.jpg" alt="gid">
                        </div>
                        <div class="gids-item__footer">
                            <a class="gids-item__btn btn-blue popup-youtube" href="http://www.youtube.com/watch?v=5qap5aO4i9A">
                                Смотреть ролик
                            </a>
                        </div>
                    </div>
                    <div class="gids-item swiper-slide" role="group" aria-label="3 / 8" style="width: 547.333px; margin-right: 30px;">
                        <div class="gids-item__header">
                            <div class="gids-item__name">Акылбек Абылбеков</div>
                            <div class="gids-item__rating">
                                <div class="gids-item__rating-label">Рейтинг</div>
                                <div class="gids-item__rating-val">
                                    <span class="rating-score">10</span>
                                    <span>10</span>
                                </div>
                            </div>
                        </div>
                        <div class="gids-item__body">
                            <img src="/img/gids/gid_3.jpg" alt="gid">
                        </div>
                        <div class="gids-item__footer">
                            <a class="gids-item__btn btn-blue popup-youtube" href="http://www.youtube.com/watch?v=5qap5aO4i9A">
                                Смотреть ролик
                            </a>
                        </div>
                    </div>
                    <div class="gids-item swiper-slide" role="group" aria-label="4 / 8" style="width: 547.333px; margin-right: 30px;">
                        <div class="gids-item__header">
                            <div class="gids-item__name">Алибек Асаналиев</div>
                            <div class="gids-item__rating">
                                <div class="gids-item__rating-label">Рейтинг</div>
                                <div class="gids-item__rating-val">
                                    <span class="rating-score">10</span>
                                    <span>10</span>
                                </div>
                            </div>
                        </div>
                        <div class="gids-item__body">
                            <img src="/img/gids/gid_4.jpg" alt="gid">
                        </div>
                        <div class="gids-item__footer">
                            <a class="gids-item__btn btn-blue popup-youtube" href="http://www.youtube.com/watch?v=5qap5aO4i9A">
                                Смотреть ролик
                            </a>
                        </div>
                    </div>
                    <div class="gids-item swiper-slide" role="group" aria-label="5 / 8" style="width: 547.333px; margin-right: 30px;">
                        <div class="gids-item__header">
                            <div class="gids-item__name">Глеб Матиенко</div>
                            <div class="gids-item__rating">
                                <div class="gids-item__rating-label">Рейтинг</div>
                                <div class="gids-item__rating-val">
                                    <span class="rating-score">10</span>
                                    <span>10</span>
                                </div>
                            </div>
                        </div>
                        <div class="gids-item__body">
                            <img src="/img/gids/gid_5.jpg" alt="gid">
                        </div>
                        <div class="gids-item__footer">
                            <a class="gids-item__btn btn-blue popup-youtube" href="http://www.youtube.com/watch?v=5qap5aO4i9A">
                                Смотреть ролик
                            </a>
                        </div>
                    </div>
                    <div class="gids-item swiper-slide" role="group" aria-label="6 / 8" style="width: 547.333px; margin-right: 30px;">
                        <div class="gids-item__header">
                            <div class="gids-item__name">Кыргызстане Сонколбек Кариев</div>
                            <div class="gids-item__rating">
                                <div class="gids-item__rating-label">Рейтинг</div>
                                <div class="gids-item__rating-val">
                                    <span class="rating-score">10</span>
                                    <span>10</span>
                                </div>
                            </div>
                        </div>
                        <div class="gids-item__body">
                            <img src="/img/gids/gid_6.jpg" alt="gid">
                        </div>
                        <div class="gids-item__footer">
                            <a class="gids-item__btn btn-blue popup-youtube" href="http://www.youtube.com/watch?v=5qap5aO4i9A">
                                Смотреть ролик
                            </a>
                        </div>
                    </div>
                    <div class="gids-item swiper-slide" role="group" aria-label="7 / 8" style="width: 547.333px; margin-right: 30px;">
                        <div class="gids-item__header">
                            <div class="gids-item__name">Мирлан Омурканов</div>
                            <div class="gids-item__rating">
                                <div class="gids-item__rating-label">Рейтинг</div>
                                <div class="gids-item__rating-val">
                                    <span class="rating-score">10</span>
                                    <span>10</span>
                                </div>
                            </div>
                        </div>
                        <div class="gids-item__body">
                            <img src="/img/gids/gid_7.jpg" alt="gid">
                        </div>
                        <div class="gids-item__footer">
                            <a class="gids-item__btn btn-blue popup-youtube" href="http://www.youtube.com/watch?v=5qap5aO4i9A">
                                Смотреть ролик
                            </a>
                        </div>
                    </div>
                    <div class="gids-item swiper-slide" role="group" aria-label="8 / 8" style="width: 547.333px; margin-right: 30px;">
                        <div class="gids-item__header">
                            <div class="gids-item__name">1. Чингиз Кушбаков</div>
                            <div class="gids-item__rating">
                                <div class="gids-item__rating-label">Рейтинг</div>
                                <div class="gids-item__rating-val">
                                    <span class="rating-score">10</span>
                                    <span>10</span>
                                </div>
                            </div>
                        </div>
                        <div class="gids-item__body">
                            <img src="/img/gids/gid_12.jpg" alt="gid">
                        </div>
                        <div class="gids-item__footer">
                            <a class="gids-item__btn btn-blue popup-youtube" href="http://www.youtube.com/watch?v=5qap5aO4i9A">
                                Смотреть ролик
                            </a>
                        </div>
                    </div>
                </div>
                <span class="swiper-notification" aria-live="assertive" aria-atomic="true"></span></div>
            <div class="sliders__handle">
                <button id="gids-slider__prev" type="button" class="reviews-slider__btn btn-reset">
                    <svg class="">
                        <use xlink:href="/img/icons/icons.svg#arrow-slide"></use>
                    </svg>
                </button>
                <div class="reviews-slider__count">
                    <span id="start-slide-gids" class="reviews-slider__count-item">1</span>
                    <span id="end-slide-gids" class="reviews-slider__count-item">5</span>
                </div>
                <button id="gids-slider__next" type="button" class="reviews-slider__btn btn-reset">
                    <svg class="">
                        <use xlink:href="/img/icons/icons.svg#arrow-slide"></use>
                    </svg>
                </button>
            </div>
        </div>
    </section>
    <section class="statistic full-section" style="background-image:url('/img/internal/bg_6.jpg')">
        <div class="container">
            <div class="full-section__wrapper">
                <div class="statistic__content">
                    <h3 class="section-title statistic__title">Цифры говорят сами за себя!</h3>
                    <div class="statistic__body">
                        <div class="statistic-item">
                            <div class="statistic-item__icon">
                                <img src="/img/icon/stat_1.svg" alt="clients">
                            </div>
                            <div class="statistic-item__label">Клиентов</div>
                            <div class="statistic-item__val">140т</div>
                        </div>
                        <div class="statistic-item">
                            <div class="statistic-item__icon">
                                <img src="/img/icon/stat_2.svg" alt="tours">
                            </div>
                            <div class="statistic-item__label">Туров</div>
                            <div class="statistic-item__val">60т</div>
                        </div>
                        <div class="statistic-item">
                            <div class="statistic-item__icon">
                                <img src="/img/icon/stat_3.svg" alt="reviews">
                            </div>
                            <div class="statistic-item__label">Отзывов</div>
                            <div class="statistic-item__val">4т</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="prefooter-light">

        </div>
    </section>
    <a class="about-btn btn-reset popup-youtube" href="http://www.youtube.com/watch?v=dsjjN6jVPuI">
        <span class="">Узнать о нас</span>
    </a>
</main>