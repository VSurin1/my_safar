<?php

use common\models\Package;
use frontend\models\form\TourForm;
use common\models\City;
use kartik\form\ActiveForm;
use kartik\select2\Select2;
use yii\web\View;
use yii\helpers\Url;

/* @var $this View */
/* @var $modelTourForm TourForm */
?>

<div class="header__form">
    <?php $form = ActiveForm::begin([
        'id' => 'tour',
        'method' => 'GET',
        'action' => Url::to([$modelTourForm->scenario == TourForm::SCENARIO_LAST_MINUTE ? 'tour/last-minute/' : ($modelTourForm->scenario != TourForm::SCENARIO_WITHOUT_FLIGHTS ? 'tour/index/' : 'tour/without-flight/')]),
        'options' => [
            'class' => 'items-search-form',
        ],
    ]); ?>
    <?php $request = Yii::$app->request; ?>
    <div class="form__inputs">
        <div class="form__input_block citystart"
             style="<?php if ($request->cookies->getValue('flight_switch') == true ): ?> display: block <?php else: ?>display: none <?php endif ?>">
            <?= $form->field($modelTourForm, "from_city")->widget(Select2::class, [
                'theme' => Select2::THEME_DEFAULT,
                'data' => City::getArrayDeparturesAllForDropdown(),
                'options' => [
                    'placeholder' => 'Город',
                    'class' => 'js-example-basic-single',
                ],
            ])->label(false) ?>
        </div>
        <div class="form__input_block cityfinish">
            <?= $form->field($modelTourForm, "to_city")->widget(Select2::class, [
                'theme' => Select2::THEME_DEFAULT,
                'data' => [0 => 'Не выбрано'] + City::getArrayArrivalsAllForDropdown(),
                'options' => [
                    'placeholder' => 'Город прибытия',
                ],
            ])->label(false) ?>
        </div>
        <div class="form__input_block tourists">
            <div class="tourists__block" style="color: #565656;">
                <div style="padding-right: 5px;" id="field-person-tourist-label">
                    Туристы -
                </div>
                <div class="tourists__block__fields">
                    <span>Взрослых: <span id="adults_field_count"><?= $modelTourForm->number_of_adults ?></span></span>
                    <span id="children_field_count_label" class="not-active">Детей: <span
                                id="children_field_count"><?= $modelTourForm->number_of_children ?></span></span>
                    <span id="baby_field_count_label" class="not-active">Младенцев: <span
                                id="baby_field_count"><?= $modelTourForm->number_of_baby ?></span></span>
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
                <a href="#" class="tourists__btn">Добавить ребенка</a>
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
        <div class="form__input_block data form__input_block-desc">
            <div class="form__input_block data input-date">
                <input id="calendar-date" type="text" name="TourForm[start_date]"
                       class="calendar_date_option"
                       value="<?= $modelTourForm->start_date ?>" readonly autocomplete="off" placeholder="Дата">
                <div id="list_date_tour_for_calendar_script"></div>
            </div>
        </div>
    </div>
    <button class="form__button btn btn-search-tour" type="button">Найти</button>

    <?= $form->field($modelTourForm, 'type_tour')->hiddenInput(['value' => 0])->label(false); ?>
    <?php ActiveForm::end(); ?>
</div>
