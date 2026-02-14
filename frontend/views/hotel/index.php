<?php
/* @var $this View */
/* @var $dataProvider ArrayDataProvider */

/* @var $model HotelForm */

use common\helpers\CityCountryHelper;
use common\helpers\ParamsHelper;
use common\models\CountryType;
use frontend\assets\HotelAsset;
use frontend\widgets\Loader;
use sjaakp\loadmore\LoadMorePager;
use yii\bootstrap4\Html;
use yii\data\ArrayDataProvider;
use yii\helpers\ArrayHelper;
use yii\helpers\Url;
use common\models\City;
use common\models\Country;
use kartik\date\DatePicker;
use kartik\depdrop\DepDrop;
use kartik\form\ActiveForm;
use kartik\select2\Select2;
use frontend\models\form\HotelForm;
use yii\web\View;
use yii\widgets\LinkPager;
use yii\widgets\LinkSorter;
use yii\widgets\ListView;

$this->title = 'Бронирование отелей по всему Миру – быстрый поиск гостиниц для отдыха в Бишкеке, цены';
$this->params['breadcrumbs'][] = $this->title;
$this->registerCssFile("@web/hotels-assets/css/custom.css");
$this->registerCssFile("@web/hotels-assets/css/flex_slider.css");
$this->registerCssFile("@web/hotels-assets/css/vendors.min.css");
$this->registerCssFile("@web/hotels-assets/css/style-hotels.css");
$this->registerCssFile("@web/hotels-assets/css/popups.css");
$this->registerCssFile("@web/css/template_first/popup.css");
$this->registerCssFile("@web/css/card-hotels.css");


$this->params['searchModel'] = $model;

// Отримайте список міст для автодоповнення з PHP змінної, яку бажано створити на сервері, або вбудувати безпосередньо у JavaScript як масив
$cityList = CityCountryHelper::getHotelCountriesForDropdown();

// Форматування масиву для відображення у форматі "Назва країни, Назва міста"
$cityDropdownData = ArrayHelper::map($cityList, 'city_id', function ($item) {
    return $item['country_title'] . ', ' . $item['city_title'];
});
?>


