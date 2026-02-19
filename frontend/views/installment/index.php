<?php

use common\models\modules\ModuleSettings;
use common\models\SeoPages;
use frontend\assets\tour\TourViewAsset;

TourViewAsset::register($this);

/* @var $this yii\web\View */
/* @var $searchModel backend\models\search\FaqSearch */
/* @var $dataProvider yii\data\ActiveDataProvider */
/* @var $modelSeoContentWithInstallmentPage SeoPages */

if ($modelSeoContentWithInstallmentPage->page_title) {
    $this->title = $modelSeoContentWithInstallmentPage->page_title;
}
$keys = ['first_financing_period', 'first_percentage', 'second_financing_period', 'second_percentage', 'third_financing_period', 'third_percentage'];

$valuesForKeys = ModuleSettings::getValuesByKeys(1, $keys);

$keysForRangeInput = ['first_financing_period', 'second_financing_period', 'third_financing_period'];
$valuesForRangeInput = ModuleSettings::getValuesByKeys(1, $keysForRangeInput);

$numericValues = array_filter($valuesForRangeInput, function ($value) {
    return is_numeric($value);
});
$numericValues = array_map('floatval', $numericValues);

if (!empty($numericValues)) {
    $largestNumberForRangeInput = max($numericValues);
    $smallestNumberForRangeInput = min($numericValues);
} else {
    $largestNumberForRangeInput = $smallestNumberForRangeInput = null;
}
?>

