<?php

use common\models\Order;
use common\models\service\AdditionalService;

/* @var $orderId int */
/* @var $orderType string */
/* @var $modelAdditionalService AdditionalService */
/* @var $data array */
/* @var $modelOrder Order */

$modelOrdersAddServiceStandard = $modelAdditionalService->getOrdersAddServiceStandard($orderType, $orderId);
$modelOrdersAddServiceTransfer = $modelAdditionalService->getOrdersAddServiceTransfer($orderType, $orderId);
$modelOrdersAddServiceTrain = $modelAdditionalService->getOrdersAddServiceTrain($orderType, $orderId);
?>

<div class="modal payment d-flex" tabindex="-1" role="dialog" aria-labelledby="payment" aria-hidden="true">
    <div class="modal-dialog modal-lg" style="max-width: 1000px;">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title">
                    <?= Yii::t('app', 'Стоимости и сроки оплаты') ?>
                </h4>
                <button class="btn-close" type="button" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <h5 class="modal-title" style=" margin-bottom: 8px; font-weight: 500; "><?= Yii::t('app', 'Транзакции') ?> </h5>
                <table class="table table-border-horizontal">
                    <thead>
                        <tr>
                            <th scope="col" style="width: 300px; padding-left: 0;"><?= Yii::t('app', 'Услуга') ?></th>
                            <th scope="col" style="width: 165px;"><?= Yii::t('app', 'По каталогу') ?></th>
                            <th scope="col"><?= Yii::t('app', 'Всего') ?></th>
                            <th scope="col"><?= Yii::t('app', 'Оплачено') ?></th>
                            <th scope="col"><span style="font-weight: 700; color: #ad3b33;"><?= Yii::t('app', 'К доплате') ?></span>
                            </th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <th style="padding-left: 0; padding-right: 10px; font-weight: 400;">
                                <?= $data['title'] ?>
                            </th>
                            <td>
                                <?= $data['price_catalog'] ?>
                            </td>
                            <td>
                                <?= $data['price_all'] ?>
                            </td>
                            <?php if (1 === $data['status']) { ?>
                                <td>
                                    <?= $data['price_paid'] ?>
                                </td>
                                <td>
                                    <span style="font-weight: 700; color: #ad3b33;">0$</span>
                                </td>
                            <?php } else { ?>
                                <td>
                                    <?= !empty($data['prepayment']) ? $data['prepayment'] : '0$' ?>
                                </td>
                                <td>
                                    <span style="font-weight: 700; color: #ad3b33;"><?= $data['price_paid'] ?></span>
                                </td>
                            <?php } ?>
                        </tr>
                        <?php foreach ($modelOrdersAddServiceStandard as $order) { ?>
                            <tr>
                                <td style="padding-left: 0;padding-right: 10px;padding-top: 15px;padding-bottom: 15px;font-weight: 400;position: relative;">
                                    <?= $order->additionalService->name ?>
                                    <span style="position: absolute;right: -8px;top: 4px;background: var(--red-color);color: #ffffff;font-size: 8px;padding: 2px 0px;border-radius: 15px;display: block;width: 68px;text-align: center;">
                                        <?= Yii::t('app', 'Доп. услуга') ?>
                                    </span>
                                </td>
                                <td><?= $order->additionalService->price * count($modelOrder->orderTourist) ?>$</td>
                                <td><?= $order->additionalService->price * count($modelOrder->orderTourist) ?>$</td>
                                <?php if (1 === $data['status']) { ?>
                                    <td>
                                        <?= $order->additionalService->price * count($modelOrder->orderTourist) ?>$
                                    </td>
                                    <td>
                                        <span style="font-weight: 700; color: #ad3b33;">
                                            0$
                                        </span>
                                    </td>
                                <?php } else { ?>
                                    <td>
                                        0$
                                    </td>
                                    <td>
                                        <span style="font-weight: 700; color: #ad3b33;">
                                            <?= $order->additionalService->price * count($modelOrder->orderTourist) ?>$
                                        </span>
                                    </td>
                                <?php } ?>
                            </tr>
                        <?php } ?>

                        <?php foreach ($modelOrdersAddServiceTransfer as $order) { ?>
                            <tr>
                                <td style="padding-left: 0;padding-right: 10px;padding-top: 15px;padding-bottom: 15px;font-weight: 400;position: relative;">
                                    <?= $order->additionalService->name ?>
                                    <span style="position: absolute;right: -8px;top: 4px;background: var(--red-color);color: #ffffff;font-size: 8px;padding: 2px 0px;border-radius: 15px;display: block;width: 68px;text-align: center;">
                                        <?= Yii::t('app', 'Доп. услуга') ?>
                                    </span>
                                </td>
                                <td><?= $order->additionalService->price * count($modelOrder->orderTourist) ?>$</td>
                                <td><?= $order->additionalService->price * count($modelOrder->orderTourist) ?>$</td>
                                <?php if (1 === $data['status']) { ?>
                                    <td>
                                        <?= $order->additionalService->price * count($modelOrder->orderTourist) ?>$
                                    </td>
                                    <td>
                                        <span style="font-weight: 700; color: #ad3b33;">
                                            0$
                                        </span>
                                    </td>
                                <?php } else { ?>
                                    <td>
                                        0$
                                    </td>
                                    <td>
                                        <span style="font-weight: 700; color: #ad3b33;">
                                            <?= $order->additionalService->price * count($modelOrder->orderTourist) ?>$
                                        </span>
                                    </td>
                                <?php } ?>
                            </tr>
                        <?php } ?>

                        <?php foreach ($modelOrdersAddServiceTrain as $order) { ?>
                            <tr>
                                <td style="padding-left: 0;padding-right: 10px;padding-top: 15px;padding-bottom: 15px;font-weight: 400;position: relative;">
                                    <?= $order->additionalService->name ?>
                                    <span style="position: absolute;right: -8px;top: 4px;background: var(--red-color);color: #ffffff;font-size: 8px;padding: 2px 0px;border-radius: 15px;display: block;width: 68px;text-align: center;">
                                        <?= Yii::t('app', 'Доп. услуга') ?>
                                    </span>
                                </td>
                                <td><?= $order->additionalService->getOrderTrainPrice($order) * count($modelOrder->orderTourist) ?>$</td>
                                <td><?= $order->additionalService->getOrderTrainPrice($order) * count($modelOrder->orderTourist) ?>$</td>
                                <?php if (1 === $data['status']) { ?>
                                    <td>
                                        <?= $order->additionalService->getOrderTrainPrice($order) * count($modelOrder->orderTourist) ?>$
                                    </td>
                                    <td>
                                        <span style="font-weight: 700; color: #ad3b33;">
                                            0$
                                        </span>
                                    </td>
                                <?php } else { ?>
                                    <td>
                                        0$
                                    </td>
                                    <td>
                                        <span style="font-weight: 700; color: #ad3b33;">
                                            <?= $order->additionalService->getOrderTrainPrice($order) * count($modelOrder->orderTourist) ?>$
                                        </span>
                                    </td>
                                <?php } ?>
                            </tr>
                        <?php } ?>
                    </tbody>
                </table>
                <h5 class="modal-title"
                    style=" margin-bottom: 8px; font-weight: 500; margin-top: 30px;">
                    <?= Yii::t('app', 'Детализация комиссий и скидок') ?> </h5>
                <table class="table table-border-horizontal">
                    <thead>
                    <tr>
                        <th style="width: 300px; padding-left: 0;"><?= Yii::t('app', 'Услуга') ?></th>
                        <th scope="col"><?= Yii::t('app', 'Скидка') ?> %</th>
                        <th scope="col"><?= Yii::t('app', 'Скидка') ?> USD</th>
                        <th scope="col"><?= Yii::t('app', 'Итого') ?> USD</th>
                    </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <th style="padding-left: 0; padding-right: 10px; font-weight: 400;">
                                <?= $data['title_discount'] ?>
                            </th>
                            <td>
                                <?= $data['price_discount_percent'] ?>
                            </td>
                            <td>
                                <?= $data['price_discount_usd'] ?>
                            </td>
                            <td>
                                <?= $data['price_discount_total_usd'] ?>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>