<div class="wrapper">
    <div class="header-bottom"></div>
    <main class="page">


        <!--            echo $form->field($model, 'country')->textInput();-->
        <!---->
        <!--            echo Html::submitButton('Apply Filters', ['class' => 'btn btn-primary']);-->
        <!--            ?>-->

        <div class="search-hotels">
            <div class="search-hotels__containers">

                <form action="/hotels" method="GET" id="search-form" class="search-form">
                    <div data-select="value" data-selected-close=""
                         class="search-form__input search-form__input_cities">
                        <button data-selected="" type="button" class="search-form__button city _icon-location">
                            <span data-value-render=""
                                  class="search-form__value-render">Прага, Чешская Республика</span>
                        </button>
                        <div class="search-form__items items-dropdown items-dropdown_cities">
                            <div class="items-dropdown__item">
                                <div class="items-dropdown__wrapper">
                                    <div class="items-dropdown__search-header">
                                        <!--                                            <input autocomplete="off" type="search" name="city" placeholder="Город или страна" class="items-dropdown__search-input">-->
                                        <?php echo Select2::widget([
                                            'name' => 'city',
                                            'data' => $cityDropdownData,
                                            'options' => [
                                                'placeholder' => 'Город или страна',
                                            ],
                                            'pluginOptions' => [
                                                'minimumInputLength' => 1, // Мінімальна довжина рядка перед початком автодоповнення
                                                'allowClear' => true, // Дозволяє очищати вибір
                                            ],
                                        ]);
                                        ?>
                                    </div>
                                    <ul data-simplebar class="items-dropdown__list">
                                        <?php foreach (CityCountryHelper::getHotelCountriesForDropdown() as $item) { ?>
                                            <li class="items-dropdown__city">
                                                <div class="items-dropdown__checkbox checkbox checkbox_search">
                                                    <input
                                                            id="c_<?= $item['city_id'] ?>"
                                                            class="checkbox__input checkbox__input_search"
                                                            type="radio"
                                                            value="<?= $item['city_id'] ?>"
                                                            name="city"
                                                            data-value="<?= $item['country_title'] . ', ' . $item['city_title'] ?>"
                                                        <?php if ($item['checked']) echo 'checked'; ?>
                                                    >
                                                    <label for="c_<?= $item['city_id'] ?>"
                                                           class="checkbox__label checkbox__label_search">
                                                        <span class="checkbox__text checkbox__text_search"><?= $item['country_title'] . ', ' . $item['city_title'] ?></span>
                                                    </label>
                                                </div>
                                            </li>
                                        <?php } ?>

                                    </ul>
                                </div>
                            </div>
                        </div>
                        <div style="display: none;" class="search-form__error">Поле обязательно</div>
                    </div>
                    <!-- CALENDAR -->
                    <div id="calendarContainer" class="search-form__calendar _icon-edit-calendar calendar_btn">
                        <input id="datesinput" name="dates" hidden>
                        <input readonly autocomplete="off" type="text" value="Пн 25 Мая — Пн 26 Мая" name="daterange"
                               class="search-form__input search-form__input_calendar">
                        <div style="display: none;" class="search-form__error">Поле обязательно</div>
                        <div class="daterangepicker ltr auto-apply show-calendar opensleft"
                             style="opacity: 0; visibility: hidden;">
                            <div class="ranges"></div>
                            <div class="drp-calendar left">
                                <div class="calendar-table"></div>
                                <div class="calendar-time" style="display: none;"></div>
                            </div>
                            <div class="drp-calendar right">
                                <div class="calendar-table"></div>
                                <div class="calendar-time" style="display: none;"></div>
                            </div>
                            <div class="drp-buttons"><span class="drp-selected"></span>
                                <button class="cancelBtn btn btn-sm d-none _icon-plus" type="button"></button>
                                <button class="applyBtn btn btn-sm btn-primary" disabled="disabled"
                                        type="button">Apply
                                </button>
                            </div>
                        </div>
                    </div>

                    <!-- PEOPLE -->
                    <div data-quantity-wrapper="" data-select="" data-selected-close=""
                         class="search-form__input search-form__input_peoples">
                        <button data-selected="" type="button" class="search-form__button peoples">
                            <span class="_icon-person"><span data-quantity-render="adults">1</span> взрослых, <span
                                        data-quantity-render="childrens">1</span> детей</span>
                            <svg width="10" height="6" viewBox="0 0 10 6" fill="none"
                                 xmlns="http://www.w3.org/2000/svg">
                                <path d="M1 1L5 5L9 1"></path>
                            </svg>
                        </button>

                        <div class="search-form__items items-dropdown items-dropdown_peoples">
                            <div class="items-dropdown__item">
                                <div class="items-dropdown__wrapper-person">
                                    <ul class="items-dropdown__list-persons">
                                        <li class="items-dropdown__item-person">
                                            <p class="items-dropdown__person-name">Взрослые</p>
                                            <div class="items-dropdown__quantity quantity">
                                                <button data-quantity-plus="" type="button"
                                                        class="quantity__button quantity__button_minus"></button>
                                                <div class="quantity__input">
                                                    <input data-quantity-value="adults" autocomplete="off" type="text"
                                                           name="adults" value="1">
                                                </div>
                                                <button data-quantity-minus="" type="button"
                                                        class="quantity__button quantity__button_plus"></button>
                                            </div>
                                        </li>
                                        <li class="items-dropdown__item-person">
                                            <p class="items-dropdown__person-name">Дети (до 3-х лет)</p>
                                            <div class="items-dropdown__quantity quantity">
                                                <button data-quantity-plus="" type="button"
                                                        class="quantity__button quantity__button_minus"></button>
                                                <div class="quantity__input">
                                                    <input data-quantity-value="childrens" autocomplete="off"
                                                           type="text" name="childrens" value="1">
                                                </div>
                                                <button data-quantity-minus="" type="button"
                                                        class="quantity__button quantity__button_plus"></button>
                                            </div>
                                        </li>
