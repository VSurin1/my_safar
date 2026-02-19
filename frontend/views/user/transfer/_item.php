<?php

use common\models\OrderInvoices;
use common\models\modules\ModulesState;
use common\models\modules\ModuleSettings;
use yii\web\View;
use common\models\transfer\TransferOrder;
use common\helpers\CurrencyHelper;

/** @var $this View */
/** @var $userBalance float */
/** @var $model TransferOrder */
use common\components\payments\freedompay\FreedomPay;

$curencySymbol = Yii::$app->session->get('currency');

$freedomPay = new FreedomPay([
    'baseUrl' => \Yii::$app->params['frontSite'] . '/user/transfer-pay',
    'amount' => CurrencyHelper::convertCurrency($model->fullPrice, 'usd', 'uzs'),
    'userPhone' => !empty(Yii::$app->user->identity->userDetail->phone) ? Yii::$app->user->identity->userDetail->phone : '',
    'email' => !empty(Yii::$app->user->identity->email) ? Yii::$app->user->identity->email : '',
    'orderId' => $model->id,
    'description' => 'Оплата трансфера',
]);
$moduleStateOnlinePayment = ModulesState::getState(6);
$keysForModule = ['environment', 'merchant_id', 'secret_word'];

$valuesForModule = ModuleSettings::getValuesByKeys(6, $keysForModule);

$countAdminMessages = \common\models\order_conversation\OrderConversation::countAdminMessages($model->id, 'transfer');
?>

<tr>
    <td>
        <?php if (in_array($model->status, [TransferOrder::STATUS_PAID, TransferOrder::STATUS_DONE])) { ?>

            <!--        <a href="/uploads/transfer/vouchers/--><?php //= $model->id ?><!--/voucher.pdf" class="btn btn-primary btn-lg example-popover"-->
            <!--            style="display: flex; align-items: center; margin: 1px 0px; margin-bottom: 5px; width: 174px; padding-top: 8px; padding-bottom: 8px;"-->
            <!--            data-bs-trigger="hover" data-container="body" data-bs-toggle="popover"-->
            <!--            data-bs-placement="bottom" title="Полезно знать" data-offset="-20px -20px"-->
            <!--            data-bs-content="Ваучер так же был отправлен на вашу почту">-->
            <!--            <span class="icon-import" style="color: #ffffff;margin-right: 5px;"></span>Скачать ваучер-->
            <!--        </a>-->
            <!---->
            <!--        --><?php //if ($model->transferOrderFiles) { ?>
            <!--            --><?php //foreach ($model->transferOrderFiles as $key => $transferOrderFile) { ?>
            <!--                --><?php //$downloadLink = '/user/file-download/?url=' . $transferOrderFile::FILE_ORDER_PATH . $model->id . '/' . $transferOrderFile->file ?>
            <!--                <a href="--><?php //= $downloadLink ?><!--" class="btn btn-primary btn-lg example-popover"-->
            <!--                    style="display: flex; align-items: center; margin: 1px 0px; margin-bottom: 5px; width: 174px; padding-top: 8px; padding-bottom: 8px;">-->
            <!--                    <span class="icon-import" style="color: #ffffff;margin-right: 5px;"></span>--><?php //= $transferOrderFile->title ?>
            <!--                </a>-->
            <!--            --><?php //} ?>
            <!--        --><?php //} ?>

        <?php } else if (in_array($model->status, [TransferOrder::STATUS_WAIT_MODERATOR])) { ?>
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
            data-order_id="<?= $model->id ?>" data-order_type="transfer"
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
            data-order_id="<?= $model->id ?>" data-order_type="transfer"
            style="display: flex;align-items: center;margin: 1px 0px;margin-bottom: 8px;width: auto;padding-top: 8px;padding-bottom: 8px;font-size: 12px;padding: 12px 12px;padding: 3px 8px !important;font-size: 11px!important;background-color: #2d9f31 !important;border-color: #2d9f31!important;font-weight: 400; white-space: nowrap;"
            data-bs-trigger="hover" data-offset="-20px -20px"
            data-bs-content="<?= Yii::t('app', 'Здесь собрана вся информация по стоимости и оплатам по данному заказу') ?>"
            data-bs-title="<?= Yii::t('app', 'Полезно знать') ?>">
            <span class="icon-import" style="color: #ffffff;margin-right: 5px;"></span>
            <?= Yii::t('app', 'Стоимость и сроки оплаты') ?>
        </button>
        <button class="btn-open-documents btn btn-primary btn-lg example-popover" data-order_id="<?= $model->id ?>"
            data-order_type="transfer"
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
            <h6 style="font-size: 0.9rem;">
                    <?= Yii::t('app', 'Трансфер') ?> <br>
                <span style="font-size: 11px; margin-left: 3px;"><?= $model->fromCity->title ?></span><br>
                <span
                    style="font-size: 11px; margin-left: 3px;"><?= $model->transferRoute->place_departure . ' - ' . $model->transferRoute->place_arrival ?></span><br>
            </h6>
        </span>
    </td>
    <td>
        <?= $model->transfer->title ?>
    </td>
    <td>
        <?php
        $timestampDateDepartureOrderTransfer = strtotime($model->date);
        echo date('d.m.y H:i', $timestampDateDepartureOrderTransfer);
        ?> (<?= Yii::t('app', 'заказ') ?>) <br><br>
        <?php
        $timestampDateArrivalOrderTransfer = strtotime($model->date_arrival);
        echo date('d.m.y H:i', $timestampDateArrivalOrderTransfer);
        ?> (<?= Yii::t('app', 'прилет') ?>)
    </td>
    <td><?= CurrencyHelper::convertCurrency($model->fullPrice, 'usd', 'uzs') ?> UZS / ($<?= $model->fullPrice ?>)</td>
    <td>
        <?php if (in_array($model->status, [TransferOrder::STATUS_PAID, TransferOrder::STATUS_DONE])) { ?>
            <div class="btn-success" style=" display: inline-block; padding: 3px 10px; border-radius: 3px; ">
                <?= Yii::t('app', 'Оплачен') ?>
            </div>
        <?php } else if (in_array($model->status, [TransferOrder::STATUS_WAIT_MODERATOR])) { ?>
                <div class="btn-secondary" style=" display: inline-block; padding: 3px 10px; border-radius: 3px; ">
                <?= Yii::t('app', 'В работе') ?>
                </div>
        <?php } else if (in_array($model->status, [TransferOrder::STATUS_WAIT_PAID])) { ?>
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

        <!-- Тут будет прикрепление инвойса об оплате -->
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