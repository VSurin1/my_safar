<?php

use yii\helpers\Html;
use kartik\grid\GridView;
/* @var $this yii\web\View */
/* @var $searchModel backend\models\search\PlaceClass */
/* @var $dataProvider yii\data\ActiveDataProvider */

$this->title = 'Классы';
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="place-class-index">

    <h1><?= Html::encode($this->title) ?></h1>

    <p>
        <?= Html::a('Добавить класс', ['create'], ['class' => 'btn btn-success']) ?>
    </p>

    <?= GridView::widget([
        'dataProvider' => $dataProvider,
        'filterModel' => $searchModel,
        'pjax' => true,
        'columns' => [
            ['class' => 'yii\grid\SerialColumn'],

            'id',
            'title',

            ['class' => 'kartik\grid\ActionColumn'],
        ],
    ]); ?>

</div>
