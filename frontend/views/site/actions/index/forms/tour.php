<?php

use common\models\filter\Filter;
use frontend\models\form\TourForm;
use common\models\TourCore;
use kartik\form\ActiveForm;
use common\models\RoomTypePlacement;
use common\models\Tour;

/* @var $model TourForm */

$packagesForDropdown = Tour::getTourRooms(null);
reset($packagesForDropdown);
$request = Yii::$app->request;

?>

<?php $form = ActiveForm::begin([
    'action' => ['tour/index'],
    'id' => 'tour',
    'method' => 'GET',
]); ?>
<div class="form-tour">
    <!-- === -->
    <input type="hidden" class="tourFormIsFlight" name="<?= 'TourForm[is_flight]' ?>" value="1">
    <input type="hidden" class="tourFormFromCity" name="<?= 'TourForm[from_city]' ?>" value="">
    <input type="hidden" class="tourFormTourId" name="<?= 'TourForm[form_tour_id]' ?>" value="">
    <input type="hidden" class="tourNumberOfNights" name="<?= 'TourForm[number_of_nights]' ?>" value="all-nights">
    <input type="hidden" class="tourFormTourType" name="<?= 'TourForm[types_room]' ?>" value="0">
    <input type="hidden" class="tourFormStartDate" name="<?= 'TourForm[start_date]' ?>" value="">
    <input type="hidden" class="preTourFormStartDate" name="<?= 'TourForm[pre_start_date]' ?>" value="<?= date('d.m.Y') ?>">
    <input type="hidden" class="tourFormPageSize" name="<?= 'page_size' ?>" value="10">
    <input type="hidden" class="preTourFormEndDate" name="<?= 'TourForm[pre_end_date]' ?>" value="<?= date('d.m.Y', strtotime('+14 days')) ?>">
    <input type="hidden" class="tourFormFood" name="<?= 'TourForm[food]' ?>" value="0">
    <input type="hidden" class="tourFormVisa" name="<?= 'TourForm[visa]' ?>" value="0">

    <div class="form-tour__columns columns-tour">
        <div class="columns-tour__column column-location">
            <div data-spoiler-close data-select="text"
                 class="column-location__input _input-item column-location__input--from _icon-tour-location">
                <input id="from_id_text" class="column-location__input-button _input-wrapper" type="text" readonly
                       data-selected
                       placeholder="<?= Yii::t('app', 'Откуда') ?>" autocomplete="off">
                <div class="form-tour__items items-dropdown">
                    <div class="items-dropdown__item">
                        <div class="items-dropdown__wrapper">
                            <div class="items-dropdown__search-header">
                                <input id="from_city_search" autocomplete="off" type="search"
                                       placeholder="<?= Yii::t('app', 'Введите значение для сортировки') ?>"
                                       class="items-dropdown__search-input" data-id="">
                            </div>
                            <ul data-simplebar class="items-dropdown__list">
                                <?php foreach (Filter::getCities(true, \common\models\tour\TourCoreCity::TYPE_FROM) as $key => $item) { ?>
                                    <li class="items-dropdown__item from_city_item"
                                        id="from_city_<?= $item['city_id'] ?>">
                                        <label class="items-dropdown__label">
                                            <input data-search-input class="inp-hidden" type="radio"
                                                   name="city-of-arrival" value="<?= $item['title'] ?>">
                                            <span data-serch-line class="items-dropdown__content from_city_input"
                                                  data-id="<?= $item['city_id'] ?>">
                                            <span class="items-dropdown__title"><?= $item['title'] ?></span>
                                        </span>
                                        </label>
                                    </li>
                                <?php } ?>
                            </ul>
                        </div>
                    </div>
                </div>
                <div id="tour_from_city_error" style="display: none;" class="error">
                    <?= Yii::t('app', 'Поле обязательно') ?>
                </div>
            </div>
            <div data-spoiler-close data-select="send-line"
                 class="column-location__input _input-item column-location__input--where _icon-tour-bed">
                <input readonly class="_input-wrapper" data-selected data-search-input
                       placeholder="<?= Yii::t('app', 'Все дни') ?>" autocomplete="off" type="text">
                <svg class="svg-form-loading-preloader svg-block-tour _not-active" version="1.1" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" viewBox="0 0 100 100" preserveAspectRatio="xMidYMid">
                    <circle cx="50" cy="50" r="32" stroke-width="8" stroke="#1d3f72" stroke-dasharray="80 50" fill="none" stroke-linecap="round">
                        <animateTransform attributeName="transform" type="rotate" repeatCount="indefinite" dur="1s" values="0 50 50;-360 50 50" keyTimes="0;1"></animateTransform>
                    </circle>
                </svg>
                <div class="form-tour__items items-dropdown items-dropdown_where form-tour-dropdown__items">
                    <div class="items-dropdown__wrappers">
                        <ul data-simplebar class="items-dropdown__list">
                            <li class="items-dropdown__item form_tour_nights_item" id="form_tour_id_all_nights">
                                <label class="items-dropdown__label">
                                    <input data-search-input class="inp-hidden" type="radio" name="tp-of-arrival"
                                           value="Все дни" checked>
                                    <span data-serch-line class="items-dropdown__content form_tour_nights_input"
                                          data-id="all-nights">
                                                <span class="items-dropdown__title">Все дни</span>
                                        </span>
                                </label>
                            </li>
                            <li class="items-dropdown__item form_tour_nights_item" id="form_tour_id_10_nights">
                                <label class="items-dropdown__label">
                                    <input data-search-input class="inp-hidden" type="radio" name="tp-of-arrival"
                                           value="10 дней">
                                    <span data-serch-line class="items-dropdown__content form_tour_nights_input"
                                          data-id="10">
                                                <span class="items-dropdown__title">10 дней</span>
                                        </span>
                                </label>
                            </li>
                            <li class="items-dropdown__item form_tour_nights_item" id="form_tour_id_14_nights">
                                <label class="items-dropdown__label">
                                    <input data-search-input class="inp-hidden" type="radio" name="tp-of-arrival"
                                           value="14 дней">
                                    <span data-serch-line class="items-dropdown__content form_tour_nights_input"
                                          data-id="14">
                                                <span class="items-dropdown__title">14 дней</span>
                                        </span>
                                </label>
                            </li>
                            <!-- <li class="items-dropdown__item form_tour_item" id="form_tour_id_all_tours">
                                <label class="items-dropdown__label">
                                    <input data-search-input class="inp-hidden" type="radio" name="tp-of-arrival"
                                           value="Все пакеты">
                                    <span data-serch-line class="items-dropdown__content form_tour_input"
                                          data-id="all-tours">
                                                <span class="items-dropdown__title">Все пакеты</span>
                                        </span>
                                </label>
                            </li>
                            <?php foreach (Filter::getTours() as $key => $item) { ?>
                                <li class="items-dropdown__item form_tour_item" id="form_tour_id_<?= $item['id'] ?>">
                                    <label class="items-dropdown__label">
                                        <input data-search-input class="inp-hidden" type="radio" name="tp-of-arrival"
                                               value="<?= $item['title'] ?>">
                                        <span data-serch-line class="items-dropdown__content form_tour_input"
                                              data-id="<?= $item['id'] ?>">
                                                <span class="items-dropdown__title"><?= $item['title'] ?></span>
                                        </span>
                                    </label>
                                </li>
                            <?php } ?> -->
                        </ul>
                    </div>

                </div>
                <div id="form_tour_id_error" style="display: none;" class="error">
                    <?= Yii::t('app', 'Поле обязательно') ?>
                </div>
            </div>
        </div>
        <!-- = -->
        <div class="columns-tour__center">
            <div class="column-days">
                <div data-spoiler-close data-select="all" class="column-days__wrappers _input-item _bg-checked">
                    <button id="days_btn" type="button" data-selected class="column-days__selected _input-wrapper">
                        <span id="days_num">14</span>
                        <strong id="days_title" class="column-days__selected-days"><?= Yii::t('app', 'Дней') ?></strong>
                    </button>
                    <div class="column-days__items items-dropdown items-dropdown_days">
                        <div class="items-dropdown__item">
                            <div class="items-dropdown__wrapper">
                                <ul data-simplebar class="items-dropdown__list items-dropdown__list_days">
                                    <?php for ($i = 0; $i <= 55; $i++) { ?>
                                        <?php if ($i == 0) { ?>
                                            <li class="items-dropdown__item days_item" id="d_0">
                                                <label class="items-dropdown__label">
                                                    <input data-search-input class="inp-hidden" checked type="radio"
                                                           name="day"
                                                           value="-">
                                                    <span data-serch-line class="items-dropdown__content">
                                                <span class="items-dropdown__title">- <?= Yii::t('app', 'дней') ?></span>
                                            </span>
                                                </label>
                                            </li>
                                        <?php } else { ?>
                                            <li class="items-dropdown__item days_item" id="d_<?= $i ?>">
                                                <label class="items-dropdown__label">
                                                    <input data-search-input class="inp-hidden" type="radio" name="day"
                                                           value="<?= $i ?>">
                                                    <span data-serch-line class="items-dropdown__content">
                                                <span class="items-dropdown__title"><?= $i ?> <?= Yii::t('app', 'дней') ?></span>
                                            </span>
                                                </label>
                                            </li>
                                        <?php } ?>
                                    <?php } ?>
                                </ul>

                            </div>

                        </div>

                    </div>
                </div>
                <div id="days_error" style="display: none;" class="error error_days">
                    <?= Yii::t('app', 'Не найдено дней') ?>
                </div>
                <div id="all-tours-days" style="display: none;" class="all-tours-success-days">
                    <?= Yii::t('app', 'Выбраны все дни') ?>
                </div>
            </div>

            <input id="calendar" type="hidden" value="0">
            <div class="column-date">
                <div class="column-date__wrapper">
                    <div data-spoiler-close data-select="all" class="column-date__selected _input-item _icon-tour-calendar">
                        <button id="some" data-selected type="button"
                                class="column-date__return _input-wrapper calendar_btn secect-arrow">
                                <span class="column-date__cont">
                                    <span class="column-full-date"><?= date('d.m') . ' - ' . date('d.m', strtotime('+14 days')) ?></span>
                                    <span class="column-date__day"><?= date('d') ?></span>
                                    <span class="column-date__bottom">
                                        <span class="column-date__mount"><?= date('m') ?></span>
                                        .
                                        <span class="column-date__year"><?= date('Y') ?></span>
                                    </span>
                                </span>
                                <span class="calendar-wait-date__notation">
                                    Ищем даты
                                    <svg width="20" height="10" viewBox="0 0 55 10" xmlns="http://www.w3.org/2000/svg" fill="#b5b5b5">
                                        <circle cx="10" cy="10" r="3" fill-opacity="0.3">
                                            <animate attributeName="r" from="5" to="5"
                                                     begin="0s" dur="0.8s" values="3;4;5" calcMode="linear"
                                                     repeatCount="indefinite" />
                                            <animate attributeName="fill-opacity" from="0.5" to="0.5"
                                                     begin="0s" dur="0.8s" values=".5;1;.5" calcMode="linear"
                                                     repeatCount="indefinite" />
                                        </circle>
                                        <circle cx="30" cy="10" r="3">
                                            <animate attributeName="r" from="5" to="5"
                                                     begin="0s" dur="0.8s" values="3;4;5" calcMode="linear"
                                                     repeatCount="indefinite" />
                                            <animate attributeName="fill-opacity" from="1" to="1"
                                                     begin="0s" dur="0.8s" values="1;.5;1" calcMode="linear"
                                                     repeatCount="indefinite" />
                                        </circle>
                                        <circle cx="50" cy="10" r="3">
                                            <animate attributeName="r" from="5" to="5"
                                                     begin="0s" dur="0.8s" values="3;4;5" calcMode="linear"
                                                     repeatCount="indefinite" />
                                            <animate attributeName="fill-opacity" from="1" to="1"
                                                     begin="0s" dur="0.8s" values="1;.5;1" calcMode="linear"
                                                     repeatCount="indefinite" />
                                        </circle>
                                    </svg>
                                </span>
                        </button>
                    </div>

                    <div data-v-683b5632="" id="schedule" class="main-calendar" data-tour-select>
                        <div data-v-5f12943e="" data-v-605ab672="" data-v-683b5632=""
                             class="schedule-calendar-datepicker schedule-calendar adjust">
                            <div data-v-1af036b1="" data-v-5f12943e=""
                                 class="custom-date-picker breakpoint-default scroll-size-2">
                                <div id="calendar_days"></div>
                                <div data-v-1af036b1="" class="prev" style="display: none;">
                                    <i data-v-3f2998e8="" data-v-1af036b1="" class="icon">
                                        <svg class="svg-calendar-prev" data-v-3f2998e8="" role="img" id="Layer_1"
                                             style="enable-background:new 0 0 512 512;" version="1.1"
                                             viewBox="0 0 512 512" xml:space="preserve"
                                             xmlns="http://www.w3.org/2000/svg"
                                             xmlns:xlink="http://www.w3.org/1999/xlink">
                                            <polygon
                                                    points="160,115.4 180.7,96 352,256 180.7,416 160,396.7 310.5,256 "/>
                                        </svg>
                                        <use data-v-3f2998e8="" xlink:href="#calendararrow"></use>
                                        </svg>

                                        <svg class="svg-calendar-prev-preloader d-none" version="1.1" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" viewBox="0 0 100 100" preserveAspectRatio="xMidYMid">
                                            <circle cx="50" cy="50" r="32" stroke-width="8" stroke="#1d3f72" stroke-dasharray="80 50" fill="none" stroke-linecap="round">
                                                <animateTransform attributeName="transform" type="rotate" repeatCount="indefinite" dur="1s" values="0 50 50;360 50 50" keyTimes="0;1"></animateTransform>
                                            </circle>
                                        </svg>
                                    </i>
                                </div>
                                <div data-v-1af036b1="" class="close">
                                    <i data-v-3f2998e8="" data-v-1af036b1="" class="icon">
                                        <svg viewBox="0 0 48 48" xmlns="http://www.w3.org/2000/svg">
                                            <path d="M38 12.83l-2.83-2.83-11.17 11.17-11.17-11.17-2.83 2.83 11.17 11.17-11.17 11.17 2.83 2.83 11.17-11.17 11.17 11.17 2.83-2.83-11.17-11.17z"/>
                                            <path d="M0 0h48v48h-48z" fill="none"/>
                                        </svg>
                                        <use data-v-3f2998e8="" xlink:href="#calendararrow"></use>
                                        </svg>
                                    </i>
                                </div>
                                <div data-v-1af036b1="" class="next">
                                    <i data-v-3f2998e8="" data-v-1af036b1="" class="icon">
                                        <svg class="svg-calendar-next" data-v-3f2998e8="" role="img" id="Layer_1"
                                             style="enable-background:new 0 0 512 512;" version="1.1"
                                             viewBox="0 0 512 512" xml:space="preserve"
                                             xmlns="http://www.w3.org/2000/svg"
                                             xmlns:xlink="http://www.w3.org/1999/xlink">
                                            <polygon points="160,115.4 180.7,96 352,256 180.7,416 160,396.7 310.5,256 "/>
                                        </svg>

                                        <svg class="svg-calendar-next-preloader d-none" version="1.1" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" viewBox="0 0 100 100" preserveAspectRatio="xMidYMid">
                                            <circle cx="50" cy="50" r="32" stroke-width="8" stroke="#1d3f72" stroke-dasharray="80 50" fill="none" stroke-linecap="round">
                                                <animateTransform attributeName="transform" type="rotate" repeatCount="indefinite" dur="1s" values="0 50 50;-360 50 50" keyTimes="0;1"></animateTransform>
                                            </circle>
                                        </svg>
                                    </i>
                                </div>
                            </div>
