<?php

use wbraganca\dynamicform\DynamicFormWidget;
use yii\helpers\Html;

/* @var $model common\models\TourCore */
/* @var $form kartik\form\ActiveForm */
/* @var $tourCoreServices common\models\tour\TourCoreServices[] */
?>


<div class="row">
    <div class="col-lg-12">
        <?php DynamicFormWidget::begin([
            'widgetContainer' => 'form_wrapper_tour_core_services',
            'widgetBody' => '.tour_services-body',
            'widgetItem' => '.tour_service-item',
            'min' => 0,
            'insertButton' => '.add-tour_service-item',
            'deleteButton' => '.remove-tour_service-item',
            'model' => $tourCoreServices[0],
            'formId' => 'tour-form',
            'formFields' => [
                'title',
                'tour_core_id',
            ],
        ]); ?>
        <div class="panel panel-default">
            <div class="panel-heading">
                Услуги
                <div class="pull-right">
                    <div class="btn btn-xs btn-success add-tour_service-item">+</div>
                </div>
            </div>
            <div class="panel-body tour_services-body">
                <?php foreach ($tourCoreServices as $i => $item): ?>
                    <div class="col-lg-6 tour_service-item">
                        <?= $form->field($item, "[{$i}]title")->textInput(['maxlength' => true]) ?>

                        <?= $form->field($item, "[{$i}]id")->hiddenInput()->label(false) ?>
                        <?php if (!empty($model->id)) { ?>
                            <?= $form->field($item, "[{$i}]tour_core_id")->hiddenInput(['class' => 'tour_core_services_tour_core_id'])->label(false) ?>
                        <?php } ?>
                        <div class="pull-right">
                            <?= Html::button('-', ['class' => 'btn btn-danger remove-tour_service-item']) ?>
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
    $(".form_wrapper_tour_core_services").on("afterInsert", function(e, item) {        
        $(this).find(".tour_core_services_tour_core_id").val("'.$model->id.'");       
    });
';
$this->registerJs($js);
?>