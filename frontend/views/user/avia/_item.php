<?php

use common\helpers\CurrencyHelper;
use common\models\OrderInvoices;
use common\models\modules\ModulesState;
use common\models\modules\ModuleSettings;
use common\components\payments\freedompay\FreedomPay;
use yii\web\View;
use common\models\avia\AviaTicketOrder;
use common\models\avia\AviaTicket;

/** @var $this View */
/** @var $userBalance float */
/** @var $model AviaTicketOrder */

$aviaTicket = $model->aviaTicket;
$aviaTicketBack = $model->aviaTicketBack;
$aviaTicketBack = $aviaTicketBack ?? $aviaTicket->bigTicket;
$aviaTicket->setCountTourists([
    AviaTicket::ADULT => $model->quantity_adults,
    AviaTicket::CHILD => $model->quantity_children,
    AviaTicket::BABY => $model->quantity_infants,
]);

$price = 0;
if ($model->user->isAgent() || $model->user->isSubAgent()) {
    $price = $model->aviaTicket->getAgentPrice($model->aviaTicketBack) + $model->getPriceAdditionalService();
} else {
    if (($model->priceWithSale < $model->price) && $model->priceWithSale > 0) {
        $price = $model->priceWithSale + $model->getPriceAdditionalService();
    } else {
        $price = $model->price + $model->getPriceAdditionalService();
    }
}

$price = CurrencyHelper::convertCurrency($price, 'usd', 'uzs');

$freedomPay = new FreedomPay([
    'baseUrl' => \Yii::$app->params['frontSite'] . '/user/avia-pay',
    'amount' => $price,
    'userPhone' => !empty(Yii::$app->user->identity->userDetail->phone) ? Yii::$app->user->identity->userDetail->phone : '',
    'email' => !empty(Yii::$app->user->identity->email) ? Yii::$app->user->identity->email : '',
    'orderId' => $model->id,
    'description' => Yii::t('app', 'Оплата авиабилета'),
]);
$moduleStateOnlinePayment = ModulesState::getState(6);
$keysForModule = ['environment', 'merchant_id', 'secret_word'];

$valuesForModule = ModuleSettings::getValuesByKeys(6, $keysForModule);

