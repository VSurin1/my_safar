<?php

//use frontend\assets\template_first\TourViewAsset;
use frontend\assets\tour\TourViewAsset;
use common\models\TourCore;
use yii\helpers\Html;
use frontend\widgets\BuyButton;

/* @var $modelTourCore TourCore*/

TourViewAsset::register($this);
$this->title = $modelTourCore->title;
$mainImgTourCore = $modelTourCore->getImgLink();
?>

<div class="tour">
    <div class="tour__hero">
        <div class="hero__box">
            <h1 class="hero__title">
                <?= $modelTourCore->title ?>
            </h1>
            <div class="hero__item">
                <div class="hero__item-nights">
                    <?= $modelTourCore->number_of_nights . ' ' . Yii::t('app', 'ночей') ?>
                </div>
                <div class="hero__item-button">
                    <?= BuyButton::widget([
                        'basketItem' => $tourBaskets[0],
                        'link' => true,
                    ]) ?>
                </div>
            </div>
        </div>
    </div>
    <div class="tour__box">
        <div class="box">
            <a href="/tour/tour-program-pdf/?id=<?= $modelTourCore->id ?>" class="tour-desc-pdf__btn" target="_blank">
                <svg fill="#000000" width="36px" height="36px" viewBox="0 0 64 64" style="fill-rule:evenodd;clip-rule:evenodd;stroke-linejoin:round;stroke-miterlimit:2;" version="1.1" xml:space="preserve" xmlns="http://www.w3.org/2000/svg" xmlns:serif="http://www.serif.com/" xmlns:xlink="http://www.w3.org/1999/xlink">
                    <g id="ICON">
                        <path d="M48.875,44.407l-0,-2.407c0,-0.376 0.21,-0.719 0.545,-0.89c0.334,-0.171 0.736,-0.141 1.04,0.079l10.125,7.313c0.261,0.188 0.415,0.489 0.415,0.811c-0,0.321 -0.154,0.622 -0.415,0.81l-10.125,7.313c-0.304,0.22 -0.706,0.25 -1.04,0.079c-0.335,-0.171 -0.545,-0.514 -0.545,-0.89c-0,-0 -0,-2.375 -0,-2.375c-0,0 -3.5,0 -3.501,0c-3.991,0 -7.594,2.381 -9.162,6.044c-0.037,0.134 -0.099,0.243 -0.173,0.33c-0.313,0.425 -0.789,0.376 -0.789,0.376c-0,-0 -1,-0.059 -1,-1.001c0,-4.144 1.646,-8.118 4.576,-11.048c2.694,-2.693 6.27,-4.302 10.049,-4.544Zm-11.939,11.325c0.661,-2.005 1.784,-3.847 3.304,-5.367c2.555,-2.555 6.021,-3.99 9.634,-3.99l0.001,-0c0.552,-0 1,-0.448 1,-1l-0,-1.419c0,-0 7.417,5.357 7.417,5.357c0,-0.001 -7.417,5.356 -7.417,5.356c-0,0 -0,-1.419 -0,-1.419c-0,-0.552 -0.448,-1 -1,-1l-4.501,0c-3.225,0 -6.238,1.294 -8.438,3.482Zm-23.936,-43.732l-7,0c-1.657,-0 -3,1.343 -3,3l-0,4c-0,0.552 0.448,1 1,1c0.552,0 1,-0.448 1,-1l0,-4c0,-0.552 0.448,-1 1,-1c5.455,0 20.545,0 26,0c0.552,-0 1,0.448 1,1c0,0 -0,12.5 -0,12.5c-0,0.552 -0.448,1 -1,1c-5.455,0 -20.545,0 -26,0c-0.265,0 -0.52,-0.105 -0.707,-0.293c-0.188,-0.187 -0.293,-0.442 -0.293,-0.707c-0,-0 -0,-5 -0,-5c-0,-0.552 -0.448,-1 -1,-1c-0.552,0 -1,0.448 -1,1l-0,5c0,0.796 0.316,1.559 0.879,2.121c0.562,0.563 1.325,0.879 2.121,0.879l7,0l0,17.5c0,2.761 2.239,5 5,5c5.706,-0 15.5,-0 15.5,-0c0.552,-0 1,-0.448 1,-1c-0,-0.552 -0.448,-1 -1,-1c-0,-0 -9.794,-0 -15.5,0c-1.657,-0 -3,-1.343 -3,-3l0,-17.5l17,0c1.657,0 3,-1.343 3,-3l-0,-12.5c-0,-1.657 -1.343,-3 -3,-3l-17,0l0,-4.621c0,-1.314 1.065,-2.379 2.379,-2.379l22.621,0l0,9c0,1.657 1.343,3 3,3l10,0l-0,24c-0,0.552 0.448,1 1,1c0.552,0 1,-0.448 1,-1l-0,-25.172c0,-0.281 -0.118,-0.548 -0.324,-0.738l-12.903,-11.827c-0.185,-0.169 -0.426,-0.263 -0.676,-0.263l-23.718,-0c-2.418,0 -4.379,1.961 -4.379,4.379l0,4.621Zm7,31l25.5,-0c0.552,-0 1,-0.448 1,-1c-0,-0.552 -0.448,-1 -1,-1l-25.5,-0c-0.552,-0 -1,0.448 -1,1c-0,0.552 0.448,1 1,1Zm-0,-4l25.5,-0c0.552,-0 1,-0.448 1,-1c-0,-0.552 -0.448,-1 -1,-1l-25.5,-0c-0.552,-0 -1,0.448 -1,1c-0,0.552 0.448,1 1,1Zm0,-4l25.5,-0c0.552,0 1,-0.448 1,-1c0,-0.552 -0.448,-1 -1,-1l-25.5,-0c-0.552,0 -1,0.448 -1,1c0,0.552 0.448,1 1,1Zm-10,-12.5l1,0c1.657,0 3,-1.343 3,-3c-0,-1.657 -1.343,-3 -3,-3l-2,0c-0.552,0 -1,0.448 -1,1l0,8c0,0.552 0.448,1 1,1c0.552,0 1,-0.448 1,-1l0,-3Zm6,3l-0,-8c-0,-1.075 1.024,-1 1.029,-1c1.319,0 2.583,0.524 3.515,1.456c0.932,0.932 1.456,2.197 1.456,3.515l0,0.058c0,1.318 -0.524,2.583 -1.456,3.515c-0.932,0.932 -2.197,1.456 -3.515,1.456l-0.029,0c-0.552,0 -1,-0.448 -1,-1Zm10,-3l3,0c0.552,-0 1,-0.448 1,-1c-0,-0.552 -0.448,-1 -1,-1l-3,0l0,-2c-0,0 3,0 3,0c0.552,-0 1,-0.448 1,-1c-0,-0.552 -0.448,-1 -1,-1l-4,0c-0.552,0 -1,0.448 -1,1l0,8c0,0.552 0.448,1 1,1c0.552,0 1,-0.448 1,-1l0,-3Zm-8,-3.837c0.421,0.146 0.809,0.386 1.13,0.707c0.557,0.557 0.87,1.313 0.87,2.101l0,0.058c0,0.788 -0.313,1.544 -0.87,2.101c-0.321,0.321 -0.709,0.561 -1.13,0.707l0,-5.674Zm-8,1.837l1,0c0.552,0 1,-0.448 1,-1c-0,-0.552 -0.448,-1 -1,-1c0,0 -1,0 -1,-0l0,2Zm32,-14.316l0,7.816c0,0.552 0.448,1 1,1l8.617,0l-9.617,-8.816Z"/>
                    </g>
                </svg>
                Скачать описание тура PDF документом
            </a>
            <div class="box__tabs">
                <div class="tabs__buttons">
                    <div class="tabs__button tabs__button_active tabs__button_1">
                        Описание
                    </div>
                    <div class="tabs__button tabs__button_2">
                        Программа
                    </div>
                    <div class="tabs__button tabs__button_3">
                        Условия тура
                    </div>
                    <div class="tabs__button tabs__button_4">
                        Галерея
                    </div>
                </div>
                <div class="tabs__contents">
                    <div class="tabs__content tabs__content_active tabs__content_1 bg-primary-5p">
                        <div class="content__description">
                            <?php if (!empty($modelTourCore->desc)) { ?>
                                <?php
                                preg_match('/<strong>(.*?)<\/strong>/s', $modelTourCore->desc, $match);
                                $heading = $match[0];
                                $first_paragraph = array($heading);
                                $other_text = str_replace($first_paragraph, "", $modelTourCore->desc);
                                ?>

                                <div class="p-6 rounded-4 mb-10">
                                    <h4 class="mb-5"> <?= $heading ?></h4>
                                    <p class="mb-5 clr-neutral-500"><?= $other_text ?></p>
                                </div>
                            <?php } ?>
                        </div>
                    </div>
                    <div class="tabs__content tabs__content_2 bg-primary-5p">
                        <div class="content__tour">
                            <div class="tour__info">
                                <div class="p-6 rounded-4 mb-10">
                                    <div class="col-xl-12 mb-6">
                                        <div class="row">
                                            <div class="col-xl-6 mb-3 mb-md-0"><h4> <?= Yii::t('app', 'Программа тура') ?> </h4></div>
                                            <div class="col-xl-6 text-md-end mb-3 mb-md-0">
                                                <?php echo Html::a(Yii::t('app', 'Распечатать программу тура'), ['/tour/tour-program-pdf', 'id' => $modelTourCore->id], [
                                                    'class' => 'btn btn-danger',
                                                    'target' => '_blank',
                                                    'style' => 'font-size: 14px;padding: 4px 12px;',
                                                ]); ?>
                                            </div>
                                        </div>
                                    </div>
                                    <ul class="list gap-6 itinerary-list">
                                        <?php $counter = 0; ?>
                                        <?php foreach ($modelTourCore->tourCoreProgram as $index => $item) { ?>
                                            <?php $counter++; ?>
                                            <li>
                                                <div class="d-flex flex-column flex-md-row gap-6 gap-md-10 itinerary-card">
                                                    <div
                                                            class="d-grid place-content-center w-26 h-26 rounded-circle bg-primary-300 clr-neutral-0 itinerary-card__number flex-shrink-0">
                                                        <div class="text-center">
                                                            <?php if ($counter < 10) { ?>
                                                                <h2 class="mb-0 clr-neutral-0 white-text">0<?= $counter ?> </h2>
                                                            <?php } else { ?>
                                                                <h2 class="mb-0 clr-neutral-0 white-text"> <?= $counter ?> </h2>
                                                            <?php } ?>
                                                        </div>
                                                    </div>
                                                    <div class="itinerary-card__content flex-grow-1 rounded-4 bg-neutral-0 box-shadow p-6">
                                                        <h5> <?= $item->title ?>
                                                        </h5>
                                                        <div class="hr-dashed my-6"></div>
                                                        <div class="link d-block flex-shrink-0 w-100 w-lg-auto mb-3">
                                                            <img src="<?= $item->getImgLink() ?>" alt="image"
                                                                 class="img-fluid rounded-4 w-50 object-fit-cover">
                                                        </div>
                                                        <div class="d-flex flex-column flex-lg-row align-items-md-center gap-5">
                                                            <div class="flex-grow-1">
                                                                <p class="mb-0 clr-neutral-500 fs-16"><?= $item->desc ?></p>
                                                            </div>
                                                        </div>
                                                        <div class="hr-dashed my-6"></div>
                                                    </div>
                                                </div>
                                            </li>
                                        <?php } ?>
                                    </ul>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="tabs__content tabs__content_3">
                        <div class="content__tour">
                            <div class="tour__info">
                                <div id="list-terms" class="p-6 rounded-4 mb-10">
                                    <?php if (!empty($modelTourCore->condition)) { ?>
                                        <?= $modelTourCore->condition ?>
                                    <?php } ?>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="tabs__content tabs__content_4">
                        <div class="content__gallery">
                            <div class="gallery">
                                <?php foreach ($modelTourCore->tourCoreGallery as $galleryItem): ?>
                                    <a href="<?= $galleryItem->getImgLink() ?>" class="link property-gallery">
                                        <img src="<?= $galleryItem->getImgLink() ?>" alt="image" class="img-fluid w-100 rounded-3">
                                    </a>
                                <?php endforeach; ?>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>

const ulElement = document.getElementById("list-terms");

const liElements = ulElement.querySelectorAll("ul li");
liElements.forEach((li) => {
  const spanElement = document.createElement("span");
  spanElement.classList.add("material-symbols-outlined", "mat-icon", "fs-20", "clr-primary-300", "icon-check");
  li.insertBefore(spanElement, li.firstChild);
});


</script>

<style>
    .col-xl-4 {
        display: flex;
        flex-direction: column;
    }
    .row.g-4 {
        flex-grow: 1;
    }
    .link.property-gallery img {
        height: 43vh;
        object-fit: cover;
    }
    .itinerary-card__content img {
        width: 25% !important;
        height: 50%;
    }
    .search__button.btn {
        font-size: 16px;
        padding: 5px;
        min-width: 180px;
    }
    .search__button.btn:focus,
    .search__button.btn:hover,
    .search__button.btn.active {
        background-color: var(--red-color);
        opacity: 0.9;
        color: #FFFFFF;
    }
    .tour .tour__hero {
        position: relative;
        height: 313px;
        background: url('<?= $mainImgTourCore; ?>');
        background-size: cover;
        background-repeat: no-repeat;
    }
</style>