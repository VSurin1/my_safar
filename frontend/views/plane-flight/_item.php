<?php
/**
 * @var $this View
 * @var $model PlaneFlightRouteSet
 */

use yii\web\View;
use yii\bootstrap4\Html;
use frontend\widgets\BuyButton;
use common\models\PlaneFlightRouteSet;

$planeFlightRouteCount = $model->count;
?>
<div class="results-wrapper-list-item results-wrapper-list-item_4">
    <?php if (false): /** TODO: discount */ ?>
        <div class="results-wrapper-list-item__discount">Cкидка <span>30%</span></div>
    <?php endif; ?>
    <div class="results-wrapper-list-item__flight">
        <?php /** TODO: flight company */ ?>
        <?= Html::img('/img/items-pages-icons/icon-16.png', ['alt' => 'Турецкие авиалинии ТК380 Boeing 781 -288 (winglrts)']) ?>
        Турецкие авиалинии ТК380 Boeing 781 -288 (winglrts)
    </div>
    <?php foreach ($model->planeFlightRoutes as $k => $planeFlightRoute): ?>
        <div class="results-wrapper-list-item__inner">
            <div>
                <?= Html::img('/img/items-pages-icons/icon-17.png') ?>
                <span><?= $planeFlightRoute->fromAirportTitle ?><br><?= Yii::$app->formatter->asDatetime($planeFlightRoute->departureTimeAsTimestamp, 'php:d.m D H:i') ?></span>
            </div>
            <div>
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
            <div>
                <?= Html::img('/img/items-pages-icons/icon-15.png') ?>
                <span><?= $planeFlightRoute->toAirportTitle ?><br><?= Yii::$app->formatter->asDatetime($planeFlightRoute->arrivalTimeAsTimestamp, 'php:d.m D H:i') ?></span>
            </div>
            <div>
                <?php /** TODO: airplane cargo */ ?>
                <?= Html::img('/img/items-pages-icons/icon-6.png') ?>
                <span>Ручная кладь 10 кг<br>Багаж 30 кг</span>
            </div>
            <?php if ($k + 1 == $planeFlightRouteCount): ?>
                <div class="d-flex justify-content-center">
                    <?= BuyButton::widget([
                        'basketItem' => $model,
                        'link' => true,
                    ]) ?>
                </div>
            <?php endif; ?>
        </div>
    <?php endforeach; ?>
</div>
