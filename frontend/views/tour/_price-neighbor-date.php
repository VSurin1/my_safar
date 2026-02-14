<?php

use frontend\models\form\TourForm;

/* @var $nearestDate array */
/* @var $guideByNearestDate array */
/* @var $modelTourForm TourForm */

$this->registerCssFile('@web/css/tour-upcoming-date/date-second.css');
$this->registerJsFile('@web/js/tour-upcoming-date/date-second.js');

$nearestDate = $nearestDate ?? [];
$guideByNearestDate = $guideByNearestDate ?? [];
?>

<div class="priceBlock neighbor_date_tour">
    <div class="container">
        <div class="price">
            <div class="price__title">
                <div class="ico">
                    <img src="/img/calendar.svg" alt="calendar">
                </div>
                Цены на соседние даты
                <span>Успей заказать по лучшей цене</span>
            </div>
            <div class="date-second">
                <div class="date-second__slider swiper">
                    <div class="date-second__wrapper swiper-wrapper">
                        <?= $this->render('_price-neighbor-date-list', [
                                'nearestDate' => $nearestDate,
                                'guideByNearestDate' => $guideByNearestDate,
                                'modelTourForm' => $modelTourForm,
                        ]); ?>
                    </div>
                    <div class="date-second__pagination"></div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
function ImgError(imgElement) {
    imgElement.src = "/img/gids/no-photo.png";
    imgElement.onerror = "";
    imgElement.classList.add('404');

    var pictureElement = imgElement.closest('picture');
    if (pictureElement) {
        var sourceElement = pictureElement.querySelector('.webpSource');
        if (sourceElement) {
            sourceElement.classList.add('404');
            sourceElement.srcset = "/img/gids/no-photo.png";
        }
    }

    return true;
}
</script>