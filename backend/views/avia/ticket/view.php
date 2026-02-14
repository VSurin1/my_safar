<?php

use common\models\avia\AviaTicket;
use yii\helpers\Html;
use yii\widgets\DetailView;

/* @var $this yii\web\View */
/* @var $model common\models\avia\AviaTicket */

$this->title = $model->aviaDirection->getTitle();
$this->params['breadcrumbs'][] = ['label' => 'Направление', 'url' => ['avia/direction/update', 'id' => $model->aviaDirection->id]];
$this->params['breadcrumbs'][] = $this->title;
\yii\web\YiiAsset::register($this);
?>
<div class="avia-ticket-view">
    <h1><?= Html::encode($this->title) ?></h1>

    <p>
        <?= Html::a('Редактировать', ['update', 'id' => $model->id], ['class' => 'btn btn-primary']) ?>
        <?= Html::a('Удалить', ['delete', 'id' => $model->id], [
            'class' => 'btn btn-danger',
            'data' => [
                'confirm' => 'Вы уверены, что хотите удалить этот элемент?',
                'method' => 'post',
            ],
        ]) ?>
    </p>

    <?= DetailView::widget([
        'model' => $model,
        'attributes' => [
            'id',
            [
                'label' => 'Направление',
                'value' => function(AviaTicket $model) {
                    return $model->aviaDirection->getTitle();
                }
            ],
            [
                'label' => 'Город отправления',
                'attribute' => 'cityDeparture.title',
            ],
            [
                'label' => 'Город прибытия',
                'attribute' => 'cityArrival.title',
            ],
            [
               'attribute' => 'time_departure',
               'value' => function(AviaTicket $model) {
                   $aviaTicketTimeDeparture = new \DateTime($model->time_departure);
                   $formattedAviaTicketTimeDeparture = $aviaTicketTimeDeparture->format('d.m.y H:i:s');
                   return $formattedAviaTicketTimeDeparture;
               }
            ],
            [
                'attribute' => 'time_arrival',
                'value' => function(AviaTicket $model) {
                    $aviaTicketTimeArrival = new \DateTime($model->time_arrival);
                    $formattedAviaTicketTimeArrival = $aviaTicketTimeArrival->format('d.m.y H:i:s');
                    return $formattedAviaTicketTimeArrival;
                }
            ],
            'aviaAirline.name',
            'flight_name',
            [
                'attribute' => 'class',
                'value' => function(AviaTicket $model) {
                    return $model->getClassArray($model->class) ?? '';
                }
            ],
        ],
    ]) ?>

</div>
