<?php

use mihaildev\ckeditor\CKEditor;
use kartik\form\ActiveForm;
use kartik\select2\Select2;
use yii\helpers\Html;

/* @var $this yii\web\View */
/* @var $model common\models\Page */
/* @var $form yii\widgets\ActiveForm */
?>

<div class="page-form">
    <?php $form = ActiveForm::begin(); ?>
    <div class="row">
        <div class="col-lg-4">
            <?= $form->field($model, 'title')->textInput(['maxlength' => true]) ?>
        </div>
        <div class="col-lg-4">
            <?= $form->field($model, 'slug', [
                'addon' => [
                    'prepend' => ['content' => Yii::$app->urlManagerFrontend->createAbsoluteUrl(['site/index'])],
                    'append' => ['content' => '/']
                ],
            ])->textInput([
                'maxlength' => true,
                'disabled' => ($model->deletable === 0)
            ]) ?>
        </div>
        <div class="col-lg-4">
            <?= $form->field($model, 'enable')->widget(Select2::class, [
                'theme' => Select2::THEME_DEFAULT,
                'hideSearch' => true,
                'data' => ['1' => 'Да', '0' => 'Нет'],
            ]) ?>
        </div>
    </div>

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

    <div class="form-group">
        <?= Html::submitButton(($model->isNewRecord ? 'Создать' : 'Сохранить'), ['class' => 'btn btn-success']) ?>
    </div>

    <?php ActiveForm::end(); ?>

</div>
