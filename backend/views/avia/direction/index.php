<?php

use common\models\avia\AviaDirection;
use common\models\Country;
use common\models\City;
use yii\helpers\Html;
use kartik\grid\GridView;

/* @var $this yii\web\View */
/* @var $searchModel common\models\avia\search\AviaDirectionSearch */
/* @var $dataProvider yii\data\ActiveDataProvider */

$this->title = 'Направления';
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="avia-direction-index">
    <h1><?= Html::encode($this->title) ?></h1>

    <p>
        <?= Html::a('Добавить направление', ['create'], ['class' => 'btn btn-success']) ?>
    </p>

    <?= GridView::widget([
        'dataProvider' => $dataProvider,
        'filterModel' => $searchModel,
        'columns' => [
            ['class' => 'yii\grid\SerialColumn'],

            'id',
            [
                'attribute' => 'country_departure_id',
                'filter' => Country::getArrayForDropdown(),
                'filterType' => GridView::FILTER_SELECT2,
                'filterWidgetOptions' => [
                    'theme' => kartik\select2\Select2::THEME_DEFAULT,
                    'options' => ['prompt' => ''],
                    'pluginOptions' => ['allowClear' => true],
                    'hideSearch' => true,
                ],
                'value' => function (AviaDirection $model) {
                    return Country::getArrayForDropdown()[$model->country_departure_id];
                },
            ],
            [
                'attribute' => 'city_departure_id',
                'filter' => City::getArrayForDropdown(),
                'filterType' => GridView::FILTER_SELECT2,
                'filterWidgetOptions' => [
                    'theme' => kartik\select2\Select2::THEME_DEFAULT,
                    'options' => ['prompt' => ''],
                    'pluginOptions' => ['allowClear' => true],
                    'hideSearch' => true,
                ],
                'value' => function (AviaDirection $model) {
                    return City::getArrayForDropdown()[$model->city_departure_id];
                },
            ],
            [
                'attribute' => 'country_arrival_id',
                'filter' => Country::getArrayForDropdown(),
                'filterType' => GridView::FILTER_SELECT2,
                'filterWidgetOptions' => [
                    'theme' => kartik\select2\Select2::THEME_DEFAULT,
                    'options' => ['prompt' => ''],
                    'pluginOptions' => ['allowClear' => true],
                    'hideSearch' => true,
                ],
                'value' => function (AviaDirection $model) {
                    return Country::getArrayForDropdown()[$model->country_arrival_id];
                },
            ],
            [
                'attribute' => 'city_arrival_id',
                'filter' => City::getArrayForDropdown(),
                'filterType' => GridView::FILTER_SELECT2,
                'filterWidgetOptions' => [
                    'theme' => kartik\select2\Select2::THEME_DEFAULT,
                    'options' => ['prompt' => ''],
                    'pluginOptions' => ['allowClear' => true],
                    'hideSearch' => true,
                ],
                'value' => function (AviaDirection $model) {
                    return City::getArrayForDropdown()[$model->city_arrival_id];
                },
            ],

            ['class' => 'yii\grid\ActionColumn'],
        ],
    ]); ?>
</div>
