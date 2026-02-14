<?php

use frontend\models\form\TourForm;
use kartik\form\ActiveForm;
use yii\web\View;
use yii\helpers\Url;
use yii\data\ArrayDataProvider;
use kartik\select2\Select2;
use common\models\City;
use common\models\Package;
use yii\helpers\Html;
use common\models\RoomTypePlacement;
use common\models\TransferType;

/* @var $this View */
/* @var $modelTourForm TourForm */
/* @var $dataProvider ArrayDataProvider */

$tourBasket = $dataProvider ? $dataProvider->getModels() : '';
?>

<?php $form = ActiveForm::begin([
    'id' => 'sidebar-mobile-tour',
    'method' => 'GET',
    'action' => Url::to([$modelTourForm->scenario == TourForm::SCENARIO_LAST_MINUTE ? 'tour/last-minute/' : ($modelTourForm->scenario != TourForm::SCENARIO_WITHOUT_FLIGHTS ? 'tour/index/' : 'tour/without-flight/')]),
    'options' => [
        'class' => 'items-search-form',
    ],
    'fieldConfig' => [
        'options' => [
            'tag' => false,
        ],
    ],
]); ?>
    <div class="functionBox__search">
        <div class="search__info">
            Найденные туры: <?= $dataProvider ? $dataProvider->getCount() : 0 ?>
        </div>
        <div class="search__block">
            <span>фильтр</span>
            <svg xmlns="http://www.w3.org/2000/svg" enable-background="new 0 0 24 24" height="24" viewBox="0 0 24 24"
                 width="24">
                <path
                    d="M15,17h6v1h-6V17z M11,17H3v1h8v2h1v-2v-1v-2h-1V17z M14,8h1V6V5V3h-1v2H3v1h11V8z M18,5v1h3V5H18z M6,14h1v-2v-1V9H6v2H3v1 h3V14z M10,12h11v-1H10V12z">
                </path>
            </svg>
        </div>
        <div class="search__box">
            <div class="search__close">
                <svg width="16" height="16" viewBox="0 0 16 16" fill="currentColor" aria-hidden="true"
                     xmlns="http://www.w3.org/2000/svg" class="icon_2e34a4d">
                    <path
                        d="M11.9 2.913A.84.84 0 0113.086 4.1L9.187 8l3.9 3.9a.84.84 0 11-1.188 1.187L8 9.187l-3.899 3.9A.84.84 0 112.912 11.9l3.9-3.9-3.9-3.9A.84.84 0 114.1 2.913l3.9 3.9 3.9-3.9z">
                    </path>
                </svg>
            </div>
            <div class="box">
                <?php  $transferTime = $tourBasket[0]->tourCore->transfer_time; ?>

                <?php if ($transferTime) { ?>
                    <div class="timePeresadka">
                        <div class="timePeresadka__title">
                            <svg width="17" height="18" viewBox="0 0 17 18" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <path
                                        d="M2.82204 7.19202C2.82153 6.06922 3.1863 4.97414 3.86568 4.05895C4.54506 3.14376 5.5053 2.45391 6.61298 2.08525C6.57008 1.82794 6.586 1.56478 6.65964 1.31394C6.73327 1.06309 6.86287 0.83052 7.03949 0.632281C7.21611 0.434042 7.43555 0.274851 7.68266 0.165691C7.92977 0.0565303 8.19868 0 8.47082 0C8.74296 0 9.01187 0.0565303 9.25898 0.165691C9.50609 0.274851 9.72553 0.434042 9.90215 0.632281C10.0788 0.83052 10.2084 1.06309 10.282 1.31394C10.3556 1.56478 10.3716 1.82794 10.3287 2.08525C11.4346 2.45542 12.3928 3.14592 13.0704 4.06098C13.748 4.97604 14.1114 6.07031 14.1102 7.19202V12.596L16.9322 14.3973V15.298H0V14.3973L2.82204 12.596V7.19202ZM10.3475 16.1987C10.3475 16.6764 10.1493 17.1346 9.79644 17.4724C9.44361 17.8102 8.96509 18 8.46612 18C7.96715 18 7.48862 17.8102 7.1358 17.4724C6.78297 17.1346 6.58476 16.6764 6.58476 16.1987H10.3475Z"
                                        fill="black" />
                            </svg>
                            Время пересадки
                            <span>До <?= $transferTime ?>ч</span>
                        </div>
                    </div>
                <?php } ?>

                <div class="box__form">
                    <div class="form__inputs">
                        <div class="form__input_block citystart">
                            <?= $form->field($modelTourForm, "from_city")->widget(Select2::class, [
                                'theme' => Select2::THEME_DEFAULT,
                                'data' => City::getArrayDeparturesAllForDropdown(),
                                'options' => [
                                    'placeholder' => 'Город отправления',
                                    'class' => 'js-example-basic-single',
                                    'id' => 'mob-tourform-from_city',
                                ],
                            ])->label(false) ?>
                        </div>
                        <div class="form__input_block cityfinish">
                            <?= $form->field($modelTourForm, "to_city")->widget(Select2::class, [
                                'theme' => Select2::THEME_DEFAULT,
                                'data' => [0 => 'Не выбрано'] + City::getArrayArrivalsAllForDropdown(),
                                'options' => [
                                    'placeholder' => 'Город прибытия',
                                    'id' => 'mob-tourform-to_city',
                                ],
                            ])->label(false) ?>
                        </div>
                        <div class="form__input_block mob-tourists__block tourists" style="display: none">
                            <div class="tourists__block" style="color: #565656;">
                                <div style="padding-right: 5px;" id="field-person-tourist-label-mob">
                                    Туристы -
                                </div>
                                <div class="tourists__block__fields">
                                    <span>Взрослых: <span id="adults_field_count_mob"><?= $modelTourForm->number_of_adults ?></span></span>
                                    <span id="children_field_count_label-mob" class="not-active">Детей: <span id="children_field_count_mob"><?= $modelTourForm->number_of_children ?></span></span>
                                    <span id="baby_field_count_label" class="not-active">Младенцев: <span id="baby_field_count_mob"><?= $modelTourForm->number_of_baby ?></span></span>
                                </div>
                            </div>
                            <div class="form__input_block-tourists">
                                <div class="close"><i class="fa fa-times" aria-hidden="true"></i>
                                </div>
                                <div class="adults__block" id="number_of_adults-container">
                                    <div class="tourists__minus tourists__minus-adults">
                                        -
                                    </div>
                                    <div class="adults">
                                        <span>Взрослых:</span>
                                    </div>
                                    <div class="tourists__plus tourists__plus-adults">
                                        +
                                    </div>
                                    <div class="adults__count"><?= $modelTourForm->number_of_adults ?></div>
                                    <?= $form->field($modelTourForm, 'number_of_adults', [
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
                                        'max' => 49
                                    ])->label(false) ?>
                                </div>
                                <div class="children__block" id="number_of_children-container">
                                    <div class="tourists__minus tourists__minus-children">
                                        -
                                    </div>
                                    <div class="children">
                                        <span>Детей:</span>
                                    </div>
                                    <div class="tourists__plus tourists__plus-children">
                                        +
                                    </div>
                                    <div class="children__count"><?= $modelTourForm->number_of_children ?></div>
                                    <?= $form->field($modelTourForm, 'number_of_children', [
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
                                    ])->label(false) ?>
                                </div>
                                <div class="baby__block" id="number_of_baby-container">
                                    <div class="tourists__minus tourists__minus-baby">
                                        -
                                    </div>
                                    <div class="baby">
                                        <span>Младенцев:</span>
                                    </div>
                                    <div class="tourists__plus tourists__plus-baby">
                                        +
                                    </div>
                                    <div class="baby__count"><?= $modelTourForm->number_of_baby ?></div>
                                    <?= $form->field($modelTourForm, 'number_of_baby', [
                                        'showHints' => false,
                                        'template' => "{label}\n{input}\n{hint}",
                                        'options' => [
                                            'class' => 'd-flex justify-content-end'
                                        ],
                                        'selectors' => [
                                            'container' => '#number_of_baby-container',
                                        ],
                                    ])->textInput([
                                        'type' => 'number',
                                        'min' => 0,
                                    ])->label(false) ?>
                                </div>
                            </div>
                        </div>
                        <div class="form__input_block form__input_block-mob data input-date">
                            <input id="calendar-date" type="text" name="TourForm[start_date]" value="<?= $modelTourForm->start_date ?>" readonly autocomplete="off" placeholder="Дата">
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
                                            <div class="select_arrow select_next_month_arrow">
                                                <svg class="">
                                                    <use xlink:href="/img/icons/icons.svg#arrow"></use>
                                                </svg>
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
                            <div id="list_date_tour_for_calendar_script"></div>
                        </div>
                    </div>
                </div>
                <div class="filter">
                    <div class="filter__title">
                        Дней
                    </div>
                    <div class="filter__block">
                        <?= $form->field($modelTourForm, 'number_of_nights', ['enableLabel'=>false])
                            ->radioList([
                                '14' => '14 дней',
                                '21' => '21 день',
                                '27' => '27 дней',
                            ], [
                                'item' => function ($index, $label, $name, $checked, $value) {
                                    return '<label>' . Html::radio($name, $checked, ['value' => $value]) . ' <span>' . $label . '</span> </label>';
                                },
                            ]);
                        ?>
                    </div>
                </div>
                <div class="filter">
                    <div class="filter__title">
                        Тип размещения
                    </div>
                    <div class="filter__block">
                        <div class="filter__radio_group">
                            <?php
                            $roomTypePlacement = RoomTypePlacement::getPackagesForDropdown();
                            unset($roomTypePlacement[0]);
                            ?>
                            <?= $form->field($modelTourForm, 'types_room', ['enableLabel' => false])
                                ->radioList($roomTypePlacement, [
                                    'item' => function ($index, $label, $name, $checked, $value) {
                                        return '
                                        <div class="radio">
                                            <div class="badge">' . $label . '</div>
                                            <label class="toggler-wrapper style-1">
                                                ' .  Html::radio($name, $checked, ['value' => $value]) . '
                                                <div class="toggler-slider">
                                                    <div class="toggler-knob"></div>
                                                </div>
                                            </label>
                                        </div>
                                    ';
                                    },
                                ]);
                            ?>
                        </div>
                    </div>
                </div>
                <div class="filter">
                    <div class="filter__title">
                        Отели
                    </div>
                    <div class="filter__block">
                        <?php $hotels = [] ?>
                        <?php $tourBasket = $tourBasket ? $tourBasket : [] ?>
                        <?php foreach ($tourBasket as $model) { ?>
                            <?php foreach ($model->tours as $key => $tour) { ?>
                                <?php foreach ($model->hotelBasketModels as $keyHotel => $hotelBasketModel) { ?>
                                    <?php $hotel = $hotelBasketModel->modelHotel; ?>
                                    <?php if (!$hotel) { continue; } ?>

                                    <?php $hotels[] = $hotel->title; ?>
                                <?php } ?>
                            <?php } ?>
                        <?php } ?>

                        <?php if (!empty($hotels)) { ?>
                            <?php $hotels = array_unique($hotels)?>
                            <?php foreach ($hotels as $hotel) { ?>
                                <label>
                                    <input type="radio" checked />
                                    <span><?= $hotel ?></span>
                                </label>
                            <?php } ?>
                        <?php } ?>
                    </div>
                </div>
                <div class="filter">
                    <div class="filter__title">
                        Сортировка
                    </div>
                    <div class="filter__block">
                        <label>
                            <input type="radio" name="radio" checked disabled  />
                            <span>Сначала дешёвые</span>
                        </label>
                        <label>
                            <input type="radio" name="radio" disabled />
                            <span>Сначала рекомендуемые</span>
                        </label>
                    </div>
                </div>
                <button class="form__button btn mob-btn-search-tour">Найти</button>

                <?= $form->field($modelTourForm, 'type_tour')->hiddenInput(['value' => 0])->label(false);?>
            </div>
        </div>
    </div>
<?php ActiveForm::end(); ?>