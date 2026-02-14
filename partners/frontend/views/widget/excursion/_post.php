<?php

use common\models\Excursion;

/* @var $model Excursion */
?>

<div class="property-card property-card--row align-items-center">
    <div class="property-card__head">
        <div class="property-card__img">
            <img src="<?= $model->getImageLink() ?>" alt="image" class="img-fluid w-100">
        </div>
        <div class="listing-card__content">
            <div class="d-flex align-items-center justify-content-between">
                <?php if ($model->discount) { ?>
                    <span class="d-inline-block py-2 px-5 rounded-pill bg-secondary-200 clr-neutral-900 fs-14">
                        скидка <b><?= $model->discount ?>%</b>
                    </span>
                <?php } ?>

                <?php if ($model->getCategories($model->category)) { ?>
                    <span class="d-inline-block py-2 px-5 rounded-pill bg-tertiary-300 clr-neutral-900 fs-14">
                        <?= $model->getCategories($model->category) ?>
                    </span>
                <?php } ?>
            </div>
        </div>
    </div>
    <div class="property-card__content">
        <div class="property-card__body">
            <div class="d-flex justify-content-between mb-2">
                <div class="link d-block flex-grow-1 clr-neutral-700 :clr-primary-300 fs-20 fw-medium">
                    <?= $model->title ?>
                </div>
            </div>
            <ul class="list list-row row g-3">
                <li class="col-6">
                    <div class="d-flex align-items-center gap-2">
                        <span class="material-symbols-rounded mat-icon fw-200 clr-secondary-500"> alarm_on </span>
                        <span class="d-block fs-14"> Длительность - <?= $model->time ?> часа </span>
                    </div>
                </li>
                <li class="col-6">
                    <div class="d-flex align-items-center gap-2">
                        <span class="material-symbols-rounded mat-icon fw-200 clr-secondary-500"> group </span>
                        <span class="d-block fs-14">
                            Дети- от <?= $model->child ?> лет
                        </span>
                    </div>
                </li>
            </ul>
        </div>
        <div class="property-card__body py-0">
            <div class="hr-dashed"></div>
        </div>
        <div class="property-card__body">
            <div class="d-flex flex-wrap justify-content-between align-items-center">
                <span class="d-block fs-20 fw-medium clr-primary-300">
                    от $<?= $model->price ?>
                    <span class="d-inline-block clr-neutral-500 fs-16 fw-normal"> /место </span>
                </span>
                <div class="btn-excursion-show-detail btn btn-outline-primary py-2 px-6 rounded-pill d-inline-flex align-items-center gap-1 fw-semibold"
                     data-id="<?= $model->id ?>"
                >
                    Подробнее
                </div>
            </div>
        </div>
    </div>
</div>