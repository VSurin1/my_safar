<?php

use kartik\form\ActiveForm;
use common\models\City;
use common\models\CityType;
use common\models\avia\AviaTicket;

/* @var $citiesDeparture City[] */
/* @var $citiesArrival City[] */

$citiesDeparture = City::getCitiesForAvia('departure');
$citiesArrival = City::getCitiesForAvia('arrival');
?>

<?php $form = ActiveForm::begin([
    'action' => ['avia/search'],
    'id' => 'avia',
    'method' => 'GET',
]); ?>
<div class="form-avia">
    <input type="hidden" class="aviaFormFromCity" name="<?= 'SearchAviaForm[city_from]' ?>" />
    <input type="hidden" class="aviaFormToCity" name="<?= 'SearchAviaForm[city_to]' ?>" />
    <input type="hidden" class="aviaFormClass" name="<?= 'SearchAviaForm[class]' ?>" />
    <input type="hidden" class="aviaFormPageSize" name="<?= 'page_size' ?>" value="10">
    <input type="hidden" class="nameOpenTypeCalendar" value="">

    <div class="form-avia__columns columns-avia">
        <div class="columns-avia__column column-location">
            <div data-avia-spoiler-to data-avia-spoiler-close data-avia-select="text"
                 class="column-location__input _input-item column-location__input--from _icon-tour-location">
                <input id="avia_ticket_departure_id"
                       class="column-location__input-button _input-wrapper"
                       type="text"
                       readonly
                       data-avia-selected
                       placeholder="<?= Yii::t('app', 'Город отправления') ?>"
                       autocomplete="off"
                />
                <div class="form-avia__items items-dropdown">
                    <div class="items-dropdown__item">
                        <div class="items-dropdown__wrapper">
                            <div class="items-dropdown__search-header">
                                <input id="avia_ticket_departure_search"
                                       autocomplete="off"
                                       type="search"
                                       placeholder="<?= Yii::t('app', 'Введите значение для сортировки') ?>"
                                       class="items-dropdown__search-input"
                                />
                            </div>
                            <ul data-simplebar class="items-dropdown__list">
                                <?php foreach ($citiesDeparture as $city) { ?>
                                    <li class="items-dropdown__item avia_from_city_item">
                                        <label class="items-dropdown__label">
                                            <input data-avia-search-input
                                                   class="inp-hidden"
                                                   type="radio"
                                                   name="city-of-arrival"
                                                   value="<?= $city->title ?>"
                                            />
                                            <span data-avia-serch-line
                                                  class="items-dropdown__content avia_from_city_input"
                                                  data-id="<?= $city->id ?>"
                                            >
                                                <span class="items-dropdown__title"><?= $city->title ?></span>
                                            </span>
                                        </label>
                                    </li>
                                <?php } ?>
                            </ul>
                        </div>
                    </div>
                </div>
                <div id="avia_departure_error" style="display: none;" class="error">
                    <?= Yii::t('app', 'Поле обязательно') ?>
                </div>
            </div>
            <div data-avia-spoiler-close data-avia-select="send-line"
                 class="column-location__input _input-item column-location__input--where _icon-tour-location">
                <input readonly
                       id="avia_ticket_arrival_id"
                       class="_input-wrapper"
                       data-avia-selected
                       data-avia-search-input
                       placeholder="<?= Yii::t('app', 'Город прибытия') ?>"
                       autocomplete="off"
                       type="text"
                />
                <div class="form-avia__items items-dropdown items-dropdown_where">
                    <div class="items-dropdown__wrappers">
                        <div class="items-dropdown__search-header">
                            <input id="form_avia_id_search" autocomplete="off" type="search"
                                   placeholder="<?= Yii::t('app', 'Введите значение для сортировки') ?>"
                                   class="items-dropdown__search-input">
                        </div>
                        <ul data-avia-simplebar class="items-dropdown__list">
                            <?php foreach ($citiesArrival as $city) { ?>
                                <li class="items-dropdown__item form_avia_item">
                                    <label class="items-dropdown__label">
                                        <input data-avia-search-input
                                               class="inp-hidden"
                                               type="radio"
                                               name="tp-of-arrival"
                                               value="<?= $city->title ?>"
                                        />
                                        <span data-avia-serch-line
                                              class="items-dropdown__content avia_to_city_input"
                                              data-id="<?= $city->id ?>"
                                        >
                                            <span class="items-dropdown__title">
                                                <?= $city->title ?>
                                            </span>
                                        </span>
                                    </label>
                                </li>
                            <?php } ?>
                        </ul>
                    </div>
                </div>
                <div id="avia_arrival_error" style="display: none;" class="error">
                    <?= Yii::t('app', 'Поле обязательно') ?>
                </div>
            </div>
        </div>
        <!-- = -->
        <div class="columns-avia__center">
            <input id="calendar-avia-to" type="hidden" value="0" name="SearchAviaForm[date_to]">
            <div class="column-date">
                <div class="column-date__wrapper column-date__wrapper_to">
                    <div data-avia-spoiler-close data-avia-select="all" class="column-date__selected _input-item _icon-tour-calendar">
                        <button id="calendar_btn_avia_to"
                                data-avia-selected
                                data-type="to"
                                type="button"
                                class="column-date__return _input-wrapper calendar_btn_avia_to"
                        >
                            <span class="column-date__cont">
                                <span><?= Yii::t('app', 'Когда') ?></span>
                                <span class="column-date__day"><?= date('d') ?></span>
                                <span class="column-date__bottom">
                                    <span class="column-date__mount"><?= date('m') ?></span>
                                    .
                                    <span class="column-date__year"><?= date('Y') ?></span>
                                </span>
                            </span>
                        </button>
                    </div>

                    <div data-v-683b5632="" id="schedule2" class="main-calendar" data-avia-select>
                        <div data-v-5f12943e="" data-v-605ab672="" data-v-683b5632=""
                             class="schedule-calendar-datepicker schedule-calendar adjust">
                            <div data-v-1af036b1="" data-v-5f12943e=""
                                 class="custom-date-picker breakpoint-default scroll-size-2">
                                <div id="calendar_days_avia_departure"></div>
                                <div data-v-1af036b1="" class="prev_avia_calendar" style="display: none;">
                                    <i data-v-3f2998e8="" data-v-1af036b1="" class="icon">
                                        <svg data-v-3f2998e8="" role="img" id="Layer_1"
                                             style="enable-background:new 0 0 512 512;" version="1.1"
                                             viewBox="0 0 512 512" xml:space="preserve"
                                             xmlns="http://www.w3.org/2000/svg"
                                             xmlns:xlink="http://www.w3.org/1999/xlink">
                                            <polygon
                                                points="160,115.4 180.7,96 352,256 180.7,416 160,396.7 310.5,256 "/>
                                        </svg>
                                        <use data-v-3f2998e8="" xlink:href="#calendararrow"></use>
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
                                <div data-v-1af036b1="" class="next_avia_calendar">
                                    <i data-v-3f2998e8="" data-v-1af036b1="" class="icon">
                                        <svg data-v-3f2998e8="" role="img" id="Layer_1"
                                             style="enable-background:new 0 0 512 512;" version="1.1"
                                             viewBox="0 0 512 512" xml:space="preserve"
                                             xmlns="http://www.w3.org/2000/svg"
                                             xmlns:xlink="http://www.w3.org/1999/xlink">
                                            <polygon
                                                points="160,115.4 180.7,96 352,256 180.7,416 160,396.7 310.5,256 "/>
                                        </svg>
                                    </i>
                                </div>
                            </div>
                        </div>
                    </div>

                </div>
                <div id="calendar_error" class="error error_dats" style="display: none;">
                    <?= Yii::t('app', 'Не найдено дат') ?>
                </div>
            </div>

            <div class="column-date">
                <input id="calendar-avia-back" type="hidden" value="0" name="SearchAviaForm[date_back]">
                <div class="column-date__wrapper column-date__wrapper_back">
                    <div data-avia-spoiler-back data-avia-select="all" class="column-date__selected _input-item calendar_btn_avia_arrival _icon-tour-calendar">
                        <button id="calendar_btn_avia_back"
                                data-avia-selected
                                data-type="back"
                                type="button"
                                class="column-date__return _input-wrapper"
                        >
                            <span class="column-date__cont">
                                <span><?= Yii::t('app', 'Обратно') ?></span>
                                <span class="column-date__day">-</span>
                                <span class="column-date__bottom">
                                    <span class="column-date__mount"><?= date('m') ?></span>
                                    .
                                    <span class="column-date__year"><?= date('Y') ?></span>
                                </span>
                            </span>
                        </button>
                    </div>

                    <div data-v-683b5632="" id="schedule3" class="main-calendar" data-avia-select>
                        <div data-v-5f12943e="" data-v-605ab672="" data-v-683b5632=""
                             class="schedule-calendar-datepicker schedule-calendar adjust">
                            <div data-v-1af036b1="" data-v-5f12943e=""
                                 class="custom-date-picker breakpoint-default scroll-size-2">
                                <div id="calendar_days_avia_arrival"></div>
                                <div data-v-1af036b1="" class="prev_avia_calendar" data-type="back" style="display: none;">
                                    <i data-v-3f2998e8="" data-v-1af036b1="" class="icon">
                                        <svg data-v-3f2998e8="" role="img" id="Layer_1"
                                             style="enable-background:new 0 0 512 512;" version="1.1"
                                             viewBox="0 0 512 512" xml:space="preserve"
                                             xmlns="http://www.w3.org/2000/svg"
                                             xmlns:xlink="http://www.w3.org/1999/xlink">
                                            <polygon
                                                    points="160,115.4 180.7,96 352,256 180.7,416 160,396.7 310.5,256 "/>
                                        </svg>
                                        <use data-v-3f2998e8="" xlink:href="#calendararrow"></use>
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
                                <div data-v-1af036b1="" class="next_avia_calendar" data-type="back">
                                    <i data-v-3f2998e8="" data-v-1af036b1="" class="icon">
                                        <svg data-v-3f2998e8="" role="img" id="Layer_1"
                                             style="enable-background:new 0 0 512 512;" version="1.1"
                                             viewBox="0 0 512 512" xml:space="preserve"
                                             xmlns="http://www.w3.org/2000/svg"
                                             xmlns:xlink="http://www.w3.org/1999/xlink">
                                            <polygon points="160,115.4 180.7,96 352,256 180.7,416 160,396.7 310.5,256 "/>
                                        </svg>
                                    </i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div id="calendar_error" class="error error_dats" style="display: none;">
                    <?= Yii::t('app', 'Не найдено дат') ?>
                </div>
            </div>
        </div>
        <!-- = -->
        <div class="columns-avia__column">
            <div class="row-tourists">
                <div data-quantity-wrapper data-select="all" class="row-tourists__wrapper close-block _input-item">
                    <button data-selected type="button" class="row-tourists__selected _input-wrapper secect-arrow">
                        <?= Yii::t('app', 'Взрослых') ?>:<span data-quantity-render="adults"></span><?= Yii::t('app', 'Детей') ?>:<span
                                data-quantity-render="childrens"></span><?= Yii::t('app', 'До года') ?>:<span
                                data-quantity-render="babies"></span>
                    </button>
                    <ul class="row-tourists__items items-dropdown items-dropdown_tourists items-dropdown_tourists-640">
                        <li class="row-tourists__item">
                            <div><?= Yii::t('app', 'Взрослые') ?></div>
                            <div class="row-tourists__quantity quantity">
                                <button data-quantity-minus type="button"
                                        class="quantity__button quantity__button_minus"></button>
                                <div class="quantity__input">
                                    <input data-quantity-value="adults" autocomplete="off" type="text"
                                           name="SearchAviaForm[number_of_adults]" value="1">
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
                                    <input data-quantity-value="childrens" autocomplete="off" type="text"
                                           name="SearchAviaForm[number_of_children]" value="0">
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
                                           name="SearchAviaForm[number_of_baby]" value="0">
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

            <div class="row-placement">
                <div data-select data-placement-close class="row-placement__wrapper _input-item _bg-checked">
                    <button type="button" data-selected class="row-placement__selected _input-wrapper  secect-arrow">
                        <?= Yii::t('app', 'Класс обслуживания') ?>:
                        <span> </span>
                    </button>
                    <ul data-simplebar class="row-placement__items items-dropdown items-dropdown_placement">
                        <li class="placement__title"><?= Yii::t('app', 'Класс обслуживания') ?></li>
                            <li class="items-dropdown__item">
                                <label class="items-dropdown__label">
                                    <input data-search-input
                                           checked
                                           class="inp-hidden avia_class_input"
                                           name="avia_class"
                                           type="radio"
                                           value="<?= Yii::t('app', 'Эконом') ?>"
                                           data-value="<?= AviaTicket::CLASS_ECONOMY ?>"
                                    />
                                    <span data-serch-line class="items-dropdown__content tour_type_item">
                                        <span class="items-dropdown__wrapper"><?= Yii::t('app', 'Эконом') ?></span>
                                    </span>
                                </label>
                            </li>
                            <li class="items-dropdown__item">
                                <label class="items-dropdown__label">
                                    <input data-search-input
                                           class="inp-hidden avia_class_input"
                                           name="avia_class"
                                           type="radio"
                                           value="<?= Yii::t('app', 'Бизнес') ?>"
                                           data-value="<?= AviaTicket::CLASS_BUSINESS ?>"
                                    />
                                    <span data-serch-line class="items-dropdown__content tour_type_item">
                                        <span class="items-dropdown__wrapper"><?= Yii::t('app', 'Бизнес') ?></span>
                                    </span>
                                </label>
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

        </div>
        <!-- = -->
        <div class="columns-avia__button">
            <button class="search-btn search-btn_big _icon-tour-search" id="avia_from_btn" type="submit"></button>
        </div>
    </div>
    <button class="search-btn search-btn_big mobile-avia-search__btn" id="avia_from_btn" type="submit"><?= Yii::t('app', 'Подобрать') ?></button>
    <!-- === -->
</div>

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

<?php
    $languageMessageSource = Yii::$app->i18n->getMessageSource('app');
    $reflection = new ReflectionMethod($languageMessageSource, 'loadMessages');
    $reflection->setAccessible(true);
    $translations = $reflection->invoke($languageMessageSource, 'app', $_SESSION['lang'] . '-' . strtoupper($_SESSION['lang']));
    $jsTranslations = json_encode($translations);
?>
<script>
    var translations = <?php echo $jsTranslations; ?>;
</script>