<?php

use yii\helpers\Html;
?>

<div class="panel panel-default panel-invoice">
    <div class="row">
        <?php foreach ($orderInvoices as $orderInvoice) { ?>
            <div class="col-lg-3">
                <?= $this->render('order-invoice-item', [
                    'orderInvoice' => $orderInvoice,
                    'tourOrder' => $tourOrder,
                ]); ?>
            </div>
        <?php } ?>

        <div class="col-lg-12" style="margin-top: 70px;">
            <?= Html::button($isSubAgent ? 'Пополнить баланс агенту' : 'Пополнить баланс', [
                'class' => 'btn btn-primary',
                'style' => 'margin-right: 15px;',
                'data-toggle' => 'modal',
                'data-target' => '#modal-sm',
            ]) . ' Текуший баланс ' . $modelOrderForPay->order->user->firstRole->description . ': ' . $balance; ?>
        </div>
    </div>
</div>

<?= $this->render('_form_top_up_balance', [
    'modelUserTransaction' => $modelUserTransaction,
    'userId' => $userId,
]) ?>
