<?php

use yii\helpers\Html;
use kartik\grid\GridView;
use common\models\Resort;

/* @var $this yii\web\View */
/* @var $searchModel backend\models\search\Resort */
/* @var $dataProvider yii\data\ActiveDataProvider */
/* @var $countries array */

$this->title = 'Курорты';
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="resort-index">

    <h1><?= Html::encode($this->title) ?></h1>

    <p>
        <?= Html::a('Добавить курорт', ['create'], ['class' => 'btn btn-success']) ?>
    </p>

    <?= GridView::widget([
        'dataProvider' => $dataProvider,
        'filterModel' => $searchModel,
        'columns' => [
            'id',
            [
                'attribute' => 'country_id',
                'value' => function (Resort $model) {
                    return $model->country_id ? $model->country->title : null;
                },
                'filter' => $countries,
                'filterType' => GridView::FILTER_SELECT2,
                'filterWidgetOptions' => [
                    'theme' => kartik\select2\Select2::THEME_DEFAULT,
                    'options' => ['prompt' => ''],
                    'pluginOptions' => ['allowClear' => true],
                ],
            ],
            'name',
            'sletat_id',

            ['class' => 'yii\grid\ActionColumn'],
        ],
    ]); ?>


</div>
