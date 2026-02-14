<?php

use wbraganca\dynamicform\DynamicFormWidget;
use yii\helpers\Html;

/* @var $aviaDirectionServices common\models\avia\AviaDirectionService[] */
/* @var $model common\models\avia\AviaDirection */
/* @var $form yii\widgets\ActiveForm */
?>

<div class="row">
    <div class="col-lg-12">
        <?php DynamicFormWidget::begin([
            'widgetContainer' => 'form_wrapper_avia_direction_services',
            'widgetBody' => '.avia_direction_services-body',
            'widgetItem' => '.avia_direction_service-item',
            'min' => 0,
            'insertButton' => '.add-avia_direction_service-item',
            'deleteButton' => '.remove-avia_direction_service-item',
            'model' => $aviaDirectionServices[0],
            'formId' => 'avia-direction-form',
            'formFields' => [
                'name',
                'avia_direction_id',
            ],
        ]); ?>
        <div class="panel panel-default">
            <div class="panel-heading">
                Услуги
                <div class="pull-right">
                    <div class="btn btn-xs btn-success add-avia_direction_service-item">+</div>
                </div>
            </div>
            <div class="panel-body avia_direction_services-body">
                <?php foreach ($aviaDirectionServices as $i => $item): ?>
                    <div class="col-lg-6 avia_direction_service-item">
                        <?= $form->field($item, "[{$i}]name")->textInput(['maxlength' => true]) ?>

                        <?= $form->field($item, "[{$i}]id")->hiddenInput()->label(false) ?>
                        <?php if (!empty($model->id)) { ?>
                            <?= $form->field($item, "[{$i}]avia_direction_id")->hiddenInput(['class' => 'avia_direction_id'])->label(false) ?>
                        <?php } ?>
                        <div class="pull-right">
                            <?= Html::button('-', ['class' => 'btn btn-danger remove-avia_direction_service-item']) ?>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
        <?php DynamicFormWidget::end() ?>
    </div>
</div>

<?php
$js = '
    $(".form_wrapper_avia_direction_services").on("afterInsert", function(e, item) {        
        $(this).find(".avia_direction_id").val("'.$model->id.'");       
    });
';
$this->registerJs($js);
?>