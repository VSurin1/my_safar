<?php

use yii\bootstrap\Html;
use common\models\visa\VisaViewInfoPopup;
use common\models\visa\VisaViewInfo;
use kidzen\dynamicform\DynamicFormWidget;
use mihaildev\ckeditor\CKEditor;

/* @var $this yii\web\View */
/* @var $visaViewInfoPopup VisaViewInfoPopup[] */
/* @var $form kartik\form\ActiveForm */
/* @var $model common\models\visa\VisaView */
?>

<?php DynamicFormWidget::begin([
    'widgetContainer' => 'form_wrapper_visa_view_info_popup', // required: only alphanumeric characters plus "_" [A-Za-z0-9_]
    'widgetBody' => '.visa_view_info_popup-body', // required: css class selector
    'widgetItem' => '.visa_view_info_popup-item', // required: css class
    'min' => 0, // 0 or 1 (default 1)
    'limit' => 1,
    'insertButton' => '.add-visa_view_info_popup-item', // css class
    'deleteButton' => '.remove-visa_view_info_popup-item', // css class
    'model' => $visaViewInfoPopup[0],
    'formId' => 'visa-view-form',
    'formFields' => [
        'title',
        'desc',
        'type',
    ],
]); ?>
    <div class="panel-default">
        <div class="panel-heading">&nbsp;
            <div class="pull-right">
                <div class="btn btn-xs btn-success add-visa_view_info_popup-item">+</div>
            </div>
        </div>
        <div class="panel-body visa_view_info_popup-body">
            <?php foreach ($visaViewInfoPopup as $i => $item): ?>
                <div class="row visa_view_info_popup-item">
                    <div class="col-lg-12">
                        <div class="row">
                            <div class="col-lg-4">
                                <?= $form->field($item, "[{$i}]title")->textInput(['type' => 'text']) ?>

                                <?= $form->field($item, "[{$i}]desc")->widget(CKEditor::class, [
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

                                <?php if (!empty($model->id)) { ?>
                                    <?= $form->field($item, "[{$i}]visa_view_id")->hiddenInput(['class' => 'popup_view_id'])->label(false) ?>
                                <?php } ?>
                                <?= $form->field($item, "[{$i}]type")->hiddenInput(['value' => $item::TYPE_POPUP, 'class' => 'popup_type'])->label(false) ?>
                            </div>
                        </div>

                        <div class="pull-right">
                            <?= Html::button('-', ['class' => 'btn btn-danger remove-visa_view_info_popup-item']) ?>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
<?php DynamicFormWidget::end() ?>

<?php
$js = '
    $(".form_wrapper_visa_view_info_popup").on("afterInsert", function(e, item) {    
        $(this).find(".popup_view_id").val("'.$model->id.'");  
        $(this).find(".popup_type").val("'.VisaViewInfo::TYPE_POPUP.'");
    });
';
$this->registerJs($js);
?>