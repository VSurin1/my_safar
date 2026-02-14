<?php

use common\models\transfer\TransferAirport;
use yii\helpers\Html;
use kartik\grid\GridView;

/* @var $this yii\web\View */
/* @var $searchModel backend\models\search\transfer\TransferAirport */
/* @var $dataProvider yii\data\ActiveDataProvider */
/* @var $cities array */

$this->title = 'Аэропорты';
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="airport-index">

    <h1><?= Html::encode($this->title) ?></h1>

    <p>
        <?= Html::a('Добавить аэропорт', ['create'], ['class' => 'btn btn-success']) ?>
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
                'attribute' => 'city_id',
                'value' => function (TransferAirport $model) {
                    return $model->city ? $model->city->title : null;
                },
                'filter' => $cities,
                'filterType' => GridView::FILTER_SELECT2,
                'filterWidgetOptions' => [
                    'theme' => kartik\select2\Select2::THEME_DEFAULT,
                    'options' => ['prompt' => ''],
                    'pluginOptions' => ['allowClear' => true],
                ],
            ],

            ['class' => 'kartik\grid\ActionColumn'],
        ],
    ]); ?>

</div>
