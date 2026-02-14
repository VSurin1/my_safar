<?php

use common\models\TourTransport;
use common\models\Tour;
use backend\assets\TourAsset;
use kidzen\dynamicform\DynamicFormWidget;
use yii\bootstrap\Html;
use yii\web\View;
use kartik\form\ActiveForm;
use kartik\datetime\DateTimePicker;

/* @var $this View */
/* @var $tourTransports TourTransport[] */
/* @var $form ActiveForm */
/* @var $model Tour */

TourAsset::register($this);
?>

<?php DynamicFormWidget::begin([
    'widgetContainer' => 'form_wrapper_transport', // required: only alphanumeric characters plus "_" [A-Za-z0-9_]
    'widgetBody' => '.transport-body', // required: css class selector
    'widgetItem' => '.transport-item', // required: css class
    'min' => 0, // 0 or 1 (default 1)
    'insertButton' => '.add-transport-item', // css class
    'deleteButton' => '.remove-transport-item', // css class
    'model' => $tourTransports[0],
    'formId' => 'tour-form',
    'formFields' => [
        'from',
        'to',
        'date_time',
        'flight_number',
        'bus',
    ],
]); ?>
    <div class="panel-default">
        <div class="panel-heading">
            Трансфер
            <div class="pull-right">
                <div class="btn btn-xs btn-success add-transport-item">+</div>
            </div>
        </div>
        <div class="panel-body transport-body">
            <?php foreach ($tourTransports as $i => $tourTransport): ?>
                <div class="row transport-item">
                    <div class="col-lg-12">
                        <div class="row">
                            <div class="col-lg-4">
                                <?= $form->field($tourTransport, "[{$i}]from")->textInput(['type' => 'text', 'maxlength' => true])->label('Отправление') ?>
                                <?= $form->field($tourTransport, "[{$i}]to")->textInput(['type' => 'text', 'maxlength' => true])->label('Прибытие') ?>
                            </div>
                            <div class="col-lg-4">
                                <?= $form->field($tourTransport, "[{$i}]date_time")->widget(DateTimePicker::className(), [
                                    'pluginOptions' => [
                                        'format' => 'dd.mm.yyyy hh:ii',

                                    ],
                                    'options' => [
                                        'class' => 'widget_time_date_time',
                                        'autocomplete' => 'off',
                                        'value' => (new \DateTime($tourTransport->date_time))->format('d.m.Y H:i'),
                                    ],
                                ])->label('Время и дата') ?>
                                <?= $form->field($tourTransport, "[{$i}]flight_number")->textInput(['type' => 'text', 'maxlength' => true])->label('Номер рейса') ?>
                            </div>
                            <div class="col-lg-4">
                                <?= $form->field($tourTransport, "[{$i}]bus")->textInput(['type' => 'text', 'maxlength' => true])->label('Трансфер') ?>
                                <?= $form->field($tourTransport, "[{$i}]pickup_location")->textInput(['type' => 'text', 'maxlength' => true])->label('Место встречи (трансфера)') ?>
                            </div>
                        </div>

                        <?php if (!empty($model->id)) { ?>
                            <?= $form->field($tourTransport, "[{$i}]tour_id")->hiddenInput(['class' => 'transport_tour_id'])->label(false) ?>
                        <?php } ?>
                        <div class="pull-right">
                            <?= Html::button('-', ['class' => 'btn btn-danger remove-transport-item']) ?>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
<?php DynamicFormWidget::end() ?>

<?php
$js = '
    $(".form_wrapper_transport").on("afterInsert", function(e, item) {
        $(this).find(".transport_tour_id").val("'.$model->id.'");
        
        $(".widget_time_date_time").each(function() {
             $(this).datetimepicker({
                autoclose: "true",
                
                format: "dd.mm.yyyy hh:ii"                           
             });          
        });    
    });
';
$this->registerJs($js);
?>