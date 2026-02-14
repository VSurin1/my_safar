<?php

use common\models\PlaneFlightPlace;
use kartik\datetime\DateTimePicker;
use kartik\select2\Select2;
use yii\helpers\Html;
use kartik\form\ActiveForm;

/* @var $this yii\web\View */
/* @var $model common\models\PlaneFlight */
/* @var $form yii\widgets\ActiveForm */
/* @var $airports array */
/* @var $statuses array */
/* @var $places PlaneFlightPlace[] */
/* @var $classes array */

?>
<div class="plane-flight-form">

    <?php $form = ActiveForm::begin(['id' => 'plane-flight']); ?>

    <div class="row">
        <div class="col-lg-6">
            <?= $form->field($model, "dateTimeAsString")->widget(DateTimePicker::class, [
                'pluginOptions' => [
                    'autoclose' => true,
                ],
                'options' => [
                    'autocomplete' => 'off',
                ],
                'removeButton' => false,
            ]) ?>
        </div>
        <div class="col-lg-6">
            <?= $form->field($model, 'durationAsString')->textInput() ?>
        </div>
    </div>

    <div class="row">
        <div class="col-lg-6">
            <?= $form->field($model, 'from_airport_id')->widget(Select2::class, [
                'theme' => Select2::THEME_DEFAULT,
                'data' => $airports,
                'options' => ['placeholder' => 'Выберете аэропорт...'],
            ]); ?>
        </div>
        <div class="col-lg-6">
            <?= $form->field($model, 'to_airport_id')->widget(Select2::class, [
                'theme' => Select2::THEME_DEFAULT,
                'data' => $airports,
                'options' => ['placeholder' => 'Выберете аэропорт...'],
            ]); ?>
        </div>
    </div>

    <?= $form->field($model, 'status')->widget(Select2::class, [
        'theme' => Select2::THEME_DEFAULT,
        'hideSearch' => true,
        'data' => $statuses,
        'options' => ['placeholder' => 'Выберете статус рейса...'],
    ]); ?>

    <?php foreach ($places as $index => $place): ?>
        <div class="row">
            <div class="col-xs-6">
                <?= $form->field($place, "[$index]place_count", [
                    'addon' => [
                        'prepend' => [
                            'content' => $classes[$place->place_class_id]
                        ]
                    ]
                ])->textInput(['type' => 'number']) ?>
            </div>
            <div class="col-xs-6">
                <?= $form->field($place, "[$index]price", [
                    'addon' => [
                        'prepend' => [
                            'content' => $classes[$place->place_class_id]
                        ]
                    ]
                ])->textInput(['type' => 'number']) ?>
            </div>
        </div>
        <?= $form->field($place, "[$index]place_class_id")->hiddenInput()->label(false) ?>

    <?php endforeach; ?>

    <div class="form-group">
        <?= Html::submitButton(($model->id ? 'Сохранить' : 'Добавить'), ['class' => 'btn btn-success']) ?>
    </div>

    <?php ActiveForm::end(); ?>

</div>
