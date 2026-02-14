<?php
/* @var $this View */

/* @var $model TourForm */
/* @var $action null|string|array */

use common\models\Country;
use frontend\models\form\TourForm;
use kartik\date\DatePicker;
use kartik\form\ActiveForm;
use kartik\select2\Select2;
use yii\bootstrap4\Html;
use yii\web\View;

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
                <button type="submit" form="tour-mobile">
                    <i class="gold_arrow_ico"></i>
                </button>
            </div>
            <div class="modal-body">
                <?php /***********************************/ ?>
                <div class="mobile-modal">
                    <?php $form = ActiveForm::begin([
                        'action' => $action,
                        'id' => 'tour-mobile',
                        'method' => 'GET',
                    ]); ?>
                    <?php
                    if ($model->scenario != TourForm::SCENARIO_WITHOUT_FLIGHTS) {
                        echo Html::tag('div', $form->field($model, "from_country")->widget(Select2::class, [
                            'theme' => Select2::THEME_DEFAULT,
                            'data' => Country::getArrayForDropdown(),
                            'options' => [
                                'id' => 'tourform-from_country-mobile',
                                'placeholder' => 'Страна отправления',
                            ],
                        ])->label(false), ['class' => 'mobile-modal-field']);
                    }
                    ?>

                    <div class="mobile-modal-field">
                        <?= $form->field($model, "country")->widget(Select2::class, [
                            'theme' => Select2::THEME_DEFAULT,
                            'data' => Country::getArrayForDropdown(),
                            'options' => [
                                'id' => 'tourform-country-mobile',
                                'placeholder' => 'Страна',
                            ],
                        ])->label(false) ?>
                    </div>

                    <div class="mobile-modal-field">
                        <?= $form->field($model, "start_date")->widget(DatePicker::class, [
                            'type' => DatePicker::TYPE_INPUT,
                            'pluginOptions' => [
                                'autoclose' => true,
                                'startDate' => date('d.m.Y')
                            ],
                            'options' => [
                                'id' => 'tourform-start_date-mobile',
                                'placeholder' => 'Начало тура',
                                'autocomplete' => 'off',
                            ],
                        ])->label(false) ?>
                    </div>

                    <div class="mobile-modal-field">
                        <?= $form->field($model, 'number_of_nights')->textInput([
                            'type' => 'number',
                            'min' => 1,
                            'placeholder' => 'Ночей',
                            'options' => [
                                'id' => 'tourform-number_of_nights-mobile',
                            ],
                        ])->label(false) ?>
                    </div>

                    <div class="mobile-modal-field">
                        <div class="items-search-form__numbers-spinner d-block m-0">
                            <div class="d-flex justify-content-between align-items-center">
                                <span class="number-input-span">Взрослых</span>
                                <div class="items-search-form__numbers-spinner m-0">
                                    <?= $form->field($model, 'number_of_adults', [
                                        'showHints' => false,
                                        'options' => [
                                            'class' => 'd-flex justify-content-end',
                                            'id' => 'tourform-number_of_adults-mobile',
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
                                    <?= $form->field($model, 'number_of_children', [
                                        'showHints' => false,
                                        'options' => [
                                            'class' => 'd-flex justify-content-end',
                                            'id' => 'tourform-number_of_children-mobile',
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