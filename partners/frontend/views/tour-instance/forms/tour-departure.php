<?php

use kidzen\dynamicform\DynamicFormWidget;
use yii\widgets\ActiveForm;
use common\models\TourFlight;

/* @var $tourFlightsDeparture common\models\tour_flight\TourFlightDeparture[] */
/* @var $form ActiveForm */
?>

<div class="tab-pane fade show active" id="vulet" role="tabpanel">
    <?php DynamicFormWidget::begin([
        'widgetContainer' => 'form_wrapper_flight_departure', // required: only alphanumeric characters plus "_" [A-Za-z0-9_]
        'widgetBody' => '.flight-departure-body', // required: css class selector
        'widgetItem' => '.flight-departure-item', // required: css class
        'min' => 0, // 0 or 1 (default 1)
        'insertButton' => '.add-flight-departure-item', // css class
        'deleteButton' => '.remove-flight-departure-item', // css class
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

        <button type="button" class="add-flight-departure-item btn btn-light px-5" style="margin-bottom: 12px;margin-left: auto;display: block;">
            <i class="bx bx-bookmark mr-1"></i>
            Добавить
        </button>

        <div class="flight-departure-body">
            <?php foreach ($tourFlightsDeparture as $i => $flightModelDeparture): ?>
                <div class="flight-departure-item" style="border-left: 4px solid rgb(204 204 204 / 35%);padding: 12px; margin-bottom: 25px">
                    <div class="mb-3">
                        <?= $form->field($flightModelDeparture, "[{$i}]date", [
                            'labelOptions' => ['class' => 'form-label'],
                        ])->textInput([
                            'class' => 'result form-control dataMaterialDatePicker',
                            'autofocus' => true,
                            'placeholder' => 'Указать',
                        ])->label('Дата вылета') ?>
                    </div>
                    <div class="mb-3">
                        <div class="">
                            <?= $form->field($flightModelDeparture, "[{$i}]dep_time", [
                                'labelOptions' => ['class' => 'form-label'],
                            ])->textInput([
                                'class' => 'result form-control timeMaterialDatePicker',
                                'autofocus' => true,
                                'placeholder' => 'Указать',
                            ])->label('Время вылета') ?>
                        </div>
                    </div>
                    <div class="mb-3">
                        <?= $form->field($flightModelDeparture, "[{$i}]from", [
                            'labelOptions' => ['class' => 'form-label'],
                        ])->textInput([
                            'class' => 'result form-control',
                            'autofocus' => true,
                            'placeholder' => 'Указать',
                        ])->label('Откуда') ?>
                    </div>
                    <br>
                    <div class="mb-3">
                        <?= $form->field($flightModelDeparture, "[{$i}]date_to", [
                            'labelOptions' => ['class' => 'form-label'],
                        ])->textInput([
                            'class' => 'result form-control dataMaterialDatePicker',
                            'autofocus' => true,
                            'placeholder' => 'Указать',
                        ])->label('Дата прилета') ?>
                    </div>
                    <div class="mb-3">
                        <?= $form->field($flightModelDeparture, "[{$i}]arr_time", [
                            'labelOptions' => ['class' => 'form-label'],
                        ])->textInput([
                            'class' => 'result form-control timeMaterialDatePicker',
                            'autofocus' => true,
                            'placeholder' => 'Указать',
                        ])->label('Время прилета') ?>
                    </div>
                    <div class="mb-3">
                        <?= $form->field($flightModelDeparture, "[{$i}]to", [
                            'labelOptions' => ['class' => 'form-label'],
                        ])->textInput([
                            'class' => 'result form-control',
                            'autofocus' => true,
                            'placeholder' => 'Указать',
                        ])->label('Куда') ?>
                    </div>
                    <div class="mb-3">
                        <?= $form->field($flightModelDeparture, "[{$i}]number", [
                            'labelOptions' => ['class' => 'form-label'],
                        ])->textInput([
                            'class' => 'result form-control',
                            'autofocus' => true,
                            'placeholder' => 'Указать',
                        ])->label('Номер рейса') ?>
                    </div>

                    <?= $form->field($flightModelDeparture, "[{$i}]type")->hiddenInput(['class' => 'departure_type'])->label(false) ?>
                    <?php if (!empty($model->id)) { ?>
                        <?= $form->field($flightModelDeparture, "[{$i}]tour_id")->hiddenInput(['class' => 'departure_tour_id'])->label(false) ?>
                    <?php } ?>
                    <button
                            type="button"
                            class="remove-flight-departure-item btn btn-outline-danger px-5"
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
    $(".form_wrapper_flight_departure").on("afterInsert", function(e, item) {      
        $(".tab-content").css("height", "auto");    
        $(item).find("input").val("");
        $(item).find("textarea").val("");
        $(this).find(".departure_type").val("'.TourFlight::TYPE_DEPARTURE.'");   
        
		$(".dataMaterialDatePicker").bootstrapMaterialDatePicker({
			time: false
		});  		
		
		$(".timeMaterialDatePicker").bootstrapMaterialDatePicker({
			date: false,
            format: "HH:mm"
		});        
    });
    
    $(".nav-item").on("click", function() {
        $(".tab-content").css("height", "auto");   
    });
';
$this->registerJs($js);
?>
