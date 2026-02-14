<?php

use frontend\models\form\TourForm;
use templates\first\assets\MainAsset;
use common\models\Partner;
use common\models\Faq;
use common\models\slider\SliderItem;
use frontend\models\form\visa\VisaOrderForm;
use frontend\models\form\transfer\TransferForm;
use frontend\models\form\avia\SearchAviaForm;
use common\models\SeoPages;
use common\models\FooterContent;
use common\models\Tour;
use common\models\tour\TourCoreCity;
use common\models\visa\VisaView;
use common\models\transfer\Transfer;
use common\helpers\tour\TourPriceHelper;
use yii\web\View;
use yii\helpers\Url;

/* @var $this View */
/* @var $model TourForm */
/* @var $modelPartner Partner */
/* @var $modelFaq Faq */
/* @var $modelVisaOrderForm VisaOrderForm */
/* @var $modelTransferForm TransferForm */
/* @var $modelAviaSearchForm SearchAviaForm */
/* @var $dataAllGuides array */
/* @var $modelSeoContentWithHomePage SeoPages */
/* @var $modelSocial FooterContent */
/* @var $modelToursWithSlider Tour */
/* @var $modelToursWithList Tour */
/* @var $modelCitiesTitleFrom TourCoreCity */
/* @var $modelVisaWithSlider VisaView */
/* @var $modelTransferWithSlider Transfer */

if ($modelSeoContentWithHomePage->page_title) {
    $this->title = $modelSeoContentWithHomePage->page_title;
}
if ($modelSeoContentWithHomePage->page_description) {
    $this->registerMetaTag(['name' => 'description', 'content' => $modelSeoContentWithHomePage->page_description]);
}
if ($modelSeoContentWithHomePage->page_keywords) {
    $this->registerMetaTag(['name' => 'keywords', 'content' => $modelSeoContentWithHomePage->page_keywords]);
}
if ($modelSeoContentWithHomePage->page_og_type) {
    $this->registerMetaTag(['property' => 'og:type', 'content' => $modelSeoContentWithHomePage->page_og_type]);
}
if ($modelSeoContentWithHomePage->page_og_title) {
    $this->registerMetaTag(['property' => 'og:title', 'content' => $modelSeoContentWithHomePage->page_og_title]);
}
if ($modelSeoContentWithHomePage->page_og_description) {
    $this->registerMetaTag(['property' => 'og:description', 'content' => $modelSeoContentWithHomePage->page_og_description]);
}
if ($modelSeoContentWithHomePage->page_og_url) {
    $this->registerMetaTag(['property' => 'og:url', 'content' => $modelSeoContentWithHomePage->page_og_url]);
}
if ($modelSeoContentWithHomePage->page_og_image) {
    $this->registerMetaTag(['property' => 'og:image', 'content' => $modelSeoContentWithHomePage->page_og_image]);
}
if ($modelSeoContentWithHomePage->page_og_site_name) {
    $this->registerMetaTag(['property' => 'og:site_name', 'content' => $modelSeoContentWithHomePage->page_og_site_name]);
}

$this->registerCssFile('@web/css/tour-upcoming-date/date-second.css');
$this->registerCssFile('@web/css/slider/slider.css');
$this->registerJsFile('@web/js/tour-upcoming-date/date-second.js');

$mainAssets = MainAsset::register($this);
Yii::setAlias('@template', $mainAssets->baseUrl);

?>

