<?php

use kidzen\dynamicform\DynamicFormWidget;
use common\models\City;
use common\models\tour\TourAirline;

/* @var $form yii\widgets\ActiveForm */
/* @var $model common\models\Tour */
/* @var $tourAirline common\models\tour\TourAirline[] */
/* @var $tourBasketInfoVoyage common\models\tour\TourBasketInfoVoyage[] */
?>

<div class="tab-pane show active" id="otppr" role="tabpanel">
    <?php DynamicFormWidget::begin([
        'widgetContainer' => 'form_wrapper_tour_airline', // required: only alphanumeric characters plus "_" [A-Za-z0-9_]
        'widgetBody' => '.tour-airline-body', // required: css class selector
        'widgetItem' => '.tour-airline-item', // required: css class
        'min' => 0, // 0 or 1 (default 1)
        'insertButton' => '.add-tour-airline-item', // css class
        'deleteButton' => '.remove-tour-airline-item', // css class
        'model' => $tourAirline[0],
        'formId' => 'tour-form',
        'formFields' => [
            'flight_name',
            'time_departure',
        ],
    ]); ?>

        <button type="button" class="add-tour-airline-item btn btn-light px-5 mt-5" style="margin-bottom: 12px;margin-left: auto;display: block;">
            <i class="bx bx-bookmark mr-1"></i>
            Добавить
        </button>

        <div class="tour-airline-body" style="border-left: 4px solid rgb(204 204 204 / 35%);padding: 12px; margin: 20px; 0;">
            <?php foreach ($tourAirline as $i => $item): ?>
                <div class="tour-airline-item mb-4">
                    <div class="row g-3">
                        <div class="col-md-4">
                            <?= $form->field($item, "[{$i}]time_departure", [
                                'labelOptions' => ['class' => 'form-label'],
                            ])->textInput([
                                'class' => 'result form-control timeMaterialDatePicker_tour-airline',
                                'autofocus' => true,
                                'placeholder' => 'Указать',
                            ])->label('Время отправления') ?>
                        </div>
                        <div class="col-md-4">
                            <?= $form->field($item, "[{$i}]time_arrival", [
                                'labelOptions' => ['class' => 'form-label'],
                            ])->textInput([
                                'class' => 'result form-control timeMaterialDatePicker_tour-airline',
                                'autofocus' => true,
                                'placeholder' => 'Указать',
                            ])->label('Время прибытия') ?>
                        </div>
                        <div class="col-md-4">
                            <div class="mb-3">
                                <?= $form->field($item, "[{$i}]city_from")->dropDownList(
                                    City::getArrayForDropdown(),
                                    ['prompt' => 'Выберете город...']
                                )->label('Город отправления'); ?>
                            </div>
                        </div>
                    </div>
                    <br>
                    <div class="row g-3">
                        <div class="col-md-4">
                            <div class="mb-3">
                                <?= $form->field($item, "[{$i}]city_to")->dropDownList(
                                    City::getArrayForDropdown(),
                                    ['prompt' => 'Выберете город...']
                                )->label('Город прибытия'); ?>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="mb-3">
                                <?= $form->field($item, "[{$i}]flight_name", [
                                    'labelOptions' => ['class' => 'form-label'],
                                ])->textInput([
                                    'class' => 'result form-control',
                                    'autofocus' => true,
                                    'placeholder' => 'Указать',
                                ])->label('Рейс') ?>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="mb-3">
                                <?= $form->field($item, "[{$i}]company_name", [
                                    'labelOptions' => ['class' => 'form-label'],
                                ])->textInput([
                                    'class' => 'result form-control',
                                    'autofocus' => true,
                                    'placeholder' => 'Указать',
                                ])->label('Название авиакомании') ?>
                            </div>
                        </div>
                    </div>
                    <div class="row g-3">
                        <div class="col-lg-4">
                            <?= $form->field($item, "[{$i}]class")->dropDownList(
                                TourAirline::getClasses(),
                                ['prompt' => 'Выберете Класс...', 'class' => 'form-control', 'id' => "class_{$i}"]
                            )->label('Класс'); ?>
                        </div>

                        <div class="col-lg-4">
                            <?= $form->field($item, "[{$i}]time_of_travel")->textInput(['type' => 'text']) ?>
                        </div>

                        <div class="col-lg-4">
                            <?= $form->field($item, "[{$i}]weight")->textInput(['type' => 'number']) ?>
                        </div>
                    </div>

                    <?= $form->field($item, "[{$i}]id")->hiddenInput()->label(false) ?>
                    <?php if (!empty($model->id)) { ?>
                        <?= $form->field($item, "[{$i}]tour_id")->hiddenInput(['class' => 'tour_airline_tour_id'])->label(false) ?>
                    <?php } ?>
                    <button
                        type="button"
                        class="remove-tour-airline-item btn btn-outline-danger px-5"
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
    $(".form_wrapper_tour_airline").on("afterInsert", function(e, item) {
        $(".tab-content").css("height", "auto");    
        $(item).find("input").val("");
        $(item).find("textarea").val("");    
        $(this).find(".tour_airline_tour_id").val("'.$model->id.'");         
        
		$(".timeMaterialDatePicker_tour-airline").bootstrapMaterialDatePicker({
            format: "YYYY-MM-DD HH:mm"
		});                                
    });
    
    $(".timeMaterialDatePicker_tour-airline").bootstrapMaterialDatePicker({
        format: "YYYY-MM-DD HH:mm"
    });      
';
$this->registerJs($js);
?>
