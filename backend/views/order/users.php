<?php

use backend\models\User;
use common\models\Messages;
use common\models\Order;
use common\models\TourCore;
use kartik\grid\GridView;
use yii\helpers\Html;
use common\models\user\UserNotice;

/* @var $this yii\web\View */
/* @var $searchModel backend\models\search\Order */
/* @var $dataProvider yii\data\ActiveDataProvider */
/* @var $type integer */

$this->title = 'Заказы на туры';
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="order-index">

    <h1><?= Html::encode($this->title) ?></h1>

    <?= GridView::widget([
        'dataProvider' => $dataProvider,
        'filterModel' => $searchModel,
        'pjax' => true,
        'rowOptions' => function(Order $model) {
            if (UserNotice::getNoticeIsNewOrder($model->user) || UserNotice::getNoticeIsNewMessage($model->user)) {
                return ['class' => 'is_message'];
            }
        },
        'columns' => [
            [
                'attribute' => 'user.id', 
                'label' => 'ID Клиента',
            ],
            [
                'label' => 'Дата заказа',
                'value' => function (Order $model) {
                    $lastOrder = Order::find()
                        ->where(['user_id' => $model->user_id])
                        ->orderBy(['created_at' => SORT_DESC])
                        ->one();

                    return date('d.m.y H:i:s', $lastOrder->created_at);
                }
            ],
            [
                'label' => 'Дата отправления',
                'format' => 'raw',
                'value' => function(Order $model) {
                    $orders = Order::find()->where(['user_id' => $model->user_id])->with('orderItems')->all();
                    $dates = [];
                    foreach ($orders as $order) {
                        $orderItems = current($order->orderItems);
                        $dateTour = $orderItems->model->modelTour->tourAirline[0]->time_departure;
                        $date = new DateTime($dateTour);
                        $now = new DateTime();

                        if ($date > $now) {
                            $dates[] = date('d.m.Y h:i', strtotime($dateTour));
                        }
                    }

                    return '<div class="table-data-departure" style="max-height:100px; overflow-y:auto; padding: 8px">' . implode('<br>', $dates) . '</div>';
                },

                'contentOptions' => ['style' => 'padding:0;'], // чтобы div занимал всю ячейку
            ],
            [
                'label' => 'Тип акаунта',
                'value' => function (Order $model) {
                    if(!empty($model->user) && $model->user->isAdmin()) {
                        return 'Админ';
                    } elseif(!empty($model->user) && $model->user->isAgent()) {
                        return 'Агент';
                    } elseif (!empty($model->user) && $model->user->isSubAgent()) {
                        return 'Субагент';
                    } else {
                        return 'Клиент';
                    }
                }
            ],
            [
                'attribute' => 'full_name',
                'label' => 'ФИО',
                'value' => function (Order $model) {
                    if ($model->order_from_widget) {
                        return 'Заказ с виджета';
                    }

                    if (!empty($model->user->userDetail)) {
                        return $model->user->userDetail->getFullName() ?? null;
                    }

                    return 'Ошибка заказа: ' . $model->id;
                }
            ],
            [
                'attribute' => 'email',
                'format' => 'email',
                'value' => function (Order $model) {
                    return ($model->email ? $model->email : $model->user->email);
                }
            ],
            [
                'label' => 'Количество сообщений',
                'value' => function (Order $model) {
                    $user = User::find()->where(['email' => $model->user->email])->one();

                    if (empty($user)) {
                        return false;
                    }

                    // return Messages::find()
                    //     ->where(['manager_id' => Yii::$app->user->identity->id])
                    //     ->orWhere(['manager_id' => null])
                    //     ->orWhere(['user_id' => $user->id])
                    //     ->orderBy('id')
                    //     ->count();
                    return '';
                }
            ],
            [
                'label' => 'Действия',
                'format' => 'raw',
                'contentOptions' => ['class' => 'text-center'],
                'value' => function (Order $model) use ($type) {
                    $message = '<span class="user_info">' . UserNotice::getNoticeIsNewOrder($model->user) . '</span>';
                    $message .= '<span class="user_info">' . UserNotice::getNoticeIsNewMessage($model->user) . '</span>';

                    $email = ($model->email ? $model->email : $model->user->email);
                    if ($type == TourCore::TYPE_TOUR_INSIDE) {
                        return $message . '<a href="/order/index?Order%5Bemail%5D='.$email.'" data-pjax="0"><button>Перейти</button></a>';
                    }

                    return $message . '<a href="/order/pilgrimage?Order%5Bemail%5D='.$email.'" data-pjax="0"><button>Перейти</button></a>';
                }
            ],
        ],
    ]); ?>
</div>


<style>
    .user_info {
        position: absolute;
        left: -145px;
        font-weight: 600;
        top: 10px;
    }

    #w0-container td:last-child {
        position: relative;
    }

    .is_message  {
        background-color: hsl(132deg 65% 20% / 35%) !important;
    }

    .table-data-departure::-webkit-scrollbar {
        width: 3px;
        background: transparent;
        height: 0px;
    }

    .table-data-departure::-webkit-scrollbar-thumb {
        background-color: #EEEFF5;
    }
</style>