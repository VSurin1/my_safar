<?php

use common\models\filter\Filter;
use frontend\models\form\TourForm;
use common\models\TourCore;
use kartik\form\ActiveForm;

/* @var $model TourForm */

$request = Yii::$app->request;
$fromCity = Yii::$app->request->get('TourForm')['from_city'];
$isFlight = Yii::$app->request->get('TourForm')['is_flight'];
?>

<main class="page">
    <div class="search-hotels search-hotels_big">
        <div class="search-hotels__containers">
            <?php $form = ActiveForm::begin([
                'action' => ['tour/index'],
                'id' => 'tour',
                'method' => 'GET',
                'options' => [
                    'class' => 'search-form',
                ],
            ]); ?>
            <input type="hidden" class="tourViewFormIsFlight" name="<?= 'TourForm[is_flight]' ?>"
                   value="<?= Yii::$app->request->get('TourForm')['is_flight'] ?>">
            <input type="hidden" class="tourViewFormFromCity" name="<?= 'TourForm[from_city]' ?>"
                   value="<?= Yii::$app->request->get('TourForm')['from_city'] ?>">
            <input type="hidden" class="tourViewFormTourId" name="<?= 'TourForm[form_tour_id]' ?>"
                   value="">
            <input type="hidden" class="tourFormStartDate" name="<?= 'TourForm[start_date]' ?>"
                   value="<?= Yii::$app->request->get('TourForm')['start_date'] ?? ''?>">
            <input type="hidden" class="preTourFormStartDate" name="<?= 'TourForm[pre_start_date]' ?>"
                   value="<?= Yii::$app->request->get('TourForm')['pre_start_date'] ?? date('d.m.Y') ?>">
            <input type="hidden" class="tourFormTypeRoom" name="<?= 'TourForm[types_room]' ?>"
                   value="<?= Yii::$app->request->get('TourForm')['types_room'] ?? 1?>">
            <input type="hidden" name="<?= 'page_size' ?>"
                   value="<?= Yii::$app->request->get('page_size') ?? 10 ?>">
            <input type="hidden" class="tourFormNumberOfNights" name="<?= 'TourForm[number_of_nights]' ?>"
                   value="<?= Yii::$app->request->get('TourForm')['number_of_nights'] ?>">
            <input type="hidden" class="tourFormVia" name="<?= 'TourForm[visa]' ?>"
                   value="<?= Yii::$app->request->get('TourForm')['visa'] ?>">
            <input type="hidden" class="tourFormFood" name="<?= 'TourForm[food]' ?>"
                   value="<?= Yii::$app->request->get('TourForm')['food'] ?>">
            <input type="hidden" class="preTourFormEndDate" name="<?= 'TourForm[pre_end_date]' ?>" value="<?= Yii::$app->request->get('TourForm')['pre_end_date'] ?? date('d.m.Y', strtotime('+14 days')) ?>">


            <div <?php if ($fromCity != 0): ?> data-select="value" <?php endif; ?> data-selected-close class="search-form__input search-form__input_cities">
                <button data-selected type="button" class="search-form__button city _icon-apartment" <?php if (empty($fromCity)): ?> style="background-color: #c4cfd4" <?php endif; ?>>
                    <?php foreach (Filter::getCities(false, \common\models\tour\TourCoreCity::TYPE_FROM) as $key => $item) { ?>
                        <?php if ($item['city_id'] == $fromCity): ?>
                            <span class="search-form__value-render from_city_title"><?= $item['title'] ?></span>
                        <?php elseif($fromCity == 0): ?>
                            <span class="search-form__value-render from_city_title"><?= Yii::t('app', 'Город вылета') ?></span>
                            <?php break; ?>
                        <?php endif; ?>
                    <?php } ?>
                </button>
                <div class="search-form__items items-dropdown items-dropdown_cities">
                    <div class="items-dropdown__item">
                        <div class="items-dropdown__wrapper">
                            <ul data-simplebar class="items-dropdown__list">
                                <?php foreach (Filter::getCities(false, \common\models\tour\TourCoreCity::TYPE_FROM) as $key => $item) { ?>
                                    <li class="items-dropdown__city from_city_item"
                                        id="from_city_<?= $item['city_id'] ?>">
                                        <div class="items-dropdown__checkbox checkbox checkbox_search">
                                            <input id="c_<?= $key ?>" class="checkbox__input checkbox__input_search"
                                                   type="radio"
                                                <?php if ($item['city_id'] == Yii::$app->request->get('TourForm')['from_city']): ?> checked <?php endif; ?>
                                                   value="<?= $item['city_id'] ?>"
                                                   name="<?= 'TourForm[from_city]' ?>">
                                            <label for="c_<?= $key ?>"
                                                   class="checkbox__label checkbox__label_search from_city_input"
                                                   data-id="<?= $item['city_id'] ?>" data-title="<?= $item['title'] ?>">
                                                <span class="checkbox__text checkbox__text_search"><?= $item['title'] ?></span>
                                            </label>
                                        </div>
                                    </li>
                                <?php } ?>

                            </ul>
                        </div>
                    </div>
                </div>
                <div id="tour_from_city_error" style="display: none;" class="search-form__error"><?= Yii::t('app', 'Поле обязательно') ?></div>
            </div>


            <div data-select="value" data-selected-close class="search-form__input search-form__input_cities-where">
                <button data-selected type="button" class="search-form__button city search-form__button-count-nights">
                    <svg height="200px" width="200px" version="1.1" id="_x32_" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" viewBox="0 0 512 512" xml:space="preserve" fill="#6b6b6b" stroke="#6b6b6b"><g id="SVGRepo_bgCarrier" stroke-width="0"></g><g id="SVGRepo_tracerCarrier" stroke-linecap="round" stroke-linejoin="round"></g><g id="SVGRepo_iconCarrier"> <style type="text/css"> .st0{fill:#6b6b6b;} </style> <g> <path class="st0" d="M439.616,151.846V81.819c-0.015-25.396-20.576-45.972-45.979-45.986H122.97h-4.603 c-25.404,0.014-45.968,20.59-45.978,45.978v70.034L0,333.171V443.72c0.018,17.918,14.524,32.424,32.427,32.446h0.719h445.726h0.7 c17.904-0.022,32.409-14.528,32.428-32.431V333.171L439.616,151.846z M109.943,81.827c0.008-4.648,3.791-8.435,8.428-8.435h275.258 c4.64,0,8.424,3.787,8.431,8.428v69.997h-22.682v-23.742c-0.004-20.171-16.422-36.593-36.597-36.6h-44.227 c-20.172,0.008-36.586,16.429-36.593,36.6v23.742h-11.923v-23.742c-0.008-20.171-16.422-36.593-36.593-36.6h-44.227 c-20.176,0.008-36.593,16.429-36.596,36.6v23.742h-22.679V81.827z M357.92,128.074v23.742H283.42v-23.734 c0.015-8.338,6.807-15.134,15.138-15.142h44.22C351.112,112.948,357.904,119.744,357.92,128.074z M228.58,128.074v23.742H154.08 v-23.734c0.015-8.338,6.808-15.134,15.142-15.142h44.219C221.772,112.948,228.564,119.744,228.58,128.074z M104.266,173.283 h303.472l5.876,14.715H98.39L104.266,173.283z M89.824,209.464h332.355l46.866,117.398H42.954L89.824,209.464z M474.446,438.608 H37.555v-90.281h436.891V438.608z"></path> </g> </g></svg>     
                    <span class="search-form__value-render form_tour_title">                   
                        <?php if (Yii::$app->request->get('TourForm')['number_of_nights'] == 'all-nights'): ?> 
                             <?= Yii::t('app', 'Все дни') ?>
                        <?php elseif (Yii::$app->request->get('TourForm')['number_of_nights'] == '10'): ?>
                             <?= Yii::t('app', '10 дней') ?>
                        <?php elseif (Yii::$app->request->get('TourForm')['number_of_nights'] == '14'): ?>
                             <?= Yii::t('app', '14 дней') ?>
                        <?php endif; ?>
                    </span>
                </button>
                <div class="search-form__items items-dropdown items-dropdown_cities-where">
                    <div class="items-dropdown__item">
                        <div class="items-dropdown__wrapper">
                            <ul data-simplebar class="items-dropdown__list">
                                <li class="items-dropdown__city to_city_item form_tour_item" id="form_tour_id_all-nights">
                                    <div class="items-dropdown__checkbox checkbox checkbox_search">
                                        <input id="form-item_all-nights" class="checkbox__input checkbox__input_search"
                                               type="radio"
                                        <?php if (Yii::$app->request->get('TourForm')['number_of_nights'] == 'all-nights'): ?> checked <?php endif; ?>
                                               value="all-nights"
                                               name="<?= 'TourForm[number_of_nights]' ?>">
                                        <label for="form-item_all-nights" class="checkbox__label checkbox__label_search">
                                                <span class="checkbox__text checkbox__text_search form_tour_nights_input"
                                                      data-id="all-nights" data-title="<?= Yii::t('app', 'Все дни') ?>">
                                                    <?= Yii::t('app', 'Все дни') ?>
                                                </span>
                                        </label>
                                    </div>
                                </li>
                                <li class="items-dropdown__city to_city_item form_tour_item" id="form_tour_id_10-nights">
                                    <div class="items-dropdown__checkbox checkbox checkbox_search">
                                        <input id="form-item_10-nights" class="checkbox__input checkbox__input_search"
                                               type="radio"
                                        <?php if (Yii::$app->request->get('TourForm')['number_of_nights'] == '10'): ?> checked <?php endif; ?>
                                               value="10"
                                               name="<?= 'TourForm[number_of_nights]' ?>">
                                        <label for="form-item_10-nights" class="checkbox__label checkbox__label_search">
                                                <span class="checkbox__text checkbox__text_search form_tour_nights_input"
                                                      data-id="10" data-title="<?= Yii::t('app', '10 дней') ?>">
                                                    <?= Yii::t('app', '10 дней') ?>
                                                </span>
                                        </label>
                                    </div>
                                </li>
                                <li class="items-dropdown__city to_city_item form_tour_item" id="form_tour_id_14-nights">
                                    <div class="items-dropdown__checkbox checkbox checkbox_search">
                                        <input id="form-item_14-nights" class="checkbox__input checkbox__input_search"
                                               type="radio"
                                        <?php if (Yii::$app->request->get('TourForm')['number_of_nights'] == '14'): ?> checked <?php endif; ?>
                                               value="14"
                                               name="<?= 'TourForm[number_of_nights]' ?>">
                                        <label for="form-item_14-nights" class="checkbox__label checkbox__label_search">
                                                <span class="checkbox__text checkbox__text_search form_tour_nights_input"
                                                      data-id="14" data-title="<?= Yii::t('app', '14 дней') ?>">
                                                    <?= Yii::t('app', '14 дней') ?>
                                                </span>
                                        </label>
                                    </div>
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>
                <div id="form_tour_id_error" style="display: none;" class="search-form__error"><?= Yii::t('app', 'Поле обязательно') ?></div>
            </div>


            <input id="calendar" type="hidden" value="0">
            <div data-select="value" data-selected-close id="personalCalendar"
                 class="search-form__calendar _icon-edit-calendar calendar_btn">
                <div id="all-tours-calendar" style="<?= !empty(Yii::$app->request->get('TourForm')['start_date']) ? 'display: none;' : '' ?>; white-space: nowrap;" class="all-tours-success-dates">
                    <?= Yii::t('app', 'Выбраны все даты') ?>
                </div>

                <input id="calendar_btn" data-selected readonly autocomplete="off" type="text"
                       value="<?= date('d.m', strtotime(Yii::$app->request->get('TourForm')['pre_start_date'])) . ' - ' . date('d.m', strtotime(Yii::$app->request->get('TourForm')['pre_end_date'])) ?>"
                       name="personal-calendar" class="search-form__input search-form__input_calendar">
                <div data-v-683b5632="" id="schedule" class="main-calendar">
                    <div data-v-5f12943e="" data-v-605ab672="" data-v-683b5632=""
                         class="schedule-calendar-datepicker schedule-calendar adjust">
                        <div data-v-1af036b1="" data-v-5f12943e=""
                             class="custom-date-picker breakpoint-default scroll-size-2">
                            <div id="calendar_days"></div>
                            <div data-v-1af036b1="" class="prev" style="display: none;">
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
                            <div data-v-1af036b1="" class="next">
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
                        <!-- <div data-v-5f12943e="" class="legend">
                            <div data-v-5f12943e="" class="legend-item busy">
                                День занят
                            </div>
                            <div data-v-5f12943e="" class="legend-item available">
                                День свободен
                            </div>
                            <div data-v-5f12943e="" class="legend-item discounted" style="display: none">
                                со скидкой
                            </div>
                        </div> -->
                        <div class="calendar-notation-body">
                            <div class="calendar-notation"><span>*</span> <?= Yii::t('app', 'Выберите диапазон дат. Учитывая ваш выбор кол-ва дней, визы, питания и размещения.') ?></div>
                            <a class="calendar-notation-btn" href="#"><?= Yii::t('app', 'Сменить параметры') ?></a>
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
                                                   name="TourForm[number_of_adults]"
                                                   value="<?= Yii::$app->request->get('TourForm')['number_of_adults'] ?? 1 ?>">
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
                                                   name="TourForm[number_of_children]"
                                                   value="<?= Yii::$app->request->get('TourForm')['number_of_children'] ?? 0 ?>">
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
                                                   name="TourForm[number_of_baby]"
                                                   value="<?= Yii::$app->request->get('TourForm')['number_of_baby'] ?? 0 ?>">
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
            <button id="tour_from_btn" type="submit" class="search-form__search _icon-search">
                <?= Yii::t('app', 'Найти') ?>
            </button>

            <input type="hidden" name="<?= 'TourForm[has_guide]' ?>" value="1">
            <input type="hidden" name="<?= 'TourForm[is_only_partners]' ?>" value="0" id="isOnlyPartners">
            <?php ActiveForm::end(); ?>
        </div>
    </div>
</main>

<style>
    .search-hotels__containers {
        margin-bottom: 12px !important;
    }
</style>
