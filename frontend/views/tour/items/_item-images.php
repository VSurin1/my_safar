<?php

use common\models\Tour;
use frontend\models\form\TourForm;

/* @var $modelTour Tour */
/* @var $modelTourForm TourForm */
?>
<div class="search__block-image">
    <div class="search__block_item search__block_item-main-logo slider-search-tour__block_item">
        <div class="slider-search-tour owl-carousel">
            <div class="slider-search-tour-item" data-tour-item="<?= $modelTour->id ?>">
                <?php if ($_SESSION['lang'] == 'en' && $modelTour->tourCore->en_logo !== null) { ?>
                    <img src="<?= $modelTour->tourCore->getTourEnLogoLink() ?>" alt="logo" class="tour-logo">
                <?php } else { ?>
                    <img src="<?= $modelTour->tourCore->getTourLogoLink() ?>" alt="logo" class="tour-logo">
                <?php } ?>
            </div>

            <?php foreach ($modelTour->tourCore->tourCoreGallery as $itemTourCore) { ?>
                <div class="slider-search-tour-item" data-tour-item="<?= $modelTour->id ?>">
                    <img src="<?= $itemTourCore->getImgLink() ?>" alt="logo" class="tour-logo">
                </div>
            <?php } ?>
        </div>
    </div>
</div>