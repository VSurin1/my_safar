<?php

use wbraganca\dynamicform\DynamicFormWidget;
use common\models\tour\TourBasketInfoAdditionally;
use yii\helpers\Html;

/* @var $this yii\web\View */
/* @var $tourBasketInfoAdditionally TourBasketInfoAdditionally[] */
/* @var $form kartik\form\ActiveForm */
/* @var $model common\models\Tour */
?>

<?php DynamicFormWidget::begin([
    'widgetContainer' => 'form_wrapper_tour_basket_info_additionally',
    'widgetBody' => '.tour_basket_info_additionally-body',
    'widgetItem' => '.tour_basket_info_additionally-item',
    'min' => 0,
    'limit' => 5,
    'insertButton' => '.add-tour_basket_info_additionally-item',
    'deleteButton' => '.remove-tour_basket_info_additionally-item',
    'model' => $tourBasketInfoAdditionally[0],
    'formId' => 'tour-form',
    'formFields' => [
        'flight_name',
        'time_departure',
    ],
]); ?>
<div class="panel-default">
    <div class="panel-heading">
        Дополнительно
        <div class="pull-right">
            <div class="btn btn-xs btn-success add-tour_basket_info_additionally-item">+</div>
        </div>
    </div>
    <div class="panel-body tour_basket_info_additionally-body">
        <?php foreach ($tourBasketInfoAdditionally as $i => $item): ?>
            <div class="row tour_basket_info_additionally-item">
                <div class="col-lg-12">
                    <div class="row">
                        <div class="col-lg-12">
                            <?= $form->field($item, "[{$i}]title")->textInput(['type' => 'text']) ?>
                        </div>
                    </div>

                    <?= $form->field($item, "[{$i}]id")->hiddenInput()->label(false) ?>
                    <?php if (!empty($model->id)) { ?>
                        <?= $form->field($item, "[{$i}]tour_id")->hiddenInput(['class' => 'tour_basket_info_additionally_tour_id'])->label(false) ?>
                    <?php } ?>
                    <?= $form->field($item, "[{$i}]type")->hiddenInput(['class' => 'tour_basket_info_additionally_type'])->label(false) ?>
                    <div class="pull-right">
                        <?= Html::button('-', ['class' => 'btn btn-danger remove-tour_basket_info_additionally-item']) ?>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
</div>
<?php DynamicFormWidget::end() ?>

<?php
$type = TourBasketInfoAdditionally::TYPE_ADDITIONALLY;
$this->registerJs(<<<JS
    $(".form_wrapper_tour_basket_info_additionally").on('afterInsert', function(e, item) {
        $(item).find(".tour_basket_info_additionally_tour_id").val('$model->id');
        $(item).find(".tour_basket_info_additionally_type").val('$type');
    });
JS
    , \yii\web\View::POS_END);
?>
