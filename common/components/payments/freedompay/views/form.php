<?php

/* @var $arrReq array */
/* @var $action string */
/* @var $options array */

$styleBtnFirst = 'display: flex;align-items: center;margin: 1px 0px;margin-bottom: 8px;width: auto;padding-top: 8px;padding-bottom: 8px;font-size: 12px;padding: 12px 12px;padding: 3px 8px !important;font-size: 11px!important;background-color: #2c9f30 !important;border-color: #2c9f30 !important;font-weight: 500;white-space: nowrap;" data-bs-trigger="hover" data-offset="-20px -20px';
if (Yii::$app->request->getHostName() === 'umrahconnect.online') {
    $styleBtnFirst = 'display: flex;align-items: center;margin: 1px 0px;margin-bottom: 8px;width: auto;padding-top: 8px;padding-bottom: 8px;font-size: 12px;padding: 12px 12px;padding: 3px 8px !important;font-size: 11px!important;background-color: #DF9E47 !important;border-color: #DF9E47 !important;font-weight: 500;white-space: nowrap;" data-bs-trigger="hover" data-offset="-20px -20px';
}
?>

<form action="<?= $action ?>" accept-charset="utf-8" method="post" id="payment-<?= $arrReq['pg_order_id'] ?>">
    <?php foreach ($arrReq as $param_key => $param_value): ?>
        <?php if (is_iterable($param_value)): ?>
            <?php foreach ($param_value as $receipt_position_key => $receipt_position_value): ?>
                <input name="<?= $param_key ?>[<?= $receipt_position_key ?>][count]"
                       value="<?= $receipt_position_value['count'] ?>" type="hidden" autocomplete="off">
                <input name="<?= $param_key ?>[<?= $receipt_position_key ?>][name]"
                       value="<?= $receipt_position_value['name'] ?>" type="hidden" autocomplete="off">
                <input name="<?= $param_key ?>[<?= $receipt_position_key ?>][price]"
                       value="<?= $receipt_position_value['price'] ?>" type="hidden" autocomplete="off">
                <input name="<?= $param_key ?>[<?= $receipt_position_key ?>][tax_type]"
                       value="<?= $receipt_position_value['tax_type'] ?>" type="hidden" autocomplete="off">
            <?php endforeach; ?>
        <?php else: ?>
            <input name="<?= $param_key ?>" value="<?= $param_value ?>" type="hidden" autocomplete="off">
        <?php endif; ?>
    <?php endforeach; ?>
</form>

<button onclick="document.getElementById('payment-<?= $arrReq['pg_order_id'] ?>').submit();"
        class="<?= $options['class'] ?>"
        style="<?= $styleBtnFirst ?>"
>
    <?= $options['name'] ?>
</button>