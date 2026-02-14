<?php

use common\models\filter\Filter;
use kartik\form\ActiveForm;

$form = ActiveForm::begin([
    'action' => ['hotels/index'],
    'id' => 'hotels',
    'method' => 'GET',
]); ?>
    <input type="hidden" class="hotelCity" name="<?= 'city' ?>" value="0">

    <div class="form-hotels">
        <div class="form-hotels__body">
            <div class="form-hotels__search-line">
                <div data-spoiler-close data-select class="form-hotels__input _icon-location _input-item">
                    <input readonly class="_input-wrapper" data-selected data-search-input type="text"
                            placeholder="<?= Yii::t('app', 'Введите город или страну') ?>" autocomplete="off">
                    <div class="form-hotels__items items-dropdown items-dropdown_cities-hotels">
                        <div class="items-dropdown__item">
                            <div class="items-dropdown__wrapper items-dropdown__wrapper items-dropdown__wrappers_hotel-city-wrapper">
                                <div class="items-dropdown__search-header">
                                    <input id="hotel_city_search" autocomplete="off" type="search"
                                           placeholder="<?= Yii::t('app', 'Введите значение для сортировки') ?>"
                                           class="items-dropdown__search-input">
                                </div>
                                <ul data-simplebar class="items-dropdown__list">
                                    <?php foreach (Filter::getHotelCities(false) as $key => $item) { ?>
                                        <li class="items-dropdown__item hotel_city_item" id="hotel_city_<?= $item['city_id'] ?>">
                                            <label class="items-dropdown__label">
                                                <input data-search-input class="inp-hidden" type="radio"
                                                       name="city_name"
                                                       value="<?= $item['title'] ?>">
                                                <span data-serch-line class="items-dropdown__content hotel_city_input"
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
                    <div id="hotel_city_error" style="display: none;" class="error">
                        <?= Yii::t('app', 'Поле обязательно') ?>
                    </div>
                </div>

                <div class="form-hotels__column">
                    <div id="calendarContainer" class="form-hotels__input _input-item">
                        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <mask id="mask0_0_2742" style="mask-type:alpha" maskUnits="userSpaceOnUse" x="0" y="0"
                                  width="24" height="24">
                                <rect width="24" height="24" fill="#D9D9D9"/>
                            </mask>
                            <g mask="url(#mask0_0_2742)">
                                <path
                                        d="M6.0299 22C5.47825 22 5.00602 21.8042 4.61318 21.4125C4.22034 21.0208 4.02393 20.55 4.02393 20V6C4.02393 5.45 4.22034 4.97917 4.61318 4.5875C5.00602 4.19583 5.47825 4 6.0299 4H7.03288V2H9.03885V4H17.0627V2H19.0687V4H20.0717C20.6233 4 21.0956 4.19583 21.4884 4.5875C21.8812 4.97917 22.0777 5.45 22.0777 6V12H20.0717V10H6.0299V20H13.0508V22H6.0299ZM23.206 17L21.0747 14.875L21.8018 14.15C21.9857 13.9667 22.2197 13.875 22.5039 13.875C22.7881 13.875 23.0221 13.9667 23.206 14.15L23.9332 14.875C24.1171 15.0583 24.209 15.2917 24.209 15.575C24.209 15.8583 24.1171 16.0917 23.9332 16.275L23.206 17ZM15.0568 23V20.875L20.3726 15.575L22.5039 17.7L17.1881 23H15.0568ZM6.0299 8H20.0717V6H6.0299V8Z"
                                        fill="#6B6B6B"/>
                            </g>
                        </svg>

                        <input readonly  class="form-hotels__date _input-item hotelDate" name="daterange" type="text"
                               value="0" autocomplete="off">
                        <input readonly type="hidden" class="newHotelDate" name="newDaterange" type="text"
                        value="0" autocomplete="off">
                        <input readonly type="hidden" class="hotelOrderFormDate" name="hotel-date" value="<?= date('d.m.Y') ?>">
                        <div id="hotel_date_error" style="display: none;" class="error">
                            <?= Yii::t('app', 'Поле обязательно') ?>
                        </div>
                    </div>

                </div>
                <div class="row-tourists">
                    <div data-quantity-wrapper data-select class="row-tourists__wrapper close-block _input-item">
                        <button data-selected type="button"
                                class="row-tourists__selected _input-wrapper _icon-person  secect-arrow"
                        >
                            <span>
                                <span data-quantity-render="adults-hotels"></span> <?= Yii::t('app', 'взрослых') ?>,
                                <span data-quantity-render="childrens-hotels"></span> <?= Yii::t('app', 'детей') ?>,
                                <span data-quantity-render="rooms-hotels"></span> <?= Yii::t('app', 'номера') ?>
                            </span>
                        </button>
                        <ul class="row-tourists__items items-dropdown items-dropdown_tourists-hotels">
                            <li class="row-tourists__item">
                                <div><?= Yii::t('app', 'Взрослые') ?></div>
                                <div class="row-tourists__quantity quantity">
                                    <button data-quantity-minus type="button"
                                            class="quantity__button quantity__button_minus"></button>
                                    <div class="quantity__input">
                                        <input data-quantity-value="adults-hotels" autocomplete="off" type="text"
                                               name="adults" value="1">
                                    </div>
                                    <button data-quantity-plus type="button"
                                            class="quantity__button quantity__button_plus"></button>
                                </div>
                            </li>
                            <li class="row-tourists__item">
                                <div><?= Yii::t('app', 'Дети (6+ лет)') ?></div>
                                <div class="row-tourists__quantity quantity">
                                    <button data-quantity-minus type="button"
                                            class="quantity__button quantity__button_minus"></button>
                                    <div class="quantity__input">
                                        <input data-quantity-value="childrens-hotels" autocomplete="off" type="text"
                                               name="childrens" value="0">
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
                                        <input data-quantity-value="babies-hotels" autocomplete="off" type="text"
                                               name="babies" value="0">
                                    </div>
                                    <button data-quantity-plus type="button"
                                            class="quantity__button quantity__button_plus"></button>
                                </div>
                            </li>
                            <li class="row-tourists__item">
                                <div><?= Yii::t('app', 'Номера') ?></div>
                                <div class="row-tourists__quantity quantity">
                                    <button data-quantity-minus type="button"
                                            class="quantity__button quantity__button_minus"></button>
                                    <div class="quantity__input">
                                        <input data-quantity-value="rooms-hotels" autocomplete="off" type="text"
                                               name="rooms" value="1">
                                    </div>
                                    <button data-quantity-plus type="button"
                                            class="quantity__button quantity__button_plus"></button>
                                </div>
                            </li>
                            <li class="row-tourists__item ">
                                <button type="button" class="row-tourists__button button-completed _fw"><?= Yii::t('app', 'Готово') ?></button>
                            </li>
                        </ul>
                        <div style="display: none;" class="error">
                            <?= Yii::t('app', 'Поле обязательно') ?>
                        </div>
                    </div>

                </div>
                <button type="submit" class="form-hotels__button search-btn _icon-tour-search" id="hotel_form_btn"></button>
            </div>
            <button type="submit" class="form-hotels__button search-btn mobile-hotel-search__btn" id="hotel_form_btn"><?= Yii::t('app', 'Подобрать') ?></button>
        </div>
    </div>
<?php ActiveForm::end(); ?>