<?php

use common\models\Discount;
use common\models\TourBasket;
use frontend\widgets\BuyButton;
use frontend\widgets\Price;
use yii\bootstrap4\Html;
use yii\web\View;

/**
 * @var $this View
 * @var $model TourBasket
 */
$countHotel = count($model->hotels);
$discount = $model->getDiscount();
?>
<div class="results-wrapper-list-item results-wrapper-list-item_<?= ($model->flights->count > 0 ? '1' : '2') ?> results-wrapper-list-tour-item_<?= ($model->flights->count > 0 ? '1' : '2') ?>">
    <?php if ($discount): /** TODO: discount */ ?>
        <div class="results-wrapper-list-item__discount">Cкидка
            <span><?= ($discount->type == Discount::TYPE_PERCENTAGE ? (int)$discount->discount_percent . '%' : Price::widget(['price' => $discount->discount_sum])) ?></span>
        </div>
    <?php endif; ?>
    <?php foreach ($model->hotels as $key => $hotel): ?>
        <?php $planeFlightRoute = $model->flights->getPlaneFlightRoute($key); ?>
        <div class="results-wrapper-list-item__inner" data-hotelid="<?=$hotel->hotelSletatID?>" data-tourid="site-<?= $model->id;?>">
            <div>
                <img src="/img/items-pages-icons/icon-4.png" alt="#">
                <br>
                <?= Yii::$app->formatter->asDate($hotel->checkInDateAsTimestamp) ?>
                <br>
                <?= Yii::$app->formatter->asDate($hotel->checkInDateAsTimestamp, 'php:D 00:00') ?>
            </div>

            <?php if ($model->flights->count > 0): ?>
                <div>
                    <div>
                        <img src="/img/items-pages-icons/icon-5.png" alt="#">
                        <span>
                              <?= $planeFlightRoute->fromAirportTitle ?>
                              <br>
                              <?= Yii::$app->formatter->asDatetime($planeFlightRoute->departureTimeAsTimestamp, 'php:d.m D H:i') ?>
                            </span>
                        <span>
                              <?= $planeFlightRoute->toAirportTitle ?>
                              <br>
                              <?= Yii::$app->formatter->asDatetime($planeFlightRoute->arrivalTimeAsTimestamp, 'php:d.m D H:i') ?>
                            </span>
                    </div>
                    <div>
                        <img src="/img/items-pages-icons/icon-6.png" alt="#">
                        <?php /** TODO: flight company */ ?>
                        <span>Турецкие авиалинии ТК380 Boeing 781 -288 (winglrts)</span>
                        <div class="results-wrapper-list-item-transfers">
                            <div class="results-wrapper-list-item-transfers__time">
                                В пути <?= Yii::$app->formatter->asDuration($planeFlightRoute->travelTimeInSecond) ?>
                            </div>
                            <div class="results-wrapper-list-item-transfers__list">

                                <?php foreach ($planeFlightRoute->planeFlightBasketModels as $i => $planeFlightBasketModel):
                                    if ($i == 0) {
                                        $prevPlaneFlightBasketModel = $planeFlightBasketModel;
                                        continue;
                                    } ?>

                                    <div class="results-wrapper-list-item-transfers__single">
                                        <div class="results-wrapper-list-item-transfers__single-info">
                                            Пересадка <?= Yii::$app->formatter->asDuration(($planeFlightBasketModel->departureTimeAsTimestamp - $prevPlaneFlightBasketModel->arrivalTimeAsTimestamp)) ?>
                                            в <?= $planeFlightBasketModel->fromAirportTitle ?>
                                        </div>
                                    </div>

                                    <?php $prevPlaneFlightBasketModel = $planeFlightBasketModel; endforeach; ?>

                            </div>
                            <div class="results-wrapper-list-item-transfers__desc">
                                <?= Yii::t('app', '{n, plural, =0{Без пересадок} one{# пересадка} few{# пересадки} many{# пересадок} other{# пересадок}}', ['n' => $planeFlightRoute->transferCount]) ?>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endif; ?>

            <div class="nv-f-s">
                <?php if ($key == $countHotel - 1): ?>
                    <a href="javascript:void(0);">
                    </a>
                <?php endif; ?>
            </div>
            <div>
                <?= $hotel->hotelTitle ?> <?= $hotel->hotelName ?> <?php if ($hotel->resortName) {?>(<?= $hotel->resortName ?>) <?php }?>
                <br>
                <span><?= str_repeat(Html::img('/img/items-pages-icons/icon-14.png'), $hotel->rate) ?></span>
            </div>
            <div>
                <img src="/img/items-pages-icons/icon-8.png" alt="#">
                <br>
                <?= $hotel->numberOfNights ?>
            </div>
            <div>
                <img src="/img/items-pages-icons/icon-9.png" alt="#">
                <br>
                <?= $hotel->nutritionAbbr ?>
            </div>
            <div>
                <span><?= str_repeat(
                    Html::img('/img/items-pages-icons/icon-18.png'),
                    ($hotel->placement > 5) ? 5 : $hotel->placement
                ) ?></span>
                <br>
                <?= $hotel->placement ?>-x мест.
            </div>
            <div>
                <img src="/img/items-pages-icons/icon-11.png" alt="#">
                <br>
                Включен
            </div>
            <?php if ($key == $countHotel - 1): ?>
                <div class="d-flex justify-content-center">
                    <?= BuyButton::widget([
                        'basketItem' => $model,
                        'link' => true,
                    ]) ?>
                </div>
            <?php endif; ?>
        </div>
        <div class="results-wrapper-list-item__inner_toggle" style="display: none">
        </div>
    <?php endforeach; ?>
</div>
