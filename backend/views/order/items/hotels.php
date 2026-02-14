<?php

use yii\web\View;
use common\models\HotelBasket;

/**
 * @var $this View
 * @var $model HotelBasket|null
 */
?>
<div class="panel panel-default">
    <div class="panel-heading">Гостиница</div>
    <table class="table table-bordered">
        <thead>
        <tr>
            <td>Дата заезда</td>
            <td>Гостиница</td>
            <td>Ночей</td>
            <td>Питание</td>
            <td>Размещение</td>
            <td>Количество номеров</td>
            <td>Цена</td>
        </tr>
        </thead>
        <tbody>
        <tr>
            <td>
                <?= Yii::$app->formatter->asDate($model->checkInDateAsTimestamp) ?>
                <br>
                <?= Yii::$app->formatter->asDate($model->checkInDateAsTimestamp, 'php:D 00:00') ?>
            </td>
            <td><?= $model->hotelName ?> (<?= $model->cityName ?>)</td>
            <td><?= $model->numberOfNights ?></td>
            <td><?= $model->nutritionAbbr ?></td>
            <td><?= $model->placement ?>-x местный</td>
            <td><?= $model->numberOfRooms ?></td>
            <td><?= Yii::$app->formatter->asCurrency($model->price, 'USD') ?></td>

        </tr>
        </tbody>
    </table>
</div>