<!--                                        <li class="items-dropdown__item-person">-->
<!--                                            <p class="items-dropdown__person-name">Комнаты</p>-->
<!--                                            <div class="items-dropdown__quantity quantity">-->
<!--                                                <button data-quantity-plus="" type="button"-->
<!--                                                        class="quantity__button quantity__button_minus"></button>-->
<!--                                                <div class="quantity__input">-->
<!--                                                    <input data-quantity-value="rooms" autocomplete="off" type="text"-->
<!--                                                           name="form[]" value="1">-->
<!--                                                </div>-->
<!--                                                <button data-quantity-minus="" type="button"-->
<!--                                                        class="quantity__button quantity__button_plus"></button>-->
<!--                                            </div>-->
<!--                                        </li>-->
                                        <li class="items-dropdown__button button _fw">Готово</li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                        <div style="display: none;" class="search-form__error">Поле обязательно</div>
                    </div>
                    <button type="submit" class="search-form__search _icon-search">
                        Начать поиск
                    </button>

                </form>
            </div>
        </div>


        <div class="hotels">
            <div class="hotels__containers _containers">
                <div class="hotels__breadcrumbs">
                    <ul class="breadcrumbs">
                        <li class="breadcrumbs__item">
                            <a href="#" class="breadcrumbs__link">Главная</a>
                        </li>
                        <li class="breadcrumbs__item">
                            <a href="#" id="breadcrumbs_location" class="breadcrumbs__link"></a>
                        </li>
