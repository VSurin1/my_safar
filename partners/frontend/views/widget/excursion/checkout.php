<?php

use common\models\Excursion;
use partners\frontend\assets\widget\CommonAssets;
use partners\frontend\assets\widget\pages\excursion\CheckoutAssets;
use yii\web\View;

/* @var $excursion Excursion */
/* @var $this View */

CommonAssets::register($this);
CheckoutAssets::register($this);
?>

<div class="section-space--sm bg-primary-5p">
    <div class="container">
        <div class="row">
            <div class="col-lg-8">
                <div class="section-space--sm-bottom pb-lg-0">
                    <div class="bg-neutral-0 rounded-4 p-6 mb-6">
                        <h3 class="mb-0"> Ваш заказ </h3>
                        <div class="hr-dashed my-6"></div>
                        <div class="row g-4 g-md-3 mb-8">
                            <div class="col-md-4">
                                <div class="border border-neutral-40 rounded-4 bg-primary-3p py-4 px-4 px-xxl-8">
                                    <div class="d-flex align-items-center justify-content-between gap-3 mb-1">
                                        <span class="clr-neutral-400 d-inline-block fs-14"> Дата </span>
                                        <span class="material-symbols-outlined mat-icon clr-neutral-500"> edit_square </span>
                                    </div>
                                    <p class="mb-0 fs-18 fw-medium"> <?= date('d.m.Y', strtotime(Yii::$app->request->get('date'))) ?>
                                    </p>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="border border-neutral-40 rounded-4 bg-primary-3p py-4 px-8">
                                    <div class="d-flex align-items-center justify-content-between gap-3 mb-1">
                                        <span class="clr-neutral-400 d-inline-block fs-14"> Город </span>
                                        <span class="material-symbols-outlined mat-icon clr-neutral-500"> edit_square </span>
                                    </div>
                                    <p class="mb-0 fs-18 fw-medium"> <?= $excursion->getCity() ?></p>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="border border-neutral-40 rounded-4 bg-primary-3p py-4 px-8">
                                    <div class="d-flex align-items-center justify-content-between gap-3 mb-1">
                                        <span class="clr-neutral-400 d-inline-block fs-14"> Скидка </span>
                                        <span class="material-symbols-outlined mat-icon clr-neutral-500"> edit_square </span>
                                    </div>
                                    <p class="mb-0 fs-18 fw-medium"> <?= $excursion->discount ?>% </p>
                                </div>
                            </div>
                        </div>
                        <div class="property-card property-card--row align-items-center">
                            <div class="property-card__head">
                                <div class="property-card__img">
                                    <img src="<?= $excursion->getImageLink() ?>" alt="image" class="img-fluid w-100">
                                </div>
                            </div>
                            <div class="property-card__content">
                                <div class="property-card__body">
                                    <div class="d-flex justify-content-between mb-2">
                                        <div class="link d-block flex-grow-1 clr-neutral-700 :clr-primary-300 fs-20 fw-medium"> Экскурсия
                                            в <?= $excursion->getCity() ?> </div>
                                    </div>
                                    <ul class="list list-row row g-3">
                                        <li class="col-6">
                                            <div class="d-flex align-items-center gap-2">
                                                <span class="material-symbols-rounded mat-icon fw-200 clr-secondary-500"> alarm_on </span>
                                                <span class="d-block fs-14"> <?= $excursion->time ?> часов </span>
                                            </div>
                                        </li>
                                        <li class="col-6">
                                            <div class="d-flex align-items-center gap-2">
                                                <span class="material-symbols-rounded mat-icon fw-200 clr-secondary-500"> group </span>
                                                <span class="d-block fs-14"> от <?= $excursion->child ?> лет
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
                                          <b>Гид:</b> <?= $excursion->guide_name ?>
                                      </span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="bg-neutral-0 rounded-4 p-6 mb-6">
                        <div class="row g-4">
                            <div class="col-md-6">
                                <input type="number"
                                       class="formInputExcursionOrderCount form-control bg-primary-3p border border-neutral-40 rounded-pill py-3 px-5"
                                       placeholder="Количество учасников" value="1">
                            </div>
                            <div class="col-md-6">
                                <input type="email"
                                       class="formInputExcursionOrderFio form-control bg-primary-3p border border-neutral-40 rounded-pill py-3 px-5"
                                       placeholder="ФИО">
                            </div>
                            <div class="col-md-6">
                                <input type="text"
                                       class="formInputExcursionOrderEmail form-control bg-primary-3p border border-neutral-40 rounded-pill py-3 px-5"
                                       placeholder="Почта">
                            </div>
                            <div class="col-md-6">
                                <input type="number"
                                       class="formInputExcursionOrderPhone form-control bg-primary-3p border border-neutral-40 rounded-pill py-3 px-5"
                                       placeholder="Телефон">
                            </div>
                        </div>

                        <input type="hidden" value="<?= $excursion->id ?>" class="formInputExcursionOrderExcursionId">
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
                                <h3 class="mb-0"> $50</h3>
                            </div>
                            <span class="material-symbols-outlined mat-icon"> info </span>
                        </div>
                        <div class="list-group about-tab mb-7">
                        </div>
                        <div class="d-flex align-items-center justify-content-between mb-4">
                            <p class="mb-0 clr-neutral-500"> Скидка </p>
                            <p class="mb-0 fw-medium"> 5% </p>
                        </div>
                        <div class="d-flex align-items-center justify-content-between mb-4">
                            <p class="mb-0 clr-neutral-500"> Индивидуальная экскурсия</p>
                        </div>
                        <div class="hr-dashed my-4"></div>
                        <div
                           class="btnExcursionOrder btn link d-inline-flex align-items-center gap-2 py-3 px-6 rounded-pill bg-primary-300 clr-neutral-0 :bg-primary-400 :clr-neutral-0 fw-medium w-100 justify-content-center mb-6"
                        >
                            <span class="d-inline-block"> Забронировать </span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>