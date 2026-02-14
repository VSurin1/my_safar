<?php

use mihaildev\ckeditor\CKEditor;
use wbraganca\dynamicform\DynamicFormWidget;
use yii\helpers\Html;

/* @var $model common\models\avia\AviaDirection */
/* @var $form yii\widgets\ActiveForm */
/* @var $aviaDirectionVoucherNote common\models\avia\AviaDirectionVoucherNote[] */
?>

<div class="row">
    <div class="col-lg-12">
        <div class="panel panel-default">
            <div class="panel-heading">
                Правила возврата и обмена
            </div>
            <div class="panel-body">
                <?= $form->field($model, 'voucher_policy')->label(false)->widget(CKEditor::class, [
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
        <div class="panel panel-default">
            <div class="panel-heading">
                Правила перелета
            </div>
            <div class="panel-body">
                <?= $form->field($model, 'voucher_flight_rules')->label(false)->widget(CKEditor::class, [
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
            'widgetContainer' => 'form_wrapper_avia_direction_voucher_note',
            'widgetBody' => '.avia_direction_voucher_note-body',
            'widgetItem' => '.avia_direction_voucher_note-item',
            'min' => 0,
            'insertButton' => '.add-avia_direction_voucher_note-item',
            'deleteButton' => '.remove-avia_direction_voucher_note-item',
            'model' => $aviaDirectionVoucherNote[0],
            'formId' => 'avia-direction-form',
            'formFields' => [
                'name',
                'avia_direction_id',
                'note_text'
            ],
        ]); ?>
        <div class="panel panel-default">
            <div class="panel-heading">
                Пункты примечаний
                <div class="pull-right">
                    <div class="btn btn-xs btn-success add-avia_direction_voucher_note-item">+</div>
                </div>
            </div>
            <div class="panel-body avia_direction_voucher_note-body">
                <?php foreach ($aviaDirectionVoucherNote as $i => $item): ?>
                    <div class="col-lg-6 avia_direction_voucher_note-item">
                        <?= $form->field($item, "[{$i}]note_text")->widget(CKEditor::class, [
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

                        <?= $form->field($item, "[{$i}]id")->hiddenInput()->label(false) ?>
                        <?php if (!empty($model->id)) { ?>
                            <?= $form->field($item, "[{$i}]avia_direction_id")->hiddenInput(['class' => 'avia_direction_id'])->label(false) ?>
                        <?php } ?>
                        <div class="pull-right">
                            <?= Html::button('-', ['class' => 'btn btn-danger remove-avia_direction_voucher_note-item']) ?>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
        <?php DynamicFormWidget::end() ?>
    </div>
</div>

<?php
$js = '
    $(".form_wrapper_avia_direction_voucher_note").on("afterInsert", function(e, item) {        
        $(this).find(".avia_direction_id").val("'.$model->id.'");   
        
        var index = $(this).find(".avia_direction_voucher_note-item").length - 1;
        var newFieldId = "aviadirectionvouchernote-" + index + "-note_text";
        CKEDITOR.replace(newFieldId, {
            toolbarGroups: [
                { name: "clipboard", groups: [ "mode","undo" ] },
                { name: "paragraph", groups: [ "templates", "list", "indent", "align" ] },
                { name: "basicstyles", groups: [ "basicstyles", "cleanup" ] },
                { name: "links" },
                { name: "others" }
            ],
            removeButtons: "Source,Copy,Cut,Paste,PasteText,PasteFromWord,Smiley,Iframe,Anchor"
            // Other CKEditor options here
        });
    });
';
$this->registerJs($js);
?>