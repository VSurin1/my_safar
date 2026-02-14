<?php

use common\models\Hotel;
use kartik\rating\StarRating;
use yii\helpers\Html;
use kartik\grid\GridView;


/* @var $this yii\web\View */
/* @var $searchModel backend\models\search\Hotel */
/* @var $dataProvider yii\data\ActiveDataProvider */
/* @var $cities [] */

$this->title = 'Отели';
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="hotel-index">

    <h1><?= Html::encode($this->title) ?></h1>

    <p>
        <?= Html::a('Добавить отель', ['create'], ['class' => 'btn btn-success']) ?>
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