<!--                            <div data-v-5f12943e="" class="legend">-->
<!--                                <div data-v-5f12943e="" class="legend-item busy">-->
<!--                                    День занят-->
<!--                                </div>-->
<!--                                <div data-v-5f12943e="" class="legend-item available">-->
<!--                                    День свободен-->
<!--                                </div>-->
<!--                                <div data-v-5f12943e="" class="legend-item discounted" style="display: none">-->
<!--                                    со скидкой-->
<!--                                </div>-->
<!--                            </div>-->
                            <div class="calendar-notation-body">
                                <div class="calendar-notation"><span>*</span> <?= Yii::t('app', 'Выберите диапазон дат. Учитывая ваш выбор размещения и кол-ва дней.') ?></div>
                            </div>
                        </div>
                    </div>

                </div>
                <div id="calendar_error" class="error error_dats" style="display: none;">
                    <?= Yii::t('app', 'Не найдено дат') ?>
                </div>
                <div id="all-tours-calendar" style="display: none;" class="all-tours-success-dates">
                    <?= Yii::t('app', 'Выбраны все даты') ?>
                </div>
            </div>
        </div>
        <!-- = -->
        <div class="columns-tour__column">
            <div data-quantity-wrapper data-select data-spoiler-close class="row-flight__wrapper close-block _input-item d-none">
                <div class="row-flight">
                    <button type="button" data-selected class="row-flight__selected _input-wrapper secect-arrow _icon-tour-airplane">
                        <p data-flight-status-block><?= Yii::t('app', 'С перелетом') ?></p>
                    </button>
                    <ul class="row-flight__items items-dropdown items-dropdown_flights">
                        <li class="row-flight__item">
                            <label class="flight-tour__true">
                                <input data-search-input class="inp-hidden" type="radio" name="is_flight"
                                       checked value="1" data-flight-status-text="<?= Yii::t('app', 'С перелетом') ?>">
                                <span><?= Yii::t('app', 'С перелетом') ?></span>
                            </label>
                        </li>
                        <li class="row-flight__item">
                            <label class="flight-tour__false">
                                <input data-search-input class="inp-hidden value-false" type="radio"
                                       name="is_flight" value="0" data-flight-status-text="<?= Yii::t('app', 'Без перелета') ?>">
                                <span><?= Yii::t('app', 'Без перелета') ?></span>
                            </label>
                        </li>
                    </ul>
                </div>
            </div>
            <div class="update-row-placement" style="flex:1;">
                <div data-select data-placement-close class="row-placement__wrapper _input-item _bg-checked _icon-accommodation">
                    <button type="button" data-selected class="row-placement__selected _input-wrapper  secect-arrow">
                        <?= Yii::t('app', 'Размещение') ?>:
                        <span><?= Yii::t('app', 'Все') ?></span>
                    </button>
                    <ul data-simplebar class="row-placement__items items-dropdown items-dropdown_placement wrapper_main_form_input_count_tourist">
                        <li class="placement__title"><?= Yii::t('app', 'Размещение') ?></li>
                        <div class="block-body__tour-placement">
                            <?php foreach ($packagesForDropdown as $key => $item) { ?>
                                <?php $firstWord = explode(' ', $item); ?>
                                <li class="items-dropdown__item" data-id="<?= $key ?>" data-title="<?= $item ?>">
                                    <label class="items-dropdown__label">
                                        <input data-search-input class="form_main_count_tourist" type="checkbox" name="room_type"
                                            value="<?= $firstWord[0] ?>" <?= $key === array_key_first($packagesForDropdown) ? 'checked' : '' ?>>
                                        <span data-serch-line class="items-dropdown__content tour_type_item" data-id="<?= $key ?>">
                                            <span class="items-dropdown__wrapper"><?= $item ?></span>
                                        </span>
                                    </label>
                                </li>
                            <?php } ?>
                        </div>
                    </ul>
                    <div class="error" style="display: none;">
                        <?= Yii::t('app', 'Поле обязательно') ?>
                    </div>
                </div>

            </div>
            <div class="row-placement">
                <div data-select data-placement-close class="row-placement__wrapper _input-item _bg-checked">
                    <button type="button" data-selected class="row-placement__selected _input-wrapper  secect-arrow">
                        <?= Yii::t('app', 'Размещение') ?>:
                        <span> </span>
                        <span data-search-span-second >Питание: нет</span>
                        <span data-search-span-third ><?= Yii::t('app', 'Питание') ?>: - </span>
                        <span data-search-span-four ><?= Yii::t('app', 'Виза') ?>: - </span>
                        <svg class="svg-form-loading-preloader svg-block-placement _not-active" version="1.1" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" viewBox="0 0 100 100" preserveAspectRatio="xMidYMid">
                            <circle cx="50" cy="50" r="32" stroke-width="8" stroke="#1d3f72" stroke-dasharray="80 50" fill="none" stroke-linecap="round">
                                <animateTransform attributeName="transform" type="rotate" repeatCount="indefinite" dur="1s" values="0 50 50;-360 50 50" keyTimes="0;1"></animateTransform>
                            </circle>
                        </svg>
                    </button>
                    <ul data-simplebar class="row-placement__items items-dropdown items-dropdown_placement wrapper_main_form_input_count_tourist">
                        <li class="placement__title"><?= Yii::t('app', 'Размещение') ?></li>
                        <li class="items-dropdown__item home-page-form-placement">
                            <label class="items-dropdown__label">
                                <span data-serch-line class="items-dropdown__content tour_type_item" data-id="<?= $key ?>">
                                    <span class="items-dropdown__wrapper"><?= Yii::t('app', 'Не выбран тур') ?></span>
                                </span>
                            </label>
                        </li>
                        <div class="block-body__tour-placement">
                            <?php foreach ($packagesForDropdown as $key => $item) { ?>
                                <?php $firstWord = explode(' ', $item); ?>
                                <li class="items-dropdown__item d-none" data-id="<?= $key ?>">
                                    <label class="items-dropdown__label">
                                        <input data-search-input class="inp-hidden form_main_count_tourist" type="radio" name="tour_type"
                                               value="<?= $firstWord[0] ?>">
                                        <span data-serch-line class="items-dropdown__content tour_type_item" data-id="<?= $key ?>">
                                    <span class="items-dropdown__wrapper"><?= $item ?></span>
                                </span>
                                    </label>
                                </li>
                            <?php } ?>
                        </div>
                        <!-- <li class="items-dropdown__item field__food" style="border-top: solid 1px #e5eff1;">
                            <label class="" style="display: flex; align-items: center">
                                <span data-serch-line class="items-dropdown__content tour_type_item" data-id="3" style="width: 100%;">
                                    <span>С питанием</span>
                                    <span data-search-span-second ></span>
                                </span>
                                <input data-search-input data-search-input-second-attribute
                                       type="checkbox"
                                       name="TourForm[has_food]"
                                       value="1"
                                       >
                            </label>
                        </li> -->
                        <li class="filter__field-food">
                            <div class="field__food-body">
                                <div class="field__food-checkboxs">
                                    <div class="field__food-title">
                                        <?= Yii::t('app', 'Питание') ?>:
                                    </div>
                                    <div class="food__checkbox">
                                        <input type="radio" id="food-1" name="TourForm[food]" value="1" data-text="RO" data-search-input data-search-input-third-attribute />
                                        <label for="food-1">RO</label>
                                    </div>
                                    <div class="food__checkbox">
                                        <input type="radio" id="food-2" name="TourForm[food]" value="2" data-text="BB" data-search-input data-search-input-third-attribute />
                                        <label for="food-2">BB</label>
                                    </div>
                                    <div class="food__checkbox">
                                        <input type="radio" id="food-3" name="TourForm[food]" value="3" data-text="HB" data-search-input data-search-input-third-attribute />
                                        <label for="food-3">HB</label>
                                    </div>
