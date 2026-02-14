<?php

use common\models\BasketItem;
use frontend\widgets\Price;
use yii\bootstrap4\Html;
use yii\web\View;
use common\models\HotelBasket;

/**
 * @var $this View
 * @var $model HotelBasket
 */


?>

<div class="cart_item">

    <div class="cart_item_header collapsed" role="tab" id="headingTwo3" href="#hotel-<?= $model->basketId ?>"
         data-toggle="collapse" data-parent="#accordionH" aria-expanded="true" aria-controls="collapseTwo3">
        <div class="cart_item_content">
            <div class="cart_item_name">
                <i class="icons_buy_hotel"></i><span class="ml-4">Купить отель</span>
            </div>
            <div class="cart_item_count">
                <span class="cart_count">Количество</span><span
                        class="font-weight-bold"><?= $model->numberOfRooms ?></span>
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


    <div class="collapse" id="hotel-<?= $model->basketId ?>" role="tabpanel" aria-labelledby="headingTwoH">
        <div class="cart-body ml-4">

            <div class="cart_body_item">
                <div class="d-flex">
                    <i class="bold_arrow"></i>
                    <div class="d-flex flex-column cart_body_item_date">
                        <?= Yii::$app->formatter->asDate($model->checkInDateAsTimestamp) ?>
                        <br>
                        <?= Yii::$app->formatter->asDate($model->checkInDateAsTimestamp, 'php:D 00:00') ?>
                    </div>
                </div>
            </div>
            <div class="cart_body_item">
                <div class="cart_body_item_flyset">
                    <div class="hotel_name_block">
                        <span><?= $model->hotelName ?> (<?= $model->cityName ?>)</span>
                        <div class="star_block">
                            <?= str_repeat('<i class="star_ico"></i>', $model->rate) ?>
                        </div>
                    </div>
                </div>
            </div>
            <div class="cart_body_item">
                <div class="cart_body_set_icons_block">
                    <div class="set_icons_item">
                        <i class="bed_ico"></i>
                        <span><?= $model->numberOfNights ?></span>
                    </div>

                    <div class="set_icons_item">
                        <i class="coupon_food"></i>
                        <?= $model->nutritionAbbr ?>
                    </div>

                    <div class="set_icons_item">
                        <i class="coupon_accommodation<?= $model->placement ?>"></i>
                        <span><?= $model->placement ?>-x мест.</span>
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
                        <span class="cart_price_item_summ"><?= Price::widget(['price' => $model->price]) ?></span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>