<?php

use backend\assets\TourAsset;
use wbraganca\dynamicform\DynamicFormWidget;
use yii\bootstrap\Html;
use common\models\TourFlight;
use kartik\time\TimePicker;

/* @var $this yii\web\View */
/* @var $tourFlightsArrival common\models\tour_flight\TourFlightArrival[] */
/* @var $form kartik\form\ActiveForm */
/* @var $model common\models\Tour */

TourAsset::register($this);
?>

<?php DynamicFormWidget::begin([
    'widgetContainer' => 'form_wrapper_flight_arrival',
    'widgetBody' => '.flight-arrival-body',
    'widgetItem' => '.flight-arrival-item',
    'min' => 0,
    'insertButton' => '.add-flight-arrival-item',
    'deleteButton' => '.remove-flight-arrival-item',
    'model' => $tourFlightsArrival[0],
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
            Прилет
            <div class="pull-right">
                <div class="btn btn-xs btn-success add-flight-arrival-item">+</div>
            </div>
        </div>
        <div class="panel-body flight-arrival-body">
            <?php foreach ($tourFlightsArrival as $i => $flightModelArrival): ?>
                <div class="row flight-arrival-item">
                    <div class="col-lg-12">
                        <div class="row">
                            <div class="col-lg-4">
                                <?= $form->field($flightModelArrival, "[{$i}]date")->textInput(['type' => 'date']) ?>
                                <?= $form->field($flightModelArrival, "[{$i}]date_to")->textInput(['type' => 'date']) ?>
                            </div>
                            <div class="col-lg-4">
                                <?= $form->field($flightModelArrival, "[{$i}]from")->textInput(['type' => 'text', 'maxlength' => true]) ?>
                                <?= $form->field($flightModelArrival, "[{$i}]to")->textInput(['type' => 'text', 'maxlength' => true]) ?>
                            </div>
                            <div class="col-lg-4">
                                <?= $form->field($flightModelArrival, "[{$i}]dep_time")->widget(TimePicker::class, [
                                    'pluginOptions' => [
                                        'autoclose' => true,
                                        'showMeridian' => false,
                                        'minuteStep' => 1,
                                        'secondStep' => 5,
                                    ],
                                ]) ?>

                                <?= $form->field($flightModelArrival, "[{$i}]arr_time")->widget(TimePicker::class, [
                                    'pluginOptions' => [
                                        'autoclose' => true,
                                        'showMeridian' => false,
                                        'minuteStep' => 1,
                                        'secondStep' => 5,
                                    ],
                                ]) ?>
                            </div>
                            <div class="col-lg-4">
                                <?= $form->field($flightModelArrival, "[{$i}]number")->textInput(['type' => 'text', 'maxlength' => true]) ?>
                            </div>
                        </div>

                        <?= $form->field($flightModelArrival, "[{$i}]id")->hiddenInput(['class' => 'arrival_id'])->label(false) ?>
                        <?php if (!empty($model->id)) { ?>
                            <?= $form->field($flightModelArrival, "[{$i}]tour_id")->hiddenInput(['class' => 'arrival_tour_id'])->label(false) ?>
                        <?php } ?>
                        <?= $form->field($flightModelArrival, "[{$i}]type")->hiddenInput(['class' => 'arrival_type'])->label(false) ?>
                        <div class="pull-right">
                            <?= Html::button('-', ['class' => 'btn btn-danger remove-flight-arrival-item']) ?>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
<?php DynamicFormWidget::end() ?>


<?php
$type = TourFlight::TYPE_ARRIVAL;
$this->registerJs(<<<JS
    $(".form_wrapper_flight_arrival").on('afterInsert', function(e, item) {
        $(item).find(".arrival_tour_id").val('$model->id');
        $(item).find(".arrival_type").val('$type');
        $(item).find(".arrival_id").remove();
    });
JS
    , \yii\web\View::POS_END);
?>

