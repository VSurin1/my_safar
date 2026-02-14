<?php

use common\models\TourCoreTypeRooms;
use wbraganca\dynamicform\DynamicFormWidget;

/* @var $tourCoreTypeRooms common\models\TourCoreTypeRooms[] */
/* @var $form yii\widgets\ActiveForm */
/* @var $model common\models\TourCore */
?>

<?php DynamicFormWidget::begin([
    'widgetContainer' => 'form_wrapper_tour_core_type_rooms',
    'widgetBody' => '.tour-core-type-rooms-body',
    'widgetItem' => '.tour-core-type-rooms-item',
    'min' => 1,
    'insertButton' => '.add-tour-core-type-rooms-item',
    'deleteButton' => '.remove-tour-core-type-rooms-item',
    'model' => $tourCoreTypeRooms[0],
    'formId' => 'tour-form',
    'formFields' => [
        'room_id',
        'price',
    ],
]); ?>

<div class="panel panel-default">
    <div class="panel-heading">
        <h4>Тип размещения</h4>
        <div class="pull-right">
            <button type="button" class="add-tour-core-type-rooms-item btn btn-success btn-xs">+</button>
        </div>
    </div>
    <div class="panel-body tour-core-type-rooms-body">
        <?php foreach ($tourCoreTypeRooms as $i => $tourCoreTypeRoom): ?>
            <div class="tour-core-type-rooms-item panel panel-default">
                <div class="panel-body">
                    <div class="row">
                        <div class="col-sm-6">
                            <?= $form->field($tourCoreTypeRoom, "[{$i}]room_id")->dropDownList(
                                TourCoreTypeRooms::getRoomTypes(),
                                ['prompt' => 'Выберите тип размещения']
                            ) ?>
                        </div>
                        <div class="col-sm-4">
                            <?= $form->field($tourCoreTypeRoom, "[{$i}]price")->textInput(['type' => 'number', 'step' => '0.01']) ?>
                            <?php if (!$tourCoreTypeRoom->isNewRecord): ?>
                                <?= $form->field($tourCoreTypeRoom, "[{$i}]id")->hiddenInput()->label(false) ?>
                            <?php endif; ?>
                        </div>
                        <div class="col-sm-2 text-right">
                            <button type="button" class="remove-tour-core-type-rooms-item btn btn-danger btn-xs">-</button>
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
    $(".form_wrapper_tour_core_type_rooms").on("afterInsert", function(e, item) {        
        $(item).find("input[name*=\"[id]\"]").remove();                
    });
';
$this->registerJs($js);
?>
