<?php

use common\models\hotel\HotelOrder;
use common\components\payments\freedompay\FreedomPay;
use common\models\OrderInvoices;
use common\models\modules\ModulesState;
use common\models\modules\ModuleSettings;
use yii\web\View;
use common\helpers\CurrencyHelper;

/** @var $this View */
/** @var $userBalance float */
/** @var $model HotelOrder */

$freedomPay = new FreedomPay([
    'baseUrl' => \Yii::$app->params['frontSite'] . '/user/hotel-pay',
    'amount' => CurrencyHelper::convertCurrency($model->price, 'usd', 'kgs'),
    'userPhone' => !empty(Yii::$app->user->identity->userDetail->phone) ? Yii::$app->user->identity->userDetail->phone : '',
    'email' => !empty(Yii::$app->user->identity->email) ? Yii::$app->user->identity->email : '',
    'orderId' => $model->id,
    'description' => 'Оплата отеля',
]);
$moduleStateOnlinePayment = ModulesState::getState(6);
$keysForModule = ['environment', 'merchant_id', 'secret_word'];

$valuesForModule = ModuleSettings::getValuesByKeys(6, $keysForModule);

$countAdminMessages = \common\models\order_conversation\OrderConversation::countAdminMessages($model->id, 'hotel');
?>

    <tr>
        <td>
            <?php if (in_array($model->status, [HotelOrder::STATUS_PAID, HotelOrder::STATUS_DONE])) { ?>
                <!--                <a href="/uploads/hotel/vouchers/--><?php //= $model->id ?><!--/voucher.pdf" class="btn btn-primary btn-lg example-popover"-->
                <!--                    style="display: flex; align-items: center; margin: 1px 0px; margin-bottom: 5px; width: 174px; padding-top: 8px; padding-bottom: 8px;font-size: 12px; padding: 12px 12px;"-->
                <!--                    data-bs-trigger="hover" data-container="body" data-bs-toggle="popover"-->
                <!--                    data-bs-placement="bottom" title="Полезно знать" data-offset="-20px -20px"-->
                <!--                    data-bs-content="Ваучер так же был отправлен на вашу почту">-->
                <!--                    <span class="icon-import" style="color: #ffffff;margin-right: 5px;"></span>Скачать ваучер-->
                <!--                </a>-->
            <?php } else if(in_array($model->status, [HotelOrder::STATUS_WAIT_MODERATOR])) { ?>
                <span class="example-popover" data-bs-trigger="hover" data-bs-title="<?= Yii::t('app', 'Полезно знать') ?>"
                      data-offset="-20px -20px" data-bs-content="<?= Yii::t('app', 'Обычно проверка занимает до 1 часа') ?>"><?= Yii::t('app', 'На проверке...') ?></span>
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
                <div class="buttons__pay" style="padding-top: 15px; padding-bottom: 8px; margin-bottom: 15px; border-bottom: 1px solid #e1e6e8;">
                    <div class="buttons__pay_title" style="font-size: 12px; text-align: left; margin-top: -15px; margin-bottom: 5px; font-weight: 600;">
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

            <div class="buttons__pay_title" style="font-size: 12px; text-align: left; margin-top: 15px; margin-bottom: 5px; font-weight: 600;">
                <?= Yii::t('app', 'Управление заявкой') ?>
            </div>

            <button class="btn-open-order-conversations btn btn-primary btn-lg example-popover"
                data-order_id="<?= $model->id ?>" data-order_type="hotel"
                style="display: flex;align-items: center;margin: 1px 0px;margin-bottom: 8px;width: auto;padding-top: 8px;padding-bottom: 8px;font-size: 12px;padding: 12px 12px;padding: 3px 8px !important;font-size: 11px!important;background-color: #b7945c!important;border-color: #b7945c!important;font-weight: 500; white-space: nowrap;"
                data-bs-trigger="hover"
                data-offset="-20px -20px"
                data-bs-content="<?= Yii::t('app', 'Вы можете увидеть переписку с менеджером по данному заказу') ?>"
                data-bs-title="<?= Yii::t('app', 'Полезно знать') ?>">
                <span class="icon-import" style="color: #ffffff;margin-right: 5px;"></span>
                <?= Yii::t('app', 'Показать сообщения') ?>

                <?php if ($countAdminMessages) { ?>
                    <span class="count-order-message-<?= $model->id ?>" style="position: relative; background: #d53b48 !important;width: 18px; border-radius: 50%; height: 18px; display: flex; justify-content: center; align-items: center; color: white; right: -15px; top: -10px; ">
                        <?= $countAdminMessages ?>
                    </span>
                <?php } ?>
            </button>
            <button class="btn-open-order-transactions btn btn-primary btn-lg example-popover"
                data-order_id="<?= $model->id ?>" data-order_type="hotel"
                style="display: flex;align-items: center;margin: 1px 0px;margin-bottom: 8px;width: auto;padding-top: 8px;padding-bottom: 8px;font-size: 12px;padding: 12px 12px;padding: 3px 8px !important;font-size: 11px!important;background-color: #2d9f31 !important;border-color: #2d9f31!important;font-weight: 400; white-space: nowrap;"
                data-bs-trigger="hover" data-offset="-20px -20px"
                data-bs-content="<?= Yii::t('app', 'Здесь собрана вся информация по стоимости и оплатам по данному заказу') ?>"
                data-bs-title="<?= Yii::t('app', 'Полезно знать') ?>">
                <span class="icon-import" style="color: #ffffff;margin-right: 5px;"></span>
                <?= Yii::t('app', 'Стоимость и сроки оплаты') ?>
            </button>
            <button class="btn-open-documents btn btn-primary btn-lg example-popover"
                data-order_id="<?= $model->id ?>" data-order_type="hotel"
                style="display: flex;align-items: center;margin: 1px 0px;margin-bottom: 8px;width: auto;padding-top: 8px;padding-bottom: 8px;font-size: 12px;padding: 12px 12px;padding: 3px 8px !important;font-size: 11px!important;font-weight: 400;background-color: #358099 !important; border-color: #358099!important; white-space: nowrap;"
                data-bs-trigger="hover" data-offset="-20px -20px"
                data-bs-content="<?= Yii::t('app', 'Здесь собраны все документы по данному заказу') ?>"
                data-bs-title="<?= Yii::t('app', 'Полезно знать') ?>">
                <span class="icon-import" style="color: #ffffff;margin-right: 5px;"></span>
                <?= Yii::t('app', 'Документы') ?>
            </button>
        </td>
        <td style='position: relative; text-align: center'>
            <img src="<?= $model->modelsRoom[0]->hotel->getMainImage() ?>" alt="dubai">

            <span class="badge badge-primary bg-info"
                style="position: absolute;    left: 3.5%;color: #ffffff;margin-left: 3px;font-size: 12px;font-weight: 500;padding: 6px 10px;background-color: #2575bf !important;border-radius: 0px;"><?= Yii::t('app', 'с') ?>
                <?= Yii::$app->formatter->asDate($model->date_from, 'php:d.m.y') ?></span>
            <span class="badge badge-primary bg-info"
                style="position: absolute;right: 5%;color: #ffffff;margin-left: 3px;font-size: 12px;font-weight: 500;padding: 6px 10px;background-color: #2575bf !important;border-radius: 0px;"><?= Yii::t('app', 'по') ?>
                <?= Yii::$app->formatter->asDate($model->date_to, 'php:d.m.y') ?></span>
        </td>
        
        <td>
            <div class="hotel-slider-1" data-id="<?= $model->id ?>">
                <?php foreach ($model->modelsRoom as $key => $item) { ?>
                    <div class="hotel-slider-1__item" style='position: relative;' data-key="<?= $item->id ?>">
                        <span class="badge badge-primary bg-info"
                            style="position: absolute;    left: 3.5%;color: #ffffff;margin-left: 3px;font-size: 12px;font-weight: 500;padding: 6px 10px;background-color: #2575bf !important;border-radius: 0px;"><?= Yii::t('app', 'с') ?>
                            <?= Yii::$app->formatter->asTime($item->hotel->settlement_time, 'HH:mm') ?></span>
                        <span class="badge badge-primary bg-info"
                            style="position: absolute;right: 5%;color: #ffffff;margin-left: 3px;font-size: 12px;font-weight: 500;padding: 6px 10px;background-color: #2575bf !important;border-radius: 0px;"><?= Yii::t('app', 'до') ?>
                            <?= Yii::$app->formatter->asTime($item->hotel->eviction_time, 'HH:mm') ?></span>
                        <img src="/uploads/hotels/<?= $item->hotel->id ?>/rooms/<?= $item->id ?>/<?= $item->main_photo ?>">
                    </div>
                <?php } ?>
            </div>
        </td>
        <td class="hotel__item-info">
        <span class="hotel-count-rooms"><b><?= Yii::t('app', 'Заказано') ?>: </b>
            <?php $countArrayRooms = count($model->modelsRoom);
            if ($countArrayRooms === 1) {
                echo $countArrayRooms . ' ' .Yii::t('app', 'номер');
            } else if ($countArrayRooms > 1 && $countArrayRooms < 5) {
                echo $countArrayRooms . ' ' . Yii::t('app', 'номера');
            } else {
                echo $countArrayRooms . ' ' . Yii::t('app', 'номеров');
            } ?></span>
        <span class="hotel-slider-2" style="width: 130px; margin: 0 auto;" data-id="<?= $model->id ?>">
            <?php foreach ($model->modelsRoom as $key => $item) { ?>
                <p data-key="<?= $item->id ?>"> <b><?= Yii::t('app', 'Отель') ?>: </b><?= $item->hotel->title?>, <b><?= Yii::t('app', 'Номер') ?>: </b><?= $item->title ?> </p>
            <?php } ?>
        </span>
        </td>
        <td><?= CurrencyHelper::convertCurrency($model->price, 'usd', 'kgs') ?> KGS / ($<?= $model->price ?>)</td>
        <td>
            <?php if (in_array($model->status, [HotelOrder::STATUS_PAID, HotelOrder::STATUS_DONE])) { ?>
                <div class="btn-success"
                    style=" display: inline-block; padding: 3px 10px; border-radius: 3px; "> <?= Yii::t('app', 'Оформлен') ?>
                </div>
            <?php } else if(in_array($model->status, [HotelOrder::STATUS_WAIT_MODERATOR])) { ?>
                <div class="btn-secondary"
                    style=" display: inline-block; padding: 3px 10px; border-radius: 3px; "> <?= Yii::t('app', 'В работе') ?>
                </div>
            <?php } else if(in_array($model->status, [HotelOrder::STATUS_WAIT_PAID])) { ?>
                <div class="btn-warning"
                     style=" display: inline-block; padding: 3px 10px; border-radius: 3px; ">
                    <?php if (
                        in_array($model->status, [$model::STATUS_WAIT_PAID])
                        && $model->orderInvoiceForPay->status !== OrderInvoices::STATUS_CONFIRMED
                        && !empty($model->orderInvoicePaid->file)
                    ) { ?>
                        <?= Yii::t('app', 'Инвойс находится на рассмотрении') ?>
                    <?php } else { ?>
                        <?= Yii::t('app', 'Ожидает оплаты') ?>
                    <?php } ?>
                </div>
            <?php } ?>

            <?php if (
                $model->orderInvoiceForPay->status !== OrderInvoices::STATUS_CONFIRMED
                && $model->orderInvoiceForPay->file && empty($model->orderInvoicePaid->file)
                && $model->status == $model::STATUS_WAIT_PAID
            ) { ?>
                <div style="font-size: 9px; line-height: 11px; font-weight: 600; width: 90%; background: #f2f2f2; border-left: 2px solid #af0505; padding: 5px; padding-left: 5.8px; margin-top: 10px;">
                    <?= Yii::t('app', 'Не прикреплен оплаченный инвойс') ?>
                    <button class="btn__more-order"
                            type="button"
                            onclick="document.getElementById('<?= $model->id ?>_file-order-invoice-input').click();"
                            style="text-align: left; margin-right: auto; display: block; font-size: 9px; line-height: 11px; font-weight: 600; color: var(--red-color); padding: 0; border: none; border-radius: 0; background-color: transparent; letter-spacing: 0.5px;"
                    >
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