<!--                        <li class="breadcrumbs__item">-->
<!--                            <a href="#" class="breadcrumbs__link">Прага</a>-->
<!--                        </li>-->
                        <li class="breadcrumbs__item">
                            Найдено
                        </li>
                    </ul>
                </div>
                <div class="hotels__main">
                    <div class="hotels__column hotels__column_left">
                        <a href="#" class="hotels__advertisement advertisement">
                            <picture>
                                <source srcset="/hotels-assets/img/photo-bg-hotel.webp" type="image/webp">
                                <img class="advertisement__image" src="/hotels-assets/img/photo-bg-hotel.jpg"
                                     alt="advertisement">
                            </picture>
                            <p class="advertisement__text">Лучшие предложения для вас</p>
                        </a>
                        <div data-spollers="1080,max" data-spollers-speed="1" class="hotels__filter filter">
                            <button data-filspoler data-spoller type="button" class="filter__icon-exit-big ">
                                <span class="_icon-settings">Фильтровать</span>
                                <svg width="18" height="18" viewBox="0 0 18 18" fill="none"
                                     xmlns="http://www.w3.org/2000/svg">
                                    <path d="M1 1L17.5 17.5" stroke="#2575bf" stroke-linejoin="round"/>
                                    <path d="M17.5 1L1 17.5" stroke="#2575bf" stroke-linejoin="round"/>
                                </svg>
                            </button>

                            <div class="filter__body">
                                <div class="filter__block filter__block_hidden">
                                    <h5 class="filter__title">Фильтровать по</h5>
                                </div>
                                <div class="filter__wrapper">
                                    <form action="/hotels" method="GET" id="filter-form">
                                        <ul class="filter__list">


                                            <li class="filter__block">
                                                <h5 class="filter__title">Ваш бюджет</h5>
                                                <div id="price_filter" class="filter__items">
                                                    <div class="filter__item">
                                                        <div class="filter__checkbox checkbox">
                                                            <input id="p_1" class="checkbox__input" type="checkbox"
                                                                   value="1" name="price">
                                                            <label for="p_1" class="checkbox__label"><span
                                                                        class="checkbox__text">$ <span>0</span> - $ <span>50</span></span></label>
                                                        </div>
                                                        <div class="filter__number"></div>
                                                    </div>
                                                    <div class="filter__item">
                                                        <div class="filter__checkbox checkbox">
                                                            <input id="p_2" class="checkbox__input" type="checkbox"
                                                                   value="2" name="price">
                                                            <label for="p_2" class="checkbox__label"><span
                                                                        class="checkbox__text">$ <span>50</span> - $ <span>100</span></span></label>
                                                        </div>
                                                        <div class="filter__number"></div>
                                                    </div>
                                                    <div class="filter__item">
                                                        <div class="filter__checkbox checkbox">
                                                            <input id="p_3" class="checkbox__input" type="checkbox"
                                                                   value="3" name="price">
                                                            <label for="p_3" class="checkbox__label"><span
                                                                        class="checkbox__text">$ <span>100</span> - $ <span>500</span></span></label>
                                                        </div>
                                                        <div class="filter__number"></div>
                                                    </div>
                                                    <div class="filter__item">
                                                        <div class="filter__checkbox checkbox">
                                                            <input id="p_4" class="checkbox__input" type="checkbox"
                                                                   value="4" name="price">
                                                            <label for="p_4" class="checkbox__label"><span
                                                                        class="checkbox__text">$ <span>500</span> - $ <span>1000</span></span></label>
                                                        </div>
                                                        <div class="filter__number"></div>
                                                    </div>
                                                    <div class="filter__item">
                                                        <div class="filter__checkbox checkbox">
                                                            <input id="p_5" class="checkbox__input" type="checkbox"
                                                                   value="5" name="price">
                                                            <label for="p_5" class="checkbox__label"><span
                                                                        class="checkbox__text">$ <span>1000+</span></span></label>
                                                        </div>
                                                        <div class="filter__number"></div>
                                                    </div>
                                                </div>
                                            </li>


                                            <!--                                            <li class="filter__block">-->
                                            <!--                                                <h5 class="filter__title">Последние</h5>-->
                                            <!--                                                <div class="filter__items">-->
                                            <!--                                                    <div class="filter__item">-->
                                            <!--                                                        <div class="filter__checkbox checkbox">-->
                                            <!--                                                            <input id="c_1" class="checkbox__input" type="checkbox" value="hostels" name="hostels">-->
                                            <!--                                                            <label for="c_1" class="checkbox__label"><span class="checkbox__text">Хостелы</span></label>-->
                                            <!--                                                        </div>-->
                                            <!--                                                        <div class="filter__number"></div>-->
                                            <!--                                                    </div>-->
                                            <!--                                                    <div class="filter__item">-->
                                            <!--                                                        <div class="filter__checkbox checkbox">-->
                                            <!--                                                            <input id="c_2" class="checkbox__input" type="checkbox" value="100-500" name="100-500">-->
                                            <!--                                                            <label for="c_2" class="checkbox__label"><span class="checkbox__text">$ <span>100</span> - $ <span>500</span></span></label>-->
                                            <!--                                                        </div>-->
                                            <!--                                                        <div class="filter__number"></div>-->
                                            <!--                                                    </div>-->
                                            <!--                                                    <div class="filter__item">-->
                                            <!--                                                        <div class="filter__checkbox checkbox">-->
                                            <!--                                                            <input id="c_3" class="checkbox__input" type="checkbox" value="4-star hotel" name="4-star hotel">-->
                                            <!--                                                            <label for="c_3" class="checkbox__label"><span class="checkbox__text">4 звезды</span></label>-->
                                            <!--                                                        </div>-->
                                            <!--                                                        <div class="filter__number"></div>-->
                                            <!--                                                    </div>-->
                                            <!--                                                </div>-->
                                            <!--                                            </li>-->

                                            <!--                                            <li class="filter__block">-->
                                            <!--                                                <h5 class="filter__title">Оценка отеля</h5>-->
                                            <!--                                                <div class="filter__items">-->
                                            <!--                                                    <div class="filter__item">-->
                                            <!--                                                        <div class="filter__checkbox checkbox">-->
                                            <!--                                                            <input id="c_8" class="checkbox__input" type="checkbox" value="breakfast" name="1star">-->
                                            <!--                                                            <label for="c_8" class="checkbox__label"><span class="checkbox__text">1 звезда</span></label>-->
                                            <!--                                                        </div>-->
                                            <!--                                                        <div class="filter__number"></div>-->
                                            <!--                                                    </div>-->
                                            <!--                                                    <div class="filter__item">-->
                                            <!--                                                        <div class="filter__checkbox checkbox">-->
                                            <!--                                                            <input id="c_9" class="checkbox__input" type="checkbox" value="hotels" name="2star">-->
                                            <!--                                                            <label for="c_9" class="checkbox__label"><span class="checkbox__text">2 звезды</span></label>-->
                                            <!--                                                        </div>-->
                                            <!--                                                        <div class="filter__number"></div>-->
                                            <!--                                                    </div>-->
                                            <!--                                                    <div class="filter__item">-->
                                            <!--                                                        <div class="filter__checkbox checkbox">-->
                                            <!--                                                            <input id="c_10" class="checkbox__input" type="checkbox" value="parking" name="3star">-->
                                            <!--                                                            <label for="c_10" class="checkbox__label"><span class="checkbox__text">3 звезды</span></label>-->
                                            <!--                                                        </div>-->
                                            <!--                                                        <div class="filter__number"></div>-->
                                            <!--                                                    </div>-->
                                            <!--                                                    <div class="filter__item">-->
                                            <!--                                                        <div class="filter__checkbox checkbox">-->
                                            <!--                                                            <input id="c_11" class="checkbox__input" type="checkbox" value="Private bathroom" name="4star">-->
                                            <!--                                                            <label for="c_11" class="checkbox__label"><span class="checkbox__text">4 звезды</span></label>-->
                                            <!--                                                        </div>-->
                                            <!--                                                        <div class="filter__number"></div>-->
                                            <!--                                                    </div>-->
                                            <!--                                                    <div class="filter__item">-->
                                            <!--                                                        <div class="filter__checkbox checkbox">-->
                                            <!--                                                            <input id="c_12" class="checkbox__input" type="checkbox" value="4-star hotel-1" name="5star">-->
                                            <!--                                                            <label for="c_12" class="checkbox__label"><span class="checkbox__text">5 звезд</span></label>-->
                                            <!--                                                        </div>-->
                                            <!--                                                        <div class="filter__number"></div>-->
                                            <!--                                                    </div>-->
                                            <!--                                                </div>-->
                                            <!--                                            </li>-->

                                            <li class="filter__block">
                                                <h5 class="filter__title">Популярные фильтры</h5>
                                                <div class="filter__items">
                                                    <div class="filter__item">
                                                        <div class="filter__checkbox checkbox">
                                                            <input id="c_8" class="checkbox__input" type="checkbox"
                                                                   value="1" name="parking">
                                                            <label for="c_8" class="checkbox__label"><span
                                                                        class="checkbox__text">Автостоянка</span></label>
                                                        </div>
                                                        <div class="filter__number"></div>
                                                    </div>
                                                    <div class="filter__item">
                                                        <div class="filter__checkbox checkbox">
                                                            <input id="c_9" class="checkbox__input" type="checkbox"
                                                                   value="1" name="wifi">
                                                            <label for="c_9" class="checkbox__label"><span
                                                                        class="checkbox__text">Бесплатный Wi-Fi</span></label>
                                                        </div>
                                                        <div class="filter__number"></div>
                                                    </div>
                                                    <!--                                                    <div class="filter__item">-->
                                                    <!--                                                        <div class="filter__checkbox checkbox">-->
                                                    <!--                                                            <input id="c_11" class="checkbox__input" type="checkbox" value="1" name="Private bathroom">-->
                                                    <!--                                                            <label for="c_11" class="checkbox__label"><span class="checkbox__text">Две односпальные кровати</span></label>-->
                                                    <!--                                                        </div>-->
                                                    <!--                                                        <div class="filter__number"></div>-->
                                                    <!--                                                    </div>-->
                                                    <div class="filter__item">
                                                        <div class="filter__checkbox checkbox">
                                                            <input id="c_10" class="checkbox__input" type="checkbox"
                                                                   value="1" name="pool">
                                                            <label for="c_10" class="checkbox__label"><span
                                                                        class="checkbox__text">Бассейн</span></label>
                                                        </div>
                                                        <div class="filter__number"></div>
                                                    </div>
                                                    <div class="filter__item">
                                                        <div class="filter__checkbox checkbox">
                                                            <input id="c_11" class="checkbox__input" type="checkbox"
                                                                   value="1" name="coastline">
                                                            <label for="c_11" class="checkbox__label"><span
                                                                        class="checkbox__text">Береговая линия</span></label>
                                                        </div>
                                                        <div class="filter__number"></div>
                                                    </div>
                                                    <div class="filter__item">
                                                        <div class="filter__checkbox checkbox">
                                                            <input id="c_12" class="checkbox__input" type="checkbox"
                                                                   value="1" name="without-prepayment">
                                                            <label for="c_12" class="checkbox__label"><span
                                                                        class="checkbox__text">Бронирование без предоплаты</span></label>
                                                        </div>
                                                        <div class="filter__number"></div>
                                                    </div>
                                                    <div class="filter__item">
                                                        <div class="filter__checkbox checkbox">
                                                            <input id="c_13" class="checkbox__input" type="checkbox"
                                                                   value="1" name="sea-view">
                                                            <label for="c_13" class="checkbox__label"><span
                                                                        class="checkbox__text">Вид на море</span></label>
                                                        </div>
                                                        <div class="filter__number"></div>
                                                    </div>
                                                    <div class="filter__item">
                                                        <div class="filter__checkbox checkbox">
                                                            <input id="c_14" class="checkbox__input" type="checkbox"
                                                                   value="1" name="beach">
                                                            <label for="c_14" class="checkbox__label"><span
                                                                        class="checkbox__text">Пляж</span></label>
                                                        </div>
                                                        <div class="filter__number"></div>
                                                    </div>
                                                    <div class="filter__item">
                                                        <div class="filter__checkbox checkbox">
                                                            <input id="c_15" class="checkbox__input" type="checkbox"
                                                                   value="1" name="breakfest">
                                                            <label for="c_15" class="checkbox__label"><span
                                                                        class="checkbox__text">Завтрак включен</span></label>
                                                        </div>
                                                        <div class="filter__number"></div>
                                                    </div>
                                                    <div class="filter__item">
                                                        <div class="filter__checkbox checkbox">
                                                            <input id="c_16" class="checkbox__input" type="checkbox"
                                                                   value="1" name="all-inclusive">
                                                            <label for="c_16" class="checkbox__label"><span
                                                                        class="checkbox__text">Все включено</span></label>
                                                        </div>
                                                        <div class="filter__number"></div>
                                                    </div>
                                                </div>
                                            </li>


                                        </ul>
                                        <!--                                        <button type="button" class="filter__button-completed button button_completed">Готово</button>-->
                                        <!--                                        <button type="button" class="filter__button-completed-2 button button_completed">Применить</button>-->

                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                    <section class="hotels__column">
                        <?php if ($dataProvider && $dataProvider->getCount()) { ?>
                            <div class="hotels__top">
                                <div class="hotels__heading heading-hotels">
                                    <h2 class="heading-hotels__title">
                                            <span class="heading-hotels__city"><span id="selected-country-city"></span>: <span
                                                        class="heading-hotels__count"><?= count($dataProvider->allModels) ?></span> предложений найдено
                                    </h2>
                                </div>
                                <div class="hotels__buttons-filter buttons-filter">
                                    <form action="/hotels" method="GET" id="filter-sorting">
                                        <input type="hidden" id="sorting-input" name="sort" value="">
                                        <button type="button" class="buttons-filter__button button button_border" data-sort="top">Лучшие наверху</button>
                                        <button type="button" class="buttons-filter__button button button_border" data-sort="lowcost">Самые дешевые</button>
                                        <button type="button" class="buttons-filter__button button button_border" data-sort="new">Самые новые</button>

                                    </form>
                                </div>
                            </div>

                            <div class="hotels__cards-wrapper">
                                <?= ListView::widget([
                                    'dataProvider' => $dataProvider,
                                    'options' => ['tag' => null],
                                    'itemOptions' => ['tag' => null],
                                    'itemView' => '_hotel-item',
                                    'layout' => "{items}{pager}{summary}",
                                ]);
                                ?>
                            </div>

                        <?php } else { ?>
                            <div class="hotels__alert alert-hotels">
                                <div class="alert-hotels__content">
                                    <h3 class="alert-hotels__title">Не удалось найти отелей по вашему запросу</h3>
                                    <p class="alert-hotels__text">Попробуйте пожалуйста изменить параметры поиска</p>
                                </div>
                                <div class="alert-hotels__image">
                                    <picture>
                                        <source srcset="img/not-found.webp" type="image/webp">
                                        <img src="img/not-found.png" alt="not found hotels"></picture>
                                </div>
                            </div>

                        <?php } ?>
                    </section>
                </div>
            </div>
        </div>
    </main>