$countAdminMessages = \common\models\order_conversation\OrderConversation::countAdminMessages($model->id, 'avia');
?>
<tr>
    <td>
        <?php if (in_array($model->status, [AviaTicketOrder::STATUS_PAID, AviaTicketOrder::STATUS_DONE])) { ?>

        <?php } else if (in_array($model->status, [AviaTicketOrder::STATUS_WAIT_MODERATOR])) { ?>
                <span class="example-popover" data-bs-trigger="hover" data-bs-title="<?= Yii::t('app', 'Полезно знать') ?>"
                    data-offset="-20px -20px"
                    data-bs-content="<?= Yii::t('app', 'Обычно проверка занимает до 1 часа') ?>"><?= Yii::t('app', 'На проверке...') ?></span>
                <div class="project-status mt-4 example-popover" data-bs-trigger="hover"
                    data-bs-title="<?= Yii::t('app', 'Полезно знать') ?>" data-offset="-20px -20px"
                    data-bs-content="<?= Yii::t('app', 'Обычно проверка занимает до 1 часа') ?>">
                    <div class="media mb-0">
                    </div>
                    <div class="progress" style="height: 5px">
                        <div class="progress-bar-animated bg-primary progress-bar-striped bg-user" role="progressbar"
                            style="width: 70%" aria-valuenow="10" aria-valuemin="0" aria-valuemax="100"></div>
                    </div>
                </div><br>
        <?php } else if (in_array($model->status, [$model::STATUS_WAIT_PAID])) { ?>
                    <div class="buttons__pay"
                        style="padding-top: 15px; padding-bottom: 8px; margin-bottom: 15px; border-bottom: 1px solid #e1e6e8;">
                        <div class="buttons__pay_title"
                            style="font-size: 12px; text-align: left; margin-top: -15px; margin-bottom: 5px; font-weight: 600;">
                    <?= Yii::t('app', 'Возможности оплаты') ?>
                        </div>

                <?php if (Yii::$app->user->identity && !Yii::$app->user->identity->isSubAgent() && $moduleStateOnlinePayment == 1 && !empty($valuesForModule)) { ?>
                    <?= $freedomPay->buttonPay([
                        'name' => '<span class="icon-credit-card" style="color: #ffffff; margin-right: 5px;"></span>' . Yii::t('app', 'Оплатить картой'),
                        'class' => 'btn btn-primary btn-lg btnPay',
                    ]) ?>
                <?php } ?>
                    </div>
        <?php } ?>

        <div class="buttons__pay_title"
            style="font-size: 12px; text-align: left; margin-top: 15px; margin-bottom: 5px; font-weight: 600;">
            <?= Yii::t('app', 'Управление заявкой') ?>
        </div>

        <button class="btn-open-order-conversations btn btn-primary btn-lg example-popover"
            data-order_id="<?= $model->id ?>" data-order_type="avia"
            style="display: flex;align-items: center;margin: 1px 0px;margin-bottom: 8px;width: auto;padding-top: 8px;padding-bottom: 8px;font-size: 12px;padding: 12px 12px;padding: 3px 8px !important;font-size: 11px!important;background-color: #b7945c!important;border-color: #b7945c!important;font-weight: 500; white-space: nowrap;"
            data-bs-trigger="hover" data-offset="-20px -20px"
            data-bs-content="<?= Yii::t('app', 'Вы можете увидеть переписку с менеджером по данному заказу') ?>"
            data-bs-title="<?= Yii::t('app', 'Полезно знать') ?>">
            <span class="icon-import" style="color: #ffffff;margin-right: 5px;"></span>
            <?= Yii::t('app', 'Показать сообщения') ?>

            <?php if ($countAdminMessages) { ?>
                <span class="count-order-message-<?= $model->id ?>"
                    style="position: relative; background: #d53b48 !important;width: 18px; border-radius: 50%; height: 18px; display: flex; justify-content: center; align-items: center; color: white; right: -15px; top: -10px; ">
                    <?= $countAdminMessages ?>
                </span>
            <?php } ?>
        </button>
        <button class="btn-open-order-transactions btn btn-primary btn-lg example-popover"
            data-order_id="<?= $model->id ?>" data-order_type="avia"
            style="display: flex;align-items: center;margin: 1px 0px;margin-bottom: 8px;width: auto;padding-top: 8px;padding-bottom: 8px;font-size: 12px;padding: 12px 12px;padding: 3px 8px !important;font-size: 11px!important;background-color: #2d9f31 !important;border-color: #2d9f31!important;font-weight: 400; white-space: nowrap;"
            data-bs-trigger="hover" data-offset="-20px -20px"
            data-bs-content="<?= Yii::t('app', 'Здесь собрана вся информация по стоимости и оплатам по данному заказу') ?>"
            data-bs-title="<?= Yii::t('app', 'Полезно знать') ?>">
            <span class="icon-import" style="color: #ffffff;margin-right: 5px;"></span>
            <?= Yii::t('app', 'Стоимость и сроки оплаты') ?>
        </button>
        <button class="btn-open-documents btn btn-primary btn-lg example-popover" data-order_id="<?= $model->id ?>"
            data-order_type="avia"
            style="display: flex;align-items: center;margin: 1px 0px;margin-bottom: 8px;width: auto;padding-top: 8px;padding-bottom: 8px;font-size: 12px;padding: 12px 12px;padding: 3px 8px !important;font-size: 11px!important;font-weight: 400;background-color: #358099 !important; border-color: #358099!important; white-space: nowrap;"
            data-bs-trigger="hover" data-offset="-20px -20px"
            data-bs-content="<?= Yii::t('app', 'Здесь собраны все документы по данному заказу') ?>"
            data-bs-title="<?= Yii::t('app', 'Полезно знать') ?>">
            <span class="icon-import" style="color: #ffffff;margin-right: 5px;"></span>
            <?= Yii::t('app', 'Документы') ?>
        </button>
    </td>
    <td>
        <span>
            <h6><?= $model->aviaTicket->cityDeparture->title . ' - ' . $model->aviaTicket->cityArrival->title ?></h6>
        </span>
    </td>
    <td>
        <?= $aviaTicket->getTimeFormat($aviaTicket->time_departure, 'php: d.m.y H:i') . ' ' . (Yii::t('app', 'время отправления')) ?><br><br>
        <?= $aviaTicket->getTimeFormat($aviaTicket->time_arrival, 'php: d.m.y H:i') . ' ' . (Yii::t('app', 'время прибытия')) ?>

        <?php if ($aviaTicketBack) { ?>
            <hr>
            <p><b><?= Yii::t('app', 'Назад') ?></b></p>

            <?= $aviaTicketBack->getTimeFormat($aviaTicketBack->time_departure, 'php: d.m.y H:i') . ' ' . (Yii::t('app', 'время отправления')) ?><br><br>
            <?= $aviaTicketBack->getTimeFormat($aviaTicketBack->time_arrival, 'php: d.m.y H:i') . ' ' . (Yii::t('app', 'время прибытия')) ?>
        <?php } ?>
    </td>
    <td>
        <?= $model->aviaTicket->getClassArray($model->aviaTicket->class, true) ?>
    </td>
    <td>
        <?php if ($model->user->isAgent() || $model->user->isSubAgent()) { ?>
            <?php $aviaPrice = $model->aviaTicket->getAgentPrice($model->aviaTicketBack) ?>
        <?php } else { ?>
            <?php if (($model->priceWithSale < $model->price) && $model->priceWithSale > 0) { ?>
                <?php $aviaPrice = $model->priceWithSale + $model->getPriceAdditionalService() ?>
            <?php } else { ?>
                <?php $aviaPrice = $model->price + $model->getPriceAdditionalService() ?>
            <?php } ?>
        <?php } ?>

        <?= CurrencyHelper::convertCurrency($aviaPrice, 'usd', 'uzs') ?> UZS / ($<?= $aviaPrice ?>)
    </td>
    <td>
        <?php if (in_array($model->status, [AviaTicketOrder::STATUS_PAID, AviaTicketOrder::STATUS_DONE])) { ?>
            <div class="btn-success" style=" display: inline-block; padding: 3px 10px; border-radius: 3px; ">
                <?= Yii::t('app', 'Оплачен') ?>
            </div>
        <?php } else if (in_array($model->status, [AviaTicketOrder::STATUS_WAIT_MODERATOR])) { ?>
                <div class="btn-secondary" style=" display: inline-block; padding: 3px 10px; border-radius: 3px; ">
                <?= Yii::t('app', 'В работе') ?>
                </div>
        <?php } else if (in_array($model->status, [AviaTicketOrder::STATUS_WAIT_PAID])) { ?>
                    <div class="btn-warning" style=" display: inline-block; padding: 3px 10px; border-radius: 3px; ">
                <?php if (
                    in_array($model->status, [$model::STATUS_WAIT_PAID])
                    && $model->orderInvoiceForPay->status !== OrderInvoices::STATUS_CONFIRMED
                    && !empty($model->orderInvoicePaid->file)
                ) { ?>
                    <?= Yii::t('app', 'Инвойс находится на рассмотрении') ?>
                <?php } else { ?>
                    <?= Yii::t('app', 'Ожидает оплату') ?>
                <?php } ?>
                    </div>
        <?php } ?>

        <?php if (
            $model->orderInvoiceForPay->status !== OrderInvoices::STATUS_CONFIRMED
            && $model->orderInvoiceForPay->file && empty($model->orderInvoicePaid->file)
            && $model->status == $model::STATUS_WAIT_PAID
        ) { ?>
            <div
                style="font-size: 9px; line-height: 11px; font-weight: 600; width: 90%; background: #f2f2f2; border-left: 2px solid #af0505; padding: 5px; padding-left: 5.8px; margin-top: 10px;">
                <?= Yii::t('app', 'Не прикреплен оплаченный инвойс') ?>
                <button class="btn__more-order" type="button"
                    onclick="document.getElementById('<?= $model->id ?>_file-order-invoice-input').click();"
                    style="text-align: left; margin-right: auto; display: block; font-size: 9px; line-height: 11px; font-weight: 600; color: var(--red-color); padding: 0; border: none; border-radius: 0; background-color: transparent; letter-spacing: 0.5px;">
                    <?= Yii::t('app', 'Прикрепить') ?>
                </button>
            </div>
        <?php } ?>
    </td>
    <td>
        <span>
            <h6><?= $model->id ?></h6>
        </span>
    </td>
</tr>

<style>
    .btn_message {
        text-decoration: none !important;
        color: #000 !important;
    }

    .btn_message:hover {
        color: #000 !important;
        text-decoration: underline !important;
    }

    .order-row--files a {
        color: #000;
    }

    .btnPay {
        margin-right: 20px;
        color: #fff;
        text-decoration: none;
    }
</style>