<!--                                    <div class="food__checkbox">-->
<!--                                        <input type="radio" id="food-4" name="TourForm[food]" value="0" data-text="нет" data-search-input data-search-input-third-attribute />-->
<!--                                        <label for="food-4">Без питания</label>-->
<!--                                    </div>-->
                                </div>
                            </div>
                        </li>
                        <li class="filter__field-visa">
                            <div class="field__visa-body">
                                <div class="field__visa-checkboxs">
                                    <div class="field__visa-title">
                                        <?= Yii::t('app', 'Виза') ?>:
                                    </div>
                                    <div class="visa__checkbox">
                                        <input type="radio" id="visa-1" name="TourForm[visa]" value="1" data-text="<?= Yii::t('app', 'Своя') ?>" data-search-input data-search-input-four-attribute />
                                        <label for="visa-1"><?= Yii::t('app', 'Своя виза') ?></label>
                                    </div>
                                    <div class="visa__checkbox">
                                        <input type="radio" id="visa-2" name="TourForm[visa]" value="2" data-text="<?= Yii::t('app', 'Умра') ?>" data-search-input data-search-input-four-attribute />
                                        <label for="visa-2"><?= Yii::t('app', 'Умра виза') ?></label>
                                    </div>
                                    <div class="visa__checkbox">
                                        <input type="radio" id="visa-3" name="TourForm[visa]" value="3" data-text="<?= Yii::t('app', 'Туристическая') ?>" data-search-input data-search-input-four-attribute />
                                        <label for="visa-3"><?= Yii::t('app', 'Туристическая виза') ?></label>
                                    </div>
