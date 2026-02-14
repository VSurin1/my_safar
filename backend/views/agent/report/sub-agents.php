<?php

use yii\grid\GridView;
use common\models\User;
use common\models\Order;
use yii\helpers\Html;

/** @var yii\data\ActiveDataProvider $dataProviderSubAgents */
/** @var yii\data\ActiveDataProvider $dataProviderAgentOrders */
/** @var yii\data\ActiveDataProvider $dataProviderSubAgentsOrders */
/** @var yii\data\ArrayDataProvider $dataProviderSubAgentsOrderIndicators */
/** @var int $agentId */
/** @var User $agent */

$this->title = 'Агент: '. !empty($agent->userDetail) ? $agent->userDetail->getFullName() : null;
$this->params['breadcrumbs'][] = ['label' => 'Отчет по агентам', 'url' => ['index']];
$this->params['breadcrumbs'][] = 'Суб агенты';
?>
<div class="order-index">
    <h1><?= $this->title ?></h1>

    <div class="monitoring-tour-view_dashboard">
        <div class="row">
            <?php foreach ($dataProviderSubAgentsOrderIndicators->getModels() as $model) { ?>
                <div class="col-xl-3 col-sm-3 grid-margin stretch-card">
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

    <h3>Субагенты</h3>
    <?= GridView::widget([
        'dataProvider' => $dataProviderSubAgents,
        'columns' => [
            'id',
            [
                'label' => 'ФИО',
                'value' => function (User $model) {
                    return !empty($model->userDetail) ? $model->userDetail->getFullName() : null;
                }
            ],
            'email',
            [
                'label' => 'Заказы турв',
                'value' => function (User $model) {
                    return $this->context->getSubAgentOrdersCount($model->id);
                }
            ],
            [
                'label' => 'Сумма заказа',
                'value' => function (User $model) {
                    $price = $this->context->getSubAgentOrdersSum($model->id);

                    return Yii::$app->formatter->asCurrency($price, 'USD');
                }
            ],
            [
                'label' => 'Действия',
                'format' => 'raw',
                'contentOptions' => ['class' => 'text-center'],
                'value' => function (User $model) {
                    $email = $model->email ?? null;
                    return '<a href="/order/pilgrimage?Order%5Bemail%5D=' . $email . '"  data-pjax="0"><button>Заявки</button></a>';
                }
            ],
        ],
    ]); ?>

    <h3>Заявки агента</h3>

    <?= GridView::widget([
        'dataProvider' => $dataProviderAgentOrders,
        'columns' => [
            [
                'attribute' => 'id',
                'label' => 'ID заказа'
            ],
            [
                'label' => 'ФИО',
                'value' => function (Order $model) {
                    return !empty($model->user->userDetail) ? $model->user->userDetail->getFullName() : null;
                }
            ],
            [
                'label' => 'E-mail',
                'value' => function (Order $model) {
                    return $model->user->email ?? null;
                }
            ],
            [
                'label' => 'Название',
                'value' => function (Order $model) {
                    return current($model->orderItems)->model->modelTour->tourCore->title ?? null;
                }
            ],
            [
                'label' => 'Статус',
                'value' => function (Order $model) {
                    $status = $model->textStatus;

                    switch ($model->status) {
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
                'value' => function (Order $model) {
                    return Yii::$app->formatter->asDateTime($model->created_at, 'php:M d, Y G:i:s');
                },
            ],
            [
                'attribute' => 'updated_at',
                'label' => 'Изминен в',
                'value' => function (Order $model) {
                    return Yii::$app->formatter->asDateTime($model->created_at, 'php:M d, Y G:i:s');
                },
                'format' => 'raw',
            ],
            [
                'label' => 'Действия',
                'format' => 'raw',
                'contentOptions' => ['class' => 'text-center'],
                'value' => function (Order $model) {
                    return '<a href="/order/view?id=' . $model->id . '"  data-pjax="0"><button>Перейти</button></a>';
                }
            ],
        ],
    ]); ?>

    <h3>Заявки субагентов</h3>

    <?= GridView::widget([
        'dataProvider' => $dataProviderSubAgentsOrders,
        'columns' => [
            [
                'attribute' => 'id',
                'label' => 'ID заказа'
            ],
            [
                'label' => 'ФИО',
                'value' => function (Order $model) {
                    return !empty($model->user->userDetail) ? $model->user->userDetail->getFullName() : null;
                }
            ],
            [
                'label' => 'E-mail',
                'value' => function (Order $model) {
                    return $model->user->email ?? null;
                }
            ],
            [
                'label' => 'Название',
                'value' => function (Order $model) {
                    return current($model->orderItems)->model->modelTour->tourCore->title ?? null;
                }
            ],
            [
                'label' => 'Статус',
                'value' => function (Order $model) {
                    $status = $model->textStatus;

                    switch ($model->status) {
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
                'value' => function (Order $model) {
                    return Yii::$app->formatter->asDateTime($model->created_at, 'php:M d, Y G:i:s');
                },
            ],
            [
                'attribute' => 'updated_at',
                'label' => 'Изминен в',
                'value' => function (Order $model) {
                    return Yii::$app->formatter->asDateTime($model->created_at, 'php:M d, Y G:i:s');
                },
                'format' => 'raw',
            ],
            [
                'label' => 'Действия',
                'format' => 'raw',
                'contentOptions' => ['class' => 'text-center'],
                'value' => function (Order $model) {
                    return '<a href="/order/view?id=' . $model->id . '"  data-pjax="0"><button>Перейти</button></a>';
                }
            ],
        ],
    ]); ?>
</div>

<link href="/theme/dushboard/assets/vendors/mdi/css/materialdesignicons.min.css" rel="stylesheet">
<link href="/theme/default/assets/pages/monitoring-tour--view.css" rel="stylesheet">