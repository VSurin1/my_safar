<?php

use common\models\ExchangeRate;
use yii\helpers\Html;
use kartik\grid\GridView;


/* @var $this yii\web\View */
/* @var $searchModel backend\models\search\ExchangeRate */
/* @var $dataProvider yii\data\ActiveDataProvider */

$this->title = 'Валюты';
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="exchange-rate-index">

    <h1><?= Html::encode($this->title) ?></h1>
    
    <?= GridView::widget([
        'dataProvider' => $dataProvider,
        'filterModel' => $searchModel,
        'pjax' => true,
        'columns' => [
            ['class' => 'yii\grid\SerialColumn'],

            'id',
            'title',
            'rate',

            [
                'class' => 'kartik\grid\ActionColumn',
                'visibleButtons' => [
                    'delete' => function (ExchangeRate $model) {
                        return false;
                    },
                    'update' => function (ExchangeRate $model) {
                        return $model->default_currency != 1;
                    }
                ]
            ],
        ],
    ]); ?>

</div>