</div>


<?php
$this->registerJsFile("@web/hotels-assets/js/app-hotels.js");
$this->registerJsFile("@web/hotels-assets/js/common_scripts.js");
$this->registerJsFile("@web/hotels-assets/js/common_functions.js");
$this->registerJsFile("@web/hotels-assets/js/jquery.flexslider.min.js");
$this->registerJsFile("@web/js/template_first/lib/select2.min.js");
$this->registerJsFile("@web/js/lib/slick.min.js");

$this->registerJsFile("@web/hotels-assets/js/slider_func.js");
//$this->registerJsFile("@web/js/template_first/main.js");
//$this->registerJsFile("@web/js/form.js");

?>

<script>
    document.addEventListener("DOMContentLoaded", function () {
        // Function to handle the form submission
        function handleFormSubmit(event) {
            event.preventDefault(); // Prevent the default form submission

            // Get the data from both forms
            const headerFormData = new FormData(document.getElementById("search-form"));
            const filterFormData = new FormData(document.getElementById("filter-form"));

           // New form for sorting

            // Combine the data from all forms
            const combinedFormData = new FormData();

            for (const [name, value] of filterFormData.entries()) {
                if(name == 'price') {
                    // var data = localStorage.getItem('filter-sorting');
                    // console.log('data', data);
                    // data =  JSON.parse(data);
                    // data.price = value;
                    // console.log(JSON.stringify(data));
                    // localStorage.setItem('filter-sorting', JSON.stringify(data));
                }
                combinedFormData.append(name, value);

            }

            for (const [name, value] of headerFormData.entries()) {
                combinedFormData.append(name, value);
            }

            if(document.getElementById("filter-sorting")) {
                const sortingFormData = new FormData(document.getElementById("filter-sorting"));

                for (const [name, value] of sortingFormData.entries()) {
                    combinedFormData.append(name, value);
                    localStorage.setItem('filter-sorting', JSON.stringify({sort: value}));
                }
            }



            // Create a URL query string from the combined form data
            const queryParams = new URLSearchParams(combinedFormData).toString();

            // Prepare the final URL for the GET request
            const finalUrl = "/hotels?" + queryParams;

            // Perform the GET request using window.location.href
            window.location.href = finalUrl;
        }

        // Add an event listener to the form submit event for both forms
        const headerForm = document.getElementById("search-form");
        const filterForm = document.getElementById("filter-form");
        const sortingForm = document.getElementById("filter-sorting"); // New form for sorting

        headerForm.addEventListener("submit", handleFormSubmit);
        filterForm.addEventListener("submit", handleFormSubmit);
        if(sortingForm) {
            sortingForm.addEventListener("submit", handleFormSubmit); // New form for sorting
        }


        // Get all the checkboxes inside the form
        const checkboxes = document.querySelectorAll('#filter-form input[type="checkbox"]');

        // Add event listener to each checkbox
        checkboxes.forEach((checkbox) => {
            checkbox.addEventListener('change', function () {
                // Trigger the handleFormSubmit function when a checkbox is checked or unchecked
                handleFormSubmit(event);
            });
        });

        // Get all the sorting buttons
        const sortingButtons = document.querySelectorAll('#filter-sorting button');

        // Add event listener to each sorting button
        sortingButtons.forEach((button) => {
            button.addEventListener('click', function () {
                // Remove the "active" class from all sorting buttons
                sortingButtons.forEach((btn) => {
                    btn.classList.remove('active');
                });

                // Add the "active" class to the clicked sorting button
                this.classList.add('active');

                // Get the value of the clicked sorting button
                const sortValue = this.dataset.sort;

                // Set the value of the hidden input field in the sorting form to the clicked sorting value
                document.getElementById('sorting-input').value = sortValue;

                // Trigger the handleFormSubmit function when a sorting button is clicked
                handleFormSubmit(event);
            });
        });
    });
