<?php

use common\models\TourBasket;
use yii\bootstrap\Html;
use yii\web\View;

/**
 * @var $this View
 * @var $model TourBasket|null
 */
?>
<div class="panel panel-default">
    <div class="panel-heading">Виза</div>
    <table class="table table-bordered">
        <thead>
        <tr>
            <td>Тур</td>
            <td>С перелетом</td>
            <td>Дата заселения</td>
            <td>Отель</td>
            <td>Город</td>
            <td>Категория</td>
            <td>Ночей</td>
            <td>Питание</td>
            <td>Взрослых</td>
            <td>Детей</td>
            <td>Количество</td>
            <td>Цена на момент заказа</td>
            <td>Цена без скидок</td>
            <td>Туроператор</td>
            <td>Ссылка на тур</td>
        </tr>
        </thead>
        <tbody>
        <tr>
            <td><?= $model->tourModel->tour_name?></td>
            <td><?= ($model->tourModel->tickets_included ? 'Да' : 'Нет')?></td>
            <td><?= $model->tourModel->check_in_date?></td>
            <td>
                <?= $model->tourModel->hotel_name?> <br />
                <?= Html::img($model->tourModel->hotel_image_url)?>
            </td>
            <td><?= $model->tourModel->original_town_name?></td>
            <td><?= $model->tourModel->original_star_name?></td>
            <td><?= $model->tourModel->nights?></td>
            <td><?= $model->tourModel->original_meal_name?></td>
            <td><?= $model->tourModel->adults?></td>
            <td><?= $model->tourModel->kids?></td>
            <td><?= $model->quantity ?></td>
            <td><?= Yii::$app->formatter->asCurrency($model->tourModel->price, 'USD') ?></td>
            <td><?= Yii::$app->formatter->asCurrency($model->tourModel->raw_price, 'USD') ?></td>
            <td><?= $model->tourModel->source_name?></td>
            <td><?= Html::a($model->tourModel->tour_url, $model->tourModel->tour_url, ['target' => '_blank']) ?></td>
        </tr>
        </tbody>
    </table>
</div>