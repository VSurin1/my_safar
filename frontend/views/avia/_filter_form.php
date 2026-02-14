<?php

use common\models\filter\Filter;
use frontend\models\form\TourForm;
use common\models\TourCore;
use kartik\form\ActiveForm;
use common\models\City;
use common\models\CityType;
use common\models\avia\AviaTicket;

/* @var $citiesDeparture City[] */
/* @var $citiesArrival City[] */
/* @var $model TourForm */

$citiesDeparture = City::getCitiesForAvia('departure');
$citiesArrival = City::getCitiesForAvia('arrival');
$fromCity = Yii::$app->request->get('SearchAviaForm')['city_from'];
$toCity = Yii::$app->request->get('SearchAviaForm')['city_to'];
$class = Yii::$app->request->get('SearchAviaForm')['class'];
?>

<main class="page">
    <div class="search-hotels search-hotels_big">
        <div class="search-hotels__containers">
            <?php $form = ActiveForm::begin([
                'action' => ['avia/search'],
                'id' => 'avia',
                'method' => 'GET',
                'options' => [
                    'class' => 'search-form',
                ],
            ]); ?>

            <input type="hidden" class="aviaFormFromCity"
                   name="<?= 'SearchAviaForm[city_from]' ?>"
                   value="<?= Yii::$app->request->get('SearchAviaForm')['city_from'] ?>"
            />
            <input type="hidden" class="aviaFormToCity"
                   name="<?= 'SearchAviaForm[city_to]' ?>"
                   value="<?= Yii::$app->request->get('SearchAviaForm')['city_to'] ?>"
            />
            <input type="hidden" class="aviaFormClass"
                   name="<?= 'SearchAviaForm[class]' ?>"
                   value="<?= Yii::$app->request->get('SearchAviaForm')['class'] ?>"
            />
            <input type="hidden"
                   name="<?= 'page_size' ?>"
                   value="<?= Yii::$app->request->get('page_size') ?? 10 ?>"
            />
            <input type="hidden" class="aviaFormDateTo"
                   name="<?= 'SearchAviaForm[date_to]' ?>"
                   value="<?= Yii::$app->request->get('SearchAviaForm')['date_to'] ?>"
            />
            <input type="hidden" class="aviaFormDateBack"
                   name="<?= 'SearchAviaForm[date_back]' ?>"
                   value="<?= Yii::$app->request->get('SearchAviaForm')['date_back'] ?>"
            />

            <input type="hidden" class="nameOpenTypeCalendar" value="">

            <div <?php if ($fromCity != 0): ?> data-select="value" <?php endif; ?> data-selected-close class="search-form__input search-form__input_cities">
                <button data-selected type="button" class="search-form__button city _icon-apartment" <?php if (empty($fromCity)): ?> style="background-color: #c4cfd4" <?php endif; ?>>
                    <?php foreach ($citiesDeparture as $key => $city) { ?>
                        <?php if ($city['id'] == $fromCity): ?>
                            <span class="search-form__value-render from_city_title"><?= $city['title'] ?></span>
                        <?php elseif($fromCity == 0): ?>
                            <span class="search-form__value-render from_city_title"><?= Yii::t('app', 'Город вылета') ?></span>
                            <?php break; ?>
                        <?php endif; ?>
                    <?php } ?>
                </button>
                <div class="search-form__items items-dropdown items-dropdown_cities">
                    <div class="items-dropdown__item">
                        <div class="items-dropdown__wrapper">
                            <div class="items-dropdown__search-header">
                                <input id="tour_from_city_search" autocomplete="off" type="search"
                                       name="from_city_search"
                                       placeholder="<?= Yii::t('app', 'Город или страна') ?>"
                                       class="items-dropdown__search-input ">
                            </div>
                            <ul data-simplebar class="items-dropdown__list">
                                <?php foreach ($citiesDeparture as $key => $city) { ?>
                                    <li class="items-dropdown__city from_city_item"
                                        id="from_city_<?= $city['id'] ?>">
                                        <div class="items-dropdown__checkbox checkbox checkbox_search">
                                            <input id="c_<?= $key ?>" class="checkbox__input checkbox__input_search"
                                                   type="radio"
                                                <?php if ($city['id'] == Yii::$app->request->get('SearchAviaForm')['city_from']): ?> checked <?php endif; ?>
                                                   value="<?= $city['id'] ?>"
                                                   name="<?= 'SearchAviaForm[city_from]' ?>">
                                            <label for="c_<?= $key ?>"
                                                   class="checkbox__label checkbox__label_search from_city_input"
                                                   data-id="<?= $city['id'] ?>" data-title="<?= $city['title'] ?>">
                                                <span class="checkbox__text checkbox__text_search"><?= $city['title'] ?></span>
                                            </label>
                                        </div>
                                    </li>
                                <?php } ?>
                            </ul>
                        </div>
                    </div>
                </div>
                <div id="avia_from_city_error" style="display: none;" class="search-form__error"><?= Yii::t('app', 'Поле обязательно') ?></div>
            </div>

            <div <?php if ($toCity != 0): ?> data-select="value" <?php endif; ?> data-selected-close class="search-form__input search-form__input_cities">
                <button data-selected type="button" class="search-form__button city _icon-apartment" <?php if (empty($toCity)): ?> style="background-color: #c4cfd4" <?php endif; ?>>
                    <?php foreach ($citiesArrival as $key => $city) { ?>
                        <?php if ($city['id'] == $toCity): ?>
                            <span class="search-form__value-render to_city_title"><?= $city['title'] ?></span>
                        <?php elseif($toCity == 0): ?>
                            <span class="search-form__value-render to_city_title"><?= Yii::t('app', 'Город прибытия') ?></span>
                            <?php break; ?>
                        <?php endif; ?>
                    <?php } ?>
                </button>
                <div class="search-form__items items-dropdown items-dropdown_cities">
                    <div class="items-dropdown__item">
                        <div class="items-dropdown__wrapper">
                            <div class="items-dropdown__search-header">
                                <input id="tour_from_city_search" autocomplete="off" type="search"
                                       name="from_city_search"
                                       placeholder="<?= Yii::t('app', 'Город или страна') ?>"
                                       class="items-dropdown__search-input ">
                            </div>
                            <ul data-simplebar class="items-dropdown__list">
                                <?php foreach ($citiesArrival as $key => $city) { ?>
                                    <li class="items-dropdown__city to_city_item"
                                        id="to_city_<?= $city['id'] ?>">
                                        <div class="items-dropdown__checkbox checkbox checkbox_search">
                                            <input id="to_c_<?= $key ?>" class="checkbox__input checkbox__input_search"
                                                   type="radio"
                                                <?php if ($city['id'] == Yii::$app->request->get('SearchAviaForm')['city_to']): ?> checked <?php endif; ?>
                                                   value="<?= $city['id'] ?>"
                                                   name="<?= 'SearchAviaForm[to_city]' ?>">
                                            <label for="to_c_<?= $key ?>"
                                                   class="checkbox__label checkbox__label_search to_city_input"
                                                   data-id="<?= $city['id'] ?>" data-title="<?= $city['title'] ?>"
                                                   style="<?= $city['id'] == Yii::$app->request->get('SearchAviaForm')['city_from'] ? 'display: none' : '' ?>"
                                            >
                                                <span class="checkbox__text checkbox__text_search"><?= $city['title'] ?></span>
                                            </label>
                                        </div>
                                    </li>
                                <?php } ?>
                            </ul>
                        </div>
                    </div>
                </div>
                <div id="avia_to_city_error" style="display: none;" class="search-form__error"><?= Yii::t('app', 'Поле обязательно') ?></div>
            </div>

            <input id="calendarTo" type="hidden" value="0">
            <div data-select="value" data-selected-close
                 class="search-form__calendar _icon-edit-calendar calendar_btn">
                <input id="calendar_btn_to" data-selected readonly autocomplete="off" type="text"
                       value="<?= Yii::$app->request->get('SearchAviaForm')['date_to'] ?>"
                       name="personal-calendar" class="search-form__input search-form__input_calendar"
                />
                <div data-v-683b5632="" id="schedule3" class="main-calendar" data-avia-select>
                    <div data-v-5f12943e="" data-v-605ab672="" data-v-683b5632=""
                         class="schedule-calendar-datepicker schedule-calendar adjust">
                        <div data-v-1af036b1="" data-v-5f12943e=""
                             class="custom-date-picker breakpoint-default scroll-size-2">
                            <div id="calendar_days_avia_arrival"></div>
                            <div data-v-1af036b1="" class="prev_avia_calendar" data-type="to" style="display: none;">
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
                            <div data-v-1af036b1="" class="next_avia_calendar" data-type="to">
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
                <div id="calendar_error" style="display: none;" class="search-form__error error_dats"><?= Yii::t('app', 'Поле обязательно') ?>
                </div>
            </div>

            <input id="calendarBack" type="hidden" value="0">
            <div data-select="value" data-selected-close
                 class="search-form__calendar _icon-edit-calendar calendar_btn">
                <input id="calendar_btn_back" data-selected readonly autocomplete="off" type="text"
                       value="<?= !empty(Yii::$app->request->get('SearchAviaForm')['date_back'])
                           ? Yii::$app->request->get('SearchAviaForm')['date_back']
                           : '';
                       ?>"
                       name="personal-calendar" class="search-form__input search-form__input_calendar"
                >

                <div data-v-683b5632="" id="schedule2" class="main-calendar" data-avia-select>
                    <div data-v-5f12943e="" data-v-605ab672="" data-v-683b5632=""
                         class="schedule-calendar-datepicker schedule-calendar adjust">
                        <div data-v-1af036b1="" data-v-5f12943e=""
                             class="custom-date-picker breakpoint-default scroll-size-2">
                            <div id="calendar_days_avia_departure"></div>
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
                                            <polygon
                                                    points="160,115.4 180.7,96 352,256 180.7,416 160,396.7 310.5,256 "/>
                                        </svg>
                                </i>
                            </div>
                        </div>
                    </div>
                </div>

                <div id="calendar_error" style="display: none;" class="search-form__error error_dats"><?= Yii::t('app', 'Поле обязательно') ?>
                </div>
            </div>
            <div data-quantity-wrapper data-select data-selected-close
                 class="search-form__input search-form__input_peoples">
                <button data-selected type="button" class="search-form__button peoples">
                        <span class="_icon-man"><span data-quantity-render="adults">1</span> <?= Yii::t('app', 'взрослых') ?>, <span
                                    data-quantity-render="childrens">1</span> <?= Yii::t('app', 'детей') ?>, <span data-quantity-render="rooms">1</span><?= Yii::t('app', 'младенцев') ?></span>
                    <svg width="10" height="6" viewBox="0 0 10 6" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M1 1L5 5L9 1"></path>
                    </svg>
                </button>

                <div class="search-form__items items-dropdown items-dropdown_peoples">
                    <div class="items-dropdown__item">
                        <div class="items-dropdown__wrapper-person">
                            <ul class="items-dropdown__list-persons">
                                <li class="items-dropdown__item-person">
                                    <p class="items-dropdown__person-name"><?= Yii::t('app', 'Взрослые') ?></p>
                                    <div class="items-dropdown__quantity quantity">
                                        <button data-quantity-plus="" type="button"
                                                class="quantity__button quantity__button_minus"></button>
                                        <div class="quantity__input">
                                            <input data-quantity-value="adults" autocomplete="off" type="text"
                                                   name="SearchAviaForm[number_of_adults]"
                                                   value="<?= Yii::$app->request->get('SearchAviaForm')['number_of_adults'] ?? 1 ?>">
                                        </div>
                                        <button data-quantity-minus="" type="button"
                                                class="quantity__button quantity__button_plus"></button>
                                    </div>
                                </li>
                                <li class="items-dropdown__item-person">
                                    <p class="items-dropdown__person-name"><?= Yii::t('app', 'Дети') ?></p>
                                    <div class="items-dropdown__quantity quantity">
                                        <button data-quantity-plus="" type="button"
                                                class="quantity__button quantity__button_minus"></button>
                                        <div class="quantity__input">
                                            <input data-quantity-value="childrens" autocomplete="off" type="text"
                                                   name="SearchAviaForm[number_of_children]"
                                                   value="<?= Yii::$app->request->get('SearchAviaForm')['number_of_children'] ?? 0 ?>">
                                        </div>
                                        <button data-quantity-minus="" type="button"
                                                class="quantity__button quantity__button_plus"></button>
                                    </div>
                                </li>
                                <li class="items-dropdown__item-person">
                                    <p class="items-dropdown__person-name"><?= Yii::t('app', 'Младенцы') ?></p>
                                    <div class="items-dropdown__quantity quantity">
                                        <button data-quantity-plus="" type="button"
                                                class="quantity__button quantity__button_minus"></button>
                                        <div class="quantity__input">
                                            <input data-quantity-value="rooms" autocomplete="off" type="text"
                                                   name="SearchAviaForm[number_of_baby]"
                                                   value="<?= Yii::$app->request->get('SearchAviaForm')['number_of_baby'] ?? 0 ?>">
                                        </div>
                                        <button data-quantity-minus="" type="button"
                                                class="quantity__button quantity__button_plus"></button>
                                    </div>
                                </li>
                                <li class="items-dropdown__button button _fw"><?= Yii::t('app', 'Готово') ?></li>
                            </ul>
                        </div>
                    </div>
                </div>
                <div style="display: none;" class="search-form__error"><?= Yii::t('app', 'Поле обязательно') ?></div>
            </div>

            <div data-quantity-wrapper data-select data-selected-close
                 class="search-form__input search-form__input_peoples">
                <button data-selected type="button" class="search-form__button peoples">
                        <span class="_icon-flight">
                        <?php if ($class): ?>
                            <span class="search-form__value-render avia__search-form-class"><?= AviaTicket::getClassArray($class) ?></span>
                        <?php else: ?>
                            <span class="search-form__value-render avia__search-form-class"><?= Yii::t('app', 'Класс') ?></span>
                        <?php endif; ?>
                    <svg width="10" height="6" viewBox="0 0 10 6" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M1 1L5 5L9 1"></path>
                    </svg>
                </button>

                <div class="search-form__items items-dropdown items-dropdown_peoples classes">
                    <div class="items-dropdown__item">
                        <div class="items-dropdown__wrapper-person">
                            <ul class="items-dropdown__list-persons">
                                <li class="items-dropdown__item-person">
                                    <label class="items-dropdown__label">
                                        <input data-search-input
                                               checked
                                               class="inp-hidden avia_class_input"
                                               name="avia_class"
                                               type="radio"
                                               value="Эконом"
                                               data-value="<?= AviaTicket::CLASS_ECONOMY ?>"
                                        />
                                        <span data-serch-line class="items-dropdown__content tour_type_item">
                                        <span class="items-dropdown__wrapper"><?= Yii::t('app', 'Эконом') ?></span>
                                    </span>
                                    </label>
                                </li>
                                <li class="items-dropdown__item-person">
                                    <label class="items-dropdown__label">
                                        <input data-search-input
                                               class="inp-hidden avia_class_input"
                                               name="avia_class"
                                               type="radio"
                                               value="Бизнес"
                                               data-value="<?= AviaTicket::CLASS_BUSINESS ?>"
                                        />
                                        <span data-serch-line class="items-dropdown__content tour_type_item">
                                        <span class="items-dropdown__wrapper"><?= Yii::t('app', 'Бизнес') ?></span>
                                    </span>
                                    </label>
                                </li>
                                <li class="items-dropdown__button button _fw"><?= Yii::t('app', 'Готово') ?></li>
                            </ul>
                        </div>
                    </div>
                </div>
                <div style="display: none;" class="search-form__error"><?= Yii::t('app', 'Поле обязательно') ?></div>
            </div>

            <button id="tour_from_btn" type="submit" class="search-form__search _icon-search">
                <?= Yii::t('app', 'Найти') ?>
            </button>

            <?php ActiveForm::end(); ?>
        </div>
    </div>
</main>

<style>
    .search-hotels__containers {
        margin-bottom: 12px !important;
    }
</style>