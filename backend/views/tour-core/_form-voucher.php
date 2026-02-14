<?php

use kidzen\dynamicform\DynamicFormWidget;
use yii\bootstrap\Html;
use mihaildev\ckeditor\CKEditor;
use mihaildev\elfinder\ElFinder;

/* @var $model common\models\TourCore */
/* @var $form kartik\form\ActiveForm */
/* @var $tourCoreVoucherInfo common\models\tour\TourCoreVoucherInfo[] */
?>

<div class="row">
    <div class="col-lg-12">
        <div class="panel panel-default">
            <div class="panel-body">
<!--                --><?php //= $form->field($model, 'call_center')->textInput(['maxlength' => true]) ?>
<!---->
<!--                --><?php //= $form->field($model, 'baggage')->textInput(['maxlength' => true])->label('Адрес') ?>

<!--                --><?php //= $form->field($model, 'incoming_company_name')->textInput(['maxlength' => true, 'placeholder' => 'По умолчанию - Принимающая сторона']) ?>

<!--                --><?php //= $form->field($model, 'hotline_number')->label()->widget(CKEditor::class, [
//                    'editorOptions' => [
//                        'preset' => 'custom',
//                        'toolbarGroups' => [
//                            ['name' => 'paragraph', 'groups' => ['list']],
//                            ['name' => 'basicstyles', 'groups' => ['basicstyles']],
//                        ],
//                        'removeButtons' => 'Source,Copy,Cut,Paste,PasteText,PasteFromWord,Smiley,Iframe,Anchor,Strike,Subscript,Superscript,RemoveFormat',
//                    ]
//                ]) ?>

<!--                --><?php //= $form->field($model, 'support_phone')->label()->widget(CKEditor::class, [
//                    'editorOptions' => [
//                        'preset' => 'custom',
//                        'toolbarGroups' => [
//                            ['name' => 'paragraph', 'groups' => ['list']],
//                            ['name' => 'basicstyles', 'groups' => ['basicstyles']],
//                        ],
//                        'removeButtons' => 'Source,Copy,Cut,Paste,PasteText,PasteFromWord,Smiley,Iframe,Anchor,Strike,Subscript,Superscript,RemoveFormat',
//                    ]
//                ]) ?>

<!--                <div class="row">-->
<!--                    <div class="col-lg-2">-->
<!--                        --><?php //= $form->field($model, 'meetingSignImg')->fileInput() ?>
<!--                    </div>-->
<!--                    <div class="col-lg-10">-->
<!--                        --><?php //if ($model->meeting_sign_img) { ?>
<!--                            <img src="--><?php //= $model->getMeetingSignImgPath() ?><!--" style="height: 50px">-->
<!--                        --><?php //} ?>
<!--                    </div>-->
<!--                </div>-->

                <?php DynamicFormWidget::begin([
                    'widgetContainer' => 'form_wrapper_voucher_info', // required: only alphanumeric characters plus "_" [A-Za-z0-9_]
                    'widgetBody' => '.voucher_info-body', // required: css class selector
                    'widgetItem' => '.voucher_info-item', // required: css class
                    'min' => 0, // 0 or 1 (default 1)
                    'insertButton' => '.add-voucher_info-item', // css class
                    'deleteButton' => '.remove-voucher_info-item', // css class
                    'model' => $tourCoreVoucherInfo[0],
                    'formId' => 'tour-form',
                    'formFields' => [
                        'title',
                        'desc',
                    ],
                ]); ?>
                <div class="panel-default">
                    <div class="panel-heading">
                        Дополнительная информация
                        <div class="pull-right">
                            <div class="btn btn-xs btn-success add-voucher_info-item">+</div>
                        </div>
                    </div>
                    <div class="panel-body voucher_info-body">
                        <?php foreach ($tourCoreVoucherInfo as $i => $item): ?>
                            <div class="col-lg-12 voucher_info-item">
                                <?= $form->field($item, "[{$i}]title")->textInput(['maxlength' => true])->label('Заголовок') ?>
                                <?= $form->field($item, "[{$i}]desc")->textarea(['rows' => 5])->label('Описание') ?>

                                <?= $form->field($item, "[{$i}]id")->hiddenInput()->label(false) ?>
                                <?php if (!empty($model->id)) { ?>
                                    <?= $form->field($item, "[{$i}]tour_core_id")->hiddenInput(['class' => 'voucher_info_tour_core_id'])->label(false) ?>
                                <?php } ?>
                                <div class="pull-right">
                                    <?= Html::button('-', ['class' => 'btn btn-danger remove-voucher_info-item']) ?>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>
                <?php DynamicFormWidget::end() ?>
            </div>
        </div>
    </div>
</div>

<?php
$js = '
    $(".form_wrapper_voucher_info").on("afterInsert", function(e, item) {
        $(this).find(".voucher_info_tour_core_id").val("'.$model->id.'");       
    });
';
$this->registerJs($js);
?>