<section class="section-space bg-primary-3p position-relative z-1 bg-primary-1000">
    <img src="<?= Yii::getAlias('@web') ?>/img/site-widget/about-el-1.png" alt="image"
        class="img-fluid about-img-el about-img-el--1">
    <img src="<?= Yii::getAlias('@web') ?>/img/site-widget/about-el-2.png" alt="image"
        class="img-fluid about-img-el about-img-el--2">
    <div class="container">
        <div class="row justify-content-xl-between">
            <div class="col-lg-6 col-xl-5">
                <?php if (!empty($modelPageContent[0]->first_block_image)) { ?>
                    <div class="position-relative text-center section-space--sm-bottom pb-lg-0">
                        <img src="<?= $modelPageContent[0]->getFirstBlockImage() ?>" alt="Рассрочка" class="img-fluid"
                            style=" border-radius: 25px; ">
                    </div>
                <?php } ?>
            </div>
            <div class="col-md-10 col-lg-6 mx-auto me-lg-0">
                <?php if (!empty($modelPageContent[0]->first_title_with_arrow)) { ?>
                    <span class="d-inline-flex align-items-center bg-primary-50 gap-4 rounded-pill py-1 ps-1 pe-5">
                        <span
                            class="w-9 h-9 rounded-circle d-grid place-content-center bg-primary-300 clr-neutral-0 flex-shrink-0">
                            <span class="material-symbols-outlined mat-icon fw-200"> arrow_right_alt </span>
                        </span>
                        <span class="h5 lh-1 m-0 clr-primary-400 fw-semibold">
                            <?= $modelPageContent[0]->first_title_with_arrow; ?>
                        </span>
                    </span>
                <?php } ?>
                <?php if (!empty($modelPageContent[0]->title_first_block)) { ?>
                    <h2 class="mt-4 mb-10">
                        <?= $modelPageContent[0]->title_first_block; ?>
                    </h2>
                <?php } ?>
                <?php if (!empty($modelPageContent[0]->name_first_tab) || !empty($modelPageContent[0]->name_second_tab) || !empty($modelPageContent[0]->name_three_tab)) { ?>
                    <div class="list-group about-tab mb-7">
                        <?php if (!empty($modelPageContent[0]->name_first_tab)) { ?>
                            <a class="list-group-item active" data-bs-toggle="list" href="#list-residential">
                                <?= $modelPageContent[0]->name_first_tab; ?>
                            </a>
                        <?php } ?>
                        <?php if (!empty($modelPageContent[0]->name_second_tab)) { ?>
                            <a class="list-group-item" data-bs-toggle="list" href="#list-aprtments">
                                <?= $modelPageContent[0]->name_second_tab; ?>
                            </a>
                        <?php } ?>
                        <?php if (!empty($modelPageContent[0]->name_three_tab)) { ?>
                            <a class="list-group-item" data-bs-toggle="list" href="#list-commercial">
                                <?= $modelPageContent[0]->name_three_tab; ?>
                            </a>
                        <?php } ?>
                    </div>
                <?php } ?>
                <div class="tab-content mb-8">
                    <div class="tab-pane fade show active" id="list-residential">
                        <p class="mb-0">
                            <?php if (!empty($modelPageContent[0]->text_first_tab)) {
                                echo $modelPageContent[0]->text_first_tab;
                            } else { ?>
                                <?= Yii::t('app', 'Рассрочка - это форма оплаты товаров или услуг, при которой покупатель может расплатиться за них частями в течение определенного периода времени, вместо одного полного платежа при покупке.Для оформления рассрочки ознакомьтесь с условиями.') ?>
                            <?php } ?>
                        </p>
                    </div>
                    <div class="tab-pane fade" id="list-aprtments">
                        <p class="mb-0">
                            <?php if (!empty($modelPageContent[0]->text_second_tab)) {
                                echo $modelPageContent[0]->text_second_tab;
                            } else { ?>
                                <?= Yii::t('app', 'Общество с ограниченной ответственность "Микрокредитная компания "ИслаМиКо Финанс". Микрофинансовая организация, работающая по исламским принципам финансирования.') ?>
                            <?php } ?>
                        </p>
                    </div>
                    <div class="tab-pane fade" id="list-commercial">
                        <p class="mb-0">
                            <?php if (!empty($modelPageContent[0]->text_three_tab)) {
                                echo $modelPageContent[0]->text_three_tab;
                            } else { ?>
                                <?= Yii::t('app', 'Иджара — это вид исламского лизингового контракта, включающего арендодателя и арендатора, где арендодатель передает право пользования определенным имуществом арендатору на определенное время в обмен на некоторый периодический арендный платеж, где арендатор сохраняет за собой право владением имуществом и несет юридическую ответственность за все риски.') ?>
                            <?php } ?>
                        </p>
                    </div>
                </div>
                <?php if (!empty($modelPageContent[0]->first_item_after_tabs) || !empty($modelPageContent[0]->second_item_after_tabs) || !empty($modelPageContent[0]->three_item_after_tabs)) { ?>
                    <ul class="list list-row flex-wrap about-list mb-10" style="flex-direction: column;">
                        <?php if (!empty($modelPageContent[0]->first_item_after_tabs)) { ?>
                            <li>
                                <div class="d-flex align-items-center gap-2">
                                    <span class="material-symbols-outlined mat-icon clr-primary-300"> library_add_check </span>
                                    <p class="mb-0">
                                        <?= $modelPageContent[0]->first_item_after_tabs; ?>
                                    </p>
                                </div>
                            </li>
                        <?php } ?>
                        <?php if (!empty($modelPageContent[0]->second_item_after_tabs)) { ?>
                            <li>
                                <div class="d-flex align-items-center gap-2">
                                    <span class="material-symbols-outlined mat-icon clr-secondary-300"> library_add_check
                                    </span>
                                    <p class="mb-0">
                                        <?= $modelPageContent[0]->second_item_after_tabs; ?>
                                    </p>
                                </div>
                            </li>
                        <?php } ?>
                        <?php if (!empty($modelPageContent[0]->three_item_after_tabs)) { ?>
                            <li>
                                <div class="d-flex align-items-center gap-2">
                                    <span class="material-symbols-outlined mat-icon clr-tertiary-300"> library_add_check </span>
                                    <p class="mb-0">
                                        <?= $modelPageContent[0]->three_item_after_tabs; ?>
                                    </p>
                                </div>
                            </li>
                        <?php } ?>
                    </ul>
                <?php } ?>
                <div class="d-flex flex-wrap align-items-center gap-4 gap-md-10">
                    <div class="d-flex align-items-center gap-2 gap-md-4 flex-wrap">
                        <a href="/installment/order/"
                            class="link d-inline-flex align-items-center gap-2 py-3 px-6 rounded-pill bg-primary-300 clr-neutral-0 :bg-primary-400 :clr-neutral-0 fw-medium">
                            <span class="d-inline-block"><?= Yii::t('app', 'Воспользоваться рассрочкой') ?></span>
                            <span class="material-symbols-outlined mat-icon fw-200"> trending_flat </span>
                        </a>

                        <?php if (!empty($modelPageContent[0]->title_consultation) || !empty($modelPageContent[0]->number_consultation)) { ?>
                            <div
                                class="d-grid place-content-center w-12 h-12 rounded-circle bg-primary-50 clr-primary-300 flex-shrink-0">
                                <span class="material-symbols-outlined mat-icon icon-headset-mic"> </span>
                            </div>
                            <div class="flex-grow text-advice">
                                <?php if (!empty($modelPageContent[0]->title_consultation)) { ?>
                                    <p class="mb-1">
                                        <?= $modelPageContent[0]->title_consultation; ?>
                                    </p>
                                <?php } ?>
                                <?php if (!empty($modelPageContent[0]->number_consultation)) { ?>
                                    <p class="mb-0 fs-18 fw-medium">
                                        <?= $modelPageContent[0]->number_consultation; ?>
                                    </p>
                                <?php } ?>
                            </div>
                        <?php } ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="section-space pb-0 explore-property-section">
    <img src="<?= Yii::getAlias('@web') ?>/img/site-widget/explore-el-1.png" alt="image"
        class="img-fluid explore-property-section__el explore-property-section__el-1">
    <img src="<?= Yii::getAlias('@web') ?>/img/site-widget/explore-el-2.png" alt="image"
        class="img-fluid explore-property-section__el explore-property-section__el-2">
    <img src="<?= Yii::getAlias('@web') ?>/img/site-widget/explore-el-3.png" alt="image"
        class="img-fluid explore-property-section__el explore-property-section__el-3">
    <div class="section-space--sm-bottom" style="padding-bottom: 30px;">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-md-8 col-lg-7 col-xl-6">
                    <div class="text-center">
                        <?php if (!empty($modelPageContent[0]->second_title_with_arrow)) { ?>
                            <span class="d-inline-flex align-items-center bg-primary-50 gap-4 rounded-pill py-1 ps-1 pe-5">
                                <span
                                    class="w-9 h-9 rounded-circle d-grid place-content-center bg-primary-300 clr-neutral-0 flex-shrink-0">
                                    <span class="material-symbols-outlined mat-icon fw-200"> arrow_right_alt </span>
                                </span>
                                <span class="h5 lh-1 m-0 clr-primary-400 fw-semibold">
                                    <?= $modelPageContent[0]->second_title_with_arrow; ?>
                                </span>
                            </span>
                        <?php } ?>
                        <?php if (!empty($modelPageContent[0]->title_second_block)) { ?>
                            <h2 class="mt-4 mb-6">
                                <?= $modelPageContent[0]->title_second_block; ?>
                            </h2>
                        <?php } ?>
                        <?php if (!empty($modelPageContent[0]->description_second_block)) { ?>
                            <p class="mb-0">
                                <?= $modelPageContent[0]->description_second_block; ?>
                            </p>
                        <?php } ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <?php if (!empty($valuesForKeys)) { ?>
        <div class="explore-property-section__content1">
            <div class="container">
                <div class="row">
                    <div class="col-12">
                        <div
                            class="property-showcase bg-neutral-0 rounded-4 overflow-hidden position-relative z-1 bg-primary-1000">
                            <div class="calculator">
                                <div class="calculator__union">
                                    <div class="calculator__block">
                                        <div class="calculator__box">
                                            <span><?= Yii::t('app', 'Услуга') ?></span>
                                            <div class="field"><?= Yii::t('app', 'Рассрочка') ?></div>
                                        </div>
                                        <div class="calculator__box">
                                            <span><?= Yii::t('app', 'Валюта') ?></span>
                                            <div class="field">UZS</div>
                                        </div>
                                        <div class="calculator__box">
                                            <span><?= Yii::t('app', 'Сумма финансирования') ?></span>
                                            <input type="number" value='10000'
                                                placeholder='<?= Yii::t('app', 'Введите сумму') ?>' class='value-price'>
                                            <div
                                                style="font-size: 11px; font-weight: 300; margin-top: 2px; margin-left: 3px;">
                                                <?= Yii::t('app', 'Укажите сумму в') ?>
                                                "UZS"
                                            </div>
                                        </div>
                                    </div>
                                    <div class="calculator__block calculator__block_second">
                                        <div class="calculator__box">
                                            <div class="calculator__box_union">
                                                <div class="calculator__box_block">
                                                    <span><?= Yii::t('app', 'Срок финансирования') ?>:</span>
                                                    <div id="output"></div>
                                                </div>
                                                <div class="calculator__box_block">
                                                    <span><?= Yii::t('app', 'Наценка') ?>:</span>
                                                    <div id="output-2"><span>11%</span></div>
                                                </div>
                                                <div class="calculator__box_block">
                                                    <span><?= Yii::t('app', 'Сумма наценки') ?>:</span>
                                                    <div id="output-3"><span><span class="markup_amount">130</span>
                                                            UZS</span></div>
                                                </div>
                                            </div>
                                            <span><?= Yii::t('app', 'Срок финансирования') ?></span>
                                            <div class="slidecontainer">
                                                <input type="range" min="<?= $smallestNumberForRangeInput; ?>"
                                                    max="<?= $largestNumberForRangeInput; ?>"
                                                    value="<?= $smallestNumberForRangeInput; ?>" class="slider" id="myRange"
                                                    step="3" list="tickmarks">
                                                <datalist id="tickmarks">
                                                    <option><?= $valuesForKeys['first_financing_period'] ?></option>
                                                    <option><?= $valuesForKeys['second_financing_period'] ?></option>
                                                    <option><?= $valuesForKeys['third_financing_period'] ?></option>
                                                </datalist>
                                                <span
                                                    class="calculator__information"><?= Yii::t('app', 'Двигайте ползунок') ?></span>
                                            </div>
                                        </div>
                                        <div class="calculator__box">
                                            <span><?= Yii::t('app', 'Ежемесячный платеж составит') ?>:</span>
                                            <div class="calculator__full-price"><span class='result'></span> UZS</div>
                                        </div>
                                    </div>
                                </div>
                                <?php if (!empty($modelPageContent[0]->second_block_image)) { ?>
                                    <div class="calculator__after-image">
                                        <img src="<?= $modelPageContent[0]->getSecondBlockImage() ?>" alt="calculator-image">
                                    </div>
                                <?php } ?>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    <?php } ?>
