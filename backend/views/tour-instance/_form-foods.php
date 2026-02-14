<?php

use common\models\Tour;
use wbraganca\dynamicform\DynamicFormWidget;

/* @var $tourFoods common\models\tour\TourFood[] */
/* @var $form yii\widgets\ActiveForm */
/* @var $model common\models\Tour */
?>

<?php DynamicFormWidget::begin([
    'widgetContainer' => 'form_wrapper_tour_food',
    'widgetBody' => '.tour-food-body',
    'widgetItem' => '.tour-food-item',
    'min' => 1,
    'insertButton' => '.add-tour-food-item',
    'deleteButton' => '.remove-tour-food-item',
    'model' => $tourFoods[0],
    'formId' => 'tour-form',
    'formFields' => [
        'tour_id',
        'food_id',
        'food_price',
    ],
]); ?>

<div class="panel panel-default">
    <div class="panel-heading">
        <h4>Питание</h4>
        <div class="pull-right">
            <button type="button" class="add-tour-food-item btn btn-success btn-xs">+</button>
        </div>
    </div>
    <div class="panel-body tour-food-body">
        <?php foreach ($tourFoods as $i => $tourFood): ?>
            <div class="tour-food-item panel panel-default">
                <div class="panel-body">
                    <div class="row">
                        <div class="col-sm-6">
                            <?= $form->field($tourFood, "[{$i}]food_id")->dropDownList(
                                Tour::getFoodArrayForDropdown(),
                                ['prompt' => 'Выберите питание']
                            ) ?>
                        </div>
                        <div class="col-sm-4">
                            <?= $form->field($tourFood, "[{$i}]food_price")->textInput(['type' => 'number']) ?>

                            <?= $form->field($tourFood, "[{$i}]id")->hiddenInput(['class' => 'tour_food_id'])->label(false) ?>
                            <?php if (!empty($model->id)) { ?>
                                <?= $form->field($tourFood, "[{$i}]tour_id")->hiddenInput(['class' => 'tour_food_tour_id'])->label(false) ?>
                            <?php } ?>
                        </div>
                        <div class="col-sm-2 text-right">
                            <button type="button" class="remove-tour-food-item btn btn-danger btn-xs">-</button>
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
    $(".form_wrapper_tour_food").on("afterInsert", function(e, item) {        
        $(this).find(".tour_food_tour_id").val("'.$model->id.'");    
        $(item).find(".tour_food_id").remove();                
    });
';
$this->registerJs($js);
?>