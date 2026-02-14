<?php

use common\models\PlaneFlight;
use yii\helpers\Html;
use kartik\grid\GridView;


/* @var $this yii\web\View */
/* @var $searchModel backend\models\search\PlaneFlight */
/* @var $dataProvider yii\data\ActiveDataProvider */
/* @var $airports array */
/* @var $statuses array */

$this->title = 'Рейсы';
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="plane-flight-index">

    <h1><?= Html::encode($this->title) ?></h1>

    <p>
        <?= Html::a('Добавить рейсы', ['create'], ['class' => 'btn btn-success']) ?>
    </p>

    <?= GridView::widget([
        'dataProvider' => $dataProvider,
        'filterModel' => $searchModel,
        'pjax' => true,
        'columns' => [
            ['class' => 'yii\grid\SerialColumn'],

            'id',
            [
                'attribute' => 'from_airport_id',
                'value' => function (PlaneFlight $model) {
                    return $model->fromAirport->title;
                },
                'filter' => $airports,
                'filterType' => GridView::FILTER_SELECT2,
                'filterWidgetOptions' => [
                    'theme' => kartik\select2\Select2::THEME_DEFAULT,
                    'options' => ['prompt' => ''],
                    'pluginOptions' => ['allowClear' => true],
                ],
            ],
            [
                'attribute' => 'to_airport_id',
                'value' => function (PlaneFlight $model) {
                    return $model->toAirport->title;
                },
                'filter' => $airports,
                'filterType' => GridView::FILTER_SELECT2,
                'filterWidgetOptions' => [
                    'theme' => kartik\select2\Select2::THEME_DEFAULT,
                    'options' => ['prompt' => ''],
                    'pluginOptions' => ['allowClear' => true],
                ],
            ],
            'date_time',
            'duration',
            [
                'attribute' => 'status',
                'value' => function (PlaneFlight $model) {
                    return PlaneFlight::getStatuses($model->status);
                },
                'filter' => $statuses,
                'filterType' => GridView::FILTER_SELECT2,
                'filterWidgetOptions' => [
                    'theme' => kartik\select2\Select2::THEME_DEFAULT,
                    'options' => ['prompt' => ''],
                    'pluginOptions' => ['allowClear' => true],
                    'hideSearch' => true,
                ],
            ],

            ['class' => 'kartik\grid\ActionColumn'],
        ],
    ]); ?>

</div>
