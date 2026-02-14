<?php

use common\models\HotelBasket;
use frontend\widgets\BuyButton;
use yii\bootstrap4\Html;
use yii\web\View;

/**
 * @var $this View
 * @var $model HotelBasket
 */
?>
<div class="results-wrapper-list-item results-wrapper-list-item_3">
    <?php if (false): /** TODO: discount */ ?>
        <div class="results-wrapper-list-item__discount">Cкидка <span>30%</span></div>
    <?php endif; ?>
    <div class="results-wrapper-list-item__inner">
        <div>
            <img src="/img/items-pages-icons/icon-4.png" alt="#">
            <?= Yii::$app->formatter->asDate($model->checkInDateAsTimestamp) ?>
            <br>
            <?= Yii::$app->formatter->asDate($model->checkInDateAsTimestamp, 'php:D 00:00') ?>
        </div>
        <div>
            <?= $model->hotelName ?> (<?= $model->cityName ?? '' ?>)
            <br>
            <span><?= str_repeat(Html::img('/img/items-pages-icons/icon-14.png'), $model->rate) ?></span>
        </div>
        <div>
            <img src="/img/items-pages-icons/icon-8.png" alt="#">
            <br>
            <?= $model->numberOfNights ?>
        </div>
        <div>
            <img src="/img/items-pages-icons/icon-9.png" alt="#">
            <br>
            <?= $model->nutritionAbbr ?>
        </div>
        <div>
            <span><?= str_repeat(Html::img('/img/items-pages-icons/icon-18.png'), $model->placement) ?></span>
            <br>
            <?= $model->placement ?>-x мест.
        </div>
        <div class="d-flex justify-content-center">
            <?= BuyButton::widget([
                'basketItem' => $model,
                'link' => true,
            ]) ?>
        </div>
    </div>
</div>