<?php

use common\models\OrderInvoices;
use common\models\modules\ModulesState;
use common\models\modules\ModuleSettings;
use yii\web\View;
use yii\bootstrap4\Html;
use common\models\visa\VisaOrder;
use common\components\payments\freedompay\FreedomPay;
use common\helpers\CurrencyHelper;

/** @var $this View */
/** @var $userBalance float */
/** @var $model VisaOrder */

$curencySymbol = Yii::$app->session->get('currency');

$freedomPay = new FreedomPay([
    'baseUrl' => \Yii::$app->params['frontSite'] . '/user/visa-pay',
    'amount' => CurrencyHelper::convertCurrency($model->fullPrice, 'usd', 'uzs'),
    'userPhone' => !empty(Yii::$app->user->identity->userDetail->phone) ? Yii::$app->user->identity->userDetail->phone : '',
    'email' => !empty(Yii::$app->user->identity->email) ? Yii::$app->user->identity->email : '',
    'orderId' => $model->id,
    'description' => 'Оплата визы',
]);
$moduleStateOnlinePayment = ModulesState::getState(6);
$keysForModule = ['environment', 'merchant_id', 'secret_word'];

$valuesForModule = ModuleSettings::getValuesByKeys(6, $keysForModule);

$countAdminMessages = \common\models\order_conversation\OrderConversation::countAdminMessages($model->id, 'visa');
?>