<!--                                    <div class="visa__checkbox">-->
<!--                                        <input type="radio" id="visa-4" name="TourForm[visa]" value="0" data-text="нет" data-search-input data-search-input-four-attribute />-->
<!--                                        <label for="visa-4">Без визы</label>-->
<!--                                    </div>-->
                                </div>
                            </div>
                        </li>
                        <li class="field__button-apply-body">
                            <a href="#" class="field__button-apply"><?= Yii::t('app', 'Применить') ?></a>
                        </li>
                    </ul>
                    <div class="error" style="display: none;">
                        <?= Yii::t('app', 'Поле обязательно') ?>
                    </div>
                </div>

            </div>
            <div class="row-tourists">
                <div data-quantity-wrapper data-select="all" class="row-tourists__wrapper close-block _input-item">
                    <button data-selected type="button" class="row-tourists__selected _input-wrapper secect-arrow row-tourists_home_field_info _icon-tour-person">
<!--                        --><?php //= Yii::t('app', 'Взрослых') ?><!--:<span data-quantity-render="adults"></span>--><?php //= Yii::t('app', 'Детей') ?><!--:<span-->
<!--                                data-quantity-render="childrens"></span>--><?php //= Yii::t('app', 'До года') ?><!--:<span-->
<!--                                data-quantity-render="babies"></span>-->
                        <?= Yii::t('app', 'Туристы') ?>
                        <span class="adults counter">
                            <span>
                                1
                            </span>
                            <svg version='1.1' id='Layer_1' xmlns='http://www.w3.org/2000/svg' xmlns:xlink='http://www.w3.org/1999/xlink' x='0px' y='0px' width='14px' height='26px' viewBox='0 0 14 26' enable-background='new 0 0 14 26' xml:space='preserve' fill='#5c6774'>
                                <g>
                                    <path d='M13.809,13.411c-0.287-0.396-2.328-2.734-3.52-3.22c-0.365-0.147-0.617-0.176-1.48-0.159C8.488,11.002,7.801,12,7,12 c-0.802,0-1.487-0.998-1.807-1.968c-0.709-0.016-1.068-0.024-1.405,0.135c-1.289,0.608-3.309,2.851-3.596,3.244 c-0.324,0.444-0.229,1.069,0.219,1.396C0.588,14.938,0.795,15,0.999,15c0.31,0,0.574-0.176,0.81-0.41 c0.376-0.377,0.817-0.709,1.437-1.215C3.47,13.189,4,12.766,4,13.813C4,14.977,4,17.329,4,22c0,0.828,0.672,1,1.5,1 c0.592,0,1.104-0.088,1.348-0.439c0.098-0.143,0.207-0.143,0.305,0C7.396,22.913,7.909,23,8.5,23c0.828,0,1.5-0.172,1.5-1 c0-5.279,0-7.6,0-8.584c0-0.672,0.354-0.533,0.527-0.42c0.646,0.418,1.279,1.139,1.662,1.594C12.407,14.844,12.691,15,13,15 c0.205,0,0.412-0.063,0.59-0.191C14.036,14.48,14.133,13.855,13.809,13.411z'/>
                                    <circle cx='7' cy='6' r='3'/>
                                </g>
                            </svg>
                        </span>
                    </button>
                    <ul class="row-tourists__items items-dropdown items-dropdown_tourists items-dropdown_tourists-640">
                        <li class="row-tourists__item">
                            <div><?= Yii::t('app', 'Взрослые') ?></div>
                            <div class="row-tourists__quantity quantity">
                                <button data-quantity-minus type="button"
                                        class="quantity__button quantity__button_minus"></button>
                                <div class="quantity__input">
                                    <input data-quantity-value="adults" autocomplete="off" type="text" class="wrapper_main_form_input_adults"
                                           name="TourForm[number_of_adults]" value="1">
                                </div>
                                <button data-quantity-plus type="button"
                                        class="quantity__button quantity__button_plus"></button>
                            </div>
                        </li>
                        <li class="row-tourists__item">
                            <div><?= Yii::t('app', 'Дети') ?></div>
                            <div class="row-tourists__quantity quantity">
                                <button data-quantity-minus type="button"
                                        class="quantity__button quantity__button_minus"></button>
                                <div class="quantity__input">
                                    <input data-quantity-value="childrens" autocomplete="off" type="text" class="wrapper_main_form_input_childrens"
                                           name="TourForm[number_of_children]" value="0">
                                </div>
                                <button data-quantity-plus type="button"
                                        class="quantity__button quantity__button_plus"></button>
                            </div>
                        </li>
                        <li class="row-tourists__item">
                            <div><?= Yii::t('app', 'Младенцы') ?></div>
                            <div class="row-tourists__quantity quantity">
                                <button data-quantity-minus type="button"
                                        class="quantity__button quantity__button_minus"></button>
                                <div class="quantity__input">
                                    <input data-quantity-value="babies" autocomplete="off" type="text"
                                           name="TourForm[number_of_baby]" value="0">
                                </div>
                                <button data-quantity-plus type="button"
                                        class="quantity__button quantity__button_plus"></button>
                            </div>
                        </li>
                        <li class="row-tourists__item ">
                            <button type="button" class="row-tourists__button button-completed _fw"><?= Yii::t('app', 'Готово') ?></button>
                        </li>
                    </ul>
                    <div class="error" style="display: none;">
                        <?= Yii::t('app', 'Поле обязательно') ?>
                    </div>
                </div>
            </div>
        </div>
        <!-- = -->
        <div class="columns-tour__button">
            <button class="search-btn search-btn_big _icon-tour-search" id="tour_from_btn" type="submit"></button>
        </div>
    </div>
    <button class="search-btn search-btn_big mobile-search__btn" id="tour_from_btn" type="submit"><?= Yii::t('app', 'Подобрать') ?></button>
    <!-- === -->
