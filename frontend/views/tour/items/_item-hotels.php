<?php

use common\models\Tour;

/* @var $modelTour Tour */
/* @var $tourBaskets Array */
?>
<div class="search__block_item_box">
    <div class="search__block_item search__block_item-tour-more-options <?= $tourBaskets->hotelBasketModels ? 'true__btns' : 'true__desc' ?> <?= count($tourBaskets->hotelBasketModels) > 2 ? 'over-two-hotel-buttons' : '' ?>">
        <?php if (!empty($tourBaskets->hotelBasketModels)) { ?>
            <div class="search__hotels">
                <?php if ($modelTour->small_desc) { ?>
                    <div class="hotels-small-desc">
                        <?= $modelTour->small_desc ?>
                    </div>
                <?php } ?>
                <div class="hotels-placement">
                    <?= Yii::t('app', 'Проживание') ?>
                </div>
                <div class="hotels with-flight">
                    <?php foreach ($tourBaskets->hotelBasketModels as $keyHotel => $hotelBasketModel) { ?>
                        <?php $hotel = $hotelBasketModel->modelHotel; ?>
                        <?php if (!$hotel) {
                            continue;
                        } ?>

                        <a class="hotels__button"
                           href="/hotels/<?= $hotel->slug ?>" target="_blank">
                            <?php if ($hotel->imageLinks && !empty($hotel->imageLinks[0])) { ?>
                                <div class="hotels__ico"><img src="<?= $hotel->imageLinks[0] ?>"
                                                              alt="hotel" loading="lazy"></div>
                            <?php } ?>
                            <div class="hotels__box">
                                <div class="hotels__title">
                                    <?= $hotel->title ?>
                                </div>
                                <div class="hotels__description">
                                    <span>
                                        <svg width="11" height="11" viewBox="0 0 11 11" fill="none" xmlns="http://www.w3.org/2000/svg">
                                            <path d="M5.5 0C3.22534 0 1.375 1.85056 1.375 4.125C1.375 7.16818 5.18087 10.7852 5.34291 10.9378C5.38721 10.9792 5.4436 11 5.5 11C5.5564 11 5.61279 10.9792 5.65711 10.9378C5.81913 10.7852 9.625 7.16818 9.625 4.125C9.625 1.85056 7.77466 0 5.5 0ZM5.5 6.41667C4.23644 6.41667 3.20833 5.38856 3.20833 4.125C3.20833 2.86144 4.23646 1.83333 5.5 1.83333C6.76354 1.83333 7.79167 2.86146 7.79167 4.125C7.79167 5.38854 6.76356 6.41667 5.5 6.41667Z" fill="var(--svg-color)"/>
                                        </svg>
                                    </span>
                                    <span class="hotel-name"><?= $hotel->address_string ?></span>
                                </div>
                            </div>
                        </a>
                    <?php } ?>
                </div>
            </div>
        <?php } else if ($modelTour->tourCore->main_tour_text) { ?>
            <div class="search__hotels-info with-flight">
                <?php if ($modelTour->small_desc) { ?>
                    <div class="hotels-small-desc">
                        <?= $modelTour->small_desc ?>
                    </div>
                <?php } ?>
                <div class="search__hotels-title">
                    <?= Yii::t('app', 'Проживание') ?>
                </div>
                <div class="search__hotels-text-body">
                    <div class="search__hotels-text">
                        <?= $modelTour->tourCore->main_tour_text ?>
                    </div>
                </div>
            </div>
        <?php } ?>

        <?= $this->render('_item-icons') ?>
    </div>
</div>