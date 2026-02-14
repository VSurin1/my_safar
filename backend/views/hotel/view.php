<?php

use common\models\Hotel;
use common\models\HotelRoom;
use kartik\grid\GridView;
use yii\helpers\Html;
use yii\helpers\Url;
use yii\widgets\DetailView;


/* @var $this yii\web\View */
/* @var $model common\models\Hotel */
/* @var $roomSearchModel backend\models\search\HotelRoom */
/* @var $roomDataProvider yii\data\ActiveDataProvider */

$this->title = $model->title;
$this->params['breadcrumbs'][] = ['label' => 'Отели', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="hotel-view">

    <h1><?= Html::encode($this->title) ?></h1>

    <p>
        <?= Html::a('Редактировать', ['update', 'id' => $model->id], ['class' => 'btn btn-primary']) ?>
        <?= Html::a('Удалить', ['delete', 'id' => $model->id], [
            'class' => 'btn btn-danger',
            'data' => [
                'confirm' => 'Вы уверены что хотите удалить отель?',
                'method' => 'post',
            ],
        ]) ?>
        <?= Html::a('Добавить номер', ['create-room', 'id' => $model->id], ['class' => 'btn btn-success']) ?>
    </p>

    <?= DetailView::widget([
        'model' => $model,
        'attributes' => [
            'id',
            'title',
            'rate',
        ],
    ]) ?>

    <h3>Номера</h3>

    <?= GridView::widget([
        'dataProvider' => $roomDataProvider,
        'filterModel' => $roomSearchModel,
        'pjax' => true,
        'columns' => [
            ['class' => 'yii\grid\SerialColumn'],

            'id',
            'title',
            'room_count',
            'place_count',
            'child_place_count',
            [
                'attribute' => 'nutrition_id',
                'value' => function (HotelRoom $model) {
                    return $model->nutrition->abbr;
                }
            ],
            'price',
            [
                'class' => 'kartik\grid\ActionColumn',
                'urlCreator' => function ($action, $model, $key) {
                    return Url::toRoute([$action . '-room', 'id' => $key]);
                },
                'template' => '{update} {delete}',
            ],
        ],
    ]); ?>

</div>
