<?php

use common\models\Tour;
use kidzen\dynamicform\DynamicFormWidget;
use yii\widgets\ActiveForm;

/* @var $tourAccommodations common\models\TourAccommodation[] */
/* @var $form ActiveForm */
/* @var $tourModel Tour */
?>

<div class="tab-pane fade" id="prog" role="tabpanel">
    <?php DynamicFormWidget::begin([
        'widgetContainer' => 'form_wrapper_accommodation', // required: only alphanumeric characters plus "_" [A-Za-z0-9_]
        'widgetBody' => '.accommodation-body', // required: css class selector
        'widgetItem' => '.accommodation-item', // required: css class
        'min' => 0, // 0 or 1 (default 1)
        'insertButton' => '.add-accommodation-item', // css class
        'deleteButton' => '.remove-accommodation-item', // css class
        'model' => $tourAccommodations[0],
        'formId' => 'tour-form',
        'formFields' => [
            'city',
            'name',
            'check_in',
            'check_out',
            'meal',
            'type_of_room',
        ],
    ]); ?>
        <button type="button" class="add-accommodation-item btn btn-light px-5" style="
                                                                    margin-bottom: 12px;
                                                                    margin-left: auto;
                                                                    display: block;
                                                                "><i class="bx bx-bookmark mr-1"></i>Добавить</button>

        <div class="accommodation-body mb-3">
            <?php foreach ($tourAccommodations as $i => $tourAccommodation): ?>
                <div class="accommodation-item" style="border-left: 4px solid rgb(204 204 204 / 35%);padding: 12px;">
                    <div class="row g-3">
                        <div class="col-md-4">
                            <div class="mb-3">
                                <?= $form->field($tourAccommodation, "[{$i}]city", [
                                    'labelOptions' => ['class' => 'form-label'],
                                ])->textInput([
                                    'class' => 'result form-control',
                                    'autofocus' => true,
                                    'placeholder' => 'Указать',
                                ])->label('Город') ?>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="mb-3">
                                <?= $form->field($tourAccommodation, "[{$i}]check_in", [
                                    'labelOptions' => ['class' => 'form-label'],
                                ])->textInput([
                                    'class' => 'result form-control dataMaterialDatePicker',
                                    'autofocus' => true,
                                    'placeholder' => 'Указать',
                                ])->label('Регистрация') ?>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="mb-3">
                                <?= $form->field($tourAccommodation, "[{$i}]meal", [
                                    'labelOptions' => ['class' => 'form-label'],
                                ])->textInput([
                                    'class' => 'result form-control',
                                    'autofocus' => true,
                                    'placeholder' => 'Указать',
                                ])->label('Питание') ?>
                            </div>
                        </div>
                    </div>
                    <div class="row g-3">
                        <div class="col-md-4">
                            <div class="mb-3">
                                <?= $form->field($tourAccommodation, "[{$i}]name", [
                                    'labelOptions' => ['class' => 'form-label'],
                                ])->textInput([
                                    'class' => 'result form-control',
                                    'autofocus' => true,
                                    'placeholder' => 'Указать',
                                ])->label('Гостиница') ?>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="mb-3">
                                <?= $form->field($tourAccommodation, "[{$i}]check_out", [
                                    'labelOptions' => ['class' => 'form-label'],
                                ])->textInput([
                                    'class' => 'result form-control dataMaterialDatePicker',
                                    'autofocus' => true,
                                    'placeholder' => 'Указать',
                                ])->label('Дата выезда') ?>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="mb-3">
                                <?= $form->field($tourAccommodation, "[{$i}]type_of_room", [
                                    'labelOptions' => ['class' => 'form-label'],
                                ])->textInput([
                                    'class' => 'result form-control',
                                    'autofocus' => true,
                                    'placeholder' => 'Указать',
                                ])->label('Тип комнаты') ?>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="mb-3">
                                <?= $form->field($tourAccommodation, "[{$i}]note", [
                                    'labelOptions' => ['class' => 'form-label'],
                                ])->textInput([
                                    'class' => 'result form-control',
                                    'autofocus' => true,
                                    'placeholder' => 'Указать',
                                ])->label('Пометка') ?>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <?= $form->field($tourAccommodation, "[{$i}]accommodation", [
                                'labelOptions' => ['class' => 'form-label'],
                            ])->textInput([
                                'class' => 'result form-control',
                                'autofocus' => true,
                                'placeholder' => 'Указать',
                            ])->label('Размещение') ?>
                        </div>
                    </div>

                    <?= $form->field($tourAccommodation, "[{$i}]id")->hiddenInput()->label(false) ?>
                    <?php if (!empty($model->id)) { ?>
                        <?= $form->field($tourAccommodation, "[{$i}]tour_id")->hiddenInput(['class' => 'accommodation_tour_id'])->label(false) ?>
                    <?php } ?>
                    <button
                        type="button"
                        class="remove-accommodation-item btn btn-outline-danger px-5"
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
    $(".form_wrapper_accommodation").on("afterInsert", function(e, item) { 
        $(".tab-content").css("height", "auto");    
        $(item).find("input").val("");
        $(item).find("textarea").val("");
        $(this).find(".accommodation_tour_id").val("'.$tourModel->id.'");
        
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
