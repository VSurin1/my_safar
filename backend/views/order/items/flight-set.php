<?php
/**
 * @var $this View
 * @var $model PlaneFlightRouteSet|null
 */

use yii\web\View;
use common\models\PlaneFlightRouteSet;

?>
<div class="panel panel-default">
    <div class="panel-heading">Авиабилеты</div>
    <table class="table table-bordered">
        <thead>
        <tr>
            <td>Из аэропорта</td>
            <td>Дата и время вылета</td>
            <td>В аэропорт</td>
            <td>Дата и время прибытия</td>
            <td>Цена билета за одного пассажира</td>
            <td>Длительность полета</td>
            <td>Класс</td>
            <td>Количество мест</td>
        </tr>
        </thead>
        <tbody>
        <?php foreach ($model->planeFlightRoutes as $planeFlightRoute): ?>
            <tr class="table-active">
                <td colspan="8" class="text-center">
                    <?= $planeFlightRoute->fromAirportTitle . ' - ' . $planeFlightRoute->toAirportTitle . ' (' . Yii::$app->formatter->asDatetime($planeFlightRoute->departureTimeAsTimestamp) . ')' ?>
                </td>
            </tr>
            <?php foreach ($planeFlightRoute->planeFlightBasketModels as $planeFlightBasketModel): ?>
                <tr>
                    <td><?= $planeFlightBasketModel->fromAirportTitle ?></td>
                    <td><?= Yii::$app->formatter->asDatetime($planeFlightBasketModel->departureTimeAsTimestamp) ?></td>
                    <td><?= $planeFlightBasketModel->toAirportTitle ?></td>
                    <td><?= Yii::$app->formatter->asDatetime($planeFlightBasketModel->arrivalTimeAsTimestamp) ?></td>
                    <td><?= Yii::$app->formatter->asCurrency($planeFlightBasketModel->price, 'USD') ?></td>
                    <td><?= Yii::$app->formatter->asDuration($planeFlightBasketModel->travelTimeInSecond) ?></td>
                    <td><?= $planeFlightBasketModel->classTitle ?></td>
                    <td><?= $model->numberOfPassengers ?></td>
                </tr>
            <?php endforeach; ?>
        <?php endforeach; ?>
        </tbody>
    </table>
</div>