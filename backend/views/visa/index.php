<?php

use common\models\OrderVisa;
use yii\helpers\Html;
use yii\grid\GridView;
use yii\helpers\Url;

/* @var $this yii\web\View */
/* @var $searchModel backend\models\search\OrderVisa */
/* @var $dataProvider yii\data\ActiveDataProvider */

$this->title = 'Заявки на визы';
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="order-visa-index">

    <h1><?= Html::encode($this->title) ?></h1>

    <p>
        <?= Html::a('Изменить цену на визу', ['update-price'], ['class' => 'btn btn-info']) ?>
    </p>

    <?= GridView::widget([
        'dataProvider' => $dataProvider,
        'filterModel' => $searchModel,
        'columns' => [
            ['class' => 'yii\grid\SerialColumn'],

            'id',
            [
                'attribute' => 'order_id',
                'label' => 'Заказ',
                'value' => function (OrderVisa $model) {
                    return Html::a($model->order_id, ['order/view', 'id' => $model->order_id]);
                },
                'format' => 'raw',
            ],
            'full_name',
            'phone',

            [
                'class' => 'yii\grid\ActionColumn',
                'template' => '{view}',
                'urlCreator' => function ($action, OrderVisa $model) {
                    return Url::to(['order/' . $action, 'id' => $model->order_id]);
                },
            ],
        ],
    ]); ?>


</div>
