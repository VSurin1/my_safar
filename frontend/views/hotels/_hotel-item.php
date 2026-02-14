<?php

use common\helpers\GuestPluralization;
use common\helpers\ParamsHelper;
use common\models\HotelBasket;
use frontend\models\form\HotelForm;

/* @var $model HotelBasket */
/* @var $modelHotelForm HotelForm */
?>

<article class="hotels__card card-hotels">
    <div class="card-hotels__body">
        <a href="/hotels/<?= $model->hotel->slug ?? '' ?>" class="card-hotels__image-ibg">
            <picture>
                <source srcset="/uploads/hotels/<?= $model->hotel->id ?>/<?= $model->hotelImage ?>" type="image/webp"><img src="/uploads/hotels/<?= $model->hotel->id ?>/<?= $model->hotelImage ?>" alt="hotel">
            </picture>
        </a>
        <div class="card-hotels__content content-card">
            <div class="content-card__top">
                <h3 class="content-card__name-hotel _icon-arrow">
                    <a href="/hotels/<?= $model->hotel->slug ?? '' ?>"><?= $model->hotelName ?></a>
                </h3>
                <div class="content-card__stars stars">
                    <?php for ($i=1; $i <= $model->hotel->rate; $i++) { ?>
                        <div class="stars__item">
                            <img src="/hotels-assets/img/icons/star.svg" alt="star">
                        </div>
                    <?php } ?>
                </div>
                <div class="content-information__review review-information">
                    <div class="review-information__block">
                        <div class="review-information__title"><?= $model->hotel->getRatingLabel() ?></div>
                        <div class="review-information__count-reviews"><span><?= count($model->hotel->hotelReviews) ?></span> <?= Yii::t('app', 'отзывов') ?></div>
                    </div>
                    <div class="review-information__score"><?= $model->hotel->getAvgRating() ?></div>
                </div>
            </div>
            <ul class="content-card__info-list info-list-card">
                <li class="info-list-card__item">
                    <a href="<?= $model->hotel->link ?>" class="info-list-card__link" target="_blank"><?= $model->hotel->address_string ?></a>
                </li>
                <li class="info-list-card__item">
                    <a href="#" class="info-list-card__link"><?= Yii::t('app', 'Доступных номеров') ?>:<span><?= $model->roomsAvailable ?></span></a>
                </li>
                <li class="info-list-card__item-extra">
                    <?= $model->hotel->hasParking() ? Yii::t('app', 'С паркингом') : Yii::t('app', 'Без паркинга') ?>
                </li>
            </ul>
            <?php if(isset($model->hotel)) { ?>
            <div class="content-card__amenities amenities-hotel">
                <?php $countPeople = $modelHotelForm->adults + $modelHotelForm->childrens ?>
                <?php $price = 0; ?>
                <?php foreach ($model->hotel->getAvailableRooms(null, 'place_count') as $room) {  ?>
                    <?php
                        if ($countPeople < 1) {
                            continue;
                        }
                    ?>

                    <div class="amenities-hotel__block amenities-hotel__block_hidden">
                        <p class="amenities-hotel__dark-text"><?= $room->title ?></p>
                        <p class="amenities-hotel__text"><?= Yii::t('app', 'Кровати') ?>: <?= $room->getBedsCountFormatted() ?></p>
                    </div>

                    <?php $countPeople -= $room->place_count; ?>
                    <?php $price += $room->price; ?>
                <?php } ?>
                <?php if ($model->hotel->hasParam(ParamsHelper::BREAKFAST_KEY) && $model->hotel->hasParam(ParamsHelper::DINNER_KEY)) { ?>
                    <p class="amenities-hotel__breakfast"><?= Yii::t('app', 'Завтрак включен, Ужин включен') ?></p>
                <?php } else if ($model->hotel->hasParam(ParamsHelper::BREAKFAST_KEY)) { ?>
                    <p class="amenities-hotel__breakfast"><?= Yii::t('app', 'Завтрак включен') ?></p>
                <?php } else if ($model->hotel->hasParam(ParamsHelper::DINNER_KEY)) { ?>
                    <p class="amenities-hotel__breakfast"><?= Yii::t('app', 'Ужин включен') ?></p>
                <?php } ?>
            </div>
            <?php } ?>
            <div class="content-card__bottom bottom-content">
                <div class="bottom-content__text"><?= $this->params['searchModel']->numberOfNights ?> <?= \common\helpers\DateHelper::pluralization($this->params['searchModel']->numberOfNights) ?>, <?= $this->params['searchModel']->place_count ?> <?= GuestPluralization::handle($this->params['searchModel']->place_count)?></div>
                <div class="bottom-content__price">$ <span>100</span></div>
            </div>
        </div>
        <div class="card-hotels__information-card card-information">
            <div class="card-information__top">
                <?php if(count($model->hotel->hotelReviews) > 0) { ?>
                <div class="card-information__review review">
                    <div class="review__block">
                        <div class="review__title"><?= $model->hotel->getRatingLabel() ?></div>
                        <div class="review__count-reviews"><span><?= count($model->hotel->hotelReviews) ?></span> <?= Yii::t('app', 'отзывов') ?></div>
                    </div>
                    <div class="review__score"><?= $model->hotel->getAvgRating() ?></div>
                </div>
                <?php } ?>
                <div class="card-information__location"><?= $model->hotel->prepayment ? Yii::t('app', 'С предоплатой') : Yii::t('app', 'Без предоплаты') ?><span></span></div>
            </div>
            <div class="card-information__bottom">
                <div class="card-information__text"><?= $this->params['searchModel']->numberOfNights ?> <?= \common\helpers\DateHelper::pluralization($this->params['searchModel']->numberOfNights) ?>, <?= $this->params['searchModel']->place_count ?> <?= GuestPluralization::handle($this->params['searchModel']->place_count)?></div>
                <div class="card-information__price"> <span><?= $model->getPriceFormatted($this->params['searchModel']->numberOfNights * $price) ?></span></div>
                <a href="/hotels/<?= $model->hotel->slug ?? '' ?>" class="card-information__more button"><span class="_icon-arrow"><?= Yii::t('app', 'Подробнее') ?></span></a>
            </div>
        </div>
    </div>
</article>

<style>
    a.card-information__more.button:hover {
        color: #fff;
        opacity: 0.8;
        transition: 0.5s;   
    }
</style>