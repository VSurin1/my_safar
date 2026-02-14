<?php

use common\models\Page;
use kartik\grid\ActionColumn;
use kartik\grid\GridView;
use yii\helpers\Html;


/* @var $this yii\web\View */
/* @var $searchModel backend\models\search\Page */
/* @var $dataProvider yii\data\ActiveDataProvider */

$this->title = 'Страницы';
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="page-index">

    <h1><?= Html::encode($this->title) ?></h1>

    <p>
        <?= Html::a('Добавить страницу', ['create'], ['class' => 'btn btn-success']) ?>
    </p>

    <?= GridView::widget([
        'dataProvider' => $dataProvider,
        'filterModel' => $searchModel,
        'pjax' => true,
        'columns' => [
            ['class' => 'yii\grid\SerialColumn'],

            'id',
            'slug',
            'title',
            [
                'attribute' => 'enable',
                'filter' => ['1' => 'Да', '0' => 'Нет'],
                'filterType' => GridView::FILTER_SELECT2,
                'filterWidgetOptions' => [
                    'theme' => kartik\select2\Select2::THEME_DEFAULT,
                    'options' => ['prompt' => ''],
                    'pluginOptions' => ['allowClear' => true],
                ],
                'format' => 'boolean',
            ],

            [
                'class' => ActionColumn::class,
                'visibleButtons' => [
                    'delete' => function (Page $model) {
                        return $model->deletable;
                    },
                    'edit' => function (Page $model) {
                        return $model->editable;
                    },
                ],
            ],
        ],
    ]); ?>


</div>
