<?php

use common\models\TransferRoute;
use yii\web\View;

/**
 * @var $this View
 * @var $model TransferRoute|null
 */
?>
<div class="panel panel-default">
    <div class="panel-heading">Трансфер</div>
    <table class="table table-bordered">
        <thead>
        <tr>
            <th scope="col">#</th>
            <th scope="col">Точка отправление</th>
            <th scope="col">Точка назначение</th>
            <th scope="col">Дата и время подачи</th>
            <th scope="col">цена</th>
            <th scope="col">Количество транспорта</th>
            <th scope="col">Количество пассажиров</th>
            <th scope="col">Вид транспорта</th>
        </tr>
        </thead>
        <tbody>
        <?php foreach ($model->transferBasketModels as $i => $transferBasket): ?>
            <tr>
                <td><?= $i + 1 ?></td>
                <td><?= $transferBasket->from ?></td>
                <td><?= $transferBasket->to ?></td>
                <td><?= Yii::$app->formatter->asDatetime($transferBasket->dateTimeAsTimestamp) ?></td>
                <td><?= Yii::$app->formatter->asCurrency(($transferBasket->price * $model->numberOfVehicles), 'USD') ?></td>
                <td><?= $model->numberOfVehicles ?> шт.</td>
                <td><?= $model->numberOfPassengers ?></td>
                <td><?= $model->transferTypeAsString ?></td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
</div>
