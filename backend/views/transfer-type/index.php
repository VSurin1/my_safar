<?php

use yii\helpers\Html;
use kartik\grid\GridView;

/* @var $this yii\web\View */
/* @var $searchModel backend\models\search\TransferType */
/* @var $dataProvider yii\data\ActiveDataProvider */

$this->title = 'Виды трансфера';
$this->params['breadcrumbs'][] = ['label' => 'Трансфер', 'url' => ['transfer/index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="transfer-type-index">

    <h1><?= Html::encode($this->title) ?></h1>

    <p>
        <?= Html::a('Добавить вид трансфера', ['create'], ['class' => 'btn btn-success']) ?>
    </p>

    <?= GridView::widget([
        'dataProvider' => $dataProvider,
        'filterModel' => $searchModel,
        'pjax' => true,
        'columns' => [
            ['class' => 'yii\grid\SerialColumn'],

            'id',
            'title',
            'price',

            ['class' => 'kartik\grid\ActionColumn'],
        ],
    ]); ?>

</div>
