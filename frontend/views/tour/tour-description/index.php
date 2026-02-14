<?php

use common\models\Tour;

?>

<div data-simplebar class="popup-guide__simplebar">
    <div class="popup-guide__body-content">
        <button data-modal-close class="popup-guide__button-close">
            <svg viewBox="-0.5 0 25 25" fill="none" xmlns="http://www.w3.org/2000/svg">
                <g stroke-width="0" />
                <g stroke-linecap="round" stroke-linejoin="round" />
                <g>
                    <path d="M3 21.32L21 3.32001" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
                    <path d="M3 3.32001L21 21.32" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
                </g>
            </svg>
        </button>
        <div class="popup-guide__top">
            <div class="popup-description__image">
                <img src="<?= $modelTourCore->getTourImgLink() ?>" class="search_tor_item_tour_image_sidebar">
            </div>
        </div>

        <div class="popup-guide__content">
            <div class="popup-guide__about-guide">Описание</div>
            <div class="popup-guide__description">
                <?= $modelTourCore->tour_description ?>
            </div>
        </div>
    </div>
</div>