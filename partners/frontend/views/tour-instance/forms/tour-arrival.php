<?php

use kidzen\dynamicform\DynamicFormWidget;
use yii\widgets\ActiveForm;
use common\models\TourFlight;

/* @var $tourFlightsArrival common\models\tour_flight\TourFlightArrival[] */
/* @var $form ActiveForm */
?>

<div class="tab-pane fade" id="prl" role="tabpanel">
    <?php DynamicFormWidget::begin([
        'widgetContainer' => 'form_wrapper_flight_arrival', // required: only alphanumeric characters plus "_" [A-Za-z0-9_]
        'widgetBody' => '.flight-arrival-body', // required: css class selector
        'widgetItem' => '.flight-arrival-item', // required: css class
        'min' => 0, // 0 or 1 (default 1)
        'insertButton' => '.add-flight-arrival-item', // css class
        'deleteButton' => '.remove-flight-arrival-item', // css class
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

        <button type="button" class="add-flight-arrival-item btn btn-light px-5" style="margin-bottom: 12px;margin-left: auto;display: block;">
            <i class="bx bx-bookmark mr-1"></i>Добавить
        </button>

        <div class="flight-arrival-body" style="border-left: 4px solid rgb(204 204 204 / 35%);padding: 12px;">
            <?php foreach ($tourFlightsArrival as $i => $flightModelArrival): ?>
                <div class="flight-arrival-item">
                    <div class="mb-3">
                        <?= $form->field($flightModelArrival, "[{$i}]date", [
                            'labelOptions' => ['class' => 'form-label'],
                        ])->textInput([
                            'class' => 'result form-control dataMaterialDatePicker',
                            'autofocus' => true,
                            'placeholder' => 'Указать',
                        ])->label('Дата вылета') ?>
                    </div>
                    <div class="mb-3">
                        <?= $form->field($flightModelArrival, "[{$i}]dep_time", [
                            'labelOptions' => ['class' => 'form-label'],
                        ])->textInput([
                            'class' => 'result form-control timeMaterialDatePicker',
                            'autofocus' => true,
                            'placeholder' => 'Указать',
                        ])->label('Время вылета') ?>
                    </div>
                    <div class="mb-3">
                        <?= $form->field($flightModelArrival, "[{$i}]from", [
                            'labelOptions' => ['class' => 'form-label'],
                        ])->textInput([
                            'class' => 'result form-control',
                            'autofocus' => true,
                            'placeholder' => 'Указать',
                        ])->label('Откуда') ?>
                    </div>
                    <div class="mb-3">
                        <?= $form->field($flightModelArrival, "[{$i}]date_to", [
                            'labelOptions' => ['class' => 'form-label'],
                        ])->textInput([
                            'class' => 'result form-control dataMaterialDatePicker',
                            'autofocus' => true,
                            'placeholder' => 'Указать',
                        ])->label('Дата прилета') ?>
                    </div>
                    <div class="mb-3">
                        <?= $form->field($flightModelArrival, "[{$i}]arr_time", [
                            'labelOptions' => ['class' => 'form-label'],
                        ])->textInput([
                            'class' => 'result form-control timeMaterialDatePicker',
                            'autofocus' => true,
                            'placeholder' => 'Указать',
                        ])->label('Время прилета') ?>
                    </div>
                    <div class="mb-3">
                        <?= $form->field($flightModelArrival, "[{$i}]to", [
                            'labelOptions' => ['class' => 'form-label'],
                        ])->textInput([
                            'class' => 'result form-control',
                            'autofocus' => true,
                            'placeholder' => 'Указать',
                        ])->label('Куда') ?>
                    </div>
                    <div class="mb-3">
                        <?= $form->field($flightModelArrival, "[{$i}]number", [
                            'labelOptions' => ['class' => 'form-label'],
                        ])->textInput([
                            'class' => 'result form-control',
                            'autofocus' => true,
                            'placeholder' => 'Указать',
                        ])->label('Номер рейса') ?>
                    </div>

                    <?= $form->field($flightModelArrival, "[{$i}]type")->hiddenInput(['class' => 'arrival_type'])->label(false) ?>
                    <?php if (!empty($model->id)) { ?>
                        <?= $form->field($flightModelArrival, "[{$i}]tour_id")->hiddenInput(['class' => 'arrival_tour_id'])->label(false) ?>
                    <?php } ?>
                    <button
                        type="button"
                        class="remove-flight-arrival-item btn btn-outline-danger px-5"
                        style="padding: 5px; padding-right: 5px!important; padding-left: 5px!important; width: 132px; color: #fff;"
                    >
                        Удалить
                    </button>
                </div>
            <?php endforeach; ?>
        </div>

    <?php DynamicFormWidget::end() ?>
</div>

<?php
$js = '
    $(".form_wrapper_flight_arrival").on("afterInsert", function(e, item) { 
        $(".tab-content").css("height", "auto");    
        $(item).find("input").val("");
        $(item).find("textarea").val("");
        $(this).find(".arrival_type").val("'.TourFlight::TYPE_ARRIVAL.'");
        
		$(".dataMaterialDatePicker").bootstrapMaterialDatePicker({
			time: false
		});  		
		
		$(".timeMaterialDatePicker").bootstrapMaterialDatePicker({
			date: false,
            format: "HH:mm"
		});        
    });
';
$this->registerJs($js);
?>
