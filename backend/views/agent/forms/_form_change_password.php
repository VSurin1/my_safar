<?php

use yii\widgets\ActiveForm;

/* @var $form yii\widgets\ActiveForm */
/* @var $model \common\models\User */
?>

<div class="modal fade" id="modal-change-password" style="display: none;" aria-hidden="true">
    <?php $form = ActiveForm::begin(); ?>
        <div class="modal-dialog modal-sm">
            <div class="modal-content">
                <div class="modal-header">
                    <span class="modal-title"><b>Сменить пароль</b></span>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">×</span>
                    </button>
                </div>
                <div class="modal-body">
                    <?= $form->field($model, 'password_hash')->textInput(['value' => '', 'maxlength' => true])->label('Пароль') ?>
                </div>
                <div class="modal-footer justify-content-between">
                    <button type="submit" class="btn btn-primary">Сменить</button>
                </div>
            </div>
        </div>
    <?php ActiveForm::end(); ?>
</div>