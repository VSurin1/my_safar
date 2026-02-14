<?php

use kartik\file\FileInput;
use yii\helpers\Html;
use yii\widgets\ActiveForm;
use mihaildev\ckeditor\CKEditor;
use mihaildev\elfinder\ElFinder;

/* @var $this yii\web\View */
/* @var $model common\models\Faq */
/* @var $form yii\widgets\ActiveForm */
?>

<div class="faq-form">

    <?php $form = ActiveForm::begin(); ?>

    <?= $form->field($model, 'title')->textInput(['maxlength' => true]) ?>

    <?= $form->field($model, 'desc')->widget(CKEditor::class, [
        'editorOptions' => ElFinder::ckeditorOptions('elfinder', [
            'preset' => 'base',
            'toolbar' => [
                ['Italic', 'Bold', 'Underline'],
            ],
        ]),
    ]) ?>

    <?= $form->field($model, 'small_desc')->widget(CKEditor::class, [
        'editorOptions' => ElFinder::ckeditorOptions('elfinder', [
            'preset' => 'base',
            'toolbar' => [
                ['Italic', 'Bold', 'Underline'],
            ],
        ]),
    ]) ?>

    <?= $form->field($model, "image")->widget(FileInput::classname(), [
        'options' => ['accept' => 'image/*', 'multiple' => true],
        'pluginOptions' => [
            'initialPreview' => $model->getImage() ?? '',
            'initialPreviewAsData'=>true,
            'showUpload' => false,
            'allowedFileExtensions' =>  ['jpg', 'png','jpeg'],
        ]
    ]); ?>

    <?= $form->field($model, 'type')->hiddenInput(['value' => 1])->label(false); ?>

    <div class="form-group">
        <?= Html::submitButton('Сохранить', ['class' => 'btn btn-success']) ?>
    </div>

    <?php ActiveForm::end(); ?>

</div>
