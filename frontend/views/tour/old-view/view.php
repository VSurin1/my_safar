<?php

//use frontend\assets\template_first\TourViewAsset;
use frontend\assets\tour\TourViewAsset;
use common\models\TourCore;
use yii\helpers\Html;
use frontend\widgets\BuyButton;

/* @var $modelTourCore TourCore*/

TourViewAsset::register($this);
$this->title = $modelTourCore->title;
?>

<?php $counterImage = count($modelTourCore->tourCoreGallery); ?>

<section class="insidePageTour">
    <div class="page">
        <div class="page__body">
            <div class="bg-primary-5p">
                <div class="py-4">
                    <div class="container-fluid">
                        <?php if (!empty($modelTourCore->tourCoreGallery)) { ?>
                            <?php if ($counterImage < 5) { ?>

                            <?php } else { ?>
                                <div class="row g-4">
                                    <div class="col-xl-4">
                                        <div class="row g-4">
                                            <?php foreach ([0, 1] as $index): ?>
                                                <div class="col-sm-6 col-xl-12">
                                                    <a href="<?= $modelTourCore->tourCoreGallery[$index]->getImgLink() ?>" class="link property-gallery">
                                                        <img src="<?= $modelTourCore->tourCoreGallery[$index]->getImgLink() ?>" alt="image" class="img-fluid w-100 rounded-3">
                                                    </a>
                                                </div>
                                            <?php endforeach; ?>
                                        </div>
                                    </div>
                                    <div class="col-md-6 col-xl-4">
                                        <a href="<?= $modelTourCore->tourCoreGallery[2]->getImgLink() ?>" class="link d-block property-gallery h-100">
                                            <img src="<?= $modelTourCore->tourCoreGallery[2]->getImgLink() ?>" alt="image" class="img-fluid w-100 h-100 object-fit-cover rounded-3">
                                        </a>
                                    </div>
                                    <div class="col-md-6 col-xl-4">
                                        <div class="row g-4">
                                            <div class="col-12">
                                                <a href="<?= $modelTourCore->tourCoreGallery[3]->getImgLink() ?>" class="link property-gallery">
                                                    <img src="<?= $modelTourCore->tourCoreGallery[3]->getImgLink() ?>" alt="image" class="img-fluid w-100 rounded-3">
                                                </a>
                                            </div>
                                            <?php foreach ($modelTourCore->tourCoreGallery as $index => $galleryItem): ?>
                                                <?php if ($index == 4): ?>
                                                    <div class="col-sm-6 col-xl-12">
                                                        <a href="<?= $galleryItem->getImgLink() ?>" class="link property-gallery">
                                                            <img src="<?= $galleryItem->getImgLink() ?>" alt="image" class="img-fluid w-100 rounded-3">
                                                        </a>
                                                    </div>
                                                <?php endif; ?>
                                                <?php if ($index > 4): ?>
                                                    <div class="col-sm-6 col-xl-12 d-none">
                                                        <a href="<?= $galleryItem->getImgLink() ?>" class="link property-gallery">
                                                            <img src="<?= $galleryItem->getImgLink() ?>" alt="image" class="img-fluid w-100 rounded-3">
                                                        </a>
                                                    </div>
                                                <?php endif; ?>
                                            <?php endforeach; ?>
                                        </div>
                                    </div>
                                </div>
                            <?php } ?>
                        <?php } ?>
                    </div>
                </div>
                <div class="container">
                    <div class="row">
                        <div class="col-xl-12">
                            <div class="section-space--sm">
                                <div class="bg-neutral-0 rounded-4 py-8 px-5">
                                    <div class="p-6 bg-primary-3p rounded-4 border border-neutral-40 mb-10">
                                        <div class="d-flex align-items-center justify-content-between flex-wrap gap-3 mb-8">
                                            <h2 class="m-0"> <?= $modelTourCore->title ?> </h2>
                                            <?= BuyButton::widget([
                                                'basketItem' => $tourBaskets[0],
                                                'link' => true,
                                            ]) ?>
                                        </div>
                                        <ul class="list list-row flex-wrap align-items-center list-divider-dot gap-4 gap-md-0">
                                            <li>
                                                <p class="mb-0"><?= Yii::t('app', 'Ночей') ?>: <span class="clr-primary-300"> <?= $modelTourCore->number_of_nights ?>
                      </span>
                                                </p>
                                            </li>
                                        </ul>
                                    </div>
                                    <?php if (!empty($modelTourCore->desc)) { ?>
                                        <?php
                                        preg_match('/<strong>(.*?)<\/strong>/s', $modelTourCore->desc, $match);
                                        $heading = $match[0];
                                        $first_paragraph = array($heading);
                                        $other_text = str_replace($first_paragraph, "", $modelTourCore->desc);
                                        ?>
                                        <div class="p-6 bg-primary-3p rounded-4 border border-neutral-40 mb-10">
                                            <h4 class="mb-5"> <?= $heading ?></h4>
                                            <p class="mb-5 clr-neutral-500"><?= $other_text ?></p>
                                        </div>
                                    <?php } ?>

                                    <div class="p-6 bg-primary-3p rounded-4 border border-neutral-40 mb-10">
                                        <div class="col-xl-12 mb-6">
                                            <div class="row">
                                                <div class="col-xl-6"><h4> <?= Yii::t('app', 'Программа тура') ?> </h4></div>
                                                <div class="col-xl-6 text-end">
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
                                                                    <h2 class="mb-0 clr-neutral-0">0<?= $counter ?> </h2>
                                                                <?php } else { ?>
                                                                    <h2 class="mb-0 clr-neutral-0"> <?= $counter ?> </h2>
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
                                    <div id="list-terms" class="p-6 bg-primary-3p rounded-4 border border-neutral-40 mb-10">
                                        <h4 class="mb-0"><?= Yii::t('app', 'Условия тура') ?> </h4>
                                        <div class="hr-dashed my-5"></div>
                                        <?php if (!empty($modelTourCore->condition)) { ?>
                                            <?= $modelTourCore->condition ?>
                                        <?php } ?>
                                    </div>
                                    <?= BuyButton::widget([
                                        'basketItem' => $tourBaskets[0],
                                        'link' => true,
                                    ]) ?>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
</section>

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
</style>