</div>

<input type="hidden" name="<?= 'TourForm[has_guide]' ?>" value="1">
<input type="hidden" name="<?= 'TourForm[is_only_partners]' ?>" value="0" id="isOnlyPartners">
<?= $form->field($model, 'type_tour')->hiddenInput(['value' => TourCore::TYPE_TOUR_PILGRIMAGE])->label(false); ?>
<?php ActiveForm::end(); ?>

<style>
    .quantity__button_minus {
        height: 20px;
    }
    .quantity__button_plus {
        height: 20px;
    }

    .field__food {
        margin: 0 0 0 20px;
    }

    .field__food label .items-dropdown__content {
        order: 2;
        padding: 18px 0 20px 0 !important;
    }

    .field__food label {
        display: grid;
        grid-template-columns: 1em auto;
        gap: 0.5em;
    }

    .field__food label input[type="checkbox"] {
        -webkit-appearance: none;
        appearance: none;
        background-color: #fff;
        margin: 0;
        font: inherit;
        color: #000;
        width: 15px;
        height: 15px;
        border: 0.15em solid #2575bf;
        border-radius: 0.15em;
        transform: translateY(-0.075em);
        display: grid;
        place-content: center;
    }

    .field__food label input[type="checkbox"]::before {
        content: "";
        width: 10px;
        height: 10px;
        transform: scale(0);
        transition: 120ms transform ease-in-out;
        box-shadow: inset 1em 1em #2575bf;
        transform-origin: bottom left;
        clip-path: polygon(14% 44%, 4% 62%, 50% 100%, 96% 18%, 88% 4%, 43% 62%);
    }

    .field__food label input[type="checkbox"]:checked::before {
        transform: scale(1);
    }

    ._input-item .items-dropdown_placement {
        max-height: 26.5rem;
    }
