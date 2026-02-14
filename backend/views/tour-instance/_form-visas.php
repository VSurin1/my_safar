<?php

use common\models\Tour;
use wbraganca\dynamicform\DynamicFormWidget;

/* @var $tourVisas common\models\tour\TourVisa[] */
/* @var $form yii\widgets\ActiveForm */
/* @var $model common\models\Tour */
?>

<?php DynamicFormWidget::begin([
    'widgetContainer' => 'form_wrapper_tour_visa',
    'widgetBody' => '.tour-visa-body',
    'widgetItem' => '.tour-visa-item',
    'min' => 1,
    'insertButton' => '.add-tour-visa-item',
    'deleteButton' => '.remove-tour-visa-item',
    'model' => $tourVisas[0],
    'formId' => 'tour-form',
    'formFields' => [
        'tour_id',
        'visa_id',
        'visa_price',
    ],
]); ?>

<div class="panel panel-default">
    <div class="panel-heading">
        <h4>Виза</h4>
        <div class="pull-right">
            <button type="button" class="add-tour-visa-item btn btn-success btn-xs">+</button>
        </div>
    </div>
    <div class="panel-body tour-visa-body">
        <?php foreach ($tourVisas as $i => $tourVisa): ?>
            <div class="tour-visa-item panel panel-default">
                <div class="panel-body">
                    <div class="row">
                        <div class="col-sm-6">
                            <?= $form->field($tourVisa, "[{$i}]visa_id")->dropDownList(
                                Tour::getVisaArrayForDropdown(),
                                ['prompt' => 'Выберите визу']
                            ) ?>
                        </div>
                        <div class="col-sm-4">
                            <?= $form->field($tourVisa, "[{$i}]visa_price")->textInput(['type' => 'number']) ?>

                            <?= $form->field($model, "[{$i}]id")->hiddenInput(['class' => 'tour_visa_id'])->label(false) ?>
                            <?php if (!empty($model->id)) { ?>
                                <?= $form->field($tourVisa, "[{$i}]tour_id")->hiddenInput(['class' => 'tour_visa_tour_id'])->label(false) ?>
                            <?php } ?>
                        </div>
                        <div class="col-sm-2 text-right">
                            <button type="button" class="remove-tour-visa-item btn btn-danger btn-xs">-</button>
                        </div>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
</div>

<?php DynamicFormWidget::end(); ?>

<?php
$js = '
    $(".form_wrapper_tour_visa").on("afterInsert", function(e, item) {        
        $(this).find(".tour_visa_tour_id").val("'.$model->id.'");    
        $(item).find(".tour_visa_id").remove();                
    });
';
$this->registerJs($js);
?>