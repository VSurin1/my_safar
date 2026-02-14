<?php

use common\models\TourBasket;
use frontend\widgets\BuyButton;
use yii\bootstrap4\Html;
use yii\web\View;


$discountSletat = 0;
?>
<div class="results-wrapper-list-item results-wrapper-list-item_1 results-wrapper-list-tour-item_1">
    <?php if ($discountSletat): /** TODO: discount */ ?>
        <div class="results-wrapper-list-item__discount">Cкидка
            <span><?= $discountSletat . '%' ?></span>
        </div>
    <?php endif; ?>
        <div class="results-wrapper-list-item__inner" data-hotelid="<?=$model->TourModel->hotel_id?>" data-tourid="sletat-<?= $model->id;?>">
            <div>
                <img src="/img/items-pages-icons/icon-4.png" alt="#">
                <br>
                <?= Yii::$app->formatter->asDate(strtotime($model->TourModel->check_in_date)) ?>
                <br>
                <?= Yii::$app->formatter->asDate(strtotime($model->TourModel->check_in_date), 'php:D 00:00') ?>
            </div>

            <div>
                <div>
                    <img src="/img/items-pages-icons/icon-5.png" alt="#">
                    <span>
                              <?= $model->TourModel->tour_name ?>
                            </span>

                </div>
                <div>
                    <img src="/img/items-pages-icons/icon-6.png" alt="#">
                </div>
            </div>
            <div class="nv-f-s">
                <a href="javascript:void(0);">
                </a>
            </div>
            <div>
                <?= $model->TourModel->hotel_name ?> (<?= $model->TourModel->original_town_name ?>)
                <br>
                <span><?= str_repeat(Html::img('/img/items-pages-icons/icon-14.png'), intval(rtrim($model->TourModel->original_star_name, "*"))) ?></span>
            </div>
            <div>
                <img src="/img/items-pages-icons/icon-8.png" alt="#">
                <br>
                <?= $model->TourModel->nights ?>
            </div>
            <div>
                <img src="/img/items-pages-icons/icon-9.png" alt="#">
                <br>
                <?= $model->TourModel->original_meal_name ?>
            </div>
            <div>
                <span><?= str_repeat(Html::img('/img/items-pages-icons/icon-18.png'), $model->TourModel->adults) ?></span>
                <br>
                <?= $model->TourModel->adults ?>-x мест.
            </div>
            <div>
                <img src="/img/items-pages-icons/icon-11.png" alt="#">
                <br>
                Включен
            </div>


            <div class="d-flex justify-content-center">
                <?= BuyButton::widget([
                    'basketItem' => $model,
                    'link' => true,
                ]) ?>
            </div>

        </div>
        <div class="results-wrapper-list-item__inner_toggle" style="display: none">
        </div>
</div>
