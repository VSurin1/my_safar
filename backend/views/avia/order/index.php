<?php

use yii\helpers\Html;
use kartik\grid\GridView;
use yii\widgets\Pjax;
use common\models\user\UserNotice;
use common\models\avia\AviaTicketOrder;
use common\models\avia\search\AviaTicketOrderSearch;

/* @var $this yii\web\View */
/* @var $searchModel AviaTicketOrderSearch */
/* @var $dataProvider yii\data\ActiveDataProvider */

$this->title = 'Заказы на авиобилеты';
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="transfer-order-index">
    <h1><?= Html::encode($this->title) ?></h1>

    <?php Pjax::begin(); ?>

    <?= GridView::widget([
        'dataProvider' => $dataProvider,
        'filterModel' => $searchModel,
        'pjax' => true,
        'rowOptions' => function(AviaTicketOrder $model) {
            if (UserNotice::getNoticeIsNewAviaTicketOrder($model->user, $model->id)) {
                return ['class' => 'is_message'];
            }
        },
        'columns' => [
            ['class' => 'yii\grid\SerialColumn'],

            [
                'attribute' => 'id',
                'label' => 'ID заказа',
                'filter' => false,
            ],
            [
                'attribute' => 'user_id',
                'label' => 'ФИО',
                'filter' => false,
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
                'label' => 'E-Mail',
                'format' => 'email',
                'filter' => false,
                'value' => function (AviaTicketOrder $model) {
                    return $model->email ?? $model->user->email;
                }
            ],
            [
                'attribute' => 'status',
                'label' => 'Статус',
                'contentOptions' => ['style' => 'text-align: center;'],
                'value' => function (AviaTicketOrder $model) {
                    $status = AviaTicketOrder::getStatuses()[$model->status];

                    switch ($model->status) {
                        case AviaTicketOrder::STATUS_CANCEL:
                            return "<p style='color: #fff;background: #ff0000;border-radius: 25px;padding: 5px 10px;white-space: nowrap; display: inline-block; width: max-content;'>$status</p>";
                        case AviaTicketOrder::STATUS_WAIT_CONFIRM_EMAIL:
                            return "<p style='color: #fff;background: #ff7500;border-radius: 25px;padding: 5px 10px;white-space: nowrap; display: inline-block; width: max-content;'>$status</p>";
                        case AviaTicketOrder::STATUS_WAIT_MODERATOR:
                            return "<p style='color: #fff;background: #0000e8;border-radius: 25px;padding: 5px 10px;white-space: nowrap; display: inline-block; width: max-content;'>$status</p>";
                        case AviaTicketOrder::STATUS_CONFIRMED:
                            return "<p style='color: #fff;background: #00a65a;border-radius: 25px;padding: 5px 10px;white-space: nowrap; display: inline-block; width: max-content;'>$status</p>";
                        case AviaTicketOrder::STATUS_DONE:
                            return "<p style='color: #fff;background: #00a65a;border-radius: 25px;padding: 5px 10px;white-space: nowrap; display: inline-block; width: max-content;'>$status</p>";
                        case AviaTicketOrder::STATUS_PAID:
                            return "<p style='color: #fff;background: #00a65a;border-radius: 25px;padding: 5px 10px;white-space: nowrap; display: inline-block; width: max-content;'>$status</p>";
                        case AviaTicketOrder::STATUS_WAIT_PAID:
                            return "<p style='color: #fff;background: #c89d0c;border-radius: 25px;padding: 5px 10px;white-space: nowrap; display: inline-block; width: max-content;'>$status</p>";
                        default:
                            return "<p>$status</p>";
                    }
                },
                'format' => 'raw',
            ],
            [
                'attribute' => 'created_at',
                'value' => function (AviaTicketOrder $model) {
                    $dateAviaOrderCreatedDate = new \DateTime($model->created_at);
                    return $dateAviaOrderCreatedDate->format('d.m.y H:i:s');
                }
            ],
            [
                'attribute' => 'updated_at',
                'value' => function (AviaTicketOrder $model) {
                    $dateAviaOrderUpdatedDate = new \DateTime($model->updated_at);
                    return $dateAviaOrderUpdatedDate->format('d.m.y H:i:s');
                }
            ],
            [
                'label' => 'Действия',
                'format' => 'raw',
                'value' => function (AviaTicketOrder $model) {
                    $result = '                        
                        <a href="/avia/order/view?id='.$model->id.'" title="Просмотр" aria-label="Просмотр" data-pjax="0"><button>Перейти</button></a>                        
                    ';

                    if (in_array($model->status, [
                        AviaTicketOrder::STATUS_WAIT_MODERATOR,
                        AviaTicketOrder::STATUS_WAIT_PAID,
                        AviaTicketOrder::STATUS_WAIT_CONFIRM_EMAIL,
                        AviaTicketOrder::STATUS_CONFIRMED,
                    ])) {
                        $result .= '                                              
                            <a href="/avia/order/delete?id='.$model->id.'" title="Удалить" aria-label="Удалить" data-pjax="0" data-confirm="Вы уверены, что хотите удалить этот элемент?" data-method="post" style="color: #bb4e4e; margin-left: 10px"><svg aria-hidden="true" style="display:inline-block;font-size:inherit;height:1em;overflow:visible;vertical-align:-.125em;width:.875em" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 448 512"><path fill="currentColor" d="M32 464a48 48 0 0048 48h288a48 48 0 0048-48V128H32zm272-256a16 16 0 0132 0v224a16 16 0 01-32 0zm-96 0a16 16 0 0132 0v224a16 16 0 01-32 0zm-96 0a16 16 0 0132 0v224a16 16 0 01-32 0zM432 32H312l-9-19a24 24 0 00-22-13H167a24 24 0 00-22 13l-9 19H16A16 16 0 000 48v32a16 16 0 0016 16h416a16 16 0 0016-16V48a16 16 0 00-16-16z"></path></svg></a>
                        ';
                    }

                    return $result;
                }
            ],
        ],
    ]); ?>

    <?php Pjax::end(); ?>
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