<?php

use yii\helpers\Html;
use yii\grid\GridView;
use yii\widgets\Pjax;
/* @var $this yii\web\View */
/* @var $searchModel backend\models\search\tour\TourNearestSearch */
/* @var $dataProvider yii\data\ActiveDataProvider */

$this->title = 'Ближайшие даты';
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="tour-nearest-index">
    <h1><?= Html::encode($this->title) ?></h1>

    <p>
        <!-- <?= Html::a('Создать ближайшию дату', ['create'], ['class' => 'btn btn-success']) ?> -->
        <?= Html::a('Статистика', ['tour/tour-nearest-statistic'], ['class' => 'btn btn-success']) ?>
    </p>

    <?php Pjax::begin(); ?>

    <!--
    <?= GridView::widget([
        'dataProvider' => $dataProvider,
        'filterModel' => $searchModel,
        'columns' => [
            ['class' => 'yii\grid\SerialColumn'],

            'id',
            [
                'attribute' => 'date',
                'format' => ['datetime', 'php:d.m.Y']
            ],
            'title',
            [
                'attribute' => 'desc',
                "format" => 'raw',
                'contentOptions' => ['class' => 'text-desc'],
                "value" => function($model){
                    return $model->desc;
                }
            ],

            ['class' => 'yii\grid\ActionColumn'],
        ],
    ]); ?>

    -->

    <?php Pjax::end(); ?>
</div>