<main class="page" id="order-form">
    <div class="full-search" style="position: relative;">
        <!--        --><?php //if (!empty($modelMainPageContent[0]->main_title_first_part) || !empty($modelMainPageContent[0]->main_title_second_part) || !empty($modelMainPageContent[0]->main_title_third_part)) { ?>
        <!--            <h1 class="main__page-title" style="color: var(--first-title-color) !important;">--><?php //= $modelMainPageContent[0]->main_title_first_part ?><!-- <span style="color: var(--red-color);">--><?php //= $modelMainPageContent[0]->main_title_second_part ?><!--</span> --><?php //= $modelMainPageContent[0]->main_title_third_part ?><!--</h1>-->
        <!--        --><?php //} ?>
        <div class="full-search__container">
            <div class="full-search__body">
                <div class="full-search__tabs">
                    <div data-tabs class="tabs-main">
                        <div class="tabs-main__nav _icon-spoiler" style="display: none;">
                            <nav data-tabs-titles class="tabs-main__navigation">
                                <button type="button" class="tabs-main__title _tab-active filter_tour_tab tab_main_filter_at_home_page"><?= Yii::t('app', 'Туры') ?></button>
                                <!--                                <button type="button" class="tabs-main__title _icon-emoji_transportation filter_excursion_tab">Umrah Plus</button>-->
                                <button type="button" class="tabs-main__title filter_hotel_tab" style="display: none;"><?= Yii::t('app', 'Отели') ?></button>
                                <button type="button" class="tabs-main__title transfer_tab" style="display: none;"><?= Yii::t('app', 'Трансфер') ?></button>
                                <button type="button" class="tabs-main__title visa_tab" style="display: none;"><?= Yii::t('app', 'Виза') ?></button>
                                <button type="button" class="tabs-main__title avia_tab" style="display: none;"><?= Yii::t('app', 'Авиабилеты') ?></button>
                            </nav>
                        </div>
                        <div class="tabs-main__items">
                            <!-- === -->
                            <!--                            <div class="tabs-main__header _search-settings">-->
                            <!--                                <div class="tabs-main__flight flight-tour">-->
                            <!--                                    <label class="flight-tour__true">-->
                            <!--                                        <input data-search-input class="inp-hidden" type="radio" name="is_flight"-->
                            <!--                                               checked value="1">-->
                            <!--                                        <span>--><?php //= Yii::t('app', 'С перелетом') ?><!--</span>-->
                            <!--                                    </label>-->
                            <!--                                    <label class="flight-tour__false">-->
                            <!--                                        <input data-search-input class="inp-hidden value-false" type="radio"-->
                            <!--                                               name="is_flight" value="0">-->
                            <!--                                        <span>--><?php //= Yii::t('app', 'Без перелета') ?><!--</span>-->
                            <!--                                    </label>-->
                            <!--                                </div>-->
                            <!--                                <div data-da=".tabs-main__box, 767, last" class="tabs-main__filters guide_buttons">-->
                            <!--                                    <div class="tabs-main__save-search search-params search-params_guide guide_div d-none">-->
                            <!--                                        <label class="search-params__label">-->
                            <!--                                            <input data-search-input class="inp-hidden guideCheckbox" type="checkbox"-->
                            <!--                                                   name="need-a-guide">-->
                            <!--                                            <span data-serch-line class="search-params__content">-->
                            <!--                                                <span class="search-params__wrapper">--><?php //= Yii::t('app', 'Нужен гид') ?><!--</span>-->
                            <!--                                                <span class="checkbox _icon-checked-forms"></span>-->
                            <!--                                            </span>-->
                            <!--                                        </label>-->
                            <!--                                    </div>-->
                            <!--                                    <div class="tabs-main__save-search search-params search-params_guide transfer_div d-none" style="display: none">-->
                            <!--                                        <label class="search-params__label">-->
                            <!--                                            <input data-search-input class="inp-hidden transferCheckbox" type="checkbox"-->
                            <!--                                                   name="need-a-guide">-->
                            <!--                                            <span data-serch-line class="search-params__content">-->
                            <!--                                                <span class="search-params__wrapper">--><?php //= Yii::t('app', 'Нужен трансфер') ?><!--</span>-->
                            <!--                                                <span class="checkbox _icon-checked-forms"></span>-->
                            <!--                                            </span>-->
                            <!--                                        </label>-->
                            <!--                                    </div>-->
                            <!--                                </div>-->
                            <!--                            </div>-->
                            <!-- === -->
                            <div class="tabs-main__box">
                                <div data-tabs-body class="tabs-main__content">

                                    <!-- ? form-tour ======================================================================================================================================================== -->
                                    <div data-search-tab class="tabs-main__body">
                                        <div class="form-tour">
                                            <?= $this->render('forms/tour', [
                                                'model' => $model,
                                            ]) ?>
                                        </div>
                                    </div>
                                    <!-- ? form-excursions ======================================================================================================================================================== -->
                                    <!--                                    <div data-search-tab class="tabs-main__body">-->
                                    <!--                                        <div class="form-excursions">-->
                                    <!--                                            --><?php //= $this->render('forms/excursions', [
                                    //                                                'model' => $model,
                                    //                                            ]) ?>
                                    <!--                                        </div>-->
                                    <!--                                    </div>-->
                                    <!-- ? form-hotels ======================================================================================================================================================== -->
                                    <div data-search-tab class="tabs-main__body">
                                        <div class="form-hotels">
                                            <?= $this->render('forms/hotels', [
                                                'model' => $model,
                                            ]) ?>
                                        </div>
                                    </div>
                                    <!-- ? form-transfer ======================================================================================================================================================== -->
                                    <div data-search-tab class="tabs-main__body">
                                        <div class="form-transfer">
                                            <?= $this->render('forms/transfer', ['modelTransferForm' => $modelTransferForm]) ?>
                                        </div>
                                    </div>

                                    <!-- ? form-visa ======================================================================================================================================================== -->
                                    <div data-search-tab class="tabs-main__body">
                                        <div class="form-visa">
                                            <?= $this->render('forms/visa', ['modelVisaOrderForm' => $modelVisaOrderForm]) ?>

                                        </div>
                                    </div>
                                    <!-- ? ======================================================================================================================================================== -->

                                    <!-- ? form-avia ======================================================================================================================================================== -->
                                    <div data-search-tab class="tabs-main__body">
                                        <div class="form-avia">
                                            <?= $this->render('forms/avia', ['modelAviaSearchForm' => $modelAviaSearchForm]) ?>
                                        </div>
                                    </div>
                                    <!-- ? ======================================================================================================================================================== -->
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <?php // $this->render('data-all-guides', ['dataAllGuides' => $dataAllGuides,]) ?>
        <div class="video-box" style="width: 100%; height: 100%;"></div>
    </div>
    <div class="transfers">
        <!--        --><?php //if (!empty($modelMainPageContent[0]->slider_title)) { ?>
        <!--            <h2 class="slider-title">-->
        <!--                --><?php //= $modelMainPageContent[0]->slider_title ?>
        <!--            </h2>-->
        <!--        --><?php //} ?>
        <?php if (!empty($modelMainPageContent[0]->main_title_first_part) || !empty($modelMainPageContent[0]->main_title_second_part) || !empty($modelMainPageContent[0]->main_title_third_part)) { ?>
            <h1 class="main__page-title" style="color: var(--first-title-color) !important;">
                <?= Yii::t('app', 'Туры home page slider') ?>
            </h1>
        <?php } ?>
        <div class="main__page-slider owl-carousel">
            <?php $sliderItems = SliderItem::find()->all();
            foreach ($sliderItems as $sliderItem) {
                ?>
                <img data-src="<?= $sliderItem->getImgLink() ?>" class="owl-lazy main__page-slider-item" alt="photo">
            <?php } ?>
        </div>

        <div class="slider__tour-info-prices">
            <h3 class="tour-title" style="font-size: 27px;padding-bottom: 0;padding-top: 25px;"><?= Yii::t('app', 'Ближайшие даты') ?>:</h3>
            <div class="country-items">
                <div class="country-item">

                    <div class="tour-items">
                        <div class="tour-item has-flight"></div>
                        <!--<div class="tour-item">
                            <span class="tour-date" style="
                                display: flex;
                            ">
                                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 512 512" style="
                                        height: 25px;
                                        width: 25px;
                                        margin-top: -5px;
                                        display: block;
                                        margin-right: 3px;
                                    "><path d="M257.208 65.484v-.066c-.408 0-.804.026-1.206.026s-.802-.026-1.21-.026v.066a150.28 150.28 0 0 0-147.887 150.244c0 110.769 130.054 215.918 149.097 230.854 19.042-14.935 149.093-120.082 149.093-230.854A150.28 150.28 0 0 0 257.208 65.484zm78.507 106.66-30.38 28.425 27.37 91.451-15.33 15.331a4.31 4.31 0 0 1-6.085 0l-40.822-74.167-37.532 37.017 5.989 29.177-9.563 9.553a3.24 3.24 0 0 1-4.588.007l-54.065-54.065a3.244 3.244 0 0 1 0-4.592l9.559-9.559 28.639 5.846 37.036-37.68-73.648-40.535a4.313 4.313 0 0 1-.007-6.091l15.339-15.331 90.835 27.198 28.632-30.607c8.366-8.366 21.546-8.742 29.449-.831 7.907 7.9 7.538 21.09-.828 29.452z" data-name="Airport" style="
                                        fill: white;
                                    "></path></svg>
                                Бишкек  •  25.07.25  •  $1150
                            </span> -->
                    </div>
                </div>

                <?php foreach ($modelToursWithList as $tourItem) {
                    $tourPriceHelper = new TourPriceHelper($tourItem, [
                        'countAdults' => 1,
                        'countChildren' => 0,
                        'countBaby' => 0,
                        'idRoomTypePlacement' => 4,
                    ]);

                    if ($tourPriceHelper->calculateSalePrice()->getPrice() < 1) {
                        continue;
                    }
                ?>
                    <div class="tour-items">
                        <div class="tour-item has-flight"></div>
                        <div class="tour-item">
                        <span class="tour-date" style="
                            display: flex;
                        ">
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 512 512" style="
                                    height: 25px;
                                    width: 25px;
                                    margin-top: -5px;
                                    display: block;
                                    margin-right: 3px;
                                "><path d="M257.208 65.484v-.066c-.408 0-.804.026-1.206.026s-.802-.026-1.21-.026v.066a150.28 150.28 0 0 0-147.887 150.244c0 110.769 130.054 215.918 149.097 230.854 19.042-14.935 149.093-120.082 149.093-230.854A150.28 150.28 0 0 0 257.208 65.484zm78.507 106.66-30.38 28.425 27.37 91.451-15.33 15.331a4.31 4.31 0 0 1-6.085 0l-40.822-74.167-37.532 37.017 5.989 29.177-9.563 9.553a3.24 3.24 0 0 1-4.588.007l-54.065-54.065a3.244 3.244 0 0 1 0-4.592l9.559-9.559 28.639 5.846 37.036-37.68-73.648-40.535a4.313 4.313 0 0 1-.007-6.091l15.339-15.331 90.835 27.198 28.632-30.607c8.366-8.366 21.546-8.742 29.449-.831 7.907 7.9 7.538 21.09-.828 29.452z" data-name="Airport" style="
                                    fill: white;
                                "></path></svg>
                            <?= $tourItem->tourCore->tourCoreCityFrom[0]->city->title . ' • ' . date('d.m.Y', strtotime($tourItem->start_date)) . ' • ' . 'от $' . $tourPriceHelper->calculateSalePrice()->getPrice() ?>
                        </span>
                        </div>
                    </div>
                <?php } ?>
            </div>
        </div>
    </div>
    <!--        --><?php //= $this->render('transfers-block', compact('modelMainPageContent')) ?>
    </div>
