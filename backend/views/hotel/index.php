<?php

use common\models\Hotel;
use kartik\rating\StarRating;
use yii\helpers\Html;
use kartik\grid\GridView;


/* @var $this yii\web\View */
/* @var $searchModel backend\models\search\Hotel */
/* @var $dataProvider yii\data\ActiveDataProvider */
/* @var $cities [] */

$this->title = 'Отели';
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="hotel-index">

    <h1><?= Html::encode($this->title) ?></h1>

    <p>
        <?= Html::a('Добавить отель', ['create'], ['class' => 'btn btn-success']) ?>
    </p>

    <?= GridView::widget([
        'dataProvider' => $dataProvider,
        'filterModel' => $searchModel,
        'pjax' => true,
        'columns' => [
            ['class' => 'yii\grid\SerialColumn'],

            'id',
            'title',
            [
                'attribute' => 'rate',
                'format' => 'raw',
                'value' => function (Hotel $model) {
                    return StarRating::widget(['name' => 'rating_' . $model->id,
                        'value' => $model->rate,
                        'pluginOptions' => [
                            'theme' => 'krajee-svg',
                            'readonly' => true,
                            'showClear' => false,
                            'showCaption' => false,
                        ],
                    ]);
                },
                'filterType' => GridView::FILTER_STAR,
                'filterWidgetOptions' => [
                    'pluginOptions' => [
                        'theme' => 'krajee-svg',
                        'showCaption' => false,
                        'step' => 1,
                    ],
                ],
                'filterOptions' => [
                    'class' => 'td-middle'
                ],
                'contentOptions' => [
                    'class' => 'td-middle'
                ]
            ],

            ['class' => 'kartik\grid\ActionColumn'],
        ],
    ]); ?>

</div>
