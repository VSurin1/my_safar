<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;
use mihaildev\ckeditor\CKEditor;
use mihaildev\elfinder\ElFinder;
use kartik\file\FileInput;

/* @var $this yii\web\View */
/* @var $model common\models\PageInstallmentContent */
?>
<div class="installment-page-content-form">

    <?php $form = ActiveForm::begin([
        'id' => 'pages-content',
        'action' => ['/all-settings/installment-page-content']
    ]); ?>

    <div class="panel panel-default">
        <div class="panel-heading">
            <h4>Первый блок</h4>
        </div>
        <div class="panel-body">
            <?= $form->field($model, "first_block_image")->widget(FileInput::classname(), [
                'options' => ['accept' => 'image/*', 'multiple' => false],
                'pluginOptions' => [
                    'initialPreview' => $model->getFirstBlockImage() ?? '',
                    'initialPreviewAsData'=>true,
                    'showUpload' => false,
                ]
            ]); ?>
            <?= $form->field($model, 'first_title_with_arrow')->textArea(['maxlength' => true]) ?>
            <?= $form->field($model, 'title_first_block')->textArea(['maxlength' => true]) ?>
            <?= $form->field($model, 'name_first_tab')->textArea(['maxlength' => true]) ?>
            <?= $form->field($model, 'text_first_tab')->widget(CKEditor::class, [
                'editorOptions' => ElFinder::ckeditorOptions('elfinder', [
                    'preset' => 'base',
                    'toolbar' => [
                        ['Italic', 'Bold', 'Underline'],
                    ],
                ]),
            ]) ?>
            <?= $form->field($model, 'name_second_tab')->textArea(['maxlength' => true]) ?>
            <?= $form->field($model, 'text_second_tab')->widget(CKEditor::class, [
                'editorOptions' => ElFinder::ckeditorOptions('elfinder', [
                    'preset' => 'base',
                    'toolbar' => [
                        ['Italic', 'Bold', 'Underline'],
                    ],
                ]),
            ]) ?>
            <?= $form->field($model, 'name_three_tab')->textArea(['maxlength' => true]) ?>
            <?= $form->field($model, 'text_three_tab')->widget(CKEditor::class, [
                'editorOptions' => ElFinder::ckeditorOptions('elfinder', [
                    'preset' => 'base',
                    'toolbar' => [
                        ['Italic', 'Bold', 'Underline'],
                    ],
                ]),
            ]) ?>
            <?= $form->field($model, 'first_item_after_tabs')->textArea(['maxlength' => true]) ?>
            <?= $form->field($model, 'second_item_after_tabs')->textArea(['maxlength' => true]) ?>
            <?= $form->field($model, 'three_item_after_tabs')->textArea(['maxlength' => true]) ?>
            <?= $form->field($model, 'title_consultation')->textArea(['maxlength' => true]) ?>
            <?= $form->field($model, 'number_consultation')->textArea(['maxlength' => true]) ?>
            <?= $form->field($model, 'first_block_link_near_microphone')->textInput() ?>
        </div>
    </div>

    <div class="panel panel-default">
        <div class="panel-heading">
            <h4>Второй блок</h4>
        </div>
        <div class="panel-body">
            <?= $form->field($model, 'second_title_with_arrow')->textArea(['maxlength' => true]) ?>
            <?= $form->field($model, 'title_second_block')->textArea(['maxlength' => true]) ?>
            <?= $form->field($model, 'description_second_block')->textArea(['maxlength' => true]) ?>
            <?= $form->field($model, "second_block_image")->widget(FileInput::classname(), [
                'options' => ['accept' => 'image/*', 'multiple' => false],
                'pluginOptions' => [
                    'initialPreview' => $model->getSecondBlockImage() ?? '',
                    'initialPreviewAsData'=>true,
                    'showUpload' => false,
                ]
            ]); ?>
        </div>
    </div>

    <div class="panel panel-default">
        <div class="panel-heading">
            <h4>Третий блок</h4>
        </div>
        <div class="panel-body">
            <?= $form->field($model, 'three_title_with_arrow')->textArea(['maxlength' => true]) ?>
            <?= $form->field($model, 'title_three_block')->textArea(['maxlength' => true]) ?>
            <?= $form->field($model, 'description_three_block')->textArea(['maxlength' => true]) ?>
        </div>
    </div>

    <div class="form-group">
        <?= Html::submitButton('Сохранить', ['class' => 'btn btn-success']) ?>
    </div>

    <?php ActiveForm::end(); ?>

</div>