<?php

use common\models\City;
use yii\helpers\Html;
use kartik\grid\GridView;


/* @var $this yii\web\View */
/* @var $searchModel backend\models\search\City */
/* @var $dataProvider yii\data\ActiveDataProvider */
/* @var $countries array */

$this->title = 'Города';
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="city-index">

    <h1><?= Html::encode($this->title) ?></h1>
    <?php if (Yii::$app->controller->id == 'city' && Yii::$app->controller->action->id == 'index') { ?>
        <p>
            <?= Html::a('Добавить город', ['create'], ['class' => 'btn btn-success']) ?>
        </p>
    <?php } ?>

    <?= GridView::widget([
        'dataProvider' => $dataProvider,
        'filterModel' => $searchModel,
        'pjax' => true,
        'columns' => [
            ['class' => 'yii\grid\SerialColumn'],

            'id',
            'title',
            [
                'attribute' => 'country_id',
                'value' => function (City $model) {
                    return $model->country->title;
                },
                'filter' => $countries,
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
