<?php

use yii\widgets\ActiveForm;

/* @var $form yii\widgets\ActiveForm */
/* @var $modelUserTransaction common\models\UserTransaction */
/* @var $userId int */
?>

<div class="modal fade" id="modal-sm" style="display: none;" aria-hidden="true">
    <?php $form = ActiveForm::begin(['action' => ['/invoices/order-invoice/balance-up', 'userId' => $userId], 'id' => $userId]); ?>
    <div class="modal-dialog modal-sm">
        <div class="modal-content">
            <div class="modal-header">
                <span class="modal-title"><b>Пополнение баланса</b></span>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">×</span>
                </button>
            </div>
            <div class="modal-body">
                <?= $form->field($modelUserTransaction, 'amount')->textInput(['type' => 'number', 'maxlength' => true]) ?>
            </div>
            <div class="modal-footer justify-content-between">
                <button type="submit" class="btn btn-primary">Пополнить</button>
            </div>
        </div>
    </div>
    <?php ActiveForm::end(); ?>
</div>