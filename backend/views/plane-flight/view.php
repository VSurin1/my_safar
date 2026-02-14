<?php

use common\models\PlaneFlight;
use yii\helpers\Html;
use yii\widgets\DetailView;

/* @var $this yii\web\View */
/* @var $model common\models\PlaneFlight */

$this->title = $model->title;
$this->params['breadcrumbs'][] = ['label' => 'Рейсы', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;

$attr = [
    'id',
    'date_time',
    'duration',
    [
        'attribute' => 'from_airport_id',
        'value' => function (PlaneFlight $model) {
            return $model->fromAirport->title;
        }
    ],
    [
        'attribute' => 'to_airport_id',
        'value' => function (PlaneFlight $model) {
            return $model->toAirport->title;
        }
    ],
    [
        'attribute' => 'status',
        'value' => function (PlaneFlight $model) {
            return PlaneFlight::getStatuses($model->status);
        }
    ],
];

foreach ($model->planeFlightPlaces as $place) {
    $attr[] = ['label' => 'Количество мест ' . $place->placeClass->title . ' класса ($' . $place->price . ')', 'value' => $place->place_count . ' (Свободных: ' . $place->numberOfFreePlaces . ')'];
}

?>
<div class="plane-flight-view">

    <h1><?= Html::encode($this->title) ?></h1>

    <p>
        <?= Html::a('Редактировать', ['update', 'id' => $model->id], ['class' => 'btn btn-primary']) ?>
        <?= Html::a('Удалить', ['delete', 'id' => $model->id], [
            'class' => 'btn btn-danger',
            'data' => [
                'confirm' => 'Вы уверены что хотите удалить рейс?',
                'method' => 'post',
            ],
        ]) ?>
    </p>

    <?= DetailView::widget([
        'model' => $model,
        'attributes' => $attr,
    ]) ?>

</div>