</style>

<script>
    document.addEventListener("DOMContentLoaded", function() {
        let numberOnly = processRadioValue();
        let maxAllowedValue = numberOnly;

        function processRadioValue() {
            const selectedValue = document.querySelector('input[name="tour_type"]:checked').value;
            const numberOnly = parseInt(selectedValue.split(' ')[0]);
            return numberOnly;
        }

        const adultsInput = document.querySelector('input[name="TourForm[number_of_adults]"]');
        const childrenInput = document.querySelector('input[name="TourForm[number_of_children]"]');

        const radioButtons = document.querySelectorAll('input[name="tour_type"]');
        radioButtons.forEach(radio => {
            radio.addEventListener('click', function() {
                numberOnly = processRadioValue();
                maxAllowedValue = numberOnly;
                console.log("Updated numberOnly:", numberOnly);
                buttonPlusAdults.disabled = false;
                buttonPlusChildrens.disabled = false;
                updateRenderedQuantities(adultsRender.textContent = 1, childrenRender.textContent = 0);
                adultsInput.value = 1;
                childrenInput.value = 0;

                if (maxAllowedValue === 1) {
                    buttonPlusAdults.disabled = true;
                    buttonPlusChildrens.disabled = true;
                }
            });
        });

        function updateRenderedQuantities(adultsValue, childrenValue) {
            const adultsRender = document.querySelector('span[data-quantity-render="adults"]');
            const childrenRender = document.querySelector('span[data-quantity-render="childrens"]');
            adultsRender.textContent = adultsValue;
            childrenRender.textContent = childrenValue;
        }

        function updatePlusButtonsState(adultsValue, childrenValue) {
            const buttonPlus = document.querySelectorAll('.quantity__button_plus');
            const buttonPlusAdults = buttonPlus[0];
            const buttonPlusChildrens = buttonPlus[1];
            const totalValue = adultsValue + childrenValue;
            const shouldDisable = totalValue >= maxAllowedValue;

            buttonPlusAdults.disabled = shouldDisable;
            buttonPlusChildrens.disabled = shouldDisable;
        }

        function updateMinusButtonsState(adultsValue, childrenValue) {
            const buttonPlus = document.querySelectorAll('.quantity__button_plus');
            const buttonPlusAdults = buttonPlus[0];
            const buttonPlusChildrens = buttonPlus[1];
            const totalValue = adultsValue + childrenValue;

            if (totalValue < maxAllowedValue) {
                buttonPlusAdults.disabled = false;
                buttonPlusChildrens.disabled = false;
            }
        }

        const buttonPlus = document.querySelectorAll('.quantity__button_plus');
        const buttonPlusAdults = buttonPlus[0];
        const buttonPlusChildrens = buttonPlus[1];
        const buttonMinus = document.querySelectorAll('.quantity__button_minus');
        const buttonMinusAdults = buttonMinus[0];
        const buttonMinusChildrens = buttonMinus[1];
        
        const adultsRender = document.querySelector('span[data-quantity-render="adults"]');
        const childrenRender = document.querySelector('span[data-quantity-render="childrens"]');

        buttonPlusAdults.addEventListener("click", function() {
            const adultsRenderValue = parseInt(adultsRender.textContent, 10);
            const childrenRenderValue = parseInt(childrenRender.textContent, 10);
            
            if (adultsRenderValue + 1 + childrenRenderValue <= maxAllowedValue) {
                updateRenderedQuantities(adultsRenderValue + 1, childrenRenderValue);
                updatePlusButtonsState(adultsRenderValue + 1, childrenRenderValue);
            }
        });

        buttonPlusChildrens.addEventListener("click", function() {
            const adultsRenderValue = parseInt(adultsRender.textContent, 10);
            const childrenRenderValue = parseInt(childrenRender.textContent, 10);
            
            if (adultsRenderValue + childrenRenderValue + 1 <= maxAllowedValue) {
                updateRenderedQuantities(adultsRenderValue, childrenRenderValue + 1);
                updatePlusButtonsState(adultsRenderValue, childrenRenderValue + 1);
            }
        });

        buttonMinusAdults.addEventListener("click", function() {
            const adultsRenderValue = parseInt(adultsRender.textContent, 10);
            const childrenRenderValue = parseInt(childrenRender.textContent, 10);

            if (adultsRenderValue !== 0) {
                if (adultsRenderValue - 1 + childrenRenderValue < maxAllowedValue) {
                    updateRenderedQuantities(adultsRenderValue - 1, childrenRenderValue);
                    updateMinusButtonsState(adultsRenderValue - 1, childrenRenderValue);
                }
            }
            
        });

        buttonMinusChildrens.addEventListener("click", function() {
            const adultsRenderValue = parseInt(adultsRender.textContent, 10);
            const childrenRenderValue = parseInt(childrenRender.textContent, 10);

            if (childrenRenderValue !== 0) {
                if (adultsRenderValue + childrenRenderValue - 1 < maxAllowedValue) {
                    updateRenderedQuantities(adultsRenderValue, childrenRenderValue - 1);
                    updateMinusButtonsState(adultsRenderValue, childrenRenderValue - 1);
                }
            }
            
        });

        $('#food-1, #food-2, #food-3').on('click', function() {
            $('#food-4').prop('checked', false);
        });
        $('#food-4').on('click', function() {
            $('#food-1, #food-2, #food-3').prop('checked', false);
            $('#food-4').prop('checked', true);
        });

        $('#visa-1, #visa-2, #visa-3').on('click', function() {
            $('#visa-4').prop('checked', false);
        });
        $('#visa-4').on('click', function() {
            $('#visa-1, #visa-2, #visa-3').prop('checked', false);
            $('#visa-4').prop('checked', true);
        });
    });

</script>
