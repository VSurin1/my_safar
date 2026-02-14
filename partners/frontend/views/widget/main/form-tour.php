<?php

use common\models\filter\Filter;
use common\models\RoomTypePlacement;
use frontend\models\form\TourForm;
use common\models\TourCore;
use kartik\form\ActiveForm;

/* @var $model TourForm */
/* @var $site string */

$packagesForDropdown = RoomTypePlacement::getPackagesForDropdown();
end($packagesForDropdown);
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
    <input type="hidden" class="tourNumberOfNights" name="<?= 'TourForm[number_of_nights]' ?>" value="">
    <input type="hidden" class="tourFormTourType" name="<?= 'TourForm[types_room]' ?>" value="4">
    <input type="hidden" class="tourFormStartDate" name="<?= 'TourForm[start_date]' ?>" value="">
    <input type="hidden" class="preTourFormStartDate" name="<?= 'TourForm[pre_start_date]' ?>" value="">
    <input type="hidden" class="preTourFormSite" name="<?= 'TourForm[site]' ?>" value="<?= $site ?>">

    <div class="form-tour__columns columns-tour">
        <div class="columns-tour__column column-location">
            <div data-spoiler-close data-select="text" class="column-location__input _input-item column-location__input--from _icon-apartment">
                <input class="widget-form-tour-field-country_from column-location__input-button _input-wrapper" type="text" readonly data-selected placeholder="Город вылета" autocomplete="off">
                <div class="form-tour__items items-dropdown">
                    <div class="items-dropdown__item">
                        <div class="items-dropdown__wrapper">
                            <div class="items-dropdown__search-header">
                                <input id="from_city_search" autocomplete="off" type="search" placeholder="Введите значение для сортировки" class="items-dropdown__search-input">
                            </div>
                            <ul data-simplebar class="items-dropdown__list">
                                <?php foreach (Filter::getCities(false, \common\models\tour\TourCoreCity::TYPE_FROM) as $key => $item) { ?>
                                    <li class="items-dropdown__item from_city_item"
                                        id="from_city_<?= $item['city_id'] ?>">
                                        <label class="items-dropdown__label">
                                            <input data-search-input class="inp-hidden" type="radio" name="city-of-arrival" value="<?= $item['title'] ?>">
                                            <span data-serch-line class="items-dropdown__content from_city_input" data-id="<?= $item['city_id'] ?>">
                                                <span class="items-dropdown__title"><?= $item['title'] ?></span>
                                            </span>
                                        </label>
                                    </li>
                                <?php } ?>
                            </ul>
                        </div>
                    </div>
                </div>
                <div style="display: block;" class="error">
                    Поле обязательно
                </div>
            </div>
            <div data-spoiler-close data-select="send-line"
                 class="column-location__input _input-item column-location__input--where _icon-location">
                <input readonly class="_input-wrapper" data-selected data-search-input
                       placeholder="Куда" autocomplete="off" type="text">
                <div class="form-tour__items items-dropdown items-dropdown_where">

                    <div class="items-dropdown__wrappers">
                        <div class="items-dropdown__search-header">
                            <input id="to_city_search" autocomplete="off" type="search"
                                   placeholder="Введите значение для сортировки"
                                   class="items-dropdown__search-input">
                        </div>
                        <ul data-simplebar class="items-dropdown__list">
                            <?php foreach (Filter::getTours(false, $site) as $key => $item) { ?>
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
                            <?php } ?>
                        </ul>
                    </div>

                </div>
                <div id="to_city_error" style="display: none;" class="error">
                    Поле обязательно
                </div>
            </div>
        </div>
        <!-- = -->
        <div class="columns-tour__center">
            <div class="column-days">
                <div data-spoiler-close data-select="all" class="column-days__wrappers _input-item _bg-checked">
                    <button id="days_btn" type="button" data-selected class="column-days__selected _input-wrapper">
                        <span id="days_num">14</span>
                        <strong id="days_title" class="column-days__selected-days">Дней</strong>
                    </button>
                    <div class="column-days__items items-dropdown items-dropdown_days">
                        <div class="items-dropdown__item">
                            <div class="items-dropdown__wrapper">
                                <ul data-simplebar class="items-dropdown__list items-dropdown__list_days">
                                    <?php for ($i = 0; $i <= 55; $i++) { ?>
                                        <li class="items-dropdown__item days_item" id="d_<?= $i ?>">
                                            <label class="items-dropdown__label">
                                                <input data-search-input
                                                       class="inp-hidden" <?= ($i === 0) ? 'checked' : '' ?>
                                                       value="<?= ($i === 0) ? '-' : $i ?>"
                                                       name="day"
                                                       type="radio"
                                                >
                                                <span data-serch-line class="items-dropdown__content">
                                                    <span class="items-dropdown__title"><?= ($i === 0) ? '-' : $i ?> дней</span>
                                                </span>
                                            </label>
                                        </li>
                                    <?php } ?>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
                <div id="days_error" style="display: none;" class="error error_days">
                    Не найдено дней
                </div>
            </div>

            <input id="calendar" type="hidden" value="0">
            <div class="column-date">
                <div class="column-date__wrapper">
                    <div data-spoiler-close data-select="all" class="column-date__selected _input-item">
                        <button id="some" data-selected type="button"
                                class="column-date__return _input-wrapper _icon-event_upcoming calendar_btn">
                                <span class="column-date__cont">
                                    <span>Дата</span>
                                    <span class="column-date__day"><?= date('d') ?></span>
                                    <span class="column-date__bottom">
                                        <span class="column-date__mount"><?= date('m') ?></span>.<span
                                                class="column-date__year"><?= date('Y') ?></span>
                                    </span>
                                </span>
                        </button>
                    </div>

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
                            <div data-v-5f12943e="" class="legend">
                                <div data-v-5f12943e="" class="legend-item busy">
                                    День занят
                                </div>
                                <div data-v-5f12943e="" class="legend-item available">
                                    День свободен
                                </div>
                                <div data-v-5f12943e="" class="legend-item discounted" style="display: none">
                                    со скидкой
                                </div>
                            </div>
                        </div>
                    </div>

                </div>
                <div id="calendar_error" class="error error_dats" style="display: none;">
                    Не найдено дат
                </div>
            </div>
        </div>
        <!-- = -->
        <div class="columns-tour__column">
            <div class="row-placement ">
                <div data-select data-spoiler-close class="row-placement__wrapper _input-item _bg-checked">
                    <button type="button" data-selected
                            class="row-placement__selected _input-wrapper  secect-arrow"><span> </span>Размещения
                    </button>
                    <ul data-simplebar class="row-placement__items items-dropdown items-dropdown_placement">
                        <?php foreach ($packagesForDropdown as $key => $item) { ?>
                            <li class="items-dropdown__item">
                                <label class="items-dropdown__label">
                                    <input data-search-input checked class="inp-hidden" type="radio" name="tour_type"
                                           value="<?= $item ?>" data-id="<?= $key ?>">
                                    <span data-serch-line class="items-dropdown__content tour_type_item" data-id="<?= $key ?>">
                                    <span class="items-dropdown__wrapper"><?= $item ?></span>
                                </span>
                                </label>
                            </li>
                        <?php } ?>
                    </ul>
                    <div class="error" style="display: none;">
                        Поле обязательно
                    </div>
                </div>
            </div>
            <div class="row-tourists">
                <div data-quantity-wrapper data-select="all" class="row-tourists__wrapper close-block _input-item">
                    <button data-selected type="button" class="row-tourists__selected _input-wrapper secect-arrow">
                        Взрослых:<span data-quantity-render="adults"></span>Детей:<span
                                data-quantity-render="childrens"></span>До года:<span
                                data-quantity-render="babies"></span>
                    </button>
                    <ul class="row-tourists__items items-dropdown items-dropdown_tourists items-dropdown_tourists-640">
                        <li class="row-tourists__item">
                            <div>Взрослые</div>
                            <div class="row-tourists__quantity quantity">
                                <button data-quantity-minus type="button"
                                        class="quantity__button quantity__button_minus"></button>
                                <div class="quantity__input">
                                    <input data-quantity-value="adults" autocomplete="off" type="text"
                                           name="TourForm[number_of_adults]" value="1">
                                </div>
                                <button data-quantity-plus type="button"
                                        class="quantity__button quantity__button_plus"></button>
                            </div>
                        </li>
                        <li class="row-tourists__item">
                            <div>Дети</div>
                            <div class="row-tourists__quantity quantity">
                                <button data-quantity-minus type="button"
                                        class="quantity__button quantity__button_minus"></button>
                                <div class="quantity__input">
                                    <input data-quantity-value="childrens" autocomplete="off" type="text"
                                           name="TourForm[number_of_children]" value="0">
                                </div>
                                <button data-quantity-plus type="button"
                                        class="quantity__button quantity__button_plus"></button>
                            </div>
                        </li>
                        <li class="row-tourists__item">
                            <div>Младенцы</div>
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
                            <button type="button" class="row-tourists__button button-completed _fw">Готово</button>
                        </li>
                    </ul>
                    <div class="error" style="display: none;">
                        Поле обязательно
                    </div>
                </div>
            </div>
        </div>
        <!-- = -->
        <div class="columns-tour__button">
            <button class="widgets-form-btn-search-tour search-btn search-btn_big _icon-search" id="tour_from_btn" type="submit">Начать поиск</button>
        </div>
    </div>
    <!-- === -->