</script>


<!--LOCAL STORAGE-->
<script>
    document.addEventListener("DOMContentLoaded", function () {
        // Function to store form values in localStorage
        function storeFormValues(formId) {
            const form = document.getElementById(formId);
            if(form){
                const formData = new FormData(form);

                const entries = Array.from(formData.entries());
                const formValues = {};
                for (const [name, value] of entries) {
                    formValues[name] = value;
                }


                // Store the form values in localStorage as JSON
                localStorage.setItem(formId, JSON.stringify(formValues));
            }

        }

        // Add an event listener to the form submit event for both forms
        const headerForm = document.getElementById("search-form");
        const filterForm = document.getElementById("filter-form");
        const filterSorting = document.getElementById("filter-sorting");
        // Get all the checkboxes inside the form
        const checkboxes = document.querySelectorAll('#filter-form input[type="checkbox"]');

        // Add event listener to each checkbox
        checkboxes.forEach((checkbox) => {
            checkbox.addEventListener('change', function () {
                // Trigger the handleFormSubmit function when a checkbox is checked or unchecked
                storeFormValues("filter-form");
                storeFormValues("search-form");
                storeFormValues("filter-sorting");
            });
        });

        headerForm.addEventListener("submit", function () {
            storeFormValues("filter-form");
            storeFormValues("search-form");
            storeFormValues("filter-sorting");
        });

        filterForm.addEventListener("submit", function () {
            storeFormValues("filter-form");
            storeFormValues("search-form");
            storeFormValues("filter-sorting");

        });


    });
