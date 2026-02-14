<?php

use frontend\assets\tour\TourViewAsset;
use common\models\SeoPages;

TourViewAsset::register($this);

/* @var $this yii\web\View */
/* @var $searchModel backend\models\search\FaqSearch */
/* @var $dataProvider yii\data\ActiveDataProvider */
/* @var $modelSeoContentWithAboutUsPage SeoPages */

if ($modelSeoContentWithAboutUsPage->page_title) {
    $this->title = $modelSeoContentWithAboutUsPage->page_title;
}
if ($modelSeoContentWithAboutUsPage->page_description) {
    $this->registerMetaTag(['name' => 'description', 'content' => $modelSeoContentWithAboutUsPage->page_description]);
}
if ($modelSeoContentWithAboutUsPage->page_keywords) {
    $this->registerMetaTag(['name' => 'keywords', 'content' => $modelSeoContentWithAboutUsPage->page_keywords]);
}

?>

    <?php if (!empty($modelAboutUsPageContent->first_block_title_after_stars) || !empty($modelAboutUsPageContent->first_block_title_with_arrow) ||
        !empty($modelAboutUsPageContent->first_block_main_title) || !empty($modelAboutUsPageContent->first_block_main_text) ||
        !empty($modelAboutUsPageContent->first_block_first_card_title) || !empty($modelAboutUsPageContent->first_block_first_card_desc) ||
        !empty($modelAboutUsPageContent->first_block_first_card_image) || !empty($modelAboutUsPageContent->first_block_second_card_title) ||
        !empty($modelAboutUsPageContent->first_block_second_card_desc) || !empty($modelAboutUsPageContent->first_block_second_card_image) ||
        !empty($modelAboutUsPageContent->first_block_third_card_title) || !empty($modelAboutUsPageContent->first_block_third_card_desc) ||
        !empty($modelAboutUsPageContent->first_block_third_card_image) || !empty($modelAboutUsPageContent->first_block_four_card_title) ||
        !empty($modelAboutUsPageContent->first_block_four_card_desc) || !empty($modelAboutUsPageContent->first_block_four_card_image) ||
        !empty($modelAboutUsPageContent->first_block_image)
    ) { ?>
        <section class="section-space pb-0">
            <div class="section-space benefit-section">
                <?php if (!empty($modelAboutUsPageContent->first_block_title_after_stars)) { ?>
                    <div class="section-space--sm-bottom">
                        <div class="container">
                            <div class="row justify-content-lg-end">
                                <div class="col-lg-6 col-xl-5">
                                    <ul class="list list-row align-items-center mb-2">
                                        <li>
                                            <span class="material-symbols-outlined mat-icon solid clr-tertiary-300 icon-star-rate"> </span>
                                        </li>
                                        <li>
                                            <span class="material-symbols-outlined mat-icon solid clr-tertiary-300 icon-star-rate"> </span>
                                        </li>
                                        <li>
                                            <span class="material-symbols-outlined mat-icon solid clr-tertiary-300 icon-star-rate"> </span>
                                        </li>
                                        <li>
                                            <span class="material-symbols-outlined mat-icon solid clr-tertiary-300 icon-star-rate"> </span>
                                        </li>
                                        <li>
                                            <span class="material-symbols-outlined mat-icon solid clr-tertiary-300 icon-star-rate"> </span>
                                        </li>
                                    </ul>
                                    <p class="mb-0 fs-18">
                                        <?= $modelAboutUsPageContent->first_block_title_after_stars; ?>
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php } ?>
                <div class="container">
                    <div class="row justify-content-lg-end">
                        <div class="col-lg-8 col-xl-7">
                            <div class="benefit-section__content">
                                <?php if (!empty($modelAboutUsPageContent->first_block_title_with_arrow)) { ?>
                                    <span class="d-inline-flex align-items-center bg-primary-50 gap-4 rounded-pill py-1 ps-1 pe-5">
                            <span
                                    class="w-9 h-9 rounded-circle d-grid place-content-center bg-primary-300 clr-neutral-0 flex-shrink-0">
                              <span class="material-symbols-outlined mat-icon fw-200"> arrow_right_alt </span>
                            </span>
                            <span class="h5 lh-1 m-0 clr-primary-400 fw-semibold"><?= $modelAboutUsPageContent->first_block_title_with_arrow; ?></span>
                         </span>
                                <?php } ?>
                                <?php if (!empty($modelAboutUsPageContent->first_block_main_title)) { ?>
                                    <h2 class="mt-4 mb-6"><?= $modelAboutUsPageContent->first_block_main_title; ?></h2>
                                <?php } ?>
                                <?php if (!empty($modelAboutUsPageContent->first_block_main_text)) { ?>
                                    <div class="mb-10 about-text-scroll">
                                        <?= $modelAboutUsPageContent->first_block_main_text; ?>
                                    </div>
                                <?php } ?>
                                <?php if (!empty($modelAboutUsPageContent->first_block_first_card_title) || !empty($modelAboutUsPageContent->first_block_first_card_desc) ||
                                    !empty($modelAboutUsPageContent->first_block_first_card_image) || !empty($modelAboutUsPageContent->first_block_second_card_title) ||
                                    !empty($modelAboutUsPageContent->first_block_second_card_desc) || !empty($modelAboutUsPageContent->first_block_second_card_image) ||
                                    !empty($modelAboutUsPageContent->first_block_third_card_title) || !empty($modelAboutUsPageContent->first_block_third_card_desc) ||
                                    !empty($modelAboutUsPageContent->first_block_third_card_image) || !empty($modelAboutUsPageContent->first_block_four_card_title) ||
                                    !empty($modelAboutUsPageContent->first_block_four_card_desc) || !empty($modelAboutUsPageContent->first_block_four_card_image)
                                ) { ?>
                                    <div class="row g-4">
                                        <?php if (!empty($modelAboutUsPageContent->first_block_first_card_title) || !empty($modelAboutUsPageContent->first_block_first_card_desc) || !empty($modelAboutUsPageContent->first_block_first_card_image)) { ?>
                                            <div class="col-md-6">
                                                <div class="d-flex gap-5 rounded-4 bg-primary-5p p-6 bg-primary-1000">
                                                    <?php if (!empty($modelAboutUsPageContent->first_block_first_card_image)) { ?>
                                                        <div class="flex-shrink-0">
                                                            <img src="<?= $modelAboutUsPageContent->getFirstCardImage() ?>" alt="image" class="img-fluid card-image-size">
                                                        </div>
                                                    <?php } ?>
                                                    <?php if (!empty($modelAboutUsPageContent->first_block_first_card_title) || !empty($modelAboutUsPageContent->first_block_first_card_desc)) { ?>
                                                        <div class="flex-grow-1 text-break">
                                                            <?php if (!empty($modelAboutUsPageContent->first_block_first_card_title)) { ?>
                                                                <h5><?= $modelAboutUsPageContent->first_block_first_card_title; ?></h5>
                                                            <?php } ?>
                                                            <?php if (!empty($modelAboutUsPageContent->first_block_first_card_desc)) { ?>
                                                                <p class="mb-0"><?= $modelAboutUsPageContent->first_block_first_card_desc; ?></p>
                                                            <?php } ?>
                                                        </div>
                                                    <?php } ?>
                                                </div>
                                            </div>
                                        <?php } ?>
                                        <?php if (!empty($modelAboutUsPageContent->first_block_second_card_title) || !empty($modelAboutUsPageContent->first_block_second_card_desc) || !empty($modelAboutUsPageContent->first_block_second_card_image)) { ?>
                                            <div class="col-md-6">
                                                <div class="d-flex gap-5 rounded-4 bg-primary-5p p-6 bg-primary-1000">
                                                    <?php if (!empty($modelAboutUsPageContent->first_block_second_card_image)) { ?>
                                                        <div class="flex-shrink-0">
                                                            <img src="<?= $modelAboutUsPageContent->getSecondCardImage() ?>" alt="image" class="img-fluid card-image-size">
                                                        </div>
                                                    <?php } ?>
                                                    <?php if (!empty($modelAboutUsPageContent->first_block_second_card_title) || !empty($modelAboutUsPageContent->first_block_second_card_desc)) { ?>
                                                        <div class="flex-grow-1 text-break">
                                                            <?php if (!empty($modelAboutUsPageContent->first_block_second_card_title)) { ?>
                                                                <h5><?= $modelAboutUsPageContent->first_block_second_card_title; ?></h5>
                                                            <?php } ?>
                                                            <?php if (!empty($modelAboutUsPageContent->first_block_second_card_desc)) { ?>
                                                                <p class="mb-0"><?= $modelAboutUsPageContent->first_block_second_card_desc; ?></p>
                                                            <?php } ?>
                                                        </div>
                                                    <?php } ?>
                                                </div>
                                            </div>
                                        <?php } ?>
                                        <?php if (!empty($modelAboutUsPageContent->first_block_third_card_title) || !empty($modelAboutUsPageContent->first_block_third_card_desc) || !empty($modelAboutUsPageContent->first_block_third_card_image)) { ?>
                                            <div class="col-md-6">
                                                <div class="d-flex gap-5 rounded-4 bg-primary-5p p-6 bg-primary-1000">
                                                    <?php if (!empty($modelAboutUsPageContent->first_block_third_card_image)) { ?>
                                                        <div class="flex-shrink-0">
                                                            <img src="<?= $modelAboutUsPageContent->getThirdCardImage() ?>" alt="image" class="img-fluid card-image-size">
                                                        </div>
                                                    <?php } ?>
                                                    <?php if (!empty($modelAboutUsPageContent->first_block_third_card_title) || !empty($modelAboutUsPageContent->first_block_third_card_desc)) { ?>
                                                        <div class="flex-grow-1 text-break">
                                                            <?php if (!empty($modelAboutUsPageContent->first_block_third_card_title)) { ?>
                                                                <h5><?= $modelAboutUsPageContent->first_block_third_card_title; ?></h5>
                                                            <?php } ?>
                                                            <?php if (!empty($modelAboutUsPageContent->first_block_third_card_desc)) { ?>
                                                                <p class="mb-0"><?= $modelAboutUsPageContent->first_block_third_card_desc; ?></p>
                                                            <?php } ?>
                                                        </div>
                                                    <?php } ?>
                                                </div>
                                            </div>
                                        <?php } ?>
                                        <?php if (!empty($modelAboutUsPageContent->first_block_four_card_title) || !empty($modelAboutUsPageContent->first_block_four_card_desc) || !empty($modelAboutUsPageContent->first_block_four_card_image)) { ?>
                                            <div class="col-md-6">
                                                <div class="d-flex gap-5 rounded-4 bg-primary-5p p-6 bg-primary-1000">
                                                    <?php if (!empty($modelAboutUsPageContent->first_block_four_card_image)) { ?>
                                                        <div class="flex-shrink-0">
                                                            <img src="<?= $modelAboutUsPageContent->getFourCardImage() ?>" alt="image" class="img-fluid card-image-size">
                                                        </div>
                                                    <?php } ?>
                                                    <?php if (!empty($modelAboutUsPageContent->first_block_four_card_title) || !empty($modelAboutUsPageContent->first_block_four_card_desc)) { ?>
                                                        <div class="flex-grow-1 text-break">
                                                            <?php if (!empty($modelAboutUsPageContent->first_block_four_card_title)) { ?>
                                                                <h5><?= $modelAboutUsPageContent->first_block_four_card_title; ?></h5>
                                                            <?php } ?>
                                                            <?php if (!empty($modelAboutUsPageContent->first_block_four_card_desc)) { ?>
                                                                <p class="mb-0"><?= $modelAboutUsPageContent->first_block_four_card_desc; ?></p>
                                                            <?php } ?>
                                                        </div>
                                                    <?php } ?>
                                                </div>
                                            </div>
                                        <?php } ?>
                                    </div>
                                <?php } ?>
                            </div>
                        </div>
                    </div>
                </div>
                <?php if (!empty($modelAboutUsPageContent->first_block_image)) { ?>
                    <span class="benefit-section-main-image"><img src="<?= $modelAboutUsPageContent->getFirstBlockImage() ?>" alt="first-block-image"></span>
                <?php } ?>
            </div>
        </section>
    <?php } ?>
    <?php if (!empty($modelAboutUsPageContent->second_block_title_with_arrow) || !empty($modelAboutUsPageContent->second_block_main_title) ||
        !empty($modelAboutUsPageContent->second_block_main_desc) || !empty($modelAboutUsPageContent->second_block_video_link)
    ) { ?>
        <section class="section-space pb-0 explore-property-section">
            <img src="<?= Yii::getAlias('@web') ?>/img/site-widget/explore-el-1.png" alt="image"
                 class="img-fluid explore-property-section__el explore-property-section__el-1">
            <img src="<?= Yii::getAlias('@web') ?>/img/site-widget/explore-el-2.png" alt="image"
                 class="img-fluid explore-property-section__el explore-property-section__el-2">
            <img src="<?= Yii::getAlias('@web') ?>/img/site-widget/explore-el-3.png" alt="image"
                 class="img-fluid explore-property-section__el explore-property-section__el-3">
            <div class="section-space--sm-bottom">
                <div class="container">
                    <div class="row justify-content-center">
                        <div class="col-md-8 col-lg-7 col-xl-6">
                            <div class="text-center">
                                <?php if (!empty($modelAboutUsPageContent->second_block_title_with_arrow)) { ?>
                                    <span class="d-inline-flex align-items-center bg-primary-50 gap-4 rounded-pill py-1 ps-1 pe-5">
                                        <span
                                                class="w-9 h-9 rounded-circle d-grid place-content-center bg-primary-300 clr-neutral-0 flex-shrink-0">
                                          <span class="material-symbols-outlined mat-icon fw-200"> arrow_right_alt </span>
                                        </span>
                                        <span class="h5 lh-1 m-0 clr-primary-400 fw-semibold"><?= $modelAboutUsPageContent->second_block_title_with_arrow; ?></span>
                                    </span>
                                <?php } ?>
                                <?php if (!empty($modelAboutUsPageContent->second_block_main_title)) { ?>
                                    <h2 class="mt-4 mb-6"><?= $modelAboutUsPageContent->second_block_main_title; ?></h2>
                                <?php } ?>
                                <?php if (!empty($modelAboutUsPageContent->second_block_main_desc)) { ?>
                                    <p class="mb-0"><?= $modelAboutUsPageContent->second_block_main_desc; ?></p>
                                <?php } ?>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <?php if (!empty($modelAboutUsPageContent->second_block_video_link)) { ?>
                <div class="explore-property-section__content">
                    <div class="container">
                        <div class="row">
                            <div class="col-12">
                                <div class="property-showcase bg-neutral-0 p-1 rounded-4 overflow-hidden position-relative z-1">
                                    <?php if (!empty($modelAboutUsPageContent->second_block_video_background_image)) { ?>
                                        <img src="<?= $modelAboutUsPageContent->getVideoBackgroundImage() ?>" alt="image" class="img-fluid w-100 rounded-4 z-n1 border">
                                    <?php } else { ?>
                                        <img src="<?= Yii::getAlias('@web') ?>/img/background-video-preloader.jpg" alt="image" class="img-fluid w-100 rounded-4 z-n1 border">
                                    <?php } ?>
                                    <a href="<?= $modelAboutUsPageContent->second_block_video_link; ?>"
                                       class="video-popup link d-grid place-content-center w-14 h-14 rounded-circle bg-tertiary-300 clr-neutral-900 z-2 position-absolute position-center video-popup__play">
                                        <span class="material-symbols-rounded mat-icon solid fs-36 icon-play-arrow"> </span>
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            <?php } ?>
        </section>
    <?php } ?>

    <?php if (!empty($modelAboutUsPageContent->second_block_first_card_title) || !empty($modelAboutUsPageContent->second_block_first_card_desc) ||
        !empty($modelAboutUsPageContent->second_block_second_card_title) || !empty($modelAboutUsPageContent->second_block_second_card_desc) ||
        !empty($modelAboutUsPageContent->second_block_third_card_title) || !empty($modelAboutUsPageContent->second_block_third_card_desc) ||
        !empty($modelAboutUsPageContent->second_block_four_card_title) || !empty($modelAboutUsPageContent->second_block_four_card_desc)
    ) { ?>
        <div class="section-space bg-neutral-1000 position-relative z-1" style="margin-top: -1px;">
            <img src="<?= Yii::getAlias('@web') ?>/img/site-widget/counter-el.png" alt="image"
                 class="img-fluid d-none d-xxl-block z-n1 position-absolute left-0 bottom-0">
            <div class="container">
                <div class="row gy-5 gy-md-0">
                    <?php if (!empty($modelAboutUsPageContent->second_block_first_card_title) || !empty($modelAboutUsPageContent->second_block_first_card_desc)) { ?>
                        <div class="col-sm-6 col-md-3">
                            <div class="text-center">
                                <div class="w-20 h-20 d-grid place-content-center bg-primary-300 clr-neutral-0 rounded-circle mx-auto color-black"
                                     style="background: #4fa1ed;">
                                    <span class="material-symbols-outlined mat-icon fs-40 icon-library-add-check"> </span>
                                </div>
                                <?php if (!empty($modelAboutUsPageContent->second_block_first_card_title)) { ?>
                                    <span class="d-block d4 mt-6 mb-2 clr-neutral-0 color-black">
                                        <span class="counter-up"><?= $modelAboutUsPageContent->second_block_first_card_title; ?></span>
                                    </span>
                                <?php } ?>
                                <?php if (!empty($modelAboutUsPageContent->second_block_first_card_desc)) { ?>
                                    <p class="mb-0 clr-neutral-0 color-black"><?= $modelAboutUsPageContent->second_block_first_card_desc; ?></p>
                                <?php } ?>
                            </div>
                        </div>
                    <?php } ?>
                    <?php if (!empty($modelAboutUsPageContent->second_block_second_card_title) || !empty($modelAboutUsPageContent->second_block_second_card_desc)) { ?>
                        <div class="col-sm-6 col-md-3">
                            <div class="text-center">
                                <div class="w-20 h-20 d-grid place-content-center bg-secondary-300 clr-neutral-0 rounded-circle mx-auto color-black">
                                    <span class="material-symbols-outlined mat-icon fs-40 icon-thumb-up"> </span>
                                </div>
                                <?php if (!empty($modelAboutUsPageContent->second_block_second_card_title)) { ?>
                                    <span class="d-block d4 mt-6 mb-2 clr-neutral-0 color-black">
                                        <span class="counter-up"><?= $modelAboutUsPageContent->second_block_second_card_title; ?></span>
                                    </span>
                                <?php } ?>
                                <?php if (!empty($modelAboutUsPageContent->second_block_second_card_desc)) { ?>
                                    <p class="mb-0 clr-neutral-0 color-black"><?= $modelAboutUsPageContent->second_block_second_card_desc; ?></p>
                                <?php } ?>
                            </div>
                        </div>
                    <?php } ?>
                    <?php if (!empty($modelAboutUsPageContent->second_block_third_card_title) || !empty($modelAboutUsPageContent->second_block_third_card_desc)) { ?>
                        <div class="col-sm-6 col-md-3">
                            <div class="text-center">
                                <div class="w-20 h-20 d-grid place-content-center bg-tertiary-300 clr-neutral-0 rounded-circle mx-auto color-black">
                                    <span class="material-symbols-outlined mat-icon fs-40 icon-switch-account"> </span>
                                </div>
                                <?php if (!empty($modelAboutUsPageContent->second_block_third_card_title)) { ?>
                                    <span class="d-block d4 mt-6 mb-2 clr-neutral-0 color-black">
                                        <span class="counter-up"><?= $modelAboutUsPageContent->second_block_third_card_title; ?></span>
                                    </span>
                                <?php } ?>
                                <?php if (!empty($modelAboutUsPageContent->second_block_third_card_desc)) { ?>
                                    <p class="mb-0 clr-neutral-0 color-black"><?= $modelAboutUsPageContent->second_block_third_card_desc; ?></p>
                                <?php } ?>
                            </div>
                        </div>
                    <?php } ?>
                    <?php if (!empty($modelAboutUsPageContent->second_block_four_card_title) || !empty($modelAboutUsPageContent->second_block_four_card_desc)) { ?>
                        <div class="col-sm-6 col-md-3">
                            <div class="text-center">
                                <div class="w-20 h-20 d-grid place-content-center bg-primary-300 clr-neutral-0 rounded-circle mx-auto color-black"
                                     style="background: #4fa1ed;"> <span class="material-symbols-outlined mat-icon fs-40 icon-social-leaderboard"> </span>
                                </div>
                                <?php if (!empty($modelAboutUsPageContent->second_block_four_card_title)) { ?>
                                    <span class="d-block d4 mt-6 mb-2 clr-neutral-0 color-black">
                                         <span class="counter-up"><?= $modelAboutUsPageContent->second_block_four_card_title; ?></span>
                                    </span>
                                <?php } ?>
                                <?php if (!empty($modelAboutUsPageContent->second_block_four_card_desc)) { ?>
                                    <p class="mb-0 clr-neutral-0 color-black"><?= $modelAboutUsPageContent->second_block_four_card_desc; ?></p>
                                <?php } ?>
                            </div>
                        </div>
                    <?php } ?>
                </div>
            </div>
        </div>
    <?php } ?>

    <?php if (!empty($modelAboutUsPageContent->third_block_image) || !empty($modelAboutUsPageContent->third_block_title_with_arrow) ||
        !empty($modelAboutUsPageContent->third_block_main_title) || !empty($modelAboutUsPageContent->third_block_button_text)
    ) { ?>
        <section class="auth-container overflow-hidden">
            <img src="<?= Yii::getAlias('@web') ?>/img/site-widget/element-1.png" alt="image" class="img-fluid auth-container__el-1 auth-container__el">
            <img src="<?= Yii::getAlias('@web') ?>/img/site-widget/element-2.png" alt="image" class="img-fluid auth-container__el-2 auth-container__el">
            <div class="container" style="margin-top: 95px;">
                <div class="row">
                    <div class="col-12">
                        <div class="cta-section section-space--sm">
                            <?php if (!empty($modelAboutUsPageContent->third_block_image)) { ?>
                                <span class="cta-section-image"><img src="<?= $modelAboutUsPageContent->getThirdBlockImage() ?>" alt="image"></span>
                            <?php } ?>
                            <div class="row">
                                <div class="col-md-8 col-lg-7 col-xxl-6">
                                    <?php if (!empty($modelAboutUsPageContent->third_block_title_with_arrow)) { ?>
                                        <span class="d-inline-flex align-items-center gap-4 rounded-pill py-1 ps-1 pe-5 bg-primary-50">
                                          <span
                                                  class="w-9 h-9 rounded-circle d-grid place-content-center bg-primary-300 clr-neutral-0 flex-shrink-0">
                                            <span class="material-symbols-outlined mat-icon fw-200"> arrow_right_alt </span>
                                          </span>
                                          <span class="h5 lh-1 m-0 clr-primary-400 fw-semibold"><?= $modelAboutUsPageContent->third_block_title_with_arrow; ?></span>
                                        </span>
                                    <?php } ?>
                                    <?php if (!empty($modelAboutUsPageContent->third_block_main_title)) { ?>
                                        <h2 class="mt-4 mb-10"><?= $modelAboutUsPageContent->third_block_main_title; ?></h2>
                                    <?php } ?>
                                    <?php if (!empty($modelAboutUsPageContent->third_block_button_text)) { ?>
                                        <a href="/site/signup"
                                           class="link d-inline-flex align-items-center gap-2 py-3 px-6 rounded-pill bg-primary-300 clr-neutral-0 :bg-primary-400 :clr-neutral-0 fw-semibold btn-open-popup-registry">
                                            <span class="d-inline-block"><?= $modelAboutUsPageContent->third_block_button_text; ?></span>
                                            <span class="material-symbols-outlined mat-icon fw-200"> trending_flat </span>
                                        </a>
                                    <?php } ?>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    <?php } ?>
    <?php if (!empty($modelAboutUsPageContent->four_block_title_with_arrow) || !empty($modelAboutUsPageContent->four_block_main_title) ||
        !empty($modelAboutUsPageContent->four_block_main_desc) || !empty($dataProvider->getModels())
    ) { ?>
        <div class="section-space faq-section">
            <img src="<?= Yii::getAlias('@web') ?>/img/site-widget/faq-el-1.png" alt="image" class="img-fluid faq-section__el faq-section__el-1">
            <img src="<?= Yii::getAlias('@web') ?>/img/site-widget/faq-el-2.png" alt="image" class="img-fluid faq-section__el faq-section__el-2">
            <?php if (!empty($modelAboutUsPageContent->four_block_title_with_arrow) || !empty($modelAboutUsPageContent->four_block_main_title) || !empty($modelAboutUsPageContent->four_block_main_desc)) { ?>
                <div class="section-space--sm-bottom">
                    <div class="container">
                        <div class="row justify-content-center">
                            <div class="col-lg-8 col-xxl-6">
                                <div class="text-center">
                                    <?php if (!empty($modelAboutUsPageContent->four_block_title_with_arrow)) { ?>
                                        <span class="d-inline-flex align-items-center bg-primary-50 gap-4 rounded-pill py-1 ps-1 pe-5">
                                            <span
                                                    class="w-9 h-9 rounded-circle d-grid place-content-center bg-primary-300 clr-neutral-0 flex-shrink-0">
                                              <span class="material-symbols-outlined mat-icon fw-200"> arrow_right_alt </span>
                                            </span>
                                            <span class="h5 lh-1 m-0 clr-primary-400 fw-semibold"><?= $modelAboutUsPageContent->four_block_title_with_arrow; ?></span>
                                        </span>
                                    <?php } ?>
                                    <?php if (!empty($modelAboutUsPageContent->four_block_main_title)) { ?>
                                        <h2 class="mt-4 mb-6"><?= $modelAboutUsPageContent->four_block_main_title; ?></h2>
                                    <?php } ?>
                                    <?php if (!empty($modelAboutUsPageContent->four_block_main_desc)) { ?>
                                        <p class="mb-0"><?= $modelAboutUsPageContent->four_block_main_desc; ?></p>
                                    <?php } ?>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            <?php } ?>
            <?php if (!empty($dataProvider->getModels())) { ?>
                <div class="container">
                    <div class="row justify-content-center">
                        <div class="col-md-10 col-lg-8">
                            <div class="accordion accordion--separated accordion--secondary" id="accordionExample">
                                <?php foreach ($dataProvider->getModels() as $key => $model) { ?>
                                    <?php if ($model->category == 3) { ?>
                                        <div class="accordion-item">
                                            <h2 class="accordion-header">
                                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                                                        data-bs-target="#collapse<?= $key ?>" aria-expanded="false" aria-controls="collapse<?= $key ?>"> <?= $model->title ?> </button>
                                            </h2>
                                            <div id="collapse<?= $key ?>" class="accordion-collapse collapse" data-bs-parent="#accordionExample">
                                                <div class="accordion-body"> <?= $model->desc ?> </div>
                                            </div>
                                        </div>
                                    <?php } ?>
                                <?php } ?>
                            </div>
                        </div>
                    </div>
                </div>
            <?php } ?>
        </div>
    <?php } ?>

<style>
    .benefit-section::after {
        background-image: url(../../img/about-us/b1.jpeg);
    }
    .cta-section::before {
        background-image: none;
    }
    .faq-section .accordion-header {
        margin-bottom: 0;
    }
    .d-none {
        top: initial;
        left: 0;
    }
    .bg-neutral-1000 {
        background-color: #f3f5f6;
    }
    .property-showcase.bg-neutral-0 {
      background-color: #f3f5f6;
    }
    .property-showcase .border{
      border: none !important;
    }
    .explore-property-section__content::after {
        background-color: #f3f5f6;
    }
    .video-popup__play:hover {
      color: #fff;
    }
    .benefit-section::after {
        content: none;
    }
    .card-image-size {
        width: 60px;
        height: 60px;
        object-fit: cover;
    }
</style>