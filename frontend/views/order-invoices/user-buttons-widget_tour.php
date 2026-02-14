<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;
use common\models\OrderInvoices;

/* @var object $model */
/* @var string $typeOrder */

$styleBtnSecond = 'display: flex;align-items: center;margin: 1px 0px;margin-bottom: 8px;width: auto;padding-top: 8px;padding-bottom: 8px;font-size: 12px;padding: 12px 12px;padding: 3px 8px !important;font-size: 11px!important;background-color: #2c9f30 !important;border-color: #2c9f30 !important;font-weight: 500;white-space: nowrap;" data-bs-trigger="hover" data-offset="-20px -20px';
if (Yii::$app->request->getHostName() === 'umrahconnect.online') {
    $styleBtnSecond = 'max-width: max-content; display: flex;align-items: center;margin: 1px 0px;margin-bottom: 8px;width: auto;padding-top: 8px;padding-bottom: 8px;font-size: 12px;padding: 12px 12px;padding: 3px 8px !important;font-size: 11px!important; background-color: #9C292D !important;border-color: #9C292D !important;font-weight: 500;white-space: nowrap;';
}
?>

<?php if (
    $model->orderInvoiceLastForPay->status !== OrderInvoices::STATUS_CONFIRMED
    && !empty($model->orderInvoiceLastForPay->file)
    && empty($model->orderInvoiceLastForPaid->file)
) { ?>
    <div class="invoice-order-form" style="display: none">
        <div class="row">
            <div class="col-lg-12">
                <?php $form = ActiveForm::begin(['action' => '/invoices/order-invoice/upload-invoice/']); ?>

                <?= $form->field($model->orderInvoiceLastForPaid, 'file')
                    ->fileInput([
                        'onchange' => 'this.form.submit();',
                        'style' => 'display:none;',
                        'id' => $model->id . '_file-order-invoice-input',
                    ])
                    ->label(false) ?>

                <?= $form->field($model->orderInvoiceLastForPaid, 'object_id')->hiddenInput(['value' => $model->id])->label(false) ?>

                <?= $form->field($model->orderInvoiceLastForPaid, 'type_order')->hiddenInput(['value' => $model->orderInvoiceLastForPaid->type_order])->label(false) ?>

                <?php ActiveForm::end(); ?>
                <br>
            </div>
        </div>
    </div>

    <?php
        $btnDownload =  '
            <button class="btn btn-primary btn-lg example-popover" style="'.$styleBtnSecond.'" >
                <span class="icon-import" style="color: #ffffff;margin-right: 5px;"></span>
                ' . Yii::t('app', 'Скачать счет №'.$model->orderInvoiceLastForPay->number.' на оплату') . '       
            </button>
        ';
    ?>

    <?= Html::a($btnDownload, [
            '/invoices/order-invoice/download-paid-invoice/',
            'id' => $model->id,
            'typeOrder' => $typeOrder,
        ]
    ) ?>
<?php } ?>

<style>
    .invoice-order-form form {
        display: flex;
        flex-direction: column;
        align-items: flex-start;
    }
    .invoice-order-form form .form-group {
        margin-bottom: 0;
    }
    .invoice-order-form span {
        text-align: left;
    }
    .field-orderinvoices-file {
        margin-bottom: 0;
    }

    .btn-order-invoice-download {
        display: flex;
        align-items: center;
        margin: 1px 0px;
        margin-bottom: 5px;
        width: 174px;
        padding-top: 8px;
        padding-bottom: 8px;
    }

    .order-invoice-icon {
        width: 55px !important;
        height: 55px !important;
        object-fit: cover !important;
    }
</style>