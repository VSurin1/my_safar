<?php

use common\models\avia\AviaTicketOrder;
use common\models\avia\search\AviaTicketOrderSearch;
use kartik\grid\GridView;
use yii\helpers\Html;
use common\models\user\UserNotice;

/* @var $this yii\web\View */
/* @var $searchModel AviaTicketOrderSearch */
/* @var $dataProvider yii\data\ActiveDataProvider */
/* @var $type integer */

$this->title = 'Заказы на авиобилеты';
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="avia-ticket-order-users">

    <h1><?= Html::encode($this->title) ?></h1>

    <?= GridView::widget([
        'dataProvider' => $dataProvider,
        'filterModel' => $searchModel,
        'pjax' => true,
        'rowOptions' => function(AviaTicketOrder $model) {
            if (UserNotice::getNoticeIsNewAviaTicketOrder($model->user)) {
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
                'value' => function (AviaTicketOrder $model) {
                    $lastOrder = AviaTicketOrder::find()
                        ->where(['user_id' => $model->user_id])
                        ->andWhere(['is', 'deleted_at', new \yii\db\Expression('null')])
                        ->orderBy(['created_at' => SORT_DESC])
                        ->one();

                    if (isset($lastOrder)) {
                        $createdAt = new \DateTime($lastOrder->created_at);
                        return $createdAt->format('d.m.y H:i:s');
                    } else {
                        return 'Дат не найдено';
                    }
                }
            ],
            [
                'label' => 'Тип акаунта',
                'value' => function (AviaTicketOrder $model) {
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
                'value' => function (AviaTicketOrder $model) {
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
                'value' => function (AviaTicketOrder $model) {
                    return $model->user->email;
                }
            ],
            [
                'label' => 'Действия',
                'format' => 'raw',
                'contentOptions' => ['class' => 'text-center'],
                'value' => function (AviaTicketOrder $model) {
                    return '<a href="/avia/order/index?AviaTicketOrderSearch%5Bemail%5D='.$model->user->email.'" data-pjax="0"><button>Перейти</button></a>';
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