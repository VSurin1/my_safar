<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;
use mihaildev\ckeditor\CKEditor;

/* @var $this yii\web\View */
/* @var $model common\models\TransferType */
/* @var $form yii\widgets\ActiveForm */
?>

<div class="transfer-type-form">

    <?php $form = ActiveForm::begin(); ?>

    <?= $form->field($model, 'title')->textInput(['maxlength' => true]) ?>

    <?= $form->field($model, 'place_count')->textInput(['type' => 'number', 'maxlength' => true]) ?>

    <?= $form->field($model, 'price')->textInput(['type' => 'number', 'step' => '0.01', 'maxlength' => true]) ?>

    <?= $form->field($model, 'type')->textInput(['maxlength' => true]) ?>

    <?= $form->field($model, 'desc')->widget(CKEditor::class, [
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

    <?= $form->field($model, 'flight_code')->textInput(['maxlength' => true]) ?>

    <?= $form->field($model, 'pick_up')->textInput(['maxlength' => true]) ?>

    <?= $form->field($model, 'desc_second')->widget(CKEditor::class, [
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

    <?= $form->field($model, 'img')->fileInput(['accept' => 'image/*'])->label(false) ?>

    <?php if ($model->img) { ?>
        <img src="<?= $model->getImgLink() ?>" style="height: 75px">
        <?= Html::a(
            'Удалить',
            ['transfer-type/delete-file', 'id' => $model->id],
            [
                'class' => 'text-danger',
                'data-method' => 'post',
                'data-confirm' => 'Вы уверены, что хотите удалить этот элемент?'
            ]
        ) ?>
    <?php } ?>

    <div class="form-group">
        <?= Html::submitButton(($model->id ? 'Сохранить' : 'Добавить'), ['class' => 'btn btn-success']) ?>
    </div>

    <?php ActiveForm::end(); ?>

</div>
