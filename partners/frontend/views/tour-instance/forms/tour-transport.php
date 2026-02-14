<?php

use common\models\Tour;
use kidzen\dynamicform\DynamicFormWidget;
use yii\widgets\ActiveForm;

/* @var $tourTransports common\models\TourTransport[] */
/* @var $form ActiveForm */
/* @var $tourModel Tour */
?>

<div class="tab-pane fade" id="tra" role="tabpanel">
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

        <button type="button" class="add-transport-item btn btn-light px-5" style="margin-bottom: 12px;margin-left: auto;display: block;">
            <i class="bx bx-bookmark mr-1"></i>
            Добавить
        </button>

        <div class="transport-body">
            <?php foreach ($tourTransports as $i => $tourTransport): ?>
                <div class="transport-item" style="border-left: 4px solid rgb(204 204 204 / 35%);padding: 12px; margin-bottom: 25px">
                    <div class="row g-3">
                        <div class="col-md-4">
                            <div class="mb-3">
                                <?= $form->field($tourTransport, "[{$i}]from", [
                                    'labelOptions' => ['class' => 'form-label'],
                                ])->textInput([
                                    'class' => 'result form-control',
                                    'autofocus' => true,
                                    'placeholder' => 'Указать',
                                ])->label('Отправление') ?>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="mb-3">
                                <?= $form->field($tourTransport, "[{$i}]date_time", [
                                    'labelOptions' => ['class' => 'form-label'],
                                ])->textInput([
                                    'class' => 'result form-control transportDataMaterialDatePicker',
                                    'autofocus' => true,
                                    'placeholder' => 'Указать',
                                ])->label('Время и дата') ?>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="mb-3">
                                <?= $form->field($tourTransport, "[{$i}]bus", [
                                    'labelOptions' => ['class' => 'form-label'],
                                ])->textInput([
                                    'class' => 'result form-control',
                                    'autofocus' => true,
                                    'placeholder' => 'Указать',
                                ])->label('Трансфер') ?>
                            </div>
                        </div>
                    </div>
                    <div class="row g-3">
                        <div class="col-md-4">
                            <div class="mb-3">
                                <?= $form->field($tourTransport, "[{$i}]to", [
                                    'labelOptions' => ['class' => 'form-label'],
                                ])->textInput([
                                    'class' => 'result form-control',
                                    'autofocus' => true,
                                    'placeholder' => 'Указать',
                                ])->label('Прибытие') ?>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="mb-3">
                                <?= $form->field($tourTransport, "[{$i}]flight_number", [
                                    'labelOptions' => ['class' => 'form-label'],
                                ])->textInput([
                                    'class' => 'result form-control',
                                    'autofocus' => true,
                                    'placeholder' => 'Указать',
                                ])->label('Номер рейса') ?>
                            </div>
                        </div>
                    </div>

                    <?= $form->field($tourTransport, "[{$i}]id")->hiddenInput()->label(false) ?>
                    <?php if (!empty($model->id)) { ?>
                        <?= $form->field($tourTransport, "[{$i}]tour_id")->hiddenInput(['class' => 'transport_tour_id'])->label(false) ?>
                    <?php } ?>
                    <button
                        type="button"
                        class="remove-transport-item btn btn-outline-danger px-5"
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
    $(".form_wrapper_transport").on("afterInsert", function(e, item) {      
        $(".tab-content").css("height", "auto");    
        $(item).find("input").val("");
        $(item).find("textarea").val("");
        $(this).find(".transport_tour_id").val("'.$tourModel->id.'");         
        
        $(".transportDataMaterialDatePicker").bootstrapMaterialDatePicker({
            format: "YYYY-MM-DD HH:mm"
        });         		      
    });
    
    $(".transportDataMaterialDatePicker").bootstrapMaterialDatePicker({
        format: "YYYY-MM-DD HH:mm"
    }); 
';
$this->registerJs($js);
?>