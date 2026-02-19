<?php

use common\helpers\CurrencyHelper;
use common\models\Order;
use common\models\service\AdditionalService;
use common\models\service\additional_service\OrdersAddServiceStandard;
use common\models\service\additional_service\OrdersAddServiceTransfer;
use common\models\service\additional_service\OrdersAddServiceTrain;
use yii\widgets\DetailView;

/* @var $modelAdditionalService AdditionalService */
/* @var $orderId int */
/* @var $type string */
/* @var $modelOrder Order|Null */
?>

<div class="container-fluid" id="container-add_service">
    <div class="row">
        <div class="col-12">
            <?php
            $modelOrdersAddServiceStandard = $modelAdditionalService->getOrdersAddServiceStandard($type, $orderId);

            foreach ($modelOrdersAddServiceStandard as $order) {
                echo DetailView::widget([
                    'model' => $order,
                    'attributes' => [
                        [
                            'label' => 'Название',
                            'format' => 'raw',
                            'value' => function (OrdersAddServiceStandard $model) {
                                return "<strong>" . $model->additionalService->name . "</strong>";
                            }
                        ],
                        [
                            'label' => 'Цена',
                            'value' => function (OrdersAddServiceStandard $model) use ($modelOrder) {
                                $price = ($model->additionalService->price * count($modelOrder->orderTourist));
                                $priceUzs = CurrencyHelper::convertCurrency($price, 'usd', 'uzs');

                                return $priceUzs . ' UZS / (' . $price . '$)';
                            }
                        ],
                    ],
                ]);
            }
            ?>
        </div>
    </div>
    <div class="row">
        <div class="col-12">
            <?php
            $modelOrdersAddServiceTransfer = $modelAdditionalService->getOrdersAddServiceTransfer($type, $orderId);

            foreach ($modelOrdersAddServiceTransfer as $order) {
                echo DetailView::widget([
                    'model' => $order,
                    'attributes' => [
                        [
                            'label' => 'Название',
                            'format' => 'raw',
                            'value' => function (OrdersAddServiceTransfer $model) {
                                return "<strong>" . $model->additionalService->name . "</strong>";
                            }
                        ],
                        [
                            'label' => 'Цена',
                            'value' => function (OrdersAddServiceTransfer $model) use ($modelOrder) {
                                $price = ($model->additionalService->price * count($modelOrder->orderTourist));
                                $priceUzs = CurrencyHelper::convertCurrency($price, 'usd', 'uzs');

                                return $priceUzs . ' UZS / (' . $price . '$)';
                            }
                        ],
                        [
                            'label' => 'Порт',
                            'value' => function (OrdersAddServiceTransfer $model) {
                                return $model->port;
                            }
                        ],
                        [
                            'label' => 'Прямой рейс',
                            'value' => function (OrdersAddServiceTransfer $model) {
                                return $model->departure_way;
                            }
                        ],
                        [
                            'label' => 'Дата/время (Прямой рейс)',
                            'value' => function (OrdersAddServiceTransfer $model) {
                                return $model->departure_way_date . ' ' . $model->departure_way_time;
                            }
                        ],
                        [
                            'label' => 'Обратный рейс',
                            'value' => function (OrdersAddServiceTransfer $model) {
                                return $model->arrival_way;
                            }
                        ],
                        [
                            'label' => 'Дата/время (Обратный рейс)',
                            'value' => function (OrdersAddServiceTransfer $model) {
                                return $model->arrival_way_date . ' ' . $model->arrival_way_time;
                            }
                        ],
                    ],
                ]);
            }
            ?>
        </div>
    </div>
    <div class="row">
        <div class="col-12">
            <?php
            $modelOrdersAddServiceTrain = $modelAdditionalService->getOrdersAddServiceTrain($type, $orderId);

            foreach ($modelOrdersAddServiceTrain as $order) {
                echo DetailView::widget([
                    'model' => $order,
                    'attributes' => [
                        [
                            'label' => 'Название',
                            'format' => 'raw',
                            'value' => function (OrdersAddServiceTrain $model) {
                                return "<strong>" . $model->additionalService->name . "</strong>";
                            }
                        ],
                        [
                            'label' => 'Цена',
                            'value' => function (OrdersAddServiceTrain $model) use ($modelOrder) {
                                $price = $model->additionalService->getOrderTrainPrice($model);
                                $price = ($price * count($modelOrder->orderTourist));
                                $priceUzs = CurrencyHelper::convertCurrency($price, 'usd', 'uzs');

                                return $priceUzs . ' UZS / (' . $price . '$)';
                            }
                        ],
                        [
                            'label' => 'Откуда',
                            'value' => function (OrdersAddServiceTrain $model) {
                                return $model->departure_way;
                            }
                        ],
                        [
                            'label' => 'Куда',
                            'value' => function (OrdersAddServiceTrain $model) {
                                return $model->arrival_way;
                            }
                        ],
                        [
                            'label' => 'Дата/время',
                            'value' => function (OrdersAddServiceTrain $model) {
                                return $model->date;
                            }
                        ],
                        [
                            'label' => 'Сервис',
                            'value' => function (OrdersAddServiceTrain $model) {
                                return $model->service == 1 ? 'Бизнес' : 'Эконом';
                            }
                        ],
                        [
                            'label' => 'Обратно',
                            'format' => 'raw',
                            'value' => "<br>",
                            'visible' => $order->is_return,
                        ],
                        [
                            'label' => 'Откуда',
                            'value' => function (OrdersAddServiceTrain $model) {
                                return $model->departure_way_return;
                            },
                            'visible' => $order->is_return,
                        ],
                        [
                            'label' => 'Куда',
                            'value' => function (OrdersAddServiceTrain $model) {
                                return $model->arrival_way_return;
                            },
                            'visible' => $order->is_return,
                        ],
                        [
                            'label' => 'Дата/время',
                            'value' => function (OrdersAddServiceTrain $model) {
                                return $model->date_return;
                            },
                            'visible' => $order->is_return,
                        ],
                        [
                            'label' => 'Сервис',
                            'value' => function (OrdersAddServiceTrain $model) {
                                return $model->service_return == 1 ? 'Бизнес' : 'Эконом';
                            },
                            'visible' => $order->is_return,
                        ],
                    ],
                ]);
            }
            ?>
        </div>
    </div>
</div>

<style>
    #container-add_service th:first-child {
        width: 300px;
    }
</style>