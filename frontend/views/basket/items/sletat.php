<?php

use common\models\BasketItem;
use common\models\TourBasket;
use frontend\widgets\Price;
use yii\bootstrap4\Html;
use yii\web\View;

/**
 * @var $this View
 * @var $model TourBasket
 */

?>

<div class="cart_item">
    <div class="cart_item_header collapsed" role="tab" id="headingTwo6" href="#tour-<?= $model->basketId ?>"
         data-toggle="collapse" data-parent="#accordionH" aria-expanded="true" aria-controls="collapseTwo6">
        <div class="cart_item_content">
            <div class="cart_item_name">
                <i class="icons_withe_fight"></i>
                <span class="ml-4"><?= ($model->TourModel->tickets_included ? 'Тур с перелетом' : 'Тур без перелета') ?></span>
            </div>
            <div class="cart_item_count">
                <span class="cart_count">Количество</span><span class="font-weight-bold"><?= $model->quantity ?></span>
                <!-- TODO: implement update count
                    <i class="pencil_ico"></i>
                -->
            </div>
            <div class="cart_item_price">
                <span>Сумма</span>
                <span class="cart_item_price_sum"><?= Price::widget(['price' => $model->price]) ?></span>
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

    <?php if ($model->TourModel->tickets_included): ?>

        <div class="collapse" id="tour-<?= $model->basketId ?>" role="tabpanel" aria-labelledby="headingTwo6">
            <div class="cart-body">
                <div class="cart_body_item ml-2">

                    <div class="">
                        <i class="bold_arrow"></i>
                        <div class="fly_date_item">
                            <?= Yii::$app->formatter->asDate(strtotime($model->TourModel->check_in_date)) ?>
                            <br>
                            <?= Yii::$app->formatter->asDate(strtotime($model->TourModel->check_in_date), 'php:D 00:00') ?>
                        </div>
                    </div>
                </div>
                <div class="cart_body_item">
                    <div class="cart_fly_setting_block d-block">

                        <div class="d-flex align-items-center">
                            <i class="fly_ico2 mr-2"></i>
                            <div>
                                <?= $model->TourModel->tour_name ?>
                            </div>
                        </div>
                    </div>

                </div>

                <div class="cart_body_item">
                    <div class="cart_body_item_flyset">
                        <div class="">
                        </div>
                        <div class="flytime_block_item">

                        </div>
                    </div>
                </div>

                <div class="cart_body_item align-self-start mt-2">
                    <i class="icons_details"></i>
                </div>

                <div class="cart_body_item">
                    <div class="cart_body_item_flyset">
                        <div class="hotel_name_block">
                            <span><?= $model->TourModel->hotel_name ?> (<?= $model->TourModel->original_town_name ?>)</span>
                            <div class="star_block">
                                <?= str_repeat('<i class="star_ico"></i>', intval(rtrim($model->TourModel->original_star_name, "*"))) ?>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="cart_body_item">
                    <div class="cart_body_set_icons_block">
                        <div class="set_icons_item">
                            <i class="bed_ico"></i>
                            <span><?= $model->TourModel->nights ?></span>
                        </div>

                        <div class="set_icons_item">
                            <i class="coupon_food"></i>
                            <?= $model->TourModel->original_meal_name ?>
                        </div>

                        <div class="set_icons_item">
                            <i class="coupon_accommodation><?= $model->TourModel->adults ?>"></i>
                            <span><?= $model->TourModel->adults ?>-x мест.</span>
                        </div>

                        <div class="set_icons_item">
                            <i class="coupon_car_inactive"></i>
                            <span>Вкл.</span>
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

    <?php else: ?>

        <div class="collapse" id="tour-<?= $model->basketId ?>" role="tabpanel" aria-labelledby="headingTwo6">
            <div class="cart-body ml-4">
                <div class="cart_body_item ">
                    <div class="d-flex">
                        <i class="bold_arrow"></i>
                        <div class="d-flex flex-column cart_body_item_date">
                            <?= Yii::$app->formatter->asDate(strtotime($model->TourModel->check_in_date)) ?>
                            <br>
                            <?= Yii::$app->formatter->asDate(strtotime($model->TourModel->check_in_date), 'php:D 00:00') ?>
                        </div>
                    </div>
                </div>

                <div class="cart_body_item align-self-start mt-2">
                    <i class="icons_details"></i>
                </div>

                <div class="cart_body_item">
                    <div class="cart_body_item_flyset">
                        <div class="hotel_name_block">
                            <span><?= $model->TourModel->hotel_name ?> (<?= $model->TourModel->original_town_name ?>)</span>
                            <div class="star_block">
                                <?= str_repeat('<i class="star_ico"></i>', intval(rtrim($model->TourModel->original_star_name, "*"))) ?>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="cart_body_item">
                    <div class="cart_body_set_icons_block">
                        <div class="set_icons_item">
                            <i class="bed_ico"></i>
                            <span><?= $model->TourModel->nights ?></span>
                        </div>

                        <div class="set_icons_item">
                            <i class="coupon_food"></i>
                            <?= $model->TourModel->original_meal_name ?>
                        </div>

                        <div class="set_icons_item">
                            <i class="coupon_accommodation><?= $model->TourModel->adults ?>>"></i>
                            <span>><?= $model->TourModel->adults ?>-x мест.</span>
                        </div>

                        <div class="set_icons_item">
                            <i class="coupon_car_inactive"></i>
                            <span>Вкл.</span>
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

    <?php endif; ?>

</div>
