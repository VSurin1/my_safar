<?php

use yii\widgets\ActiveForm;

/* @var $form yii\widgets\ActiveForm */
/* @var $modelUserTransaction common\models\UserTransaction */
?>

<div class="modal fade" id="modal-member_balance" aria-hidden="true" style="background: rgba(0, 0, 0, 0.3);">
    <?php $form = ActiveForm::begin(); ?>
    <div class="modal-dialog modal-sm">
        <div class="modal-content modal-content--white ">
            <div class="modal-header">
                <span class="modal-title"><b>Пополнение баланса</b></span>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">×</span>
                </button>
            </div>
            <div class="modal-body">
                <?= $form->field($modelUserTransaction, 'amount')->textInput(['type' => 'number', 'maxlength' => true])->label('Сумма') ?>
            </div>
            <div class="modal-footer justify-content-between">
                <button type="submit" class="btn btn-primary">Пополнить</button>
            </div>
        </div>
    </div>
    <?php ActiveForm::end(); ?>
</div>