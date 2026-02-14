<?php

use yii\web\YiiAsset;
use common\models\Contacts;
use common\models\SeoPages;

use frontend\assets\tour\TourViewAsset;

/* @var $modelContact Contacts */
/* @var $modelSeoContentWithAgentPage SeoPages */

TourViewAsset::register($this);

if ($modelSeoContentWithAgentPage->page_title) {
    $this->title = $modelSeoContentWithAgentPage->page_title;
}
if ($modelSeoContentWithAgentPage->page_description) {
    $this->registerMetaTag(['name' => 'description', 'content' => $modelSeoContentWithAgentPage->page_description]);
}
if ($modelSeoContentWithAgentPage->page_keywords) {
    $this->registerMetaTag(['name' => 'keywords', 'content' => $modelSeoContentWithAgentPage->page_keywords]);
}
?>

    <?php if (!empty($modelAgentPageContent->first_block_image) || !empty($modelAgentPageContent->first_block_title_with_arrow) || !empty($modelAgentPageContent->first_block_main_title) ||
        !empty($modelAgentPageContent->first_block_first_tab_title) || !empty($modelAgentPageContent->first_block_first_tab_text) || !empty($modelAgentPageContent->first_block_second_tab_title) ||
        !empty($modelAgentPageContent->first_block_second_tab_text) || !empty($modelAgentPageContent->first_block_third_tab_title) || !empty($modelAgentPageContent->first_block_third_tab_text) ||
        !empty($modelAgentPageContent->first_block_first_mark_text) || !empty($modelAgentPageContent->first_block_second_mark_text) || !empty($modelAgentPageContent->first_block_third_mark_text) ||
        !empty($modelAgentPageContent->first_block_four_mark_text) || !empty($modelAgentPageContent->first_block_text_button) || !empty($modelAgentPageContent->first_block_title_near_microphone) ||
        !empty($modelAgentPageContent->first_block_text_near_microphone)
    ) { ?>
        <section class="section-space bg-primary-3p position-relative z-1 bg-primary-1000">
            <img src="<?= Yii::getAlias('@web') ?>/img/agent/about-el-1.png" alt="image" class="img-fluid about-img-el about-img-el--1">
            <img src="<?= Yii::getAlias('@web') ?>/img/agent/about-el-2.png" alt="image" class="img-fluid about-img-el about-img-el--2">
            <div class="container">
                <div class="row justify-content-xl-between">
                    <div class="col-lg-6 col-xl-5">
                        <?php if (!empty($modelAgentPageContent->first_block_image)) { ?>
                            <div class="position-relative text-center section-space--sm-bottom pb-lg-0">
                                <img src=<?= $modelAgentPageContent->getFirstBlockMainImage() ?> alt="Агенты" class="img-fluid">
                            </div>
                        <?php } ?>
                    </div>
                    <div class="col-md-10 col-lg-6 mx-auto me-lg-0">
                        <?php if (!empty($modelAgentPageContent->first_block_title_with_arrow)) { ?>
                            <span class="d-inline-flex align-items-center bg-primary-50 gap-4 rounded-pill py-1 ps-1 pe-5">
                        <span class="w-9 h-9 rounded-circle d-grid place-content-center bg-primary-300 clr-neutral-0 flex-shrink-0">
                          <span class="material-symbols-outlined mat-icon fw-200"> arrow_right_alt </span>
                        </span>
                        <span class="h5 lh-1 m-0 clr-primary-400 fw-semibold"> <?= $modelAgentPageContent->first_block_title_with_arrow; ?> </span>
                    </span>
                        <?php } ?>
                        <?php if (!empty($modelAgentPageContent->first_block_main_title)) { ?>
                            <h2 class="mt-4 mb-10"> <?= $modelAgentPageContent->first_block_main_title; ?> </h2>
                        <?php } ?>
                        <div class="list-group about-tab mb-7">
                            <?php if (!empty($modelAgentPageContent->first_block_first_tab_title) && !empty($modelAgentPageContent->first_block_first_tab_text)) { ?>
                                <a class="list-group-item active" data-bs-toggle="list" href="#list-residential"> <?= $modelAgentPageContent->first_block_first_tab_title; ?> </a>
                            <?php } ?>
                            <?php if (!empty($modelAgentPageContent->first_block_second_tab_title) && !empty($modelAgentPageContent->first_block_second_tab_text)) { ?>
                                <a class="list-group-item" data-bs-toggle="list" href="#list-aprtments"> <?= $modelAgentPageContent->first_block_second_tab_title; ?> </a>
                            <?php } ?>
                            <?php if (!empty($modelAgentPageContent->first_block_third_tab_title) && !empty($modelAgentPageContent->first_block_third_tab_text)) { ?>
                                <a class="list-group-item" data-bs-toggle="list" href="#list-commercial"> <?= $modelAgentPageContent->first_block_third_tab_title; ?> </a>
                            <?php } ?>
                        </div>
                        <div class="tab-content mb-8">
                            <?php if (!empty($modelAgentPageContent->first_block_first_tab_title) && !empty($modelAgentPageContent->first_block_first_tab_text)) { ?>
                                <div class="tab-pane fade show active" id="list-residential">
                                    <?= $modelAgentPageContent->first_block_first_tab_text; ?>
                                </div>
                            <?php } ?>
                            <?php if (!empty($modelAgentPageContent->first_block_second_tab_title) && !empty($modelAgentPageContent->first_block_second_tab_text)) { ?>
                                <div class="tab-pane fade" id="list-aprtments">
                                    <?= $modelAgentPageContent->first_block_second_tab_text; ?>
                                </div>
                            <?php } ?>
                            <?php if (!empty($modelAgentPageContent->first_block_third_tab_title) && !empty($modelAgentPageContent->first_block_third_tab_text)) { ?>
                                <div class="tab-pane fade" id="list-commercial">
                                    <?= $modelAgentPageContent->first_block_third_tab_text; ?>
                                </div>
                            <?php } ?>
                        </div>
                        <ul class="list list-row flex-wrap about-list mb-10">
                            <?php if (!empty($modelAgentPageContent->first_block_first_mark_text)) { ?>
                                <li>
                                    <div class="d-flex align-items-center gap-2">
                                        <span class="material-symbols-outlined mat-icon clr-primary-300 icon-library-add-check"> </span>
                                        <p class="mb-0"><?= $modelAgentPageContent->first_block_first_mark_text; ?></p>
                                    </div>
                                </li>
                            <?php } ?>
                            <?php if (!empty($modelAgentPageContent->first_block_second_mark_text)) { ?>
                                <li>
                                    <div class="d-flex align-items-center gap-2">
                                        <span class="material-symbols-outlined mat-icon clr-secondary-300 icon-library-add-check"> </span>
                                        <p class="mb-0"><?= $modelAgentPageContent->first_block_second_mark_text; ?></p>
                                    </div>
                                </li>
                            <?php } ?>
                            <?php if (!empty($modelAgentPageContent->first_block_third_mark_text)) { ?>
                                <li>
                                    <div class="d-flex align-items-center gap-2">
                                        <span class="material-symbols-outlined mat-icon clr-tertiary-300 icon-library-add-check"> </span>
                                        <p class="mb-0"><?= $modelAgentPageContent->first_block_third_mark_text; ?></p>
                                    </div>
                                </li>
                            <?php } ?>
                            <?php if (!empty($modelAgentPageContent->first_block_four_mark_text)) { ?>
                                <li>
                                    <div class="d-flex align-items-center gap-2">
                                        <span class="material-symbols-outlined mat-icon clr-primary-300 icon-library-add-check"> </span>
                                        <p class="mb-0"><?= $modelAgentPageContent->first_block_four_mark_text; ?></p>
                                    </div>
                                </li>
                            <?php } ?>
                        </ul>
                        <div class="d-flex flex-wrap align-items-center gap-4 gap-md-10">
                            <?php if (!empty($modelAgentPageContent->first_block_text_button)) { ?>
                                <a href="/site/signup/"
                                   class="link d-inline-flex align-items-center gap-2 py-3 px-6 rounded-pill bg-primary-300 clr-neutral-0 :bg-primary-400 :clr-neutral-0 fw-medium btn-open-popup-registry">
                                    <span class="d-inline-block"><?= $modelAgentPageContent->first_block_text_button; ?></span>
                                    <span class="material-symbols-outlined mat-icon fw-200"> trending_flat </span>
                                </a>
                            <?php } ?>
                            <?php if (!empty($modelAgentPageContent->first_block_title_near_microphone) || !empty($modelAgentPageContent->first_block_text_near_microphone)) { ?>
                                <div class="d-flex align-items-center gap-2 gap-md-4">
                                    <div
                                            class="d-grid place-content-center w-12 h-12 rounded-circle bg-primary-50 clr-primary-300 flex-shrink-0">
                                        <span class="material-symbols-outlined mat-icon icon-headset-mic"></span>
                                    </div>
                                    <div class="flex-grow">
                                        <?php if (!empty($modelAgentPageContent->first_block_title_near_microphone)) { ?>
                                            <p class="mb-1"><?= $modelAgentPageContent->first_block_title_near_microphone; ?></p>
                                        <?php } ?>
                                        <?php if (!empty($modelAgentPageContent->first_block_text_near_microphone)) { ?>
                                            <p class="mb-0 fs-18 fw-medium"><a href="<?= $modelAgentPageContent->first_block_link_near_microphone ? $modelAgentPageContent->first_block_link_near_microphone : '#' ?>" class="other-pages__btn-phone"><?= $modelAgentPageContent->first_block_text_near_microphone ?></a></p>
                                        <?php } ?>
                                    </div>
                                </div>
                            <?php } ?>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    <?php } ?>
  <!-- /About Section -->
  <!-- Working Process -->
    <?php if (!empty($modelAgentPageContent->second_block_title_with_arrow) || !empty($modelAgentPageContent->second_block_main_title) ||
        !empty($modelAgentPageContent->second_block_main_desc) || !empty($modelAgentPageContent->second_block_first_card_image) ||
        !empty($modelAgentPageContent->second_block_first_card_title) || !empty($modelAgentPageContent->second_block_first_card_desc) ||
        !empty($modelAgentPageContent->second_block_second_card_image) || !empty($modelAgentPageContent->second_block_second_card_title) ||
        !empty($modelAgentPageContent->second_block_second_card_desc) || !empty($modelAgentPageContent->second_block_third_card_image) ||
        !empty($modelAgentPageContent->second_block_third_card_title) || !empty($modelAgentPageContent->second_block_third_card_desc)
    ) { ?>
        <section class="section-space">
            <div class="section-space--sm-bottom">
                <div class="container">
                    <div class="row justify-content-center">
                        <div class="col-lg-8 col-xxl-6">
                            <div class="text-center">
                                <?php if (!empty($modelAgentPageContent->second_block_title_with_arrow)) { ?>
                                    <span class="d-inline-flex align-items-center gap-4 rounded-pill py-1 ps-1 pe-5 bg-primary-50">
                        <span
                                class="w-9 h-9 rounded-circle d-grid place-content-center bg-primary-300 clr-neutral-0 flex-shrink-0">
                          <span class="material-symbols-outlined mat-icon fw-200"> arrow_right_alt </span>
                        </span>
                        <span class="h5 lh-1 m-0 clr-primary-400 fw-semibold"><?= $modelAgentPageContent->second_block_title_with_arrow; ?></span>
                    </span>
                                <?php } ?>
                                <?php if (!empty($modelAgentPageContent->second_block_main_title)) { ?>
                                    <h2 class="mt-4 mb-6"><?= $modelAgentPageContent->second_block_main_title; ?></h2>
                                <?php } ?>
                                <?php if (!empty($modelAgentPageContent->second_block_main_desc)) { ?>
                                    <?= $modelAgentPageContent->second_block_main_desc; ?>
                                <?php } ?>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="container">
                <div class="row g-4">
                    <?php if (!empty($modelAgentPageContent->second_block_first_card_image) || !empty($modelAgentPageContent->second_block_first_card_title) || !empty($modelAgentPageContent->second_block_first_card_desc)) { ?>
                        <div class="col-md-6 col-lg-4">
                            <div class="border border-neutral-40 rounded-4 p-8 bg-neutral-0 text-center h-100">
                                <?php if (!empty($modelAgentPageContent->second_block_first_card_image)) { ?>
                                    <div class="d-inline-block position-relative">
                                        <img src="<?= $modelAgentPageContent->getSecondBlockFirstCardImage() ?>" alt="image" class="img-fluid"
                                             style="width: 120px; height: 120px; border-radius: 50%;    object-fit: cover;">
                                        <span
                                                class="d-grid place-content-center w-10 h-10 rounded-circle bg-primary-300 clr-neutral-0 position-absolute top-0 left-0">
                                <span class="h4 m-0"> 1 </span>
                              </span>
                                    </div>
                                <?php } ?>
                                <?php if (!empty($modelAgentPageContent->second_block_first_card_title)) { ?>
                                    <h3 class="mt-8 mb-6"><?= $modelAgentPageContent->second_block_first_card_title; ?></h3>
                                <?php } ?>
                                <?php if (!empty($modelAgentPageContent->second_block_first_card_desc)) { ?>
                                    <?= $modelAgentPageContent->second_block_first_card_desc; ?>
                                <?php } ?>
                            </div>
                        </div>
                    <?php } ?>
                    <?php if (!empty($modelAgentPageContent->second_block_second_card_image) || !empty($modelAgentPageContent->second_block_second_card_title) || !empty($modelAgentPageContent->second_block_second_card_desc)) { ?>
                        <div class="col-md-6 col-lg-4">
                            <div class="border border-neutral-40 rounded-4 p-8 bg-neutral-0 text-center h-100">
                                <?php if (!empty($modelAgentPageContent->second_block_second_card_image)) { ?>
                                    <div class="d-inline-block position-relative">
                                        <img src="<?= $modelAgentPageContent->getSecondBlockSecondCardImage() ?>" alt="image" class="img-fluid"
                                             style="width: 120px; height: 120px; border-radius: 50%;    object-fit: cover;">
                                        <span
                                                class="d-grid place-content-center w-10 h-10 rounded-circle bg-primary-300 clr-neutral-0 position-absolute top-0 left-0">
                                <span class="h4 m-0"> 2 </span>
                              </span>
                                    </div>
                                <?php } ?>
                                <?php if (!empty($modelAgentPageContent->second_block_second_card_title)) { ?>
                                    <h3 class="mt-8 mb-6"><?= $modelAgentPageContent->second_block_second_card_title; ?></h3>
                                <?php } ?>
                                <?php if (!empty($modelAgentPageContent->second_block_second_card_desc)) { ?>
                                    <?= $modelAgentPageContent->second_block_second_card_desc; ?>
                                <?php } ?>
                            </div>
                        </div>
                    <?php } ?>
                    <?php if (!empty($modelAgentPageContent->second_block_third_card_image) || !empty($modelAgentPageContent->second_block_third_card_title) || !empty($modelAgentPageContent->second_block_third_card_desc)) { ?>
                        <div class="col-md-6 col-lg-4">
                            <div class="border border-neutral-40 rounded-4 p-8 bg-neutral-0 text-center h-100">
                                <?php if (!empty($modelAgentPageContent->second_block_third_card_image)) { ?>
                                    <div class="d-inline-block position-relative">
                                        <img src="<?= $modelAgentPageContent->getSecondBlockThirdCardImage() ?>" alt="image" class="img-fluid"
                                             style="width: 120px; height: 120px; border-radius: 50%;    object-fit: cover;">
                                        <span
                                                class="d-grid place-content-center w-10 h-10 rounded-circle bg-primary-300 clr-neutral-0 position-absolute top-0 left-0">
                                <span class="h4 m-0"> 3 </span>
                              </span>
                                    </div>
                                <?php } ?>
                                <?php if (!empty($modelAgentPageContent->second_block_third_card_title)) { ?>
                                    <h3 class="mt-8 mb-6"><?= $modelAgentPageContent->second_block_third_card_title; ?></h3>
                                <?php } ?>
                                <?php if (!empty($modelAgentPageContent->second_block_third_card_desc)) { ?>
                                    <?= $modelAgentPageContent->second_block_third_card_desc; ?>
                                <?php } ?>
                            </div>
                        </div>
                    <?php } ?>
                </div>
            </div>
        </section>
    <?php } ?>
  <!-- /Working Process -->
  <!-- Why Choos Us -->
    <?php if (!empty($modelAgentPageContent->third_block_image) || !empty($modelAgentPageContent->third_block_title_image) || !empty($modelAgentPageContent->third_block_desc_image) ||
        !empty($modelAgentPageContent->third_block_title_with_arrow) || !empty($modelAgentPageContent->third_block_main_title) || !empty($modelAgentPageContent->third_block_main_desc) ||
        !empty($modelAgentPageContent->third_block_first_mark_title) || !empty($modelAgentPageContent->third_block_first_mark_desc) || !empty($modelAgentPageContent->third_block_second_mark_title) ||
        !empty($modelAgentPageContent->third_block_second_mark_desc) || !empty($modelAgentPageContent->third_block_third_mark_title) || !empty($modelAgentPageContent->third_block_third_mark_desc) ||
        !empty($modelAgentPageContent->third_block_button_text)
    ) { ?>
        <div class="section-space bg-primary-5p position-relative z-1 bg-primary-1000">
            <div class="container">
                <div class="row">
                    <div class="col-lg-6">
                        <div class="position-relative z-1 text-center text-xxl-start section-space--sm-bottom pb-lg-0">
                            <?php if (!empty($modelAgentPageContent->third_block_image)) { ?>
                                <img src="<?= $modelAgentPageContent->getThirdBlockMainImage() ?>" alt="image" class="img-fluid"
                                     style="height: 565px; width: 95%; object-fit: cover;">
                            <?php } ?>
                            <img src="<?= Yii::getAlias('@web') ?>/img/agent/why-choose-el-1.png" alt="image" class="img-fluid why-choose-el why-choose-el--1">
                            <img src="<?= Yii::getAlias('@web') ?>/img/agent/why-choose-el-2.png" alt="image" class="img-fluid why-choose-el why-choose-el--2">
                            <?php if (!empty($modelAgentPageContent->third_block_title_image) || !empty($modelAgentPageContent->third_block_desc_image)) { ?>
                                <div
                                        class="d-inline-flex align-items-center gap-4 rounded p-8 bg-primary-300 position-absolute why-choose-overlay">
                                    <div class="w-12 h-12 rounded bg-neutral-0 d-grid place-content-center clr-primary-300 flex-shrink-0">
                                        <span class="material-symbols-outlined mat-icon fs-32 icon-thumb-up">  </span>
                                    </div>
                                    <div class="flex-grow-1">
                                        <h4 class="clr-neutral-0 mb-0 text-start"><?= $modelAgentPageContent->third_block_title_image; ?></h4>
                                        <p class="mb-0 fs-14 clr-neutral-0 text-start"><?= $modelAgentPageContent->third_block_desc_image; ?></p>
                                    </div>
                                </div>
                            <?php } ?>
                        </div>
                    </div>
                    <div class="col-lg-6">
                        <?php if (!empty($modelAgentPageContent->third_block_title_with_arrow)) { ?>
                            <span class="d-inline-flex align-items-center gap-4 rounded-pill py-1 ps-1 pe-5 bg-primary-50">
                                <span class="w-9 h-9 rounded-circle d-grid place-content-center bg-primary-300 clr-neutral-0 flex-shrink-0">
                                  <span class="material-symbols-outlined mat-icon fw-200"> arrow_right_alt </span>
                                </span>
                                <span class="h5 lh-1 m-0 clr-primary-400 fw-semibold"><?= $modelAgentPageContent->third_block_title_with_arrow ?></span>
                            </span>
                        <?php } ?>
                        <?php if (!empty($modelAgentPageContent->third_block_main_title)) { ?>
                            <h2 class="mt-4 mb-6"> <?= $modelAgentPageContent->third_block_main_title; ?></h2>
                        <?php } ?>
                        <?php if (!empty($modelAgentPageContent->third_block_main_desc)) { ?>
                            <div class="mb-10 clr-neutral-500"><?= $modelAgentPageContent->third_block_main_desc; ?></div>
                        <?php } ?>
                        <ul class="list gap-6 mb-10">
                            <?php if (!empty($modelAgentPageContent->third_block_first_mark_title) || !empty($modelAgentPageContent->third_block_first_mark_desc)) { ?>
                                <li>
                                    <div class="d-flex gap-6 align-items-start">
                                        <div class="flex-shrink-0">
                                            <span class="material-symbols-outlined mat-icon fs-60 clr-primary-300 icon-add-business"> </span>
                                        </div>
                                        <div class="flex-grow-1">
                                            <?php if (!empty($modelAgentPageContent->third_block_first_mark_title)) { ?>
                                                <h4 class="mb-3"><?= $modelAgentPageContent->third_block_first_mark_title; ?></h4>
                                            <?php } ?>
                                            <?php if (!empty($modelAgentPageContent->third_block_first_mark_desc)) { ?>
                                                <p class="mb-0 clr-neutral-500"><?= $modelAgentPageContent->third_block_first_mark_desc; ?></p>
                                            <?php } ?>
                                        </div>
                                    </div>
                                </li>
                            <?php } ?>
                            <?php if (!empty($modelAgentPageContent->third_block_second_mark_title) || !empty($modelAgentPageContent->third_block_second_mark_desc)) { ?>
                                <li>
                                    <div class="d-flex gap-6 align-items-start">
                                        <div class="flex-shrink-0">
                                            <span class="material-symbols-outlined mat-icon fs-60 clr-secondary-300 icon-auto-meeting-room"> </span>
                                        </div>
                                        <div class="flex-grow-1">
                                            <?php if (!empty($modelAgentPageContent->third_block_second_mark_title)) { ?>
                                                <h4 class="mb-3"><?= $modelAgentPageContent->third_block_second_mark_title; ?></h4>
                                            <?php } ?>
                                            <?php if (!empty($modelAgentPageContent->third_block_second_mark_desc)) { ?>
                                                <p class="mb-0 clr-neutral-500"><?= $modelAgentPageContent->third_block_second_mark_desc; ?></p>
                                            <?php } ?>
                                        </div>
                                    </div>
                                </li>
                            <?php } ?>
                            <?php if (!empty($modelAgentPageContent->third_block_third_mark_title) || !empty($modelAgentPageContent->third_block_third_mark_desc)) { ?>
                                <li>
                                    <div class="d-flex gap-6 align-items-start">
                                        <div class="flex-shrink-0">
                                            <span class="material-symbols-outlined mat-icon fs-60 clr-tertiary-300 icon-emoji-transportation"> </span>
                                        </div>
                                        <div class="flex-grow-1">
                                            <?php if (!empty($modelAgentPageContent->third_block_third_mark_title)) { ?>
                                                <h4 class="mb-3"> <?= $modelAgentPageContent->third_block_third_mark_title; ?> </h4>
                                            <?php } ?>
                                            <?php if (!empty($modelAgentPageContent->third_block_third_mark_desc)) { ?>
                                                <p class="mb-0 clr-neutral-500"><?= $modelAgentPageContent->third_block_third_mark_desc; ?></p>
                                            <?php } ?>
                                        </div>
                                    </div>
                                </li>
                            <?php } ?>
                        </ul>
                        <?php if(!empty($modelAgentPageContent->third_block_button_text)) { ?>
                            <a href="/site/signup/"
                               class="link d-inline-flex align-items-center gap-2 py-3 px-6 rounded-pill bg-primary-300 clr-neutral-0 :bg-primary-400 :clr-neutral-0 fw-medium btn-open-popup-registry">
                                <span class="d-inline-block"><?= $modelAgentPageContent->third_block_button_text; ?></span>
                                <span class="material-symbols-outlined mat-icon fw-200"> trending_flat </span>
                            </a>
                        <?php } ?>
                    </div>
                </div>
            </div>
        </div>
    <?php } ?>
  <!-- /Why Choos Us -->
  <!-- Explore Property -->
    <?php if (!empty($modelAgentPageContent->four_block_title_with_arrow) || !empty($modelAgentPageContent->four_block_main_title) ||
        !empty($modelAgentPageContent->four_block_main_desc) || !empty($modelAgentPageContent->four_block_video_link)
    ) { ?>
        <section class="section-space pb-0 explore-property-section">
            <img src="<?= Yii::getAlias('@web') ?>/img/agent/explore-el-1.png" alt="image"
                 class="img-fluid explore-property-section__el explore-property-section__el-1">
            <img src="<?= Yii::getAlias('@web') ?>/img/agent/explore-el-2.png" alt="image"
                 class="img-fluid explore-property-section__el explore-property-section__el-2">
            <img src="<?= Yii::getAlias('@web') ?>/img/agent/explore-el-3.png" alt="image"
                 class="img-fluid explore-property-section__el explore-property-section__el-3">
            <div class="section-space--sm-bottom">
                <div class="container">
                    <div class="row justify-content-center">
                        <div class="col-md-8 col-lg-7 col-xl-6">
                            <div class="text-center">
                                <?php if (!empty($modelAgentPageContent->four_block_title_with_arrow)) { ?>
                                    <span class="d-inline-flex align-items-center bg-primary-50 gap-4 rounded-pill py-1 ps-1 pe-5">
                                        <span
                                                class="w-9 h-9 rounded-circle d-grid place-content-center bg-primary-300 clr-neutral-0 flex-shrink-0">
                                          <span class="material-symbols-outlined mat-icon fw-200"> arrow_right_alt </span>
                                        </span>
                                        <span class="h5 lh-1 m-0 clr-primary-400 fw-semibold"><?= $modelAgentPageContent->four_block_title_with_arrow; ?></span>
                                    </span>
                                <?php } ?>
                                <?php if (!empty($modelAgentPageContent->four_block_main_title)) { ?>
                                    <h2 class="mt-4 mb-6"><?= $modelAgentPageContent->four_block_main_title; ?></h2>
                                <?php } ?>
                                <?php if (!empty($modelAgentPageContent->four_block_main_desc)) { ?>
                                    <?= $modelAgentPageContent->four_block_main_desc; ?>
                                <?php } ?>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <?php if (!empty($modelAgentPageContent->four_block_video_link)) { ?>
                <div class="explore-property-section__content">
                    <div class="container">
                        <div class="row">
                            <div class="col-12">
                                <div class="property-showcase bg-neutral-0 p-1 rounded-4 overflow-hidden position-relative z-1">
                                    <?php if (!empty($modelAgentPageContent->four_block_video_background_image)) { ?>
                                        <img src="<?= $modelAgentPageContent->getFourBlockVideoBackgroundImage() ?>" alt="image" class="img-fluid w-100 rounded-4 z-n1 border">
                                    <?php } else { ?>
                                        <img src="<?= Yii::getAlias('@web') ?>/img/background-video-preloader.jpg" alt="image" class="img-fluid w-100 rounded-4 z-n1 border">
                                    <?php } ?>
                                    <a href="<?= $modelAgentPageContent->four_block_video_link; ?>"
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
  <!-- /Explore Property -->
  <!-- Counter -->
    <?php if (!empty($modelAgentPageContent->four_block_first_card_title) || !empty($modelAgentPageContent->four_block_first_card_desc) ||
        !empty($modelAgentPageContent->four_block_second_card_title) || !empty($modelAgentPageContent->four_block_second_card_desc) ||
        !empty($modelAgentPageContent->four_block_third_card_title) || !empty($modelAgentPageContent->four_block_third_card_desc) ||
        !empty($modelAgentPageContent->four_block_four_card_title) || !empty($modelAgentPageContent->four_block_four_card_desc)
    ) { ?>
        <div class="section-space bg-neutral-1000 position-relative z-1">
            <img src="<?= Yii::getAlias('@web') ?>/img/agent/counter-el.png" alt="image"
                 class="img-fluid d-none d-xxl-block z-n1 position-absolute left-0 bottom-0">
            <div class="container">
                <div class="row gy-5 gy-md-0">
                    <?php if (!empty($modelAgentPageContent->four_block_first_card_title) || !empty($modelAgentPageContent->four_block_first_card_desc)) { ?>
                        <div class="col-sm-6 col-md-3">
                            <div class="text-center">
                                <div class="w-20 h-20 d-grid place-content-center bg-primary-300 clr-neutral-0 rounded-circle mx-auto color-black"  style="background: #4fa1ed;">
                                    <span class="material-symbols-outlined mat-icon fs-40 icon-library-add-check">  </span>
                                </div>
                                <?php if (!empty($modelAgentPageContent->four_block_first_card_title)) { ?>
                                    <span class="d-block d4 mt-6 mb-2 clr-neutral-0 color-black">
                                        <span class="counter-up"><?= $modelAgentPageContent->four_block_first_card_title; ?></span>
                                    </span>
                                <?php } ?>
                                <?php if (!empty($modelAgentPageContent->four_block_first_card_desc)) { ?>
                                    <p class="mb-0 clr-neutral-0 color-black"><?= $modelAgentPageContent->four_block_first_card_desc; ?></p>
                                <?php } ?>
                            </div>
                        </div>
                    <?php } ?>

                    <?php if (!empty($modelAgentPageContent->four_block_second_card_title) || !empty($modelAgentPageContent->four_block_second_card_desc)) { ?>
                        <div class="col-sm-6 col-md-3">
                            <div class="text-center">
                                <div class="w-20 h-20 d-grid place-content-center bg-secondary-300 clr-neutral-0 rounded-circle mx-auto color-black">
                                    <span class="material-symbols-outlined mat-icon fs-40 icon-thumb-up"> </span>
                                </div>
                                <?php if (!empty($modelAgentPageContent->four_block_second_card_title)) { ?>
                                    <span class="d-block d4 mt-6 mb-2 clr-neutral-0 color-black">
                                        <span class="counter-up"><?= $modelAgentPageContent->four_block_second_card_title; ?></span>
                                    </span>
                                <?php } ?>
                                <?php if (!empty($modelAgentPageContent->four_block_second_card_desc)) { ?>
                                    <p class="mb-0 clr-neutral-0 color-black"><?= $modelAgentPageContent->four_block_second_card_desc; ?></p>
                                <?php } ?>
                            </div>
                        </div>
                    <?php } ?>

                    <?php if (!empty($modelAgentPageContent->four_block_third_card_title) || !empty($modelAgentPageContent->four_block_third_card_desc)) { ?>
                        <div class="col-sm-6 col-md-3">
                            <div class="text-center">
                                <div class="w-20 h-20 d-grid place-content-center bg-tertiary-300 clr-neutral-0 rounded-circle mx-auto color-black">
                                    <span class="material-symbols-outlined mat-icon fs-40 icon-switch-account">  </span>
                                </div>
                                <?php if (!empty($modelAgentPageContent->four_block_third_card_title)) { ?>
                                    <span class="d-block d4 mt-6 mb-2 clr-neutral-0 color-black">
                                        <span class="counter-up"><?= $modelAgentPageContent->four_block_third_card_title; ?></span>
                                    </span>
                                <?php } ?>
                                <?php if (!empty($modelAgentPageContent->four_block_third_card_desc)) { ?>
                                    <p class="mb-0 clr-neutral-0 color-black"><?= $modelAgentPageContent->four_block_third_card_desc; ?></p>
                                <?php } ?>
                            </div>
                        </div>
                    <?php } ?>

                    <?php if (!empty($modelAgentPageContent->four_block_four_card_title) || !empty($modelAgentPageContent->four_block_four_card_desc)) { ?>
                        <div class="col-sm-6 col-md-3">
                            <div class="text-center">
                                <div class="w-20 h-20 d-grid place-content-center bg-primary-300 clr-neutral-0 rounded-circle mx-auto color-black" style="background: #4fa1ed;">
                                    <span class="material-symbols-outlined mat-icon fs-40 icon-social-leaderboard">  </span>
                                </div>
                                <?php if (!empty($modelAgentPageContent->four_block_four_card_title)) { ?>
                                    <span class="d-block d4 mt-6 mb-2 clr-neutral-0 color-black">
                                        <span class="counter-up"><?= $modelAgentPageContent->four_block_four_card_title; ?></span>
                                    </span>
                                <?php } ?>
                                <?php if (!empty($modelAgentPageContent->four_block_four_card_desc)) { ?>
                                    <p class="mb-0 clr-neutral-0 color-black"><?= $modelAgentPageContent->four_block_four_card_desc; ?></p>
                                <?php } ?>
                            </div>
                        </div>
                    <?php } ?>
                </div>
            </div>
        </div>
    <?php } ?>
  <!-- /Counter -->
  <!-- Author & CTA Container -->
    <?php if (!empty($modelAgentPageContent->five_block_image) || !empty($modelAgentPageContent->five_block_title_with_arrow) ||
        !empty($modelAgentPageContent->five_block_main_title) || !empty($modelAgentPageContent->five_block_button_text)
    ) { ?>
        <section class="auth-container overflow-hidden">
            <img src="<?= Yii::getAlias('@web') ?>/img/agent/element-1.png" alt="image" class="img-fluid auth-container__el-1 auth-container__el">
            <img src="<?= Yii::getAlias('@web') ?>/img/agent/element-2.png" alt="image" class="img-fluid auth-container__el-2 auth-container__el">
            <div class="container" style="margin-top: 95px;">
                <div class="row">
                    <div class="col-12">
                        <div class="cta-section section-space--sm">
                            <?php if (!empty($modelAgentPageContent->five_block_image)) { ?>
                                <span class="cta-section-image"><img src="<?= $modelAgentPageContent->getFiveBlockMainImage() ?>" alt="image"></span>
                            <?php } ?>
                            <div class="row">
                                <div class="col-md-8 col-lg-7 col-xxl-6">
                                    <?php if (!empty($modelAgentPageContent->five_block_title_with_arrow)) { ?>
                                        <span class="d-inline-flex align-items-center gap-4 rounded-pill py-1 ps-1 pe-5 bg-primary-50">
                                            <span
                                                class="w-9 h-9 rounded-circle d-grid place-content-center bg-primary-300 clr-neutral-0 flex-shrink-0">
                                                <span class="material-symbols-outlined mat-icon fw-200"> arrow_right_alt </span>
                                            </span>
                                            <span class="h5 lh-1 m-0 clr-primary-400 fw-semibold"><?= $modelAgentPageContent->five_block_title_with_arrow ?></span>
                                        </span>
                                    <?php } ?>
                                    <?php if (!empty($modelAgentPageContent->five_block_main_title)) { ?>
                                        <h2 class="mt-4 mb-10"><?= $modelAgentPageContent->five_block_main_title; ?></h2>
                                    <?php } ?>
                                    <?php if (!empty($modelAgentPageContent->five_block_button_text)) { ?>
                                        <a href="/site/signup/"
                                           class="link d-inline-flex align-items-center gap-2 py-3 px-6 rounded-pill bg-primary-300 clr-neutral-0 :bg-primary-400 :clr-neutral-0 fw-semibold btn-open-popup-registry">
                                            <span class="d-inline-block"><?= $modelAgentPageContent->five_block_button_text; ?></span>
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
  <!-- /Author & CTA Container -->
  <!-- Benefit Section -->
    <?php if (!empty($modelAgentPageContent->six_block_text_after_stars) || !empty($modelAgentPageContent->six_block_title_with_arrow) ||
        !empty($modelAgentPageContent->six_block_main_title) || !empty($modelAgentPageContent->six_block_main_desc) ||
        !empty($modelAgentPageContent->six_block_first_card_image) || !empty($modelAgentPageContent->six_block_first_card_title) ||
        !empty($modelAgentPageContent->six_block_first_card_desc) || !empty($modelAgentPageContent->six_block_second_card_image) ||
        !empty($modelAgentPageContent->six_block_second_card_title) || !empty($modelAgentPageContent->six_block_second_card_desc) ||
        !empty($modelAgentPageContent->six_block_third_card_image) || !empty($modelAgentPageContent->six_block_third_card_title) ||
        !empty($modelAgentPageContent->six_block_third_card_desc) || !empty($modelAgentPageContent->six_block_four_card_image) ||
        !empty($modelAgentPageContent->six_block_four_card_title) || !empty($modelAgentPageContent->six_block_four_card_desc) ||
        !empty($modelAgentPageContent->six_block_image)
    ) { ?>
        <section class="section-space pb-0">
            <div class="section-space benefit-section">
                <?php if (!empty($modelAgentPageContent->six_block_text_after_stars)) { ?>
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
                                            <?= $modelAgentPageContent->six_block_text_after_stars; ?>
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
                                <?php if (!empty($modelAgentPageContent->six_block_title_with_arrow)) { ?>
                                    <span class="d-inline-flex align-items-center bg-primary-50 gap-4 rounded-pill py-1 ps-1 pe-5">
                                        <span
                                            class="w-9 h-9 rounded-circle d-grid place-content-center bg-primary-300 clr-neutral-0 flex-shrink-0">
                                            <span class="material-symbols-outlined mat-icon fw-200"> arrow_right_alt </span>
                                        </span>
                                        <span class="h5 lh-1 m-0 clr-primary-400 fw-semibold"><?= $modelAgentPageContent->six_block_title_with_arrow; ?></span>
                                    </span>
                                <?php } ?>
                                <?php if (!empty($modelAgentPageContent->six_block_main_title)) { ?>
                                    <h2 class="mt-4 mb-6"><?= $modelAgentPageContent->six_block_main_title; ?></h2>
                                <?php } ?>
                                <?php if (!empty($modelAgentPageContent->six_block_main_desc)) { ?>
                                    <div class="mb-10"> <?= $modelAgentPageContent->six_block_main_desc; ?></div>
                                <?php } ?>
                                <?php if (!empty($modelAgentPageContent->six_block_first_card_image) || !empty($modelAgentPageContent->six_block_first_card_title) ||
                                    !empty($modelAgentPageContent->six_block_first_card_desc) || !empty($modelAgentPageContent->six_block_second_card_image) ||
                                    !empty($modelAgentPageContent->six_block_second_card_title) || !empty($modelAgentPageContent->six_block_second_card_desc) ||
                                    !empty($modelAgentPageContent->six_block_third_card_image) || !empty($modelAgentPageContent->six_block_third_card_title) ||
                                    !empty($modelAgentPageContent->six_block_third_card_desc) || !empty($modelAgentPageContent->six_block_four_card_image) ||
                                    !empty($modelAgentPageContent->six_block_four_card_title) || !empty($modelAgentPageContent->six_block_four_card_desc)
                                ) { ?>
                                    <div class="row g-4">
                                        <?php if (!empty($modelAgentPageContent->six_block_first_card_image) || !empty($modelAgentPageContent->six_block_first_card_title) || !empty($modelAgentPageContent->six_block_first_card_desc)) { ?>
                                            <div class="col-md-6">
                                                <div class="d-flex gap-5 rounded-4 bg-primary-5p p-6 bg-primary-1000">
                                                    <?php if (!empty($modelAgentPageContent->six_block_first_card_image)) { ?>
                                                        <div class="flex-shrink-0">
                                                            <img src="<?= $modelAgentPageContent->getSixBlockFirstCardImage() ?>" alt="image" class="img-fluid card-image-size">
                                                        </div>
                                                    <?php } ?>
                                                    <?php if (!empty($modelAgentPageContent->six_block_first_card_title) || !empty($modelAgentPageContent->six_block_first_card_desc)) { ?>
                                                        <div class="flex-grow-1 text-break">
                                                            <?php if (!empty($modelAgentPageContent->six_block_first_card_title)) { ?>
                                                                <h5><?= $modelAgentPageContent->six_block_first_card_title; ?></h5>
                                                            <?php } ?>
                                                            <?php if (!empty($modelAgentPageContent->six_block_first_card_desc)) { ?>
                                                                <?= $modelAgentPageContent->six_block_first_card_desc; ?>
                                                            <?php } ?>
                                                        </div>
                                                    <?php } ?>
                                                </div>
                                            </div>
                                        <?php } ?>
                                        <?php if (!empty($modelAgentPageContent->six_block_second_card_image) || !empty($modelAgentPageContent->six_block_second_card_title) || !empty($modelAgentPageContent->six_block_second_card_desc)) { ?>
                                            <div class="col-md-6">
                                                <div class="d-flex gap-5 rounded-4 bg-primary-5p p-6 bg-primary-1000">
                                                    <?php if (!empty($modelAgentPageContent->six_block_second_card_image)) { ?>
                                                        <div class="flex-shrink-0">
                                                            <img src="<?= $modelAgentPageContent->getSixBlockSecondCardImage() ?>" alt="image" class="img-fluid card-image-size">
                                                        </div>
                                                    <?php } ?>
                                                    <?php if (!empty($modelAgentPageContent->six_block_second_card_title) || !empty($modelAgentPageContent->six_block_second_card_desc)) { ?>
                                                        <div class="flex-grow-1 text-break">
                                                            <?php if (!empty($modelAgentPageContent->six_block_second_card_title)) { ?>
                                                                <h5><?= $modelAgentPageContent->six_block_second_card_title; ?></h5>
                                                            <?php } ?>
                                                            <?php if (!empty($modelAgentPageContent->six_block_second_card_desc)) { ?>
                                                                <?= $modelAgentPageContent->six_block_second_card_desc; ?>
                                                            <?php } ?>
                                                        </div>
                                                    <?php } ?>
                                                </div>
                                            </div>
                                        <?php } ?>
                                        <?php if (!empty($modelAgentPageContent->six_block_third_card_image) || !empty($modelAgentPageContent->six_block_third_card_title) || !empty($modelAgentPageContent->six_block_third_card_desc)) { ?>
                                            <div class="col-md-6">
                                                <div class="d-flex gap-5 rounded-4 bg-primary-5p p-6 bg-primary-1000">
                                                    <?php if (!empty($modelAgentPageContent->six_block_third_card_image)) { ?>
                                                        <div class="flex-shrink-0">
                                                            <img src="<?= $modelAgentPageContent->getSixBlockThirdCardImage() ?>" alt="image" class="img-fluid card-image-size">
                                                        </div>
                                                    <?php } ?>
                                                    <?php if (!empty($modelAgentPageContent->six_block_third_card_title) || !empty($modelAgentPageContent->six_block_third_card_desc)) { ?>
                                                        <div class="flex-grow-1 text-break">
                                                            <?php if (!empty($modelAgentPageContent->six_block_third_card_title)) { ?>
                                                                <h5><?= $modelAgentPageContent->six_block_third_card_title; ?></h5>
                                                            <?php } ?>
                                                            <?php if (!empty($modelAgentPageContent->six_block_third_card_desc)) { ?>
                                                                <?= $modelAgentPageContent->six_block_third_card_desc; ?>
                                                            <?php } ?>
                                                        </div>
                                                    <?php } ?>
                                                </div>
                                            </div>
                                        <?php } ?>
                                        <?php if (!empty($modelAgentPageContent->six_block_four_card_image) || !empty($modelAgentPageContent->six_block_four_card_title) || !empty($modelAgentPageContent->six_block_four_card_desc)) { ?>
                                            <div class="col-md-6">
                                                <div class="d-flex gap-5 rounded-4 bg-primary-5p p-6 bg-primary-1000">
                                                    <?php if (!empty($modelAgentPageContent->six_block_four_card_image)) { ?>
                                                        <div class="flex-shrink-0">
                                                            <img src="<?= $modelAgentPageContent->getSixBlockFourCardImage() ?>" alt="image" class="img-fluid card-image-size">
                                                        </div>
                                                    <?php } ?>
                                                    <?php if (!empty($modelAgentPageContent->six_block_four_card_title) || !empty($modelAgentPageContent->six_block_four_card_desc)) { ?>
                                                        <div class="flex-grow-1 text-break">
                                                            <?php if (!empty($modelAgentPageContent->six_block_four_card_title)) { ?>
                                                                <h5><?= $modelAgentPageContent->six_block_four_card_title; ?></h5>
                                                            <?php } ?>
                                                            <?php if (!empty($modelAgentPageContent->six_block_four_card_desc)) { ?>
                                                                <?= $modelAgentPageContent->six_block_four_card_desc; ?>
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
                <?php if (!empty($modelAgentPageContent->six_block_image)) { ?>
                    <span class="benefit-section-main-image"><img src="<?= $modelAgentPageContent->getSixBlockMainImage() ?>" alt="six-block-image"></span>
                <?php } ?>
            </div>
        </section>
    <?php } ?>
  <!-- /Benefit Section -->
  <!-- FAQ Section  -->
    <?php if (!empty($modelAgentPageContent->seven_block_title_with_arrow) || !empty($modelAgentPageContent->seven_block_main_title) ||
    !empty($modelAgentPageContent->seven_block_main_desc) || !empty($dataProvider->getModels())
    ) { ?>
        <div class="section-space faq-section">
            <img src="<?= Yii::getAlias('@web') ?>/img/agent/faq-el-1.png" alt="image" class="img-fluid faq-section__el faq-section__el-1">
            <img src="<?= Yii::getAlias('@web') ?>/img/agent/faq-el-2.png" alt="image" class="img-fluid faq-section__el faq-section__el-2">
            <?php if (!empty($modelAgentPageContent->seven_block_title_with_arrow) || !empty($modelAgentPageContent->seven_block_main_title) || !empty($modelAgentPageContent->seven_block_main_desc)) { ?>
                <div class="section-space--sm-bottom">
                    <div class="container">
                        <div class="row justify-content-center">
                            <div class="col-lg-8 col-xxl-6">
                                <div class="text-center">
                                    <?php if (!empty($modelAgentPageContent->seven_block_title_with_arrow)) { ?>
                                        <span class="d-inline-flex align-items-center bg-primary-50 gap-4 rounded-pill py-1 ps-1 pe-5">
                                    <span
                                            class="w-9 h-9 rounded-circle d-grid place-content-center bg-primary-300 clr-neutral-0 flex-shrink-0">
                                      <span class="material-symbols-outlined mat-icon fw-200"> arrow_right_alt </span>
                                    </span>
                                    <span class="h5 lh-1 m-0 clr-primary-400 fw-semibold"><?= $modelAgentPageContent->seven_block_title_with_arrow; ?></span>
                                  </span>
                                    <?php } ?>
                                    <?php if (!empty($modelAgentPageContent->seven_block_main_title)) { ?>
                                        <h2 class="mt-4 mb-6"><?= $modelAgentPageContent->seven_block_main_title; ?></h2>
                                    <?php } ?>
                                    <?php if (!empty($modelAgentPageContent->seven_block_main_desc)) { ?>
                                        <div class="mb-0"><?= $modelAgentPageContent->seven_block_main_desc; ?></div>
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
                                    <?php if ($model->category == 5) { ?>
                                        <div class="accordion-item">
                                            <h2 class="accordion-header">
                                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                                                        data-bs-target="#collapseTwo<?= $key ?>" aria-expanded="false" aria-controls="collapseTwo<?= $key ?>"> <?= $model->title ?> </button>
                                            </h2>
                                            <div id="collapseTwo<?= $key ?>" class="accordion-collapse collapse" data-bs-parent="#accordionExample">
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

<script>

if (document.querySelector('.chose__navigate')) {
  const btn2 = document.querySelector('.popup__form_chose .form_toggle .form_toggle-item #fid-2');
  const block = document.querySelector('.chose__block_user');
  const block2 = document.querySelector('.chose__block_agent');

    // Simulate a button click
    if (btn2) {
        btn2.click();
        block2.style.display = 'block';
        block.style.display = 'none';
    }
}

</script>

<style>
  .d-none {
    top: initial;
    left: 0;
  }
  .section-space .accordion-header {
      margin: 0;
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
    .cta-section::before {
      background-image: none;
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