<?php

use yii\helpers\Html;
use yii\grid\GridView;

/* @var $this yii\web\View */
/* @var $searchModel backend\models\search\Nutrition */
/* @var $dataProvider yii\data\ActiveDataProvider */

$this->title = 'Виды питания';
$this->params['breadcrumbs'][] = ['label' => 'Отели', 'url' => ['hotel/index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="nutrition-index">

    <h1><?= Html::encode($this->title) ?></h1>

    <p>
        <?= Html::a('Добавить вид питания', ['create'], ['class' => 'btn btn-success']) ?>
    </p>

    <?= GridView::widget([
        'dataProvider' => $dataProvider,
        'filterModel' => $searchModel,
        'columns' => [
            ['class' => 'yii\grid\SerialColumn'],

            'id',
            'abbr',
            'desc',

            ['class' => 'yii\grid\ActionColumn'],
        ],
    ]); ?>


</div>
