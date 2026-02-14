<?php

use yii\bootstrap\Html;
use common\models\transfer\TransferBasketInfo;
use common\models\transfer\TransferRouteBasketInfo;
use kidzen\dynamicform\DynamicFormWidget;
use mihaildev\ckeditor\CKEditor;

/* @var $this yii\web\View */
/* @var $transferRouteBasketInfo TransferRouteBasketInfo[] */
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
<?php //DynamicFormWidget::begin([
//    'widgetContainer' => 'form_wrapper_transfer_basket_info_advantages', // required: only alphanumeric characters plus "_" [A-Za-z0-9_]
//    'widgetBody' => '.transfer_basket_info_advantages-body', // required: css class selector
//    'widgetItem' => '.transfer_basket_info_advantages-item', // required: css class
//    'min' => 0, // 0 or 1 (default 1)
//    'insertButton' => '.add-transfer_basket_info_advantages-item', // css class
//    'deleteButton' => '.remove-transfer_basket_info_advantages-item', // css class
//    'model' => $transferRouteBasketInfo[0],
//    'formId' => 'transfer-form',
//    'formFields' => [
//        'title',
//    ],
//]); ?>
<!--    <div class="panel-default">-->
<!--        <div class="panel-heading">-->
<!--            Пункты-->
<!--            <div class="pull-right">-->
<!--                <div class="btn btn-xs btn-success add-transfer_basket_info_advantages-item">+</div>-->
<!--            </div>-->
<!--        </div>-->
<!--        <div class="panel-body transfer_basket_info_advantages-body">-->
<!--            --><?php //foreach ($transferRouteBasketInfo as $i => $item): ?>
<!--                <div class="row transfer_basket_info_advantages-item">-->
<!--                    <div class="col-lg-12">-->
<!--                        <div class="row">-->
<!--                            <div class="col-lg-4">-->
<!--                                --><?php //= $form->field($item, "[{$i}]title")->textInput(['type' => 'text']) ?>
<!---->
<!--                                --><?php //if (!empty($model->id)) { ?>
<!--                                    --><?php //= $form->field($item, "[{$i}]transfer_route_id")->hiddenInput(['class' => 'advantage_view_id'])->label(false) ?>
<!--                                --><?php //} ?>
<!--                            </div>-->
<!--                        </div>-->
<!---->
<!--                        <div class="pull-right">-->
<!--                            --><?php //= Html::button('-', ['class' => 'btn btn-danger remove-transfer_basket_info_advantages-item']) ?>
<!--                        </div>-->
<!--                    </div>-->
<!--                </div>-->
<!--            --><?php //endforeach; ?>
<!--        </div>-->
<!--    </div>-->
<?php //DynamicFormWidget::end() ?>

<?php DynamicFormWidget::begin([
    'widgetContainer' => 'form_wrapper_transfer_route_basket_info', // required: only alphanumeric characters plus "_" [A-Za-z0-9_]
    'widgetBody' => '.transfer_route_basket_info-body', // required: css class selector
    'widgetItem' => '.transfer_route_basket_info-item', // required: css class
    'min' => 0, // 0 or 1 (default 1)
    'insertButton' => '.add-transfer_route_basket_info-item', // css class
    'deleteButton' => '.remove-transfer_route_basket_info-item', // css class
    'model' => $transferRouteBasketInfo[0],
    'formId' => 'transfer-route-form',
    'formFields' => [
        'title',
    ],
]); ?>
    <div class="panel-default">
        <div class="panel-heading">
            Пункты
            <div class="pull-right">
                <div class="btn btn-xs btn-success add-transfer_route_basket_info-item">+</div>
            </div>
        </div>
        <div class="panel-body transfer_route_basket_info-body">
            <?php foreach ($transferRouteBasketInfo as $i => $item): ?>
                <div class="row transfer_route_basket_info-item">
                    <div class="col-lg-12">
                        <div class="row">
                            <div class="col-lg-4">
                                <?= $form->field($item, "[{$i}]title")->textInput(['type' => 'text']) ?>

                                <?php if (!empty($model->id)) { ?>
                                    <?= $form->field($item, "[{$i}]transfer_route_id")->hiddenInput(['class' => 'route_view_id'])->label(false) ?>
                                <?php } ?>
                            </div>
                        </div>

                        <div class="pull-right">
                            <?= Html::button('-', ['class' => 'btn btn-danger remove-transfer_route_basket_info-item']) ?>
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
    $(".form_wrapper_transfer_route_basket_info").on("afterInsert", function(e, item) {      
        $(this).find(".route_view_id").val("'.$model->id.'");
    });
';
$this->registerJs($js);
?>