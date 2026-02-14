<?php
//echo '<pre>';
use common\helpers\ParamsHelper;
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
                    <?php for ($i=1; $i <= $model->hotel->getAvgRating(); $i++) { ?>
                        <div class="stars__item">
                            <img src="/hotels-assets/img/icons/star.svg" alt="star">
                        </div>
                    <?php } ?>
                </div>
                <div class="content-information__review review-information">
                    <div class="review-information__block">
                        <div class="review-information__title"><?= $model->hotel->getRatingLabel() ?></div>
                        <div class="review-information__count-reviews"><span><?= count($model->hotel->hotelReviews) ?></span> отзывов</div>
                    </div>
                    <div class="review-information__score"><?= $model->hotel->getAvgRating() ?></div>
                </div>
            </div>
            <ul class="content-card__info-list info-list-card">
                <li class="info-list-card__item">
                    <a href="<?= $model->hotel->link ?>" class="info-list-card__link" target="_blank"><?= $model->hotel->address_string ?></a>
                </li>
                <li class="info-list-card__item">
                    <a href="#" class="info-list-card__link">Доступных номеров:<span><?= $model->roomsAvailable ?></span></a>
                </li>
                <li class="info-list-card__item-extra">
                    <?= $model->hotel->hasParking() ? 'С паркингом' : 'Без паркинга' ?>
                </li>
            </ul>
            <?php if(isset($model->hotel)) { ?>
            <div class="content-card__amenities amenities-hotel">
                <?php foreach ($model->hotel->getAvailableRooms(2, 'price') as $room) {  ?>
                    <div class="amenities-hotel__block amenities-hotel__block_hidden">
                        <p class="amenities-hotel__dark-text"><?= $room->title ?></p>
                        <p class="amenities-hotel__text">Кровати: <?= $room->getBedsCountFormatted() ?></p>
                    </div>
                <?php } ?>
                <?php if($model->hotel->hasParam(ParamsHelper::BREAKFAST_KEY)) { ?>
                    <p class="amenities-hotel__breakfast">Завтрак включен</p>
                <?php } ?>
            </div>
            <?php } ?>
            <div class="content-card__bottom bottom-content">
                <div class="bottom-content__text"><?= $this->params['searchModel']->numberOfNights ?> <?= \common\helpers\DateHelper::pluralization($this->params['searchModel']->numberOfNights) ?>, <?= $this->params['searchModel']->place_count ?> взрослых</div>
                <div class="bottom-content__price">$ <span>100</span></div>
            </div>
        </div>
        <div class="card-hotels__information-card card-information">
            <div class="card-information__top">
                <div class="card-information__review review">
                    <div class="review__block">
                        <div class="review__title"><?= $model->hotel->getRatingLabel() ?></div>
                        <div class="review__count-reviews"><span><?= count($model->hotel->hotelReviews) ?></span> отзывов</div>
                    </div>
                    <div class="review__score"><?= $model->hotel->getAvgRating() ?></div>
                </div>
                <div class="card-information__location"><?= $model->hotel->prepayment ? 'С предоплатой' : 'Без предоплаты' ?><span></span></div>
            </div>
            <div class="card-information__bottom">
                <div class="card-information__text"><?= $this->params['searchModel']->numberOfNights ?> <?= \common\helpers\DateHelper::pluralization($this->params['searchModel']->numberOfNights) ?>, <?= $this->params['searchModel']->place_count ?> взрослых</div>
                <div class="card-information__price"> <span><?= $model->priceFormatted ?></span></div>
                <a href="/hotels/<?= $model->hotel->slug ?? '' ?>" class="card-information__more button"><span class="_icon-arrow">Подробнее</span></a>
            </div>
        </div>
    </div>
</article>