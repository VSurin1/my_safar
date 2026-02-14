<?php

use yii\data\ActiveDataProvider;
use yii\grid\GridView;
use common\models\TourCore;
use yii\helpers\Html;
use common\models\Order;

/** @var ActiveDataProvider $dataProvider */

$this->title = 'Мониторинг туров';
$this->params['breadcrumbs'][] = $this->title;
?>

<div class="monitoring-tour-index">

    <h1><?= Html::encode($this->title) ?></h1>

    <?= GridView::widget([
        'dataProvider' => $dataProvider,
        'rowOptions' => function(TourCore $model) {
            if ($model->hasNewOrders()) {
                return ['class' => 'is_message'];
            }
        },
        'columns' => [
            'title',
            [
                'label' => 'Заказов тура',
                'value' => function (TourCore $model) {
                    return $model->getOrderItemsCount() ?? 0;
                }
            ],
            [
                'label' => 'Осталось мест',
                'value' => function (TourCore $model) {
                    return $model->getToursNumberOfSeats() ?? 0;
                }
            ],
            [
                'label' => "Ждет рассмотрения <br> чеков об оплате",
                'encodeLabel' => false,
                'value' => function ($model) {
                    return $model->getPendingPaymentReviewStatus() ?? 0;
                },
            ],
            [
                'label' => 'Ждет оплату',
                'value' => function ($model) {
                    return $model->getPendingPaymentStatus() ?? 0;
                }
            ],
            [
                'label' => 'Перелет',
                'format' => 'raw',
                'value' => function (TourCore $model) {
                    return $model->getStatusTourFlight()[$model->is_flight];
                },
                'headerOptions' => ['style' => 'width:12%'],
            ],
            [
                'label' => 'Город',
                'format' => 'raw',
                'value' => function (TourCore $model) {
                    $cities = [];

                    foreach ($model->tourCoreCityFrom as $cityItem) {
                        $cityTitle = $cityItem->city->title;
                        $cities[] = $cityTitle;
                    }

                    return implode(', ', $cities);
                },
                'headerOptions' => ['style' => 'width:13%'],
            ],
            [
                'label' => 'Действия',
                'format' => 'raw',
                'value' => function (TourCore $model) {
                    return '
                        <a href="/monitoring/monitoring-tour/view?id='.$model->id.'" title="Просмотр" aria-label="Просмотр" data-pjax="0" style="margin-right: 8px;"><button>Посмотреть</button></a>                        
                    ';
                }
            ],
        ],
    ]); ?>
</div>

<style>

    .is_message  {
        background-color: hsl(132deg 65% 20% / 35%) !important;
    }
</style>