<?php

use common\models\Order;
use kartik\grid\GridView;
use yii\helpers\Html;
use yii\widgets\ActiveForm;
use common\models\Messages;

/* @var $this yii\web\View */
/* @var $searchModel backend\models\search\Order */
/* @var $dataProvider yii\data\ActiveDataProvider */
/* @var Messages[] $messages */
/* @var Messages $modelMessages */
/* @var int $is_show_message */

$this->title = 'Заявки';
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="order-index">

    <h1><?= Html::encode($this->title) ?></h1>

    <?= GridView::widget([
        'dataProvider' => $dataProvider,
        'filterModel' => $searchModel,
        'rowOptions' => function(Order $model) {
            if ($model->status == Order::STATUS_WAIT_MODERATOR) {
                return ['class' => 'is_message'];
            }
        },
        'columns' => [
            ['class' => 'yii\grid\SerialColumn'],

            [
                'attribute' => 'id',
                'label' => 'ID заказа'
            ],
            [
                'label' => 'Дата отправления',
                'format' => 'raw',
                'value' => function(Order $order) {
                    $dates = [];
                    $orderItems = current($order->orderItems);
                    if ($orderItems && !empty($orderItems->model->modelTour->tourAirline[0]->time_departure)) {
                        $dateTour = $orderItems->model->modelTour->tourAirline[0]->time_departure;
                        $date = new DateTime($dateTour);
                        $now = new DateTime();

                        if ($date > $now) {
                            $dates[] = date('d.m.Y h:i', strtotime($dateTour));
                        }
                    }

                    return implode(', ', $dates);
                },
            ],
            [
                'label' => 'ФИО',
                'value' => function (Order $model) {
                    if ($model->order_from_widget) {
                        return 'Заказ с виджета';
                    }

                    return $model->user->userDetail->getFullName();
                }
            ],
            [
                'attribute' => 'email',
                'format' => 'email',
                'filter' => false,
                'value' => function (Order $model) {
                    return ($model->email ? $model->email : $model->user->email);
                }
            ],
            [
                'attribute' => 'status',
                'filter' => Order::getCurentStatuses(),
                'filterType' => GridView::FILTER_SELECT2,
                'filterWidgetOptions' => [
                    'theme' => kartik\select2\Select2::THEME_DEFAULT,
                    'options' => ['prompt' => ''],
                    'pluginOptions' => ['allowClear' => true],
                ],
                'contentOptions' => ['style' => 'text-align: center;'],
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
                'value' => function ($model) {
                    return Yii::$app->formatter->asDateTime($model->created_at, 'php:M d, Y G:i:s');
                },
                'filter' => false,
            ],
            [
                'attribute' => 'updated_at',
                'value' => function ($model) {
                    return Yii::$app->formatter->asDateTime($model->created_at, 'php:M d, Y G:i:s');
                },
                'filter' => false,
            ],
            [
                'label' => 'Действия',
                'format' => 'raw',
                'value' => function (Order $model) {
                    $result = '                        
                        <a href="/order/view?id='.$model->id.'" title="Просмотр" aria-label="Просмотр" data-pjax="0"><button>Перейти</button></a>                        
                    ';

                    if (in_array($model->status, [
                        Order::STATUS_WAIT_MODERATOR,
                        Order::STATUS_WAIT_PAID,
                        Order::STATUS_WAIT_CONFIRM_EMAIL,
                        Order::STATUS_CONFIRMED,
                    ])) {
                        $result .= '                                              
                            <a href="/order/delete?id='.$model->id.'" title="Удалить" aria-label="Удалить" data-pjax="0" data-confirm="Вы уверены, что хотите удалить этот элемент?" data-method="post" style="color: #bb4e4e; margin-left: 10px"><svg aria-hidden="true" style="display:inline-block;font-size:inherit;height:1em;overflow:visible;vertical-align:-.125em;width:.875em" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 448 512"><path fill="currentColor" d="M32 464a48 48 0 0048 48h288a48 48 0 0048-48V128H32zm272-256a16 16 0 0132 0v224a16 16 0 01-32 0zm-96 0a16 16 0 0132 0v224a16 16 0 01-32 0zm-96 0a16 16 0 0132 0v224a16 16 0 01-32 0zM432 32H312l-9-19a24 24 0 00-22-13H167a24 24 0 00-22 13l-9 19H16A16 16 0 000 48v32a16 16 0 0016 16h416a16 16 0 0016-16V48a16 16 0 00-16-16z"></path></svg></a>
                        ';
                    }

                    return $result;
                }
            ],
        ],
    ]); ?>

    <?php if ($is_show_message) { ?>
        <?= $this->render('messages', [
            'modelMessages' => $modelMessages,
            'messages' => $messages
        ]); ?>
    <?php } elseif(!empty($messages)) { ?>
        <h3 class="text-center" style="margin-top: 70px; color: #c71414;">Чат не доступен по скольку с этим клиентом другой менеджер ведет переписку</h3>
    <?php } ?>
</div>

<style>

    .is_message  {
        background-color: hsl(132deg 65% 20% / 35%) !important;
    }
</style>