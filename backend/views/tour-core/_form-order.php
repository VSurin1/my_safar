<?php

use wbraganca\dynamicform\DynamicFormWidget;
use mihaildev\ckeditor\CKEditor;
use yii\helpers\Html;

/* @var $model common\models\TourCore */
/* @var $form kartik\form\ActiveForm */
/* @var $tourCoreMark common\models\tour\TourCoreMark[] */
?>

<div class="row">
    <div class="col-lg-12">
        <div class="panel panel-default">
            <div class="panel-heading">
                Описание
            </div>
            <div class="panel-body">
                <?= $form->field($model, 'order_desc')->label(false)->widget(CKEditor::class, [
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
            'widgetContainer' => 'form_wrapper_tour_core_mark',
            'widgetBody' => '.tour_mark-body',
            'widgetItem' => '.tour_mark-item',
            'min' => 0,
            'insertButton' => '.add-tour_mark-item',
            'deleteButton' => '.remove-tour_mark-item',
            'model' => $tourCoreMark[0],
            'formId' => 'tour-form',
            'formFields' => [
                'title',
                'tour_core_id',
            ],
        ]); ?>
        <div class="panel panel-default">
            <div class="panel-heading">
                Пункты
                <div class="pull-right">
                    <div class="btn btn-xs btn-success add-tour_mark-item">+</div>
                </div>
            </div>
            <div class="panel-body tour_mark-body">
                <?php foreach ($tourCoreMark as $i => $item): ?>
                    <div class="col-lg-6 tour_mark-item">
                        <?= $form->field($item, "[{$i}]title")->textInput(['maxlength' => true]) ?>

                        <?= $form->field($item, "[{$i}]id")->hiddenInput()->label(false) ?>
                        <?php if (!empty($model->id)) { ?>
                            <?= $form->field($item, "[{$i}]tour_core_id")->hiddenInput(['class' => 'tour_core_mark_tour_core_id'])->label(false) ?>
                        <?php } ?>
                        <div class="pull-right">
                            <?= Html::button('-', ['class' => 'btn btn-danger remove-tour_mark-item']) ?>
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
                <?= $form->field($model, 'order_notation')->textarea()->label(false); ?>
            </div>
        </div>
    </div>
</div>

<?php
$js = '
    $(".form_wrapper_tour_core_mark").on("afterInsert", function(e, item) {        
        $(this).find(".tour_core_mark_tour_core_id").val("'.$model->id.'");       
    });
';
$this->registerJs($js);
?>