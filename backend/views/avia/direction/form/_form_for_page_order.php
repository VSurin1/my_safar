<?php

use mihaildev\ckeditor\CKEditor;
use wbraganca\dynamicform\DynamicFormWidget;
use yii\helpers\Html;

/* @var $aviaDirectionMark common\models\avia\AviaDirectionMark[] */
/* @var $model common\models\avia\AviaDirection */
/* @var $form yii\widgets\ActiveForm */
?>

<div class="row">
    <div class="col-lg-12">
        <div class="panel panel-default">
            <div class="panel-heading">
                Описание
            </div>
            <div class="panel-body">
                <?= $form->field($model, 'desc_for_order_page')->label(false)->widget(CKEditor::class, [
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
            'widgetContainer' => 'form_wrapper_avia_direction_mark',
            'widgetBody' => '.avia_direction_mark-body',
            'widgetItem' => '.avia_direction_mark-item',
            'min' => 0,
            'insertButton' => '.add-avia_direction_mark-item',
            'deleteButton' => '.remove-avia_direction_mark-item',
            'model' => $aviaDirectionMark[0],
            'formId' => 'avia-direction-form',
            'formFields' => [
                'name',
                'avia_direction_id',
            ],
        ]); ?>
        <div class="panel panel-default">
            <div class="panel-heading">
                Пункты
                <div class="pull-right">
                    <div class="btn btn-xs btn-success add-avia_direction_mark-item">+</div>
                </div>
            </div>
            <div class="panel-body avia_direction_mark-body">
                <?php foreach ($aviaDirectionMark as $i => $item): ?>
                    <div class="col-lg-6 avia_direction_mark-item">
                        <?= $form->field($item, "[{$i}]name")->textInput(['maxlength' => true]) ?>

                        <?= $form->field($item, "[{$i}]id")->hiddenInput()->label(false) ?>
                        <?php if (!empty($model->id)) { ?>
                            <?= $form->field($item, "[{$i}]avia_direction_id")->hiddenInput(['class' => 'avia_direction_id'])->label(false) ?>
                        <?php } ?>
                        <div class="pull-right">
                            <?= Html::button('-', ['class' => 'btn btn-danger remove-avia_direction_mark-item']) ?>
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
                <?= $form->field($model, 'note_for_order_page')->textarea()->label(false); ?>
            </div>
        </div>
    </div>
</div>

<?php
$js = '
    $(".form_wrapper_avia_direction_mark").on("afterInsert", function(e, item) {        
        $(this).find(".avia_direction_id").val("'.$model->id.'");       
    });
';
$this->registerJs($js);
?>