<?php

use common\models\transfer\TransferRoute;
use yii\helpers\Html;
use yii\grid\GridView;

/* @var $this yii\web\View */
/* @var $searchModel backend\models\search\transfer\TransferSearch */
/* @var $dataProvider yii\data\ActiveDataProvider */

$this->title = 'Список маршрутов';
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="transfer-index">
    <h1><?= Html::encode($this->title) ?></h1>

    <p>
        <?= Html::a('Создать маршрут', ['create'], ['class' => 'btn btn-success']) ?>
    </p>

    <?= GridView::widget([
        'dataProvider' => $dataProvider,
        'filterModel' => $searchModel,
        'columns' => [
            ['class' => 'yii\grid\SerialColumn'],

            'id',
            [
                'label' => 'Страна',
                'value' => function (TransferRoute $model) {
                    return $model->transferRouteCountry->country->title;
                }
            ],
            [
                'label' => 'Город',
                'value' => function (TransferRoute $model) {
                    return $model->transferRouteCity->city->title;
                }
            ],
            'place_departure',
            'place_arrival',
            'price',
            [
                'label' => 'Трансфер',
                'value' => function (TransferRoute $model) {
                    return $model->transferRouteTypeTransfer->transfer->title;
                }
            ],

            ['class' => 'yii\grid\ActionColumn'],
        ],
    ]); ?>


</div>
