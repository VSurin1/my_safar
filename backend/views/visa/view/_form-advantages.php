<?php

use yii\bootstrap\Html;
use common\models\visa\VisaViewInfo;
use kidzen\dynamicform\DynamicFormWidget;
use mihaildev\ckeditor\CKEditor;

/* @var $this yii\web\View */
/* @var $visaViewInfoAdvantages VisaViewInfo[] */
/* @var $form kartik\form\ActiveForm */
/* @var $model common\models\visa\VisaView */
?>

<div class="row">
    <div class="col-lg-12">
        <div class="panel panel-default">
            <div class="panel-heading">
                Основная картинка
            </div>
            <div class="panel-body">
                <?= $form->field($model, 'img')->fileInput(['accept' => 'image/*'])->label(false) ?>

                <?php if ($model->img) { ?>
                    <img src="<?= $model->getImgLink() ?>" style="height: 50px">
                <?php } ?>
            </div>
        </div>
    </div>

    <div class="col-lg-12">
        <div class="panel panel-default">
            <div class="panel-heading">
                Описание
            </div>
            <div class="panel-body">
                <?= $form->field($model, 'visa_order_desc')->label(false)->widget(CKEditor::class, [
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
    </div>

    <div class="col-lg-12">
        <?php DynamicFormWidget::begin([
            'widgetContainer' => 'form_wrapper_visa_view_info_advantages', // required: only alphanumeric characters plus "_" [A-Za-z0-9_]
            'widgetBody' => '.visa_view_info_advantages-body', // required: css class selector
            'widgetItem' => '.visa_view_info_advantages-item', // required: css class
            'min' => 0, // 0 or 1 (default 1)
            'insertButton' => '.add-visa_view_info_advantages-item', // css class
            'deleteButton' => '.remove-visa_view_info_advantages-item', // css class
            'model' => $visaViewInfoAdvantages[0],
            'formId' => 'visa-view-form',
            'formFields' => [
                'title',
                'type',
            ],
        ]); ?>
            <div class="panel-default">
                <div class="panel-heading">
                    Пункты
                    <div class="pull-right">
                        <div class="btn btn-xs btn-success add-visa_view_info_advantages-item">+</div>
                    </div>
                </div>
                <div class="panel-body visa_view_info_advantages-body">
                    <?php foreach ($visaViewInfoAdvantages as $i => $item): ?>
                        <div class="row visa_view_info_advantages-item">
                            <div class="col-lg-12">
                                <div class="row">
                                    <div class="col-lg-4">
                                        <?= $form->field($item, "[{$i}]title")->textInput(['type' => 'text']) ?>

                                        <?php if (!empty($model->id)) { ?>
                                            <?= $form->field($item, "[{$i}]visa_view_id")->hiddenInput(['class' => 'advantage_view_id'])->label(false) ?>
                                        <?php } ?>
                                        <?= $form->field($item, "[{$i}]type")->hiddenInput(['value' => $item::TYPE_ADVANTAGES, 'class' => 'advantage_type'])->label(false) ?>
                                    </div>
                                </div>

                                <div class="pull-right">
                                    <?= Html::button('-', ['class' => 'btn btn-danger remove-visa_view_info_advantages-item']) ?>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        <?php DynamicFormWidget::end() ?>
    </div>

    <div class="col-lg-12">
        <div class="panel panel-default">
            <div class="panel-heading">
                Пометка
            </div>
            <div class="panel-body">
                <?= $form->field($model, 'visa_order_notation')->textarea()->label(false) ?>
            </div>
        </div>
    </div>
</div>

<?php
$js = '
    $(".form_wrapper_visa_view_info_advantages").on("afterInsert", function(e, item) {      
        $(this).find(".advantage_view_id").val("'.$model->id.'");
        $(this).find(".advantage_type").val("'.VisaViewInfo::TYPE_ADVANTAGES.'");
    });
';
$this->registerJs($js);
?>