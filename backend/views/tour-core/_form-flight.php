<?php
/* @var $this yii\web\View */
/* @var $flightModels common\models\TourCoreFlightRoute[] */
/* @var $form kartik\form\ActiveForm */

use common\models\Airport;
use kartik\select2\Select2;
use kidzen\dynamicform\DynamicFormWidget;
use yii\bootstrap\Html;

?>
<div class="col-lg-12">
    <?php DynamicFormWidget::begin([
        'widgetContainer' => 'dynamicform_wrapper', // required: only alphanumeric characters plus "_" [A-Za-z0-9_]
        'widgetBody' => '.flight-body', // required: css class selector
        'widgetItem' => '.flight-item', // required: css class
        'min' => 0, // 0 or 1 (default 1)
        'insertButton' => '.add-flight-item', // css class
        'deleteButton' => '.remove-flight-item', // css class
        'model' => $flightModels[0],
        'formId' => 'tour-form',
        'formFields' => [
            'from_airport_id',
            'to_airport_id',
            'relative_date_in_day',
        ],
    ]); ?>
    <div class="panel panel-default">
        <div class="panel-heading">
            Перелет
            <div class="pull-right">
                <div class="btn btn-xs btn-success add-flight-item">+</div>
            </div>
        </div>
        <div class="panel-body flight-body">
            <?php foreach ($flightModels as $i => $flightModel): ?>
                <div class="flight-item row">
                    <?php
                    if (!$flightModel->isNewRecord) {
                        echo Html::activeHiddenInput($flightModel, "[{$i}]id");
                    }
                    ?>
                    <div class="col-lg-6">
                        <?= $form->field($flightModel, "[{$i}]from_airport_id")->widget(Select2::class, [
                            'data' => Airport::getArrayForDropdown(),
                            'theme' => Select2::THEME_DEFAULT,
                            'options' => ['placeholder' => ''],
                        ]) ?>
                    </div>
                    <div class="col-lg-6">
                        <?= $form->field($flightModel, "[{$i}]to_airport_id")->widget(Select2::class, [
                            'data' => Airport::getArrayForDropdown(),
                            'theme' => Select2::THEME_DEFAULT,
                            'options' => ['placeholder' => ''],
                        ]) ?>
                    </div>
                    <div class="col-lg-6">
                        <?= $form->field($flightModel, "[{$i}]relative_date_in_day", [
                            'addon' => [
                                'append' => [
                                    'content' => Html::button('-', ['class' => 'btn btn-danger remove-flight-item']),
                                    'asButton' => true,
                                ],
                            ],
                            'labelOptions' => [
                                'title' => 'Через сколько дней после начала тура',
                                'class' => 'link'
                            ]
                        ])->textInput(['type' => 'number', 'maxlength' => true]) ?>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
    <?php DynamicFormWidget::end() ?>
</div>
