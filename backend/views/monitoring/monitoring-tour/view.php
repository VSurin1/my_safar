<?php

use common\models\Order;
use common\models\TourCore;
use yii\data\ActiveDataProvider;
use yii\grid\GridView;
use yii\helpers\Html;
use yii\widgets\ListView;
use yii\data\ArrayDataProvider;

/** @var TourCore $model */
/** @var ArrayDataProvider $dataProvider */
/** @var ActiveDataProvider $dataProviderOrderItems */

$this->title = 'Мониторинг тура "' . $model->title . '"';

$this->params['breadcrumbs'][] = ['label' => 'Мониторинг туров', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>

<div class="monitoring-tour-view">

    <h1><?= Html::encode($this->title) ?></h1>

    <div class="monitoring-tour-view_dashboard">
        <div class="row">
            <?php foreach ($dataProvider->getModels() as $model) { ?>
                <div class="col-xl-4 col-sm-4 grid-margin stretch-card">
                    <div class="card">
                        <div class="card-body">
                            <div class="row">
                                <div class="col-9">
                                    <div class="d-flex align-items-center align-self-start">
                                        <h3 class="mb-0"><?= $model['value'] ?? '-' ?></h3>
                                    </div>
                                    <h6 class="text-muted font-weight-normal"><?= Html::encode($model['label']) ?></h6>
                                </div>
                                <div class="col-3 d-flex justify-content-end">
                                    <div class="icon icon-box-zeero ">
                                        <i class="icon-lg mdi mdi-codepen text-primary ml-auto"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            <?php } ?>
        </div>
    </div>

    <h3>Заявки по этому туру</h3>

    <?= GridView::widget([
        'dataProvider' => $dataProviderOrderItems,
        'columns' => [
            [
                'attribute' => 'order_id',
                'label' => 'ID заказа',
            ],
            [
                'label' => 'ФИО',
                'value' => function ($model) {
                    return $model->order->user->userDetail ? $model->order->user->userDetail->getFullName() : null;
                }
            ],
            [
                'label' => 'E-mail',
                'value' => function ($model) {
                    return ($model->order->email ? $model->order->email : $model->order->user->email);
                }
            ],
            [
                'label' => 'Статус',
                'value' => function ($model) {
                    $status = $model->order->textStatus;

                    switch ($model->order->status) {
                        case Order::STATUS_CANCEL:
                            return "<p style='color: #fff;background: #ff0000;border-radius: 25px;padding: 5px 10px;white-space: nowrap; display: inline-block; width: max-content;'>$status</p>";
                        case Order::STATUS_WAIT_CONFIRM_EMAIL:
                            return "<p style='color: #fff;background: #ff7500;border-radius: 25px;padding: 5px 10px;white-space: nowrap; display: inline-block; width: max-content;'>$status</p>";
                        case Order::STATUS_WAIT_MODERATOR:
                            return "<p style='color: #fff;background: #0000e8;border-radius: 25px;padding: 5px 10px;white-space: nowrap; display: inline-block; width: max-content;'>$status</p>";
                        case Order::STATUS_CONFIRMED:
                            return "<p style='color: #fff;background: #00a65a;border-radius: 25px;padding: 5px 10px;white-space: nowrap; display: inline-block; width: max-content;'>$status</p>";
                        case Order::STATUS_DONE:
                            return "<p style='color: #fff;background: #00a65a;border-radius: 25px;padding: 5px 10px;white-space: nowrap; display: inline-block; width: max-content;'>$status</p>";
                        case Order::STATUS_PAID:
                            return "<p style='color: #fff;background: #00a65a;border-radius: 25px;padding: 5px 10px;white-space: nowrap; display: inline-block; width: max-content;'>$status</p>";
                        case Order::STATUS_WAIT_PAID:
                            return "<p style='color: #fff;background: #c89d0c;border-radius: 25px;padding: 5px 10px;white-space: nowrap; display: inline-block; width: max-content;'>$status</p>";
                        default:
                            return "<p>$status</p>";
                    }
                },
                'format' => 'raw',
            ],
            [
                'attribute' => 'created_at',
                'label' => 'Создан в',
                'value' => function ($model) {
                    return Yii::$app->formatter->asDateTime($model->order->created_at, 'php:M d, Y G:i:s');
                },
            ],
            [
                'attribute' => 'updated_at',
                'label' => 'Изминен в',
                'value' => function ($model) {
                    return Yii::$app->formatter->asDateTime($model->order->created_at, 'php:M d, Y G:i:s');
                },
                'format' => 'raw',
            ],
            [
                'label' => 'Действия',
                'format' => 'raw',
                'value' => function ($model) {
                    $result = '                        
                        <a href="/order/view?id='.$model->order->id.'" title="Просмотр" aria-label="Просмотр" data-pjax="0"><button>Перейти</button></a>                        
                    ';

                    return $result;
                }
            ],
        ],
    ]); ?>
</div>

<link href="/theme/dushboard/assets/vendors/mdi/css/materialdesignicons.min.css" rel="stylesheet">
<link href="/theme/default/assets/pages/monitoring-tour--view.css" rel="stylesheet">