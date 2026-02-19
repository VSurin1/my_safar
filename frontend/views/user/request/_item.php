<?php

/** @var $this View */
/** @var $model Order */
/** @var $userBalance float */
/* @var $freedomPay common\components\payments\freedompay\FreedomPay */

use common\components\payments\freedompay\FreedomPay;
use common\helpers\TextHelper;
use common\helpers\tour\TourPriceHelper;
use common\models\Order;
use common\models\OrderInvoices;
use common\models\modules\ModulesState;
use common\models\modules\ModuleSettings;
use yii\helpers\Html;
use yii\web\View;
use common\helpers\tour\OrderHelper;

$title = current($model->orderItems)->model->tourCore->title ?? '';
$tourPriceOld = $model->pricePackage;
$tourPrice = $model->pricePackage;
$priceForFreedompay = $model->orderInvoiceLastForPay->getCurrentAmount();


$styleBtnFirst = 'max-width: max-content; display: flex;align-items: center;margin: 1px 0px;margin-bottom: 8px;width: auto;padding-top: 8px;padding-bottom: 8px;font-size: 12px;padding: 12px 12px;padding: 3px 8px !important;font-size: 11px!important;background-color: #2c9f30 !important;border-color: #2c9f30 !important;font-weight: 500;white-space: nowrap;';
$styleBtnSecond = 'margin-right: auto;display: block;font-size: 9px;line-height: 11px;font-weight: 600;border: 1px solid var(--red-color);letter-spacing: 0.5px;margin-top: 8px;border-radius: 4px;color: var(--red-color);padding: 5px 11px;background: transparent;width: 90%;text-align: center;';
if (Yii::$app->request->getHostName() === 'umrahconnect.online') {
    $styleBtnFirst = 'max-width: max-content; display: flex;align-items: center;margin: 1px 0px;margin-bottom: 8px;width: auto;padding-top: 8px;padding-bottom: 8px;font-size: 12px;padding: 12px 12px;padding: 3px 8px !important;font-size: 11px!important; background-color: #375966 !important;border-color: #375966 !important;font-weight: 500;white-space: nowrap;';
    $styleBtnSecond = 'margin-right: auto;display: block;font-size: 9px;line-height: 11px;font-weight: 600;border: 1px solid #9C292D;letter-spacing: 0.5px;margin-top: 8px;border-radius: 4px;color: #9C292D;padding: 5px 11px;background: transparent;width: 90%;text-align: center;';
}


$commissionForAgent = 0;
if (!empty($modelTour)) {
    $modelTourPriceHelper = new TourPriceHelper(current($model->orderItems)->model->modelTour, [
        'countAdults' => current($model->orderItems)->model->prepareDataForOrder['number_of_adults'],
        'countChildren' => current($model->orderItems)->model->prepareDataForOrder['number_of_children'],
        'countBaby' => current($model->orderItems)->model->prepareDataForOrder['number_of_baby'],
        'idRoomTypePlacement' => current($model->orderPackage)->types_room,
        'visaId' => current($model->orderItems)->model->tour_visa_id ?? 1,
        'foodId' => current($model->orderItems)->model->tour_food_id ?? 1,
    ]);

    if ($model->user->isAgent() || $model->user->isSubAgent()) {
        $tourPrice = $modelTourPriceHelper->calculateSalePrice()->getPrice();
        $tourPriceOld = $modelTourPriceHelper->calculatePriceForAgent($model->user)->getPrice();
    } else {
        $tourPrice = $modelTourPriceHelper->calculatePrice()->getPrice();
        $tourPriceOld = $modelTourPriceHelper->calculateSalePrice()->getPrice();
    }

    $tourPrice += $model->priceAdditionalService;
    $tourPriceOld += $model->priceAdditionalService;

    //Комиссия агента
    $commissionForAgent = $modelTourPriceHelper->calculateProfitForAgent()->getAgentCommision($model->user->id);
}

