<?php
use yii\web\View;
use common\models\TourBasket;
use common\models\Order;

/**
 * @var $this View
 * @var $model TourBasket
 * @var $modelOrder Order
 */
?>

<div class="row pl-3 pr-3 pb-3">
    <div class="col-6">
        <h5>Количество: <?= $model->quantity ?></h5>
        <h5>Тур <span class="text-bold"><?= $model->TourModel->tour_name ?></span></h5>
        <h5>Статус заявки: <span class="text-<?= $modelOrder->statusClass() ?>"><?= $modelOrder->textStatus ?></span></h5>
    </div>
    <div class="col-6 text-right">
        <div class="mb-3">
            <h6>Начало <span class="pl-3"><?= Yii::$app->formatter->asDate(strtotime($model->TourModel->check_in_date), 'php:d.m.Y') ?></span></h6>
            <h6>Окончание <span class="pl-3"><?= Yii::$app->formatter->asDate(strtotime($model->TourModel->check_in_date), 'php:d.m.Y') ?></span></h6>
            <h6 class="text-right lead"><?= ($model->TourModel->tickets_included ? 'Тур с перелетом' : 'Тур без перелета') ?></h6>
        </div>
    </div>
</div>