</section>
<div class="section-space faq-section">
    <img src="<?= Yii::getAlias('@web') ?>/img/site-widget/faq-el-1.png" alt="image"
        class="img-fluid faq-section__el faq-section__el-1">
    <img src="<?= Yii::getAlias('@web') ?>/img/site-widget/faq-el-2.png" alt="image"
        class="img-fluid faq-section__el faq-section__el-2">
    <div class="section-space--sm-bottom">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-8 col-xxl-6">
                    <div class="text-center">
                        <?php if (!empty($modelPageContent[0]->three_title_with_arrow)) { ?>
                            <span class="d-inline-flex align-items-center bg-primary-50 gap-4 rounded-pill py-1 ps-1 pe-5">
                                <span
                                    class="w-9 h-9 rounded-circle d-grid place-content-center bg-primary-300 clr-neutral-0 flex-shrink-0">
                                    <span class="material-symbols-outlined mat-icon fw-200"> arrow_right_alt </span>
                                </span>
                                <span class="h5 lh-1 m-0 clr-primary-400 fw-semibold">
                                    <?= $modelPageContent[0]->three_title_with_arrow; ?>
                                </span>
                            </span>
                        <?php } ?>
                        <?php if (!empty($modelPageContent[0]->title_three_block)) { ?>
                            <h2 class="mt-4 mb-6">
                                <?= $modelPageContent[0]->title_three_block; ?>
                            </h2>
                        <?php } ?>
                        <?php if (!empty($modelPageContent[0]->description_three_block)) { ?>
                            <p class="mb-0">
                                <?= $modelPageContent[0]->description_three_block; ?>
                            </p>
                        <?php } ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-10 col-lg-8">
                <div class="accordion accordion--separated accordion--secondary" id="accordionExample">
                    <?php foreach ($dataProvider->getModels() as $key => $model) { ?>
                        <?php if ($model->category == 8) { ?>
                            <div class="accordion-item">
                                <h2 class="accordion-header">
                                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                                        data-bs-target="#collapseTwo<?= $key ?>" aria-expanded="false"
                                        aria-controls="collapseTwo<?= $key ?>"> <?= $model->title ?> </button>
                                </h2>
                                <div id="collapseTwo<?= $key ?>" class="accordion-collapse collapse"
                                    data-bs-parent="#accordionExample">
                                    <div class="accordion-body"> <?= $model->desc ?> </div>
                                </div>
                            </div>
                        <?php } ?>
                    <?php } ?>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    .d-none {
        top: initial;
        left: 0;
    }

    .section-space .accordion-header {
        margin: 0;
    }

    @media (max-width: 1440px) {
        .link {
            width: 100%;
            margin: 0 10vw 0 0;
            justify-content: center;
        }

        .text-advice {
            width: 65%;
        }
    }
</style>

<script>
    var settingsInstallment = <?= json_encode($valuesForKeys); ?>;
</script>