</script>
<!-- END LOCAL STORAGE-->

<script>
    document.addEventListener("DOMContentLoaded", function () {
        // Function to retrieve form values from localStorage and populate the forms
        function populateFormValues(formId) {
            const storedFormValues = localStorage.getItem(formId);
            if (storedFormValues) {
                const form = document.getElementById(formId);
                const formValues = JSON.parse(storedFormValues);

                if(form) {
                    for (const [name, value] of Object.entries(formValues)) {
                        form.elements[name].value = value;
                    }
                }

            }
        }

        // Populate the forms when the page loads
        populateFormValues("search-form");
        populateFormValues("filter-sorting");


        function populateFilterFormValues(formId) {
            const storedFormValues = localStorage.getItem(formId);

            if (storedFormValues) {
                const form = document.getElementById(formId);
                const formValues = JSON.parse(storedFormValues);

                for (const [name, value] of Object.entries(formValues)) {
                    if(name == 'price') {
                         document.getElementById('p_'+value).checked = true;
                    }
                    form.elements[name].checked = true;
                }
            }
        }

        // Populate the form when the page loads
        populateFilterFormValues("filter-form");
    });
</script>


<script>
    // Function to get URL parameters by name
    function getUrlParam(name) {
        const params = new URLSearchParams(window.location.search);
        return params.get(name);
    }

    document.addEventListener("DOMContentLoaded", function () {
        //dateRangeInput Get the 'dates' parameter from the URL

        const datesParam = getUrlParam("dates");

        try {
            if (datesParam.length > 0) {
                // Extract start and end dates from the 'dates' parameter
                const [startDate, endDate] = datesParam.split("-");
                // Get the date input elements by their IDs (assuming you have input elements with IDs "start_date" and "end_date")
                const startDateInput = document.getElementById("start_date");
                const endDateInput = document.getElementById("end_date");

                // Set the values of the date input elements
                document.getElementsByName("daterange")[0].value = startDate + " - " + endDate;
            }
        } catch (e) {

        }

        // Get the 'city' parameter from the URL
        const cityParam = getUrlParam("city");

        // Find the radio input corresponding to the 'city' parameter and check it
        const cityRadioButtons = document.querySelectorAll("input[name='city']");

        cityRadioButtons.forEach(function (radio) {
            if (radio.value === cityParam) {
                radio.checked = true;
            }
            const selectedValueSpan = document.querySelector(".search-form__value-render");
            const selectedValue = radio.getAttribute("data-value");
            selectedValueSpan.textContent = selectedValue;
            document.querySelector("#breadcrumbs_location").textContent = selectedValue;

            var selectedCountryCity = document.getElementById('selected-country-city');
            if(selectedCountryCity) {
                selectedCountryCity.textContent = selectedValue;
            }



        });
    });
</script>



<script>
    document.addEventListener("DOMContentLoaded", function () {
        // Get all the checkboxes inside the filter items container
        const checkboxes = document.querySelectorAll('#price_filter input[type="checkbox"]');

        // Add event listener to each checkbox
        checkboxes.forEach((checkbox) => {
            checkbox.addEventListener('click', function () {
                // Uncheck all other checkboxes
                checkboxes.forEach((cb) => {
                    if (cb !== this) {
                        cb.checked = false;
                    }
                });
            });
        });
    });
</script>