</div>

<input type="hidden" name="<?= 'TourForm[has_guide]' ?>" value="1">
<input type="hidden" name="<?= 'TourForm[is_only_partners]' ?>" value="0" id="isOnlyPartners">
<?= $form->field($model, 'type_tour')->hiddenInput(['value' => TourCore::TYPE_TOUR_PILGRIMAGE])->label(false); ?>
<?php ActiveForm::end(); ?>

<div id="myModal" class="widget-modal-window">
    <div class="modal-content">
<!--        <span class="close">&times;</span>-->
<!--        <div class="back__btn" style="position:relative;">-->
<!--            <span class="back" style=" position: absolute; width: 40px; height: 40px; opacity: 1; border: 1px #ccc solid; border-radius: 50%; top: 8px; right: 95px; display: flex; align-items: center; justify-content: center; cursor: pointer;"> <svg xmlns="http://www.w3.org/2000/svg" width="800px" height="800px" viewBox="0 0 24 24" fill="none" style=" width: 31px; height: 27px; "> <path d="M4 10L3.29289 10.7071L2.58579 10L3.29289 9.29289L4 10ZM21 18C21 18.5523 20.5523 19 20 19C19.4477 19 19 18.5523 19 18L21 18ZM8.29289 15.7071L3.29289 10.7071L4.70711 9.29289L9.70711 14.2929L8.29289 15.7071ZM3.29289 9.29289L8.29289 4.29289L9.70711 5.70711L4.70711 10.7071L3.29289 9.29289ZM4 9L14 9L14 11L4 11L4 9ZM21 16L21 18L19 18L19 16L21 16ZM14 9C17.866 9 21 12.134 21 16L19 16C19 13.2386 16.7614 11 14 11L14 9Z" fill="#33363F"></path> </svg> </span><span style=" top: 47px; position: absolute; right: 98px; font-size: 12px; ">Назад</span>-->
<!--        </div>-->
        <div class="close__btn" style="position:relative;">
            <span class="close" style="position: absolute; width: 40px; height: 40px; opacity: 1; border: 1px #ccc solid; border-radius: 50%; top: 8px; right: 28px; "><svg xmlns="http://www.w3.org/2000/svg" width="800px" height="800px" viewBox="0 0 24 24" fill="none" style=" height: 23px; width: 23px; "> <path d="M20.7457 3.32851C20.3552 2.93798 19.722 2.93798 19.3315 3.32851L12.0371 10.6229L4.74275 3.32851C4.35223 2.93798 3.71906 2.93798 3.32854 3.32851C2.93801 3.71903 2.93801 4.3522 3.32854 4.74272L10.6229 12.0371L3.32856 19.3314C2.93803 19.722 2.93803 20.3551 3.32856 20.7457C3.71908 21.1362 4.35225 21.1362 4.74277 20.7457L12.0371 13.4513L19.3315 20.7457C19.722 21.1362 20.3552 21.1362 20.7457 20.7457C21.1362 20.3551 21.1362 19.722 20.7457 19.3315L13.4513 12.0371L20.7457 4.74272C21.1362 4.3522 21.1362 3.71903 20.7457 3.32851Z" fill="#0F0F0F"></path> </svg></span><span style=" top: 47px; position: absolute; right: 24px; font-size: 12px; ">Закрыть</span>
        </div>
        <div class="pre_loader_search_tour" style="display: none; justify-content: center; position: fixed; z-index: 4444; left: 50%; top: 50vh;">
            <div style="display:flex;-webkit-flex:0 1 auto;flex:0 1 auto;-webkit-flex-direction:column;flex-direction:column;-webkit-flex-grow:1;flex-grow:1;-webkit-flex-shrink:0;flex-shrink:0;-webkit-flex-basis:25%;flex-basis:25%;max-width:25%;-webkit-align-items:center;align-items:center;-webkit-justify-content:center;justify-content:center;" data-reactid=".1.d"><div data-reactid=".1.d.0"><div style="width:60px;height:60px;position:relative;" data-reactid=".1.d.0.0"><div style="width:60px;height:60px;border:6px solid var(--red-color);opacity:0.4;border-radius:100%;perspective:800px;animation:anim_131668991286059 2s 0s infinite linear;animation-fill-mode:forwards;position:absolute;top:0;left:0;" data-reactid=".1.d.0.0.0"></div><div style="width:60px;height:60px;border:6px solid var(--red-color);opacity:0.4;border-radius:100%;perspective:800px;animation:anim_141668991286059 2s 0s infinite linear;animation-fill-mode:forwards;position:absolute;top:0;left:0;" data-reactid=".1.d.0.0.1"></div></div></div></div>
        </div>

        <div class="widgets-form-content"><!-- Ajax Load --></div>
    </div>
</div>
