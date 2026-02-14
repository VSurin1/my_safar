<?php

use common\models\Messages;
use yii\data\ArrayDataProvider;
use yii\widgets\ListView;
use frontend\widgets\Loader;

/* @var array $countOrders  */
/* @var Messages[] $modelMessages */
/* @var Messages $model */
/* @var $form yii\widgets\ActiveForm */
/* @var $dataProvider ArrayDataProvider */

$this->title = 'Быстрые заказы';
?>

<div class="user-fast-order">
    <div class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1 class="m-0"><?= $this->title ?></h1>
                </div>
            </div>
        </div>
    </div>

    <div class="container-fluid">
        <?= Loader::widget(['id' => 'order-fast-list-view-loader']); ?>
        <?= ListView::widget([
            'dataProvider' => $dataProvider,
            'itemView' => function($model) {
                return $this->render('_order-fast-item', ['model' => $model]);
            },
            'itemOptions' => [
                'class' => 'col-12 col-md-4 mb-3'
            ],
            'layout' => "<div class='row'>{items}\n</div>{pager}",
        ]); ?>
    </div>
</div>


<style>
    .user-fast-order .order-item {
        border-radius: 15px;
        background-color: #e3e6eb;
        padding: 10px 15px;
    }
    .user-fast-order .order-item-content {
        border-radius: 4px;
        background-color: #fff;
        min-height: 130px;
        padding: 5px 10px;
    }

    .user-fast-order .order-item-content p {
        margin-bottom: 0;
    }

    .user-fast-order .user-fast-order-disable {
        font-size: 50px;
        font-weight: 300;
        margin-top: 0 !important;
        transform: translateY(15%);
    }

    .user-fast-order .calendar {
        display: block;
    }
    .user-fast-order .input-date__calendar {
        position: initial;
        margin: 0 auto;
    }
    #calendarModal .close {
        position: absolute;
        right: 55px;
        top: 19px;
        z-index: 4444444;
    }
    #calendarModal .calendar .close {
        top: 38px;
    }
    .calendar__label {
        position: absolute;
        right: 84px;
        color: #007bff;
    }

    .user-fast-order .modal-content{
        background: transparent;
        border: none;
        box-shadow: none;
    }

    .user-fast-order .modal-content.active{
        background-color: #fff;
        background-clip: padding-box;
        border: 1px solid rgba(0,0,0,.2);
        box-shadow: 0 0.25rem 0.5rem rgb(0 0 0 / 50%);
    }
</style>