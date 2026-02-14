<?php

use yii\bootstrap\Html;
use common\models\transfer\TransferBasketInfoExtra;
use kidzen\dynamicform\DynamicFormWidget;
use common\models\transfer\TransferBasketInfo;

/* @var $this yii\web\View */
/* @var $transferBasketInfoExtra TransferBasketInfoExtra[] */
/* @var $form kartik\form\ActiveForm */
/* @var $model common\models\transfer\Transfer */
?>

<?php DynamicFormWidget::begin([
    'widgetContainer' => 'form_wrapper_transfer_basket_info_extra', // required: only alphanumeric characters plus "_" [A-Za-z0-9_]
    'widgetBody' => '.transfer_basket_info_extra-body', // required: css class selector
    'widgetItem' => '.transfer_basket_info_extra-item', // required: css class
    'min' => 0, // 0 or 1 (default 1)
    'limit' => 2,
    'insertButton' => '.add-transfer_basket_info_extra-item', // css class
    'deleteButton' => '.remove-transfer_basket_info_extra-item', // css class
    'model' => $transferBasketInfoExtra[0],
    'formId' => 'transfer-form',
    'formFields' => [
        'title',
        'type',
    ],
]); ?>
    <div class="panel-default">
        <div class="panel-heading">
            &nbsp;
            <div class="pull-right">
                <div class="btn btn-xs btn-success add-transfer_basket_info_extra-item">+</div>
            </div>
        </div>
        <div class="panel-body transfer_basket_info_extra-body">
            <?php foreach ($transferBasketInfoExtra as $i => $item): ?>
                <div class="row transfer_basket_info_extra-item">
                    <div class="col-lg-12">
                        <div class="row">
                            <div class="col-lg-4">
                                <?= $form->field($item, "[{$i}]title")->textInput(['type' => 'text']) ?>

                                <?php if (!empty($model->id)) { ?>
                                    <?= $form->field($item, "[{$i}]transfer_id")->hiddenInput(['class' => 'extra_view_id'])->label(false) ?>
                                <?php } ?>
                                <?= $form->field($item, "[{$i}]type")->hiddenInput(['value' => $item::TYPE_EXTRA, 'class' => 'extra_type'])->label(false) ?>
                            </div>
                        </div>

                        <div class="pull-right">
                            <?= Html::button('-', ['class' => 'btn btn-danger remove-transfer_basket_info_extra-item']) ?>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
<?php DynamicFormWidget::end() ?>

<?php
$js = '
    $(".form_wrapper_transfer_basket_info_extra").on("afterInsert", function(e, item) {    
        $(this).find(".extra_view_id").val("'.$model->id.'");  
        $(this).find(".extra_type").val("'.TransferBasketInfo::TYPE_EXTRA.'");
    });
';
$this->registerJs($js);
?>