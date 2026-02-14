<?php

use common\models\Language;
use yii\helpers\Html;
use kartik\grid\GridView;

/* @var $this yii\web\View */
/* @var $searchModel backend\models\search\Language */
/* @var $dataProvider yii\data\ActiveDataProvider */

$this->title = 'Языки';
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="language-index">

    <h1><?= Html::encode($this->title) ?></h1>

    <p>
        <?= Html::a('Добавить язык', ['create'], ['class' => 'btn btn-success']) ?>
    </p>

    <?= GridView::widget([
        'dataProvider' => $dataProvider,
        'filterModel' => $searchModel,
        'pjax' => true,
        'columns' => [
            ['class' => 'yii\grid\SerialColumn'],

            'id',
            'title',
            'code',

            [
                'class' => 'kartik\grid\ActionColumn',
                'visibleButtons' => [
                    'view' => function (Language $model) {
                        return $model->default_lang != 1;
                    },
                    'delete' => function (Language $model) {
                        return $model->default_lang != 1;
                    },
                    'update' => function (Language $model) {
                        return $model->default_lang != 1;
                    }
                ]
            ],
        ],
    ]); ?>


</div>
