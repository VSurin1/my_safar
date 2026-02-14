<?php

use wbraganca\dynamicform\DynamicFormWidget;
use mihaildev\ckeditor\CKEditor;
use yii\helpers\Html;

/* @var $model common\models\TourCore */
/* @var $form kartik\form\ActiveForm */
/* @var $tourCoreProgram common\models\tour\TourCoreProgram[] */
/* @var $tourCoreGallery common\models\tour\TourCoreGallery[] */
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
                    <?= Html::a(
                        'Удалить',
                        ['tour-core/delete-file', 'id' => $model->id],
                        [
                            'class' => 'text-danger',
                            'data-method' => 'post',
                            'data-confirm' => 'Вы уверены, что хотите удалить этот элемент?'
                        ]
                    ) ?>
                <?php } ?>
            </div>
        </div>
    </div>
    <div class="col-lg-12">
        <div class="panel panel-default">
            <div class="panel-heading">
                Описание тура на главной странице
            </div>
            <div class="panel-body">
                <?= $form->field($model, 'desc_with_main_page')->textarea()->label(false) ?>
            </div>
        </div>
    </div>
    <div class="col-lg-6">
        <div class="panel panel-default">
            <div class="panel-heading">
                Описание
            </div>
            <div class="panel-body">
                <?= $form->field($model, 'desc')->label(false)->widget(CKEditor::class, [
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

    <div class="col-lg-6">
        <div class="panel panel-default">
            <div class="panel-heading">
                Условия тура
            </div>
            <div class="panel-body">
                <?= $form->field($model, 'condition')->label(false)->widget(CKEditor::class, [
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
    <div class="col-lg-6 hidden">
        <div class="panel panel-default">
            <div class="panel-heading">
                Краткое описание
            </div>
            <div class="panel-body">
                <?= $form->field($model, 'tour_description')->label(false)->widget(CKEditor::class, [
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
    <div class="col-lg-6 hidden">
        <div class="panel panel-default">
            <div class="panel-heading">
                Картинка тура
            </div>
            <div class="panel-body">
                <?= $form->field($model, 'tour_img')->fileInput(['accept' => 'image/*'])->label(false) ?>

                <?php if ($model->img) { ?>
                    <img src="<?= $model->getTourImgLink() ?>" style="height: 50px">
                    <?= Html::a(
                        'Удалить',
                        ['tour-core/delete-tour-file', 'id' => $model->id],
                        [
                            'class' => 'text-danger',
                            'data-method' => 'post',
                            'data-confirm' => 'Вы уверены, что хотите удалить этот элемент?'
                        ]
                    ) ?>
                <?php } ?>
            </div>
        </div>
    </div>
</div>
<div class="row">
    <div class="col-lg-12">
        <?php DynamicFormWidget::begin([
            'widgetContainer' => 'form_wrapper_tour_core_gallery', // required: only alphanumeric characters plus "_" [A-Za-z0-9_]
            'widgetBody' => '.tour_gallery-body', // required: css class selector
            'widgetItem' => '.tour_gallery-item', // required: css class
            'min' => 0, // 0 or 1 (default 1)
            'insertButton' => '.add-tour_gallery-item', // css class
            'deleteButton' => '.remove-tour_gallery-item', // css class
            'model' => $tourCoreGallery[0],
            'formId' => 'tour-form',
            'formFields' => [
                'src',
                'tour_core_id'
            ],
        ]); ?>
        <div class="panel panel-default">
            <div class="panel-heading">
                Галерея тура
                <div class="pull-right">
                    <div class="btn btn-xs btn-success add-tour_gallery-item">+</div>
                </div>
            </div>
            <div class="panel-body tour_gallery-body">
                <div class="tour_gallery-notification">Для отображения галереи, пожалуйста загрузите 5 картинок и больше</div>
                <?php foreach ($tourCoreGallery as $i => $item): ?>
                    <div class="col-lg-6 tour_gallery-item" style="margin-bottom: 20px">
                        <?= $form->field($item, "[{$i}]src")->fileInput(['accept' => 'image/*'])->label(false) ?>

                        <?= $form->field($item, "[{$i}]id")->hiddenInput()->label(false) ?>
                        <?php if (!empty($model->id)) { ?>
                            <?= $form->field($item, "[{$i}]tour_core_id")->hiddenInput(['class' => 'tour_core_gallery_tour_core_id'])->label(false) ?>
                        <?php } ?>
                        <div class="pull-right">
                            <?= Html::button('-', ['class' => 'btn btn-danger remove-tour_gallery-item']) ?>
                        </div>

                        <?php if ($item->src) { ?>
                            <img src="<?= $item->getImgLink() ?>" style="width: 200px" class="tour_gallery-item-img">
                        <?php } ?>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
        <?php DynamicFormWidget::end() ?>
    </div>
</div>
<div class="row">
    <div class="col-lg-12">
        <?php DynamicFormWidget::begin([
            'widgetContainer' => 'form_wrapper_tour_core_program', // required: only alphanumeric characters plus "_" [A-Za-z0-9_]
            'widgetBody' => '.tour_program-body', // required: css class selector
            'widgetItem' => '.tour_program-item', // required: css class
            'min' => 0, // 0 or 1 (default 1)
            'insertButton' => '.add-tour_program-item', // css class
            'deleteButton' => '.remove-tour_program-item', // css class
            'model' => $tourCoreProgram[0],
            'formId' => 'tour-form',
            'formFields' => [
                'title',
                'desc',
                'tour_core_id',
                'img'
            ],
        ]); ?>
        <div class="panel panel-default">
            <div class="panel-heading">
                Программа тура
                <div class="pull-right">
                    <div class="btn btn-xs btn-success add-tour_program-item">+</div>
                </div>
            </div>
            <div class="panel-body tour_program-body">
                <?php foreach ($tourCoreProgram as $i => $item): ?>
                    <div class="col-lg-6 tour_program-item">
                        <?= $form->field($item, "[{$i}]title")->textInput(['maxlength' => true])->label('Заголовок') ?>
                        <?= $form->field($item, "[{$i}]desc")->textarea(['rows' => 5])->label('Описание') ?>
                        <?php if ($item->img) { ?>
                            <img src="<?= $item->getImgLink() ?>" style="width: 250px; height:150px;">
                        <?php } ?>
                        <?= $form->field($item, "[{$i}]img")->fileInput(['accept' => 'image/*']) ?>
                        

                        <?= $form->field($item, "[{$i}]id")->hiddenInput()->label(false) ?>
                        <?php if (!empty($model->id)) { ?>
                            <?= $form->field($item, "[{$i}]tour_core_id")->hiddenInput(['class' => 'tour_core_program_tour_core_id'])->label(false) ?>
                        <?php } ?>
                        <div class="pull-right">
                            <?= Html::button('-', ['class' => 'btn btn-danger remove-tour_program-item']) ?>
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
    $(".form_wrapper_tour_core_program").on("afterInsert", function(e, item) {        
        $(this).find(".tour_core_program_tour_core_id").val("'.$model->id.'");       
    });
    $(".form_wrapper_tour_core_gallery").on("afterInsert", function(e, item) {        
        $(this).find(".tour_core_gallery_tour_core_id").val("'.$model->id.'");       
        $(item).find(".tour_gallery-item-img").remove();   
    });    
';
$this->registerJs($js);
?>

<style>
    .tour_gallery-notification {
        padding: 20px;
        margin: 0 0 20px 0;
        border: 1px solid red;
        border-radius: 10px;
    }
</style>