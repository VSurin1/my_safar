<?php

use common\models\Excursion;
use common\models\excursion\ExcursionGallery;
use partners\frontend\assets\widget\CommonAssets;
use partners\frontend\assets\widget\pages\excursion\ViewAssets;
use yii\web\View;

/* @var $excursion Excursion */
/* @var $gallery ExcursionGallery */
/* @var $this View */

CommonAssets::register($this);
ViewAssets::register($this);
?>

<div class="bg-primary-5p widget-view-page">
    <div class="py-4">
        <div class="container-fluid">
            <div class="row g-4">
                <div class="col-xl-4">
                    <div class="row g-4">
                        <?php foreach ($gallery as $key => $item): ?>
                            <?php if ($key > 1 ) { continue; } ?>

                            <div class="col-sm-6 col-xl-12">
                                <div class="link property-gallery">
                                    <img src="<?= $item->getImgLink() ?>" alt="image" class="img-fluid w-100 rounded-3">
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>
                <?php if (!empty($gallery[2])) { ?>
                    <div class="col-md-6 col-xl-4">
                        <div class="link d-block property-gallery h-100">
                            <img src="<?= $gallery[2]->getImgLink() ?>" alt="image" class="img-fluid w-100 h-100 object-fit-cover rounded-3">
                        </div>
                    </div>
                <?php } ?>
                <div class="col-md-6 col-xl-4">
                    <div class="row g-4">
                        <?php foreach ($gallery as $key => $item): ?>
                            <?php if ($key <= 1 ) { continue; } ?>
                            <div class="col-sm-6 col-xl-12">
                                <div class="link property-gallery">
                                    <img src="<?= $item->getImgLink() ?>" alt="image" class="img-fluid w-100 rounded-3">
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="container">
        <div class="row">
            <div class="col-xl-8">
                <div class="section-space--sm">
                    <div class="bg-neutral-0 rounded-4 py-8 px-5">
                        <div class="p-6 bg-primary-3p rounded-4 border border-neutral-40 mb-10">
                            <div class="d-flex align-items-center justify-content-between flex-wrap gap-3 mb-8">
                                <h2 class="m-0"> <?= $excursion->title ?> </h2>
                            </div>
                            <ul class="list list-row flex-wrap align-items-center list-divider-dot gap-4 gap-md-0">
                                <li>
                                    <div class="d-flex align-items-center gap-2">
                                        <span class="material-symbols-outlined mat-icon clr-secondary-400"> distance </span>
                                        <p class="mb-0"><b> Как проходит:</b> <?= $excursion->action ?>
                                        </p>
                                    </div>
                                </li>
                                <li>
                                    <p class="mb-0">
                                        <b>Гид:</b>
                                        <span class="clr-primary-300"><?= $excursion->guide_name ?></span>
                                    </p>
                                </li>
                            </ul>
                            <div class="hr-dashed my-8"></div>
                            <div class="row g-4">
                                <div class="col-md-4 col-lg-4">
                                    <ul class="list gap-4">
                                        <li>
                                            <div class="d-flex align-items-center gap-2">
                                                <div class="w-6 h-6 d-grid place-content-center rounded-circle flex-shrink-0 bg-primary-50">
                                                    <span class="material-symbols-outlined mat-icon fs-20 clr-primary-300"> check </span>
                                                </div>
                                                <span class="d-inline-block"> <b>Длительность:</b> <?= $excursion->time ?> часов </span>
                                            </div>
                                        </li>
                                    </ul>
                                </div>
                                <div class="col-md-4 col-lg-4">
                                    <ul class="list gap-4">
                                        <li>
                                            <div class="d-flex align-items-center gap-2">
                                                <div class="w-6 h-6 d-grid place-content-center rounded-circle flex-shrink-0 bg-primary-50">
                                                    <span class="material-symbols-outlined mat-icon fs-20 clr-primary-300"> check </span>
                                                </div>
                                                <span class="d-inline-block">
                                                    <b>Дети:</b> от <?= $excursion->child ?> лет
                                                </span>
                                            </div>
                                        </li>
                                    </ul>
                                </div>
                                <div class="col-md-4 col-lg-4">
                                    <ul class="list gap-4">
                                        <li>
                                            <div class="d-flex align-items-center gap-2">
                                                <div class="w-6 h-6 d-grid place-content-center rounded-circle flex-shrink-0 bg-primary-50">
                                                    <span class="material-symbols-outlined mat-icon fs-20 clr-primary-300"> check </span>
                                                </div>
                                                <span class="d-inline-block"> Гарантия лучшей цены </span>
                                            </div>
                                        </li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                        <div class="p-6 bg-primary-3p rounded-4 border border-neutral-40 mb-10">
                            <h4 class="mb-5"> Описание </h4>
                            <p class="mb-5 clr-neutral-500">
                                <?= $excursion->short_description ?>
                            </p>
                        </div>
                        <div class="p-6 bg-primary-3p rounded-4 border border-neutral-40 mb-10">
                            <?= $excursion->description ?>
                        </div>
                        <div class="p-6 bg-primary-3p rounded-4 border border-neutral-40 mb-10">
                            <h4 class="mb-5"> Организационные детали</h4>
                            <p class="mb-5 clr-neutral-500">
                                <?= $excursion->organizational_details ?>
                            </p>
                        </div>
                        <div class="p-6 bg-primary-3p rounded-4 border border-neutral-40 mb-10">
                            <h4 class="mb-5"> Место встречи
                            </h4>
                            <p class="mb-5 clr-neutral-500"><?= $excursion->meeting_place ?></p>
                        </div>

                        <input type="hidden" value="<?= $excursion->id ?>" id="excursion_id">
                        <div class="calendar p-6 mb-10" id="calendar_days">Calendar</div>



                        <div class="p-6 bg-primary-3p rounded-4 border border-neutral-40 mb-10">
                            <h4 class="mb-5"> <?= $excursion->guide_name ?> — гид в <?= $excursion->getCity() ?> </h4>
                            <div class="d-flex flex-column flex-lg-row align-items-md-center gap-5">
                                <dvi class="link d-block flex-shrink-0 w-100 w-lg-auto">
                                    <img src="<?= $excursion->getGuideAvatarLink() ?>" alt="image"
                                         class="img-fluid rounded-4 w-100 object-fit-cover">
                                </dvi>
                                <div class="flex-grow-1">
                                    <p class="mb-0 clr-neutral-500 fs-16"> <?= $excursion->guide_description ?></p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-xl-4">
                <div class="section-space--sm">
                    <div class="bg-neutral-0 rounded-4 py-8 px-6">
                        <p class="mb-3 fs-18 fw-medium"> Цена </p>
                        <div class="d-flex align-items-start gap-2 mb-6">
                            <div class="d-flex gap-3 align-items-center">
                                <span class="material-symbols-outlined mat-icon"> sell </span>
                                <p class="mb-0"> от </p>
                                <h3 class="mb-0 widget-page-view-excursion-price"> $<?= $excursion->price ?></h3>
                            </div>
                            <span class="material-symbols-outlined mat-icon"> info </span>
                        </div>
                        <div class="list-group about-tab mb-7">
                        </div>
                        <div class="d-flex align-items-center justify-content-between mb-4">
                            <p class="mb-0 clr-neutral-500"> Скидка </p>
                            <p class="mb-0 fw-medium"> <?= $excursion->discount ?>% </p>
                        </div>
                        <div class="d-flex align-items-center justify-content-between mb-4">
                            <p class="mb-0 clr-neutral-500"> Индивидуальная экскурсия</p>
                        </div>
                        <div class="hr-dashed my-4"></div>
                        <a href="#calendar_days" class="link d-inline-flex align-items-center gap-2 py-3 px-6 rounded-pill bg-primary-300 clr-neutral-0 :bg-primary-400 :clr-neutral-0 fw-medium w-100 justify-content-center mb-6" style="cursor: pointer">
                            <span class="d-inline-block"> Забронировать </span>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <input type="hidden" value="<?= $excursion->id ?>" id="excursion_id">
</div>