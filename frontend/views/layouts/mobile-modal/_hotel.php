<?php

use common\models\City;
use common\models\Country;
use frontend\models\form\HotelForm;
use kartik\date\DatePicker;
use kartik\depdrop\DepDrop;
use kartik\form\ActiveForm;
use kartik\select2\Select2;
use yii\helpers\Url;
use yii\web\View;

/* @var $this View */
/* @var $model HotelForm */
/* @var $action null */
?>
<div class="modal agency-info-modal fade" id="searchinfoModal" tabindex="-1" role="dialog"
     aria-labelledby="searchinfoModal" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <a type="button" class="" data-dismiss="modal" aria-label="Close">
                    <i class="close_white_ico" aria-hidden="true"></i>
                </a>
                <h6 class="modal-title">НАЙТИ</h6>
                <button type="submit" form="hotel-mobile">
                    <i class="gold_arrow_ico"></i>
                </button>
            </div>
            <div class="modal-body">
                <?php /***********************************/ ?>
                <div class="mobile-modal">
                    <?php $form = ActiveForm::begin([
                        'id' => 'hotel-mobile',
                        'method' => 'GET',
                    ]); ?>

                    <div class="mobile-modal-field">
                        <?= $form->field($model, "country")->widget(Select2::class, [
                            'theme' => Select2::THEME_DEFAULT,
                            'data' => Country::getArrayForDropdown(),
                            'options' => [
                                'placeholder' => 'Страна',
                                'id' => 'hotelform-country-mobile',
                            ],
                        ])->label(false) ?>
                    </div>

                    <div class="mobile-modal-field">
                        <?= $form->field($model, "city")->widget(DepDrop::class, [
                            'type' => DepDrop::TYPE_SELECT2,
                            'data' => ($model->country ? City::getArrayForDropdownForCountry($model->country) : []),
                            'options' => [
                                'placeholder' => 'Город',
                                'theme' => Select2::THEME_DEFAULT,
                                'id' => 'hotelform-city-mobile',
                            ],
                            'pluginOptions' => [
                                'skipDep' => true,
                                'depends' => [
                                    'hotelform-country-mobile',
                                ],
                                'url' => Url::to(['get-cities-for-country']),
                            ],
                            'select2Options' => [
                                'theme' => Select2::THEME_DEFAULT,
                            ],
                        ])->label(false) ?>
                    </div>

                    <div class="mobile-modal-field">
                        <?= $form->field($model, "check_in_date")->widget(DatePicker::class, [
                            'type' => DatePicker::TYPE_INPUT,
                            'pluginOptions' => [
                                'autoclose' => true,
                                'startDate' => date('d.m.Y')
                            ],
                            'options' => [
                                'placeholder' => 'Дата заселения',
                                'autocomplete' => 'off',
                                'id' => 'hotelform-check_in_date-mobile',
                            ],
                        ])->label(false) ?>
                    </div>

                    <div class="mobile-modal-field">
                        <?= $form->field($model, 'numberOfNights')->textInput([
                            'type' => 'number',
                            'min' => 1,
                            'placeholder' => 'Ночей',
                            'id' => 'hotelform-number-of-nights-mobile',
                        ])->label(false) ?>
                    </div>

                    <div class="mobile-modal-field">
                        <div class="items-search-form__numbers-spinner d-block m-0">
                            <div class="d-flex justify-content-between align-items-center">
                                <span class="number-input-span">Взрослых</span>
                                <div class="items-search-form__numbers-spinner m-0">
                                    <?= $form->field($model, 'place_count', [
                                        'showHints' => false,
                                        'options' => [
                                            'class' => 'd-flex justify-content-end',
                                            'id' => 'hotelform-place_count-mobile',
                                        ],
                                    ])->textInput([
                                        'type' => 'number',
                                        'min' => 1,
                                    ])->label(false) ?>
                                </div>
                            </div>

                            <div class="d-flex justify-content-between align-items-center">
                                <span class="number-input-span">Детей</span>
                                <div class="items-search-form__numbers-spinner m-0">
                                    <?= $form->field($model, 'child_place_count', [
                                        'showHints' => false,
                                        'options' => [
                                            'class' => 'd-flex justify-content-end',
                                            'id' => 'hotelform-child_place_count-mobile',
                                        ],
                                    ])->textInput([
                                        'type' => 'number',
                                        'min' => 0,
                                    ])->label(false) ?>
                                </div>
                            </div>
                        </div>
                    </div>


                    <?php ActiveForm::end(); ?>
                </div>
                <?php /***********************************/ ?>
            </div>
        </div>
    </div>
</div>
