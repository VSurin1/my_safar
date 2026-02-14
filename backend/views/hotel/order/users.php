<?php

use common\models\hotel\HotelOrder;
use common\models\visa\VisaOrder;
use kartik\grid\GridView;
use yii\helpers\Html;
use common\models\user\UserNotice;

/* @var $this yii\web\View */
/* @var $searchModel backend\models\search\Order */
/* @var $dataProvider yii\data\ActiveDataProvider */
/* @var $type integer */

$this->title = 'Заявки по отелям';
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="order-index">
    <h1><?= Html::encode($this->title) ?></h1>

    <?= GridView::widget([
        'dataProvider' => $dataProvider,
        'filterModel' => $searchModel,
        'pjax' => true,
        'rowOptions' => function(HotelOrder $model) {
            if (UserNotice::getNoticeIsNewOrderHotel($model->user)) {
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
                'value' => function (HotelOrder $model) {
                    $lastOrder = HotelOrder::find()
                        ->where(['user_id' => $model->user_id])
                        ->orderBy(['created_at' => SORT_DESC])
                        ->one();

                    return date('d.m.y H:i:s', $lastOrder->created_at);
                }
            ],
            [
                'label' => 'Тип акаунта',
                'value' => function (HotelOrder $model) {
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
                'value' => function (HotelOrder $model) {
                    $userName = $model->user->userDetail->full_name ?? null;
                    if (empty($userName) && !empty($model->user->userDetail)) {
                        $userName = $model->user->userDetail->last_name . ' ' . $model->user->userDetail->first_name;
                    }

                    return $userName;
                }
            ],
            [
                'attribute' => 'email',
                'format' => 'email',
                'value' => function (HotelOrder $model) {
                    return $model->user->email;
                }
            ],
            [
                'label' => 'Действия',
                'format' => 'raw',
                'contentOptions' => ['class' => 'text-center'],
                'value' => function (HotelOrder $model) {
                    return '<a href="/hotel/order/index?HotelOrderSearch%5Bemail%5D='.$model->user->email.'" data-pjax="0"><button>Перейти</button></a>';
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
</style>