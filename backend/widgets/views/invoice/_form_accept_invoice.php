<?php

use yii\widgets\ActiveForm;
use common\models\OrderInvoices;

/* @var $form yii\widgets\ActiveForm */
/* @var OrderInvoices $orderInvoice */
?>

<div class="modal fade" id="modal-paid-invoice-<?= $orderInvoice->number ?>" style="display: none;" aria-hidden="true">
    <?php $form = ActiveForm::begin(['action' => [
            '/invoices/order-invoice/accept-payment',
            'objectId' => $orderInvoice->object_id,
            'typeOrder' => $orderInvoice->type_order,
            'number' => $orderInvoice->number
    ]]); ?>
    <div class="modal-dialog modal-sm">
        <div class="modal-content">
            <div class="modal-header">
                <span class="modal-title"><b>Пдтверждение инвойса</b></span>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">×</span>
                </button>
            </div>
            <div class="modal-body">
                <?= $form->field($orderInvoice, 'amount')
                    ->textInput(['type' => 'number', 'inputmode' => 'decimal', 'step' => '0.01', 'maxlength' => true, 'value' => ''])
                    ->label('Поступившая сумма по факту')
                ?>
            </div>
            <div class="modal-footer justify-content-between">
                <button type="submit" class="btn btn-primary">Подтвердить</button>
            </div>
        </div>
    </div>
    <?php ActiveForm::end(); ?>
</div>