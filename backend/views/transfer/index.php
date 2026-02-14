<?php

use common\models\City;
use common\models\TransferStation;
use yii\helpers\Html;
use kartik\grid\GridView;


/* @var $this yii\web\View */
/* @var $searchModel backend\models\search\Transfer */
/* @var $dataProvider yii\data\ActiveDataProvider */

$this->title = 'Трансфер';
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="transfer-index">

    <h1><?= Html::encode($this->title) ?></h1>

    <p>
        <?= Html::a('Виды трансфера', ['transfer-type/index'], ['class' => 'btn btn-info']) ?>
    </p>

    <?= GridView::widget([
        'dataProvider' => $dataProvider,
        'pjax' => true,
        'columns' => [
            ['class' => 'yii\grid\SerialColumn'],

            [
                'attribute' => 'city_id',
                'value' => function (TransferStation $model) {
                    return $model->type == TransferStation::TYPE_HOTEL ?
                        ($model->city ? $model->city->name : null) : ($model->city ? $model->city->title : null);
                },
                'filter' => City::getArrayForDropdown(),
                'filterType' => GridView::FILTER_SELECT2,
                'filterWidgetOptions' => [
                    'theme' => kartik\select2\Select2::THEME_DEFAULT,
                    'options' => ['prompt' => ''],
                    'pluginOptions' => ['allowClear' => true],
                ],
            ],
            [
                'attribute' => 'type',
                'value' => 'strType',
                'filter' => TransferStation::getTypes(),
                'filterType' => GridView::FILTER_SELECT2,
                'filterWidgetOptions' => [
                    'theme' => kartik\select2\Select2::THEME_DEFAULT,
                    'options' => ['prompt' => ''],
                    'pluginOptions' => ['allowClear' => true],
                    'hideSearch' => true,
                ],
            ],
            'title',

            [
                'class' => 'kartik\grid\ActionColumn',
                'template' => '{view} {update}',
            ],
        ],
    ]); ?>

</div>
