<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;
use mihaildev\ckeditor\CKEditor;

/* @var $this yii\web\View */
/* @var $voucherContacts \common\models\voucher\VoucherContacts */
/* @var $form yii\widgets\ActiveForm */
?>

<div class="voucher-contacts-form">

    <?php $form = ActiveForm::begin(); ?>

    <?= $form->field($voucherContacts, 'contacts_info')->label(false)->widget(CKEditor::class, [
        'editorOptions' => [
            'preset' => 'custom',
            'toolbarGroups' => [
                ['name' => 'paragraph', 'groups' => ['list']],
                ['name' => 'basicstyles', 'groups' => ['basicstyles']],
            ],
            'removeButtons' => 'Source,Copy,Cut,Paste,PasteText,PasteFromWord,Smiley,Iframe,Anchor,Strike,Subscript,Superscript,RemoveFormat',
        ]
    ]) ?>

    <div class="form-group">
        <?= Html::submitButton('Сохранить', ['class' => 'btn btn-success']) ?>
    </div>

    <?php ActiveForm::end(); ?>

</div>
