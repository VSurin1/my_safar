<?php

use backend\assets\TourAsset;
use wbraganca\dynamicform\DynamicFormWidget;
use yii\bootstrap\Html;
use common\models\TourFlight;
use kartik\time\TimePicker;

/* @var $this yii\web\View */
/* @var $tourFlightsDeparture common\models\tour_flight\TourFlightDeparture[] */
/* @var $form kartik\form\ActiveForm */
/* @var $model common\models\Tour */

TourAsset::register($this);
?>

<?php DynamicFormWidget::begin([
    'widgetContainer' => 'form_wrapper_flight_departure',
    'widgetBody' => '.flight-departure-body',
    'widgetItem' => '.flight-departure-item',
    'min' => 0,
    'limit' => 2,
    'insertButton' => '.add-flight-departure-item',
    'deleteButton' => '.remove-flight-departure-item',
    'model' => $tourFlightsDeparture[0],
    'formId' => 'tour-form',
    'formFields' => [
        'tour_id',
        'type',
        'date',
        'date_to',
        'from',
        'to',
        'dep_time',
        'arr_time',
        'number',
    ],
]); ?>

<div class="panel-default">
    <div class="panel-heading">
        Вылет
        <div class="pull-right">
            <div class="btn btn-xs btn-success add-flight-departure-item">+</div>
        </div>
    </div>
    <div class="panel-body flight-departure-body">
        <?php foreach ($tourFlightsDeparture as $i => $flightModelDeparture): ?>
            <div class="row flight-departure-item">
                <div class="col-lg-12">
                    <div class="row">
                        <div class="col-lg-4">
                            <?= $form->field($flightModelDeparture, "[{$i}]date")->textInput(['type' => 'date', 'class' => 'form-control departure-date']) ?>

                            <?= $form->field($flightModelDeparture, "[{$i}]date_to")->textInput(['type' => 'date']) ?>
                        </div>
                        <div class="col-lg-4">
                            <?= $form->field($flightModelDeparture, "[{$i}]from")->textInput(['type' => 'text', 'maxlength' => true]) ?>
                            <?= $form->field($flightModelDeparture, "[{$i}]to")->textInput(['type' => 'text', 'maxlength' => true]) ?>
                        </div>
                        <div class="col-lg-4">
                            <?= $form->field($flightModelDeparture, "[{$i}]dep_time")->widget(TimePicker::class, [
                                'pluginOptions' => [
                                    'autoclose' => true,
                                    'showMeridian' => false,
                                    'minuteStep' => 1,
                                    'secondStep' => 5,
                                ],
                            ]) ?>

                            <?= $form->field($flightModelDeparture, "[{$i}]arr_time")->widget(TimePicker::class, [
                                'pluginOptions' => [
                                    'autoclose' => true,
                                    'showMeridian' => false,
                                    'minuteStep' => 1,
                                    'secondStep' => 5,
                                ],
                            ]) ?>
                        </div>
                        <div class="col-lg-4">
                            <?= $form->field($flightModelDeparture, "[{$i}]number")->textInput(['type' => 'text', 'maxlength' => true]) ?>
                        </div>
                    </div>

                    <?php if (!empty($model->id)) { ?>
                        <?= $form->field($flightModelDeparture, "[{$i}]tour_id")->hiddenInput(['class' => 'departure_tour_id'])->label(false) ?>
                    <?php } ?>
                    <?= $form->field($flightModelDeparture, "[{$i}]type")->hiddenInput(['class' => 'departure_type'])->label(false) ?>

                    <div class="pull-right">
                        <?= Html::button('-', ['class' => 'btn btn-danger remove-flight-departure-item']) ?>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
</div>

<?php DynamicFormWidget::end() ?>

<?php
$type = TourFlight::TYPE_DEPARTURE;
$this->registerJs(<<<JS
    $(".form_wrapper_flight_departure").on('afterInsert', function(e, item) {
        $(item).find(".departure_tour_id").val('$model->id');
        $(item).find(".departure_type").val('$type');
    });

    $(document).on('input', '.departure-date', function() {
        var selectedDate = new Date($(this).val());
        var currentDate = new Date();
        
        if (selectedDate < currentDate && selectedDate.toDateString() !== currentDate.toDateString()) {
            $(this).val('');
        }
    });
JS
    , \yii\web\View::POS_END);
?>
