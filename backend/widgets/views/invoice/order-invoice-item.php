<?php

use common\models\OrderInvoices;
use yii\helpers\Html;
use yii\widgets\ActiveForm;
?>

<div class="row">
    <div class="col-lg-12">
        <label>Счет на оплату: <?= Yii::$app->formatter->asCurrency($orderInvoice->getCurrentAmount(), 'KGS') ?> </label>
        <?php if (!empty($orderInvoice->paidOrderInvoice) && $orderInvoice->paidOrderInvoice->status == OrderInvoices::STATUS_CONFIRMED) { ?>
            <p>Оплачено по факту: <?= Yii::$app->formatter->asCurrency($orderInvoice->paidOrderInvoice->amount, 'KGS') ?></p>
        <?php } ?>
    </div>

    <div class="col-lg-12">
        <?php $form = ActiveForm::begin(['action' => '/invoices/order-invoice/upload-invoice']); ?>

        <div class="form-group">
            <?= $form->field($orderInvoice, 'file', [
                'template' => '{input}{error}',
            ])->fileInput([
                'id' => 'file-input-' . $orderInvoice->number,
                'style' => 'display:none;',
                'onchange' => 'this.form.submit();',
            ]) ?>

            <label for="file-input-<?= $orderInvoice->number ?>" class="btn btn-primary btn-sm" style="font-size: 12px">
                <?= !empty($orderInvoice->file) ? 'Заменить счет на опалту' : 'Загрузить счет на оплату' ?>
            </label>
        </div>

        <?= $form->field($orderInvoice, 'number')->hiddenInput(['value' => $orderInvoice->number])->label(false) ?>

        <?= $form->field($orderInvoice, 'object_id')->hiddenInput(['value' => $orderInvoice->object_id])->label(false) ?>

        <?= $form->field($orderInvoice, 'type_order')->hiddenInput(['value' => $orderInvoice->type_order])->label(false) ?>
        <?php ActiveForm::end(); ?>

        <?php if (!empty($orderInvoice->file)) { ?>
            <?= Html::a('Просмотреть', $orderInvoice->getFileLink(), [
                'target' => '_blank',
                'class' => 'btn btn-default',
            ]) ?>
        <?php } ?>

        <?php if (\common\helpers\FileHelper\ImageValidator::isImageByExtension($orderInvoice->file)) { ?>
            <div style="margin-left: 15px; display: inline;">
                <img src="<?= $orderInvoice->getIconFileLink() ?>" class="order-invoice-icon" />
            </div>
        <?php } ?>
    </div>
</div>

<?php if (!empty($orderInvoice->paidOrderInvoice->file)) { ?>
    <br />
    <br />

    <label style="margin-top: 15px">Оплаченый инвойс</label>
    <br />
    <div class="row">
        <div class="col-lg-12">
            <?= Html::a('Скачать', [
                '/invoices/order-invoice/download-paid-invoice',
                'id' => $orderInvoice->object_id,
                'typeOrder' => $orderInvoice->type_order,
                'number' => $orderInvoice->number,
            ], [
                'class' => 'btn btn-default',
                'style' => 'margin-right: 15px',
            ]) ?>

            <?= Html::a('Просмотреть', $orderInvoice->paidOrderInvoice->getFileLink(), [
                'target' => '_blank',
                'class' => 'btn btn-default',
                'style' => 'margin-left: 15px',
            ]) ?>

            <?php if (!empty($orderInvoice->paidOrderInvoice->file)) { ?>
                <div style="margin-left: 15px; display: inline;">
                    <img src="<?= $orderInvoice->paidOrderInvoice->getIconFileLink() ?>" class="order-invoice-icon"/>
                </div>
            <?php } ?>
        </div>
    </div>


    <?php if ($orderInvoice->status == OrderInvoices::STATUS_NOT_CONFIRMED) { ?>
        <br />
        <br />

        <?= Html::button('Подтвердить инвойс', [
            'class' => 'btn btn-success',
            'style' => 'margin-right: 15px; margin-top: 15px;',
            'data-toggle' => 'modal',
            'data-target' => '#modal-paid-invoice-' . $orderInvoice->number,
        ]) ?>

        <?= $this->render('_form_accept_invoice', [
            'orderInvoice' => $orderInvoice,
        ]) ?>
    <?php } ?>
<?php } elseif (!empty($orderInvoice->paidOrderInvoice)) { ?>
    <br />
    <br />

    <label style="margin-top: 15px">Оплачено картой</label>
<?php } ?>
