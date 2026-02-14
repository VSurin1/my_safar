<?php

use yii\bootstrap\Html;
use common\models\transfer\TransferBasketInfo;
use kidzen\dynamicform\DynamicFormWidget;
use mihaildev\ckeditor\CKEditor;

/* @var $this yii\web\View */
/* @var $transferBasketInfoAdvantages TransferBasketInfo[] */
/* @var $form kartik\form\ActiveForm */
/* @var $model common\models\transfer\Transfer */
?>

<div class="panel panel-default">
    <div class="panel-heading">
        Описание
    </div>
    <div class="panel-body">
        <?= $form->field($model, 'transfer_order_desc')->label(false)->widget(CKEditor::class, [
            'editorOptions' => [
                'preset' => 'custom',
                'toolbarGroups' => [
                    ['name' => 'clipboard', 'groups' => ['mode','undo']],
                    ['name' => 'paragraph', 'groups' => ['templates', 'list', 'indent', 'align']],
                    ['name' => 'basicstyles', 'groups' => ['basicstyles', 'cleanup']],
                    ['name' => 'links'],
                    ['name' => 'others'],
                ],
                'removeButtons' => 'Source,Copy,Cut,Paste,PasteText,PasteFromWord,Smiley,Iframe,Anchor'
            ]
        ]) ?>
    </div>
</div>
<?php DynamicFormWidget::begin([
    'widgetContainer' => 'form_wrapper_transfer_basket_info_advantages', // required: only alphanumeric characters plus "_" [A-Za-z0-9_]
    'widgetBody' => '.transfer_basket_info_advantages-body', // required: css class selector
    'widgetItem' => '.transfer_basket_info_advantages-item', // required: css class
    'min' => 0, // 0 or 1 (default 1)
    'insertButton' => '.add-transfer_basket_info_advantages-item', // css class
    'deleteButton' => '.remove-transfer_basket_info_advantages-item', // css class
    'model' => $transferBasketInfoAdvantages[0],
    'formId' => 'transfer-form',
    'formFields' => [
        'title',
        'type',
    ],
]); ?>
    <div class="panel-default">
        <div class="panel-heading">
            Пункты
            <div class="pull-right">
                <div class="btn btn-xs btn-success add-transfer_basket_info_advantages-item">+</div>
            </div>
        </div>
        <div class="panel-body transfer_basket_info_advantages-body">
            <?php foreach ($transferBasketInfoAdvantages as $i => $item): ?>
                <div class="row transfer_basket_info_advantages-item">
                    <div class="col-lg-12">
                        <div class="row">
                            <div class="col-lg-4">
                                <?= $form->field($item, "[{$i}]title")->textInput(['type' => 'text']) ?>

                                <?php if (!empty($model->id)) { ?>
                                    <?= $form->field($item, "[{$i}]transfer_id")->hiddenInput(['class' => 'advantage_view_id'])->label(false) ?>
                                <?php } ?>
                                <?= $form->field($item, "[{$i}]type")->hiddenInput(['value' => $item::TYPE_ADVANTAGES, 'class' => 'advantage_type'])->label(false) ?>
                            </div>
                        </div>

                        <div class="pull-right">
                            <?= Html::button('-', ['class' => 'btn btn-danger remove-transfer_basket_info_advantages-item']) ?>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
<?php DynamicFormWidget::end() ?>
<div class="panel panel-default">
    <div class="panel-heading">
        Пометка
    </div>
    <div class="panel-body">
        <?= $form->field($model, 'transfer_order_notation')->textarea()->label(false) ?>
    </div>
</div>

<?php
$js = '
    $(".form_wrapper_transfer_basket_info_advantages").on("afterInsert", function(e, item) {      
        $(this).find(".advantage_view_id").val("'.$model->id.'");
        $(this).find(".advantage_type").val("'.TransferBasketInfo::TYPE_ADVANTAGES.'");
    });
';
$this->registerJs($js);
?>