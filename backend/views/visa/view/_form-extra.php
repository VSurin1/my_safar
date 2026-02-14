<?php

use yii\bootstrap\Html;
use common\models\visa\VisaViewInfo;
use kidzen\dynamicform\DynamicFormWidget;

/* @var $this yii\web\View */
/* @var $visaViewInfoExtra VisaViewInfo[] */
/* @var $form kartik\form\ActiveForm */
/* @var $model common\models\visa\VisaView */
?>

<?php DynamicFormWidget::begin([
    'widgetContainer' => 'form_wrapper_visa_view_info_extra', // required: only alphanumeric characters plus "_" [A-Za-z0-9_]
    'widgetBody' => '.visa_view_info_extra-body', // required: css class selector
    'widgetItem' => '.visa_view_info_extra-item', // required: css class
    'min' => 0, // 0 or 1 (default 1)
    'limit' => 2,
    'insertButton' => '.add-visa_view_info_extra-item', // css class
    'deleteButton' => '.remove-visa_view_info_extra-item', // css class
    'model' => $visaViewInfoExtra[0],
    'formId' => 'visa-view-form',
    'formFields' => [
        'title',
        'type',
    ],
]); ?>
    <div class="panel-default">
        <div class="panel-heading">
            &nbsp;
            <div class="pull-right">
                <div class="btn btn-xs btn-success add-visa_view_info_extra-item">+</div>
            </div>
        </div>
        <div class="panel-body visa_view_info_extra-body">
            <?php foreach ($visaViewInfoExtra as $i => $item): ?>
                <div class="row visa_view_info_extra-item">
                    <div class="col-lg-12">
                        <div class="row">
                            <div class="col-lg-4">
                                <?= $form->field($item, "[{$i}]title")->textInput(['type' => 'text']) ?>

                                <?php if (!empty($model->id)) { ?>
                                    <?= $form->field($item, "[{$i}]visa_view_id")->hiddenInput(['class' => 'extra_view_id'])->label(false) ?>
                                <?php } ?>
                                <?= $form->field($item, "[{$i}]type")->hiddenInput(['value' => $item::TYPE_EXTRA, 'class' => 'extra_type'])->label(false) ?>
                            </div>
                        </div>

                        <div class="pull-right">
                            <?= Html::button('-', ['class' => 'btn btn-danger remove-visa_view_info_extra-item']) ?>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
<?php DynamicFormWidget::end() ?>

<?php
$js = '
    $(".form_wrapper_visa_view_info_extra").on("afterInsert", function(e, item) {    
        $(this).find(".extra_view_id").val("'.$model->id.'");  
        $(this).find(".extra_type").val("'.VisaViewInfo::TYPE_EXTRA.'");
    });
';
$this->registerJs($js);
?>