<?php
/**
 * @var $this View
 * @var $model PlaneFlightRouteSet
 */

use common\models\BasketItem;
use frontend\widgets\Price;
use yii\helpers\Html;
use yii\web\View;
use common\models\PlaneFlightRouteSet;

$planeFlightRouteCount = $model->count;
?>
<div class="cart_item">

    <div class="cart_item_header collapsed" role="tab" id="headingTwoH" href="#flight-<?= $model->basketId ?>"
         data-toggle="collapse" data-parent="#accordionH" aria-expanded="false" aria-controls="collapseTwoH">
        <div class="cart_item_content">
            <div class="cart_item_name">
                <i class="cart_avia_ico"></i><span class="ml-4">Aвиабилеты</span>
            </div>
            <div class="cart_item_count">
                <span class="cart_count">Количество</span><span
                        class="font-weight-bold"><?= $model->numberOfPassengers ?></span>
                <!-- TODO: implement update count
                    <i class="pencil_ico"></i>
                -->
            </div>
            <div class="cart_item_price">
                <span>Сумма</span><span
                        class="cart_item_price_sum"><?= Price::widget(['price' => $model->price]) ?></span>
            </div>
            <?php if ($model->type != BasketItem::TYPE_ORDER): ?>
                <div class="cart_item_delete">
                    <?= Html::a('<span>Удалить</span><i class="del_ico"></i>', ['basket/delete', 'id' => $model->basketId], [
                        'data-confirm' => 'Вы уверены что хотите удалить эту позицию?',
                        'data-method' => 'post',
                        'class' => 'w-s',
                    ]) ?>
                </div>
            <?php endif; ?>
        </div>
    </div>


    <div class="collapse" id="flight-<?= $model->basketId ?>" role="tabpanel" aria-labelledby="headingTwoH">
        <?php foreach ($model->planeFlightRoutes as $k => $planeFlightRoute): ?>
            <div class="cart-body ml-4">
                <div class="cart_body_item">
                    <div class="cart_body_item_flyset d-flex align-items-center">
                        <i class="fly_ico1 mr-4"></i>
                        <div class="flytime_block d-flex align-items-center flex-wrap">
                            <div class="flytime_block_item_adress d-flex flex-column">
                                <span><?= $planeFlightRoute->fromAirportTitle ?><br><?= Yii::$app->formatter->asDatetime($planeFlightRoute->departureTimeAsTimestamp, 'php:d.m D H:i') ?></span>
                            </div>
                            <div class="flytime_block_item">
                                <span>В пути <?= Yii::$app->formatter->asDuration($planeFlightRoute->travelTimeInSecond) ?></span>
                                <div class="results-wrapper-list-item-transfers__list<?= ($planeFlightRoute->transferCount < 1 ? ' empty' : '') ?>">
                                    <?php foreach ($planeFlightRoute->planeFlightBasketModels as $i => $planeFlightBasketModel):
                                        if ($i == 0) {
                                            $prevPlaneFlightBasketModel = $planeFlightBasketModel;
                                            continue;
                                        } ?>
                                        <div class="results-wrapper-list-item-transfers__single small">
                                            <div class="results-wrapper-list-item-transfers__single-info">
                                                Пересадка <?= Yii::$app->formatter->asDuration(($planeFlightBasketModel->departureTimeAsTimestamp - $prevPlaneFlightBasketModel->arrivalTimeAsTimestamp)) ?>
                                                в <?= $planeFlightBasketModel->fromAirportTitle ?>
                                            </div>
                                        </div>
                                        <?php $prevPlaneFlightBasketModel = $planeFlightBasketModel; endforeach; ?>
                                </div>
                                <span><?= Yii::t('app', '{n, plural, =0{Без пересадок} one{# пересадка} few{# пересадки} many{# пересадок} other{# пересадок}}', ['n' => $planeFlightRoute->transferCount]) ?></span>
                            </div>
                            <?php /** TODO: flight company */ ?>
                            <span class="f-small">Турецкие авиолинии ТК380 Boeing 781 -288 (winglrts)</span>
                        </div>
                    </div>
                </div>

                <div class="cart_body_item">

                    <div class="cart_body_item_flyset d-flex align-items-center">
                        <i class="fly_ico2 mr-4"></i>
                        <div class="d-flex flex-column">
                            <span><?= $planeFlightRoute->toAirportTitle ?><br><?= Yii::$app->formatter->asDatetime($planeFlightRoute->arrivalTimeAsTimestamp, 'php:d.m D H:i') ?></span>
                        </div>
                    </div>
                </div>

                <div class="cart_body_item">
                    <div class="cart_body_item_flyset d-flex align-items-center">
                        <i class="coupon_trunk mr-4"></i>
                        <?php /** TODO: airplane cargo */ ?>
                        <div class="d-flex flex-column">
                            <span>Ручная кладь 10 кг<br>Багаж 30 кг</span>
                        </div>
                    </div>
                </div>

                <div class="cart_body_item">
                    <div class="cart_body_price_block d-flex justify-content-center">

                        <?php
                        /*
                        <div class="testimin_block">
                            <div class="testimin_block_item">
                                <span><span>8.9</span> из 10</span>
                                <span><span>1234</span> отзывов</span>
                            </div>
                            <div class="like_"><i class="icons_like"></i></div>
                        </div>
                        */
                        ?>

                        <div class="cart_price_item">
                            <span>Цена</span>
                            <span class="cart_price_item_summ"><?= Price::widget(['price' => $planeFlightRoute->price]) ?></span>
                        </div>

                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
</div>