<tr data-id="<?= $model->id ?>">
    <td>
        <?php if (in_array($model->status, [VisaOrder::STATUS_PAID, VisaOrder::STATUS_DONE])) { ?>

            <!--            <a href="/uploads/visa/vouchers/--><?php //= $model->id ?><!--/voucher.pdf" class="btn btn-primary btn-lg example-popover"-->
            <!--                style="display: flex; align-items: center; margin: 1px 0px; margin-bottom: 5px; width: 174px; padding-top: 8px; padding-bottom: 8px;font-size: 12px; padding: 12px 12px;"-->
            <!--                data-bs-trigger="hover" data-container="body" data-bs-toggle="popover"-->
            <!--                data-bs-placement="bottom" title="Полезно знать" data-offset="-20px -20px"-->
            <!--                data-bs-content="Ваучер так же был отправлен на вашу почту">-->
            <!--                <span class="icon-import" style="color: #ffffff;margin-right: 5px;"></span>Скачать ваучер-->
            <!--            </a>-->
            <!---->
            <!---->
            <!--            --><?php //if ($model->visaOrderFiles) { ?>
            <!--                --><?php //foreach ($model->visaOrderFiles as $key => $visaOrderFile) { ?>
            <!--                    --><?php //$downloadLink = '/user/file-download/?url=' . $visaOrderFile::FILE_ORDER_PATH . $model->id . '/' . $visaOrderFile->file ?>
            <!--                    <a href="--><?php //= $downloadLink ?><!--" class="btn btn-primary btn-lg example-popover"-->
            <!--                        style="display: flex; align-items: center; margin: 1px 0px; margin-bottom: 5px; width: 174px; padding-top: 8px; padding-bottom: 8px;font-size: 12px; padding: 12px 12px;">-->
            <!--                        <span class="icon-import" style="color: #ffffff;margin-right: 5px;"></span>--><?php //= $visaOrderFile->title ?>
            <!--                    </a>-->
            <!--                --><?php //} ?>
            <!--            --><?php //} ?>

        <?php } else if (in_array($model->status, [VisaOrder::STATUS_WAIT_MODERATOR])) { ?>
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
            data-order_id="<?= $model->id ?>" data-order_type="visa"
            style="display: flex;align-items: center;margin: 1px 0px;margin-bottom: 8px;width: auto;padding-top: 8px;padding-bottom: 8px;font-size: 12px;padding: 12px 12px;padding: 3px 8px !important;font-size: 11px!important;background-color: #b7945c!important;border-color: #b7945c!important;font-weight: 500; white-space: nowrap;"
            data-bs-trigger="hover" data-offset="-20px -20px" data-bs-title="<?= Yii::t('app', 'Полезно знать') ?>"
            data-bs-content="<?= Yii::t('app', 'Вы можете увидеть переписку с менеджером по данному заказу') ?>">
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
            data-order_id="<?= $model->id ?>" data-order_type="visa"
            style="display: flex;align-items: center;margin: 1px 0px;margin-bottom: 8px;width: auto;padding-top: 8px;padding-bottom: 8px;font-size: 12px;padding: 12px 12px;padding: 3px 8px !important;font-size: 11px!important;background-color: #2d9f31 !important;border-color: #2d9f31!important;font-weight: 400; white-space: nowrap;"
            data-bs-trigger="hover" data-offset="-20px -20px" data-bs-title="<?= Yii::t('app', 'Полезно знать') ?>"
            data-bs-content="<?= Yii::t('app', 'Здесь собрана вся информация по стоимости и оплатам по данному заказу') ?>">
            <span class="icon-import" style="color: #ffffff;margin-right: 5px;"></span>
            <?= Yii::t('app', 'Стоимость и сроки оплаты') ?>
        </button>
        <button class="btn-open-documents btn btn-primary btn-lg example-popover" data-order_id="<?= $model->id ?>"
            data-order_type="visa"
            style="display: flex;align-items: center;margin: 1px 0px;margin-bottom: 8px;width: auto;padding-top: 8px;padding-bottom: 8px;font-size: 12px;padding: 12px 12px;padding: 3px 8px !important;font-size: 11px!important;font-weight: 400;background-color: #358099 !important; border-color: #358099!important; white-space: nowrap;"
            data-bs-trigger="hover" data-offset="-20px -20px"
            data-bs-original-title="<?= Yii::t('app', 'Полезно знать') ?>"
            data-bs-content="<?= Yii::t('app', 'Здесь собраны все документы по данному заказу') ?>">
            <span class="icon-import" style="color: #ffffff;margin-right: 5px;"></span>
            <?= Yii::t('app', 'Документы') ?>
        </button>
        <button class="btn btn-primary btn-lg example-popover btn__more-order-visa" type="button" data-bs-toggle="modal"
            data-bs-target=".bd-example-modal-lg"
            style="display: flex;align-items: center;margin: 1px 0px;margin-bottom: 0px;width: auto;padding-top: 8px;padding-bottom: 8px;font-size: 12px;padding: 12px 12px;padding: 3px 8px !important;font-size: 11px!important;font-weight: 400;background-color: #6a7fba !important; border-color: #6a7fba!important; white-space: nowrap;"
            data-offset="-20px -20px" data-bs-title="<?= Yii::t('app', 'Полезно знать') ?>"
            data-bs-content="<?= Yii::t('app', 'Вы можете увидеть всех туристов в этом заказе') ?>">
            <span class="icon-import" style="color: #ffffff;margin-right: 5px;"></span>
            <?= Yii::t('app', 'Туристы') ?>
        </button>
    </td>
    <td style="position:relative;">
        <span>
            <h6> <?= $model->visaView->title ?> <br><span class="badge badge-primary bg-info"
                    style="color: #ffffff;margin-left: 3px;font-size: 10px; background-color: rgb(72 115 129 / 48%) !important;">
                    <?php if ($model->people_count > 1) { ?>
                        <?= Yii::t('app', 'для') ?>     <?= $model->people_count ?>     <?= Yii::t('app', 'человек') ?>
                    <?php } else { ?>
                        <?= Yii::t('app', 'для') ?>     <?= $model->people_count ?>     <?= Yii::t('app', 'человека') ?>
                    <?php } ?>
                </span>
            </h6>
        </span>
        <!--        <button class="btn btn-pill btn-outline-light btn-air-light btn-xs txt-dark btn__more-order-visa" type="button"-->
        <!--            title="btn btn-pill btn-outline-light btn-air-light btn-xs" data-bs-toggle="modal"-->
        <!--            data-bs-target=".bd-example-modal-lg"-->
        <!--            style="position: absolute;right: 1px;bottom: 1px;background-color: rgb(255 255 255) !important;border-color: rgb(255 255 255 / 0%) !important;box-shadow: 0 5px 10px 2px rgb(255 255 255 / 40%) !important;padding: 2px 3px;font-size: 10px;color: #2474bf!important;font-weight: 600;font-style: italic;">Подробнее</button>-->
    </td>
    <td>
        <?= $model->country->title ?? '' ?>
    </td>
    <td><?= CurrencyHelper::convertCurrency($model->fullPrice, 'usd', 'uzs') ?> UZS / ($<?= $model->fullPrice ?>)</td>
    <td>
        <?php if (in_array($model->status, [VisaOrder::STATUS_PAID, VisaOrder::STATUS_DONE])) { ?>
            <div class="btn-success" style=" display: inline-block; padding: 3px 10px; border-radius: 3px; ">
                <?= Yii::t('app', 'Оплачен') ?>
            </div>
        <?php } else if (in_array($model->status, [VisaOrder::STATUS_WAIT_MODERATOR])) { ?>
                <div class="btn-secondary" style=" display: inline-block; padding: 3px 10px; border-radius: 3px; ">
                <?= Yii::t('app', 'В работе') ?>
                </div>
        <?php } else if (in_array($model->status, [VisaOrder::STATUS_WAIT_PAID])) { ?>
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