</main>
<?= $this->render('rebrand-block', compact('modelSocial', 'modelToursWithSlider', 'modelCitiesTitleFrom', 'modelVisaWithSlider', 'modelTransferWithSlider')) ?>
<!--?= $this->render('static-block', compact('modelFaq', 'modelMainPageContent')) ?-->

<!--<div class="icon-steps">-->
<!--    <div class="icon-steps-wrapper"></div>-->
<!--</div>-->
<!---->
<!--<div class="icon-steps_select_hint">-->
<!--    <div>-->
<!--        <p>Смотреть путь поломника:</p>-->
<!--    </div>-->
<!--    <div>-->
<!--        <div></div>-->
<!--        <a href="/pdf/r.pdf" target="_blank">На русском</a>-->
<!--    </div>-->
<!--    <div>-->
<!--        <div></div>-->
<!--        <a href="/pdf/u.pdf" target="_blank">На узбекском</a>-->
<!--    </div>-->
<!--    <div>-->
<!--        <div></div>-->
<!--        <a href="/pdf/k.pdf" target="_blank">На казахском</a>-->
<!--    </div>-->
<!--</div>-->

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

<style>
    .full-search {
        padding-bottom: 4rem;
    }
    .full-search .date-second {
        width: 75%;
    }
    .date-second .card-date-second {
        padding: 15px 10px 5px 10px;
    }
    .date-second .date-second__slider {
        padding: 1.5625rem 0.3125rem;
    }
    .card-date-second__avatar {
        flex: 0 0 3.25rem;
        width: 3.25rem;
        height: 3.25rem;
    }
    .card-date-second__user-info {
        font-size: 14px;
    }
    .card-date-second__information {
        font-size: 10px;
    }
    .card-date-second__date {
        font-size: 10px;
    }
    .card-date-second__price {
        font-size: 12px;
    }
    .date-second .swiper-pagination-bullet.swiper-pagination-bullet-active {
        flex: 0 0 1.25rem;
    }
    .date-second .swiper-pagination-bullet {
        flex: 0 0 0.5rem;
        height: 0.5rem;
    }
    .transfers__img {
        width: 3.25rem;
        position: relative;
        padding-bottom: 65%;
    }
    .property-showcase {
        width: 85%;
        margin: 0 auto;
    }
    @media (min-width: 1200px) {
        .full-search__container {
            height: 192px;
        }
    }
    @media (min-width: 1440px) and (max-width:1600px) {
        .full-search .date-second {
            width: 80%;
        }
    }
    @media (min-width: 1600px) {
        .full-search .date-second {
            width: 70%;
        }
    }
    @media (min-width: 1920px) {
        .full-search .date-second {
            width: 60%;
        }
    }
    @media (max-width:475px) {
        .full-search .date-second {
            width: 100%;
            padding: 50px 0 0 20px;
        }
        .transfers__item:not(:last-child)::before {
            content: none;
        }
        .transfers__item::before {
            content: none;
        }
        .transfers__item::after {
            content: none;
        }
        .property-showcase {
            width: 95%;
        }
        .full-search {
            display: flex;
            flex-direction: column;
        }
        .full-search .full-search__container {
            width: 100vw;
            order: 2;
        }
        .full-search .tabs-main__nav {
            top: 1rem;
            margin-bottom: 30px;
        }
        .full-search .flight-tour {
            padding: 0;
        }
    }
    #order-form #calendarTransfer .daterangepicker {
        width: 100% !important;
    }
    .video-box {
        position: absolute;
        width: 100%;
        height: 100%;
        top: 0;
    }
    .video-box img {
        position: relative;
        width: 100%;
        height: 100%;
        object-fit: cover;
        z-index: 0;
    }
    .video-box:before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background: #fff;
        z-index: 1;
    }
    .main__page-title {
        position: absolute;
        z-index: 2;
    }
    #order-form .full-search__container {
        position: relative;
        z-index: 2;
    }
</style>
