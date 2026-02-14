<?php

use kartik\file\FileInput;
use mihaildev\ckeditor\CKEditor;
use kartik\form\ActiveForm;
use kartik\select2\Select2;
use yii\helpers\Html;

/* @var $this yii\web\View */
/* @var $model common\models\Page */
/* @var $form yii\widgets\ActiveForm */
?>

<div class="offerta-form">
    <?php $form = ActiveForm::begin([
        'id' => 'pages-content',
        'action' => ['/all-settings/rules-using-site']
    ]); ?>
    <div class="row">
        <div class="col-lg-12">
            <?= $form->field($model, 'title')->textInput(['maxlength' => true]) ?>
        </div>
    </div>

    <?= $form->field($model, 'is_pdf_content')->checkbox(['id' => 'toggle-pdf']) ?>

    <div <?= !$model->is_pdf_content ? 'style="display: none;"' : ''?> id="pdf-content-block">
        <?= $form->field($model, "pdf_content")->widget(FileInput::classname(), [
            'options' => ['accept' => 'application/pdf', 'multiple' => false],
            'pluginOptions' => [
                'initialPreview' => $model->getPdf() ?? '',
                'allowedFileExtensions' => ['pdf'],
                'previewFileType' => 'pdf',
                'initialPreviewAsData' => true,
                'showUpload' => false,
            ]
        ]); ?>
    </div>

    <div <?= $model->is_pdf_content ? 'style="display: none;"' : ''?> id="text-content-block">
        <?= $form->field($model, 'content')->widget(CKEditor::class, [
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

    <?= $form->field($model, 'slug')->hiddenInput(['value' => 'rules-using-site'])->label(false); ?>
    <?= $form->field($model, 'enable')->hiddenInput(['value' => 0])->label(false); ?>

    <div class="form-group">
        <?= Html::submitButton(($model->isNewRecord ? 'Создать' : 'Сохранить'), ['class' => 'btn btn-success']) ?>
    </div>

    <?php ActiveForm::end(); ?>
</div>

<script>
    const checkbox = document.getElementById('toggle-pdf');
    const pdfBlock = document.getElementById('pdf-content-block');
    const textBlock = document.getElementById('text-content-block');

    function toggleContent() {
        if (checkbox.checked) {
            pdfBlock.style.display = 'block';
            textBlock.style.display = 'none';
        } else {
            pdfBlock.style.display = 'none';
            textBlock.style.display = 'block';
        }
    }

    toggleContent();

    checkbox.addEventListener('change', toggleContent);
</script>