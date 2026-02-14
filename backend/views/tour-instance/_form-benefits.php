<?php

use kidzen\dynamicform\DynamicFormWidget;
use common\models\tour\TourBasketInfoBenefit;
use common\models\tour\TourBasketInfoFlight;
use yii\helpers\Html;

/* @var $this yii\web\View */
/* @var $tourBasketInfoBenefit TourBasketInfoBenefit[] */
/* @var $tourBasketInfoFlight TourBasketInfoFlight[] */
/* @var $form kartik\form\ActiveForm */
/* @var $model common\models\Tour */

$tourBasketInfoFlight = $tourBasketInfoFlight[0];
?>

<?php DynamicFormWidget::begin([
    'widgetContainer' => 'form_wrapper_tour_basket_info_benefit', // required: only alphanumeric characters plus "_" [A-Za-z0-9_]
    'widgetBody' => '.tour_basket_info_benefit-body', // required: css class selector
    'widgetItem' => '.tour_basket_info_benefit-item', // required: css class
    'min' => 0, // 0 or 1 (default 1)
    'limit' => 3,
    'insertButton' => '.add-tour_basket_info_benefit-item', // css class
    'deleteButton' => '.remove-tour_basket_info_benefit-item', // css class
    'model' => $tourBasketInfoBenefit[0],
    'formId' => 'tour-form',
    'formFields' => [
        'flight_name',
        'time_departure',
    ],
]); ?>
<div class="panel-default">
    <div class="panel-heading">
        Приемущества
        <div class="pull-right">
            <div class="btn btn-xs btn-success add-tour_basket_info_benefit-item">+</div>
        </div>
    </div>
    <div class="panel-body tour_basket_info_benefit-body">
        <div class="row">
            <div class="col-lg-12">
                <div class="row">
                    <div class="col-lg-12">
                        <?= $form->field($tourBasketInfoFlight, "[0]title")->textInput(['type' => 'text'])->label('Перелет') ?>
                        <?= $form->field($tourBasketInfoFlight, "[0]id")->hiddenInput()->label(false) ?>
                        <?php if (!empty($model->id)) { ?>
                            <?= $form->field($tourBasketInfoFlight, "[0]tour_id")->hiddenInput(['value' => $model->id])->label(false) ?>
                        <?php } ?>
                        <?= $form->field($tourBasketInfoFlight, "[0]type")->hiddenInput(['value' => TourBasketInfoFlight::TYPE_FLIGHT])->label(false) ?>
                        <br>
                    </div>
                </div>
            </div>
        </div>

        <?php foreach ($tourBasketInfoBenefit as $i => $item): ?>
            <div class="row tour_basket_info_benefit-item">
                <div class="col-lg-12">
                    <div class="row">
                        <div class="col-lg-12">
                            <?= $form->field($item, "[{$i}]title")->textInput(['type' => 'text']) ?>
                        </div>
                    </div>

                    <?= $form->field($item, "[{$i}]id")->hiddenInput()->label(false) ?>
                    <?php if (!empty($model->id)) { ?>
                        <?= $form->field($item, "[{$i}]tour_id")->hiddenInput(['class' => 'tour_basket_info_benefit_tour_id'])->label(false) ?>
                    <?php } ?>
                    <?= $form->field($item, "[{$i}]type")->hiddenInput(['class' => 'tour_basket_info_benefit_type'])->label(false) ?>
                    <div class="pull-right">
                        <?= Html::button('-', ['class' => 'btn btn-danger remove-tour_basket_info_benefit-item']) ?>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
</div>
<?php DynamicFormWidget::end() ?>

<?php
$js = '
    $(".form_wrapper_tour_basket_info_benefit").on("afterInsert", function(e, item) {
        $(this).find(".tour_basket_info_benefit_tour_id").val("'.$model->id.'");     
        $(this).find(".tour_basket_info_benefit_type").val("'.TourBasketInfoBenefit::TYPE_BENEFIT.'");                                 
    });
';
$this->registerJs($js);
?>
