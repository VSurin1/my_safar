<?php

use common\models\Tour;
use kartik\grid\ActionColumn;
use kartik\grid\GridView;
use yii\helpers\Html;


/* @var $this yii\web\View */
/* @var $searchModel backend\models\search\Tour */
/* @var $dataProvider yii\data\ActiveDataProvider */

$this->title = 'Все экземпляры туров';
$this->params['breadcrumbs'][] = ['label' => 'Туры', 'url' => ['tour-core/index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="tour-index">

    <h1><?= Html::encode($this->title) ?></h1>

    <?= GridView::widget([
        'dataProvider' => $dataProvider,
        'filterModel' => $searchModel,
        'pjax' => true,
        'columns' => [
            ['class' => 'yii\grid\SerialColumn'],

            'id',
            [
                'label' => 'Название',
                'attribute' => 'title',
                'value' => 'tourCore.title',
            ],
            'start_date:date',
            [
                'attribute' => 'status',
                'filter' => Tour::getStatuses(),
                'filterType' => GridView::FILTER_SELECT2,
                'filterWidgetOptions' => [
                    'theme' => kartik\select2\Select2::THEME_DEFAULT,
                    'options' => ['prompt' => ''],
                    'pluginOptions' => ['allowClear' => true],
                    'hideSearch' => true,
                ],
                'value' => function (Tour $model) {
                    return Tour::getStatuses()[$model->status];
                },
            ],
            [
                'attribute' => 'price',
                'value' => function (Tour $model) {
                    return Yii::$app->formatter->asCurrency($model->price, 'USD');
                },
            ],
            [
                'class' => ActionColumn::class,
            ],
        ],
    ]); ?>


</div>