$tourPrice = $model->admin_price_with_sale ?? $tourPrice;
$tourPriceOld = $model->admin_price ?? $tourPriceOld;

$freedomPay = new FreedomPay([
    'baseUrl' => \Yii::$app->params['frontSite'] . '/user/request-pay',
    'amount' => $priceForFreedompay,
    'userPhone' => !empty(Yii::$app->user->identity->userDetail->phone) ? Yii::$app->user->identity->userDetail->phone : '',
    'email' => !empty(Yii::$app->user->identity->email) ? Yii::$app->user->identity->email : '',
    'orderId' => $model->id,
    'description' => 'Оплата тура',
]);
$moduleStateOnlinePayment = ModulesState::getState(6);
$keysForModule = ['environment', 'merchant_id', 'secret_word'];

$valuesForModule = ModuleSettings::getValuesByKeys(6, $keysForModule);

$countAdminMessages = \common\models\order_conversation\OrderConversation::countAdminMessages($model->id, 'tour');
?>

<tr data-id="<?= current($model->orderItems)->order_id ?>">
    <td>
        <?php if (in_array($model->status, [$model::STATUS_PAID, $model::STATUS_DONE])) { ?>
            <!-- тут был закоментированный код, смотреть в гит -->
        <?php } else if (in_array($model->status, [$model::STATUS_WAIT_MODERATOR])) { ?>
                <span class="example-popover" data-bs-trigger="hover" data-container="body" data-bs-toggle="popover"
                    title="<?= Yii::t('app', 'Полезно знать') ?>" data-offset="-20px -20px"
                    data-bs-content="<?= Yii::t('app', 'Обычно проверка занимает до 1 часа') ?>"><?= Yii::t('app', 'На проверке...') ?></span>
                <div class="project-status mt-4 example-popover" data-bs-trigger="hover" data-container="body"
                    data-bs-toggle="popover" title="<?= Yii::t('app', 'Полезно знать') ?>" data-offset="-20px -20px"
                    data-bs-content="<?= Yii::t('app', 'Обычно проверка занимает до 1 часа') ?>">
                    <div class="media mb-0">
                    </div>
                    <div class="progress" style="height: 5px">
                        <div class="progress-bar-animated bg-primary progress-bar-striped bg-user" role="progressbar"
                            style="width: 70%" aria-valuenow="10" aria-valuemin="0" aria-valuemax="100"></div>
                    </div>
                </div><br>
        <?php } else if (in_array($model->status, [$model::STATUS_WAIT_PAID])) { ?>
                    <div class="buttons__pay" style="padding-bottom: 8px; margin-bottom: 15px; border-bottom: 1px solid #e1e6e8;">
                        <div class="buttons__pay_title"
                            style="font-size: 12px; text-align: left; margin-top: -15px; margin-bottom: 5px; font-weight: 600;">
                    <?= Yii::t('app', 'Возможности оплаты') ?>
                        </div>

                <?php if (
                    Yii::$app->user->identity
                    && !empty($valuesForModule)
                    && $model->orderInvoiceLastForPay->status !== OrderInvoices::STATUS_CONFIRMED
                    && empty($model->orderInvoiceLastForPaid->file)
                    && $userBalance >= $price
                ) { ?>
                    <?= Html::a('<span class="icon-money" style="color: #ffffff;"></span>' . Yii::t('app', 'Оплатить с баланса'), ['/user/requests', 'id' => $model->id], [
                        'class' => 'btn btn-primary btn-lg',
                        'onclick' => "if (this.clicked) return false; this.clicked = true; setTimeout(() => { this.clicked = false;}, 50000);",
                        'style' => $styleBtnFirst,
                    ]) ?>
                <?php } ?>

                <?php if (
                    $model->orderInvoiceLastForPay->status !== OrderInvoices::STATUS_CONFIRMED
                    && empty($model->orderInvoiceLastForPaid->file)
                ) {
                    echo $this->render('/order-invoices/user-buttons-widget_tour', [
                        'model' => $model,
                        'typeOrder' => OrderInvoices::TYPE_ORDER_TOUR,
                    ]);
                } ?>

                <?php if (
                    (
                        in_array($model->status, [$model::STATUS_WAIT_PAID])
                        && $model->orderInvoiceLastForPay->status !== OrderInvoices::STATUS_CONFIRMED
                        && (empty($model->orderInvoiceLastForPay->file) || !empty($model->orderInvoiceLastForPaid->file))
                    )
                ) { ?>
                        <?php
                        $bodyModal = Yii::t('app', 'Чек об оплате находится на рассмотрении');
                        if (empty($model->orderInvoiceLastForPaid->file)) {
                            $bodyModal = Yii::t('app', 'В ожидании прикрепления чека на оплату');
                        }
                        ?>

                    <?= $this->render('@frontend/views/user/request/_alert_info_about_pay', [
                        'id' => $model->id,
                        'title' => Yii::t('app', 'Информация по оплате'),
                        'body' => $bodyModal,
                    ]) ?>
                <?php } ?>

                <?php if (
                    Yii::$app->user->identity
                    && $moduleStateOnlinePayment == 1
                    && !empty($valuesForModule)
                    && $model->orderInvoiceLastForPay->status !== OrderInvoices::STATUS_CONFIRMED
                    && empty($model->orderInvoiceLastForPaid->file)
                ) { ?>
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
            data-order_id="<?= $model->id ?>" data-order_type="tour"
            style="display: flex;align-items: center;margin: 1px 0px;margin-bottom: 8px;width: auto;padding-top: 8px;padding-bottom: 8px;font-size: 12px;padding: 12px 12px;padding: 3px 8px !important;font-size: 11px!important;background-color: #b7945c!important;border-color: #b7945c!important;font-weight: 500; white-space: nowrap;"
            data-offset="-20px -20px" <span class="icon-import" style="color: #ffffff;margin-right: 5px;"></span>
            <?= Yii::t('app', 'Показать сообщения') ?>

            <?php if ($countAdminMessages) { ?>
                <span class="count-order-message-<?= $model->id ?>"
                    style="position: relative; background: #d53b48 !important;width: 18px; border-radius: 50%; height: 18px; display: flex; justify-content: center; align-items: center; color: white; right: -15px; top: -10px; ">
                    <?= $countAdminMessages ?>
                </span>
            <?php } ?>
        </button>
        <button class="btn-open-order-transactions btn btn-primary btn-lg example-popover"
            data-order_id="<?= $model->id ?>" data-order_type="tour"
            style="display: flex;align-items: center;margin: 1px 0px;margin-bottom: 8px;width: auto;padding-top: 8px;padding-bottom: 8px;font-size: 12px;padding: 12px 12px;padding: 3px 8px !important;font-size: 11px!important;background-color: #2d9f31 !important;border-color: #2d9f31!important;font-weight: 400; white-space: nowrap;"
            data-offset="-20px -20px" <span class="icon-import" style="color: #ffffff;margin-right: 5px;"></span>
            <?= Yii::t('app', 'Стоимость и сроки оплаты') ?>
        </button>
        <button class="btn-open-documents btn btn-primary btn-lg example-popover" data-order_id="<?= $model->id ?>"
            data-order_type="tour"
            style="display: flex;align-items: center;margin: 1px 0px;margin-bottom: 8px;width: auto;padding-top: 8px;padding-bottom: 8px;font-size: 12px;padding: 12px 12px;padding: 3px 8px !important;font-size: 11px!important;font-weight: 400;background-color: #358099 !important; border-color: #358099!important; white-space: nowrap;"
            data-offset="-20px -20px" <span class="icon-import" style="color: #ffffff;margin-right: 5px;"></span>
            <?= Yii::t('app', 'Документы') ?>
        </button>
        <button class="btn btn-primary btn-lg example-popover btn__more-order" type="button"
            data-bs-target=".bd-example-modal-lg"
            style="display: flex;align-items: center;margin: 1px 0px;margin-bottom: 0px;width: auto;padding-top: 8px;padding-bottom: 8px;font-size: 12px;padding: 12px 12px;padding: 3px 8px !important;font-size: 11px!important;font-weight: 400;background-color: #6a7fba !important; border-color: #6a7fba!important; white-space: nowrap;"
            data-bs-toggle="modal" data-offset="-20px -20px" <span class="icon-import"
            style="color: #ffffff;margin-right: 5px;"></span>
            <?= Yii::t('app', 'Туристы') ?>
        </button>
    </td>
    <td style="display: none;">
        <span>
            <h6>
                <?php
                foreach ($model->orderTourist as $key => $tourist) {
                    echo $tourist->first_name . ' ' . $tourist->last_name . '<br>';
                }
                ?>
            </h6>
        </span>
    </td>
    <td style="display: none;" class="table__city">
        <span>
            <h6>
                <?php
                $result = [];
                foreach (current($model->orderItems)->model->modelTour->tourCore->tourCoreCityTo as $item) {
                    $result[] = $item->city->title;
                }

                echo implode(', ', $result);
                ?>
                <?= current($model->orderItems)->model->toCityName->title ?>
            </h6>
        </span>
    </td>
    <td style="position: relative;">
        <span>
            <h6> <?= $title ?>
                <?php if (!empty($model->orderPackage)) { ?>
                    <span class="badge badge-primary bg-info"
                        style="color: #ffffff;margin-left: 3px;font-size: 10px;        background-color: rgb(72 115 129 / 48%) !important;">
                        <?php foreach ($model->orderPackage as $item) { ?>
                            <?= ((!empty(current($model->orderItems)->model->from_city)) ? Yii::t('app', 'Тур с перелетом') : Yii::t('app', 'Тур без перелета')) ?>
                        <?php } ?>
                    </span>
                <?php } ?>
            </h6>
        </span>
        <?php
        foreach ($model->orderTourist as $key => $tourist) {
            if ($tourist->not_document == 1) { ?>
                <div
                    style=" position: absolute; bottom: 7px; right: 10px; font-size: 9px; line-height: 11px; font-weight: 600; width: 90%; background: #f2f2f2; border-left: 2px solid #af0505; padding: 5px; padding-left: 5.8px; ">
                    <?= Yii::t('app', 'Не все документы добавлены') ?>
                    <button class="btn__more-order" type="button" data-bs-target=".bd-example-modal-lg"
                        style="text-align: left; margin-right: auto; display: block; font-size: 9px; line-height: 11px; font-weight: 600; color: var(--red-color); padding: 0; border: none; border-radius: 0; background-color: transparent; letter-spacing: 0.5px;"
                        data-container="body" data-bs-toggle="modal">
                        <?= Yii::t('app', 'Добавить') ?>
                    </button>
                </div>
                <?php break;
            }
        }
        ?>
    </td>
    <td><?= current($model->orderItems)->model->startDate ?>
        (<?= current($model->orderItems)->model->prepareDataForOrder['number_of_nights'] ?>
        <?= Yii::t('app', 'дней') ?>)</td>
    <td>
        <?php
        $modelTourPriceHelper = new TourPriceHelper(current($model->orderItems)->model->modelTour, [
            'countAdults' => current($model->orderItems)->model->prepareDataForOrder['number_of_adults'],
            'countChildren' => current($model->orderItems)->model->prepareDataForOrder['number_of_children'],
            'countBaby' => current($model->orderItems)->model->prepareDataForOrder['number_of_baby'],
            'idRoomTypePlacement' => current($model->orderPackage)->types_room,
            'visaId' => current($model->orderItems)->model->tour_visa_id ?? 1,
            'foodId' => current($model->orderItems)->model->tour_food_id ?? 1,
        ]);

        echo \common\helpers\CurrencyHelper::convertCurrency($tourPrice, 'usd', 'uzs') . ' UZS / ($' . $tourPrice . ')';
        ?>

    </td>
    <td style="position: relative">
        <?php if ($orderExpired = OrderHelper::getTimeExpired($model)) { ?>
            <div
                style="font-size: 12px; line-height: 11px; width: max-content; max-width: 90%; background: #f2f2f2; padding: 5px 15px; left: 50%; top: 0; transform: translate(-50%, 15px); position: absolute; text-align: center">
                <span
                    style="display: block; font-weight: bold; padding-bottom: 5px;"><?= Yii::t('app', 'Бронь будет активной') ?></span>
                <span style="color: var(--red-color); font-weight: bold">
                    <?= TextHelper::formatWordByCount(
                        $orderExpired,
                        Yii::t('app', 'час'),
                        Yii::t('app', 'часа'),
                        Yii::t('app', 'часов')
                    ) ?>
                </span>
            </div>
        <?php } ?>

        <?php if (in_array($model->status, [$model::STATUS_PAID, $model::STATUS_DONE])) { ?>
            <div class="btn-success" style=" display: inline-block; padding: 3px 10px; border-radius: 3px; ">
                <?= $model->textStatus ?>
            </div>
        <?php } else if (in_array($model->status, [$model::STATUS_WAIT_MODERATOR])) { ?>
                <div class="btn-secondary" style=" display: inline-block; padding: 3px 10px; border-radius: 3px; ">
                <?= $model->textStatus ?>
                </div>
        <?php } else if (in_array($model->status, [$model::STATUS_WAIT_PAID])) { ?>
                    <div class="btn-warning" style=" display: inline-block; padding: 3px 10px; border-radius: 3px; ">
                <?php if (
                    (
                        in_array($model->status, [$model::STATUS_WAIT_PAID])
                        && $model->orderInvoiceLastForPay->status !== OrderInvoices::STATUS_CONFIRMED
                        && !empty($model->orderInvoiceLastForPaid->file)
                    )
                ) { ?>
                    <?= Yii::t('app', 'Чек находится на рассмотрении') ?>
                <?php } else { ?>
                    <?= $model->textStatus ?>
                <?php } ?>
                    </div>
        <?php } else if (in_array($model->status, [$model::STATUS_CANCEL])) { ?>
                        <div class="btn-light" style=" display: inline-block; padding: 3px 10px; border-radius: 3px; ">
                <?= $model->textStatus ?>
                        </div>
        <?php } ?>

        <?php if (
            (
                $model->orderInvoiceLastForPay->status !== OrderInvoices::STATUS_CONFIRMED
                && empty($model->orderInvoiceLastForPaid->file)
                && $model->status == $model::STATUS_WAIT_PAID
            )
        ) { ?>
            <div
                style="font-size: 9px;line-height: 14px;font-weight: 600;width: 90%;background: #f2f2f2;border-left: 2px solid #af0505;padding: 5px;padding-left: 5.8px;margin-top: 15px;">
                <?= Yii::t('app', 'Не прикреплен чек об оплате {number} части', [
                    'number' => $model->orderInvoiceLastForPay->number
                ]) ?>

                <span style=" font-weight: 600; color: #ae0504; margin-left: 4px; ">
                    <?= Yii::$app->formatter->asCurrency($model->orderInvoiceLastForPay->getCurrentAmount(), 'UZS') ?>
                </span>
            </div>

            <button class="btn__more-order" type="button"
                onclick="document.getElementById('<?= $model->id ?>_file-order-invoice-input').click();"
                style="<?= $styleBtnSecond ?>">
                <?= Yii::t('app', 'Прикрепить') ?>
            </button>
        <?php } ?>
    </td>
    <td>
        <span>
            <h6><?= current($model->orderItems)->order_id ?></h6>
        </span>
    </td>
</tr>

<style>
    .popupBack .popup__box-info .info__title span {
        width: 100%;
    }

    .btnPay {
        margin-right: 20px;
        color: #fff;
        text-decoration: none;
    }
</style>