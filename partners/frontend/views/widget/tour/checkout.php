<?php

use common\helpers\CurrencyHelper;
use common\models\RoomTypePlacement;
use common\models\Tour;
use partners\frontend\assets\widget\CommonAssets;
use partners\frontend\assets\widget\pages\tour\CheckoutAssets;
use frontend\models\form\TourForm;
use yii\web\View;

/* @var $tour Tour */
/* @var $this View */
/* @var $linkImageDir string */
/* @var $touristCount int */
/* @var $typeRoom int */
/* @var $roomTypePlacement RoomTypePlacement */

CommonAssets::register($this);
CheckoutAssets::register($this);

$modelTourForm = new TourForm(['types_room' => $roomTypePlacement->id]);
$modelTourForm->setTour($tour);
?>

<div class="bg-primary-5p widget-page-tour-view">
    <div class="container">
        <div class="row">
            <div class="col-xl-8">
                <div class="section-space--sm">
                    <div class="bg-neutral-0 rounded-4 py-8 px-5">
                        <div class="p-6 bg-primary-3p rounded-4 border border-neutral-40 mb-10">
                            <div class="d-flex align-items-center justify-content-between gap-4 mb-10">
                                <h2 class="mb-0 d-flex align-items-center flex-wrap gap-4 clr-neutral-700">
                                    <span>
                                        <?= $tour->tourCore->title ?>
                                        <b>
                                            <?=
                                            $tour->tourCore->is_flight === $tour->tourCore::IS_FLIGHT
                                                ? '(c перелетом)'
                                                : '(без перелета)'
                                            ?>
                                        </b>
                                    </span>
                                </h2>
                                <span class="d-inline-block clr-neutral-600">
                                    <b>Заезд:</b> <br>

                                    <?= date('d.m.y', strtotime($tour->startDate)) ?>
                                    <?= date('H:i', strtotime($tour->start_time)) ?>
                                </span>
                            </div>
                        </div>
                        <div class="p-6 bg-primary-3p rounded-4 border border-neutral-40 mb-10">
                            <div class="d-md-flex justify-content-between">
                                <div>
                                    <h6 class="mb-4"> Размещение:</h6>
                                    <ul class="list list-disc gap-3 mb-8">
                                        <li>
                                            <?= $roomTypePlacement->name ?>
                                        </li>
                                    </ul>
                                </div>
                                <div>
                                    <h6 class="mb-4"> Транспорт:</h6>
                                    <ul class="list list-disc gap-3 mb-8">
                                        <li>
                                            <?= $tour->tourCore->transfer->title ?>
                                        </li>
                                    </ul>
                                </div>
                                <div>
                                    <h6 class="mb-4"> Ночей:</h6>
                                    <ul class="list list-disc gap-3 mb-8">
                                        <li>
                                            <?= $tour->tourCore->number_of_nights ?>
                                        </li>
                                    </ul>
                                </div>
                                <div>
                                    <h6 class="mb-4"> Пакет:</h6>
                                    <ul class="list list-disc gap-3 mb-8">
                                        <li>
                                            <?= $tour->tourCore->package->name ?>
                                        </li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                        <form class="widgetFormTouristsOrder">
                            <?php for ($i = 0; $i < $touristCount; $i++) { ?>
                                <?= $this->render('_form-tourist', ['number' => $i]) ?>
                            <?php } ?>
                        </form>
                        <div class="p-6 bg-primary-3p rounded-4 border border-neutral-40 mb-10">
                            <h4 class="mb-0"> Заказчик </h4>
                            <div class="hr-dashed my-5"></div>
                            <form class="widgetFormCustomerOrder row g-3">
                                <div class="col-md-6">
                                    <label class="d-block fw-medium clr-neutral-700 fs-18 mb-3">Имя</label>
                                    <input name="OrderCustomer[full_name]" class="widget--customer_name form-control form-control-lg fs-16 py-3 px-5 rounded-pill" type="text"
                                           placeholder="Указать">
                                </div>
                                <div class="col-md-6">
                                    <label class="d-block fw-medium clr-neutral-700 fs-18 mb-3">Фамилия</label>
                                    <input class="widget--customer_last_name form-control form-control-lg fs-16 py-3 px-5 rounded-pill" type="text"
                                           placeholder="Указать">
                                </div>
                                <div class="col-md-6">
                                    <label class="d-block fw-medium clr-neutral-700 fs-18 mb-3">Email</label>
                                    <input name="OrderCustomer[email]" class="widget--customer_email form-control form-control-lg fs-16 py-3 px-5 rounded-pill" type="email"
                                           placeholder="Указать">
                                </div>
                                <div class="col-md-6">
                                    <label class="d-block fw-medium clr-neutral-700 fs-18 mb-3">Номер телефона</label>
                                    <input name="OrderCustomer[phone]" class="widget--customer_phone form-control form-control-lg fs-16 py-3 px-5 rounded-pill" type="number"
                                           placeholder="Указать">
                                </div>

                                <input type="hidden" name="InfoTour[tour_core_id]" value="<?= $tour->tourCore->id ?>">
                                <input type="hidden" name="InfoTour[tour_id]" value="<?= $tour->id ?>">
                                <input type="hidden" name="InfoTour[tour_id]" value="<?= $tour->id ?>">
                            </form>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-xl-4">
                <div class="section-space--sm">
                    <div class="bg-neutral-0 rounded-4 py-8 px-6">
                        <p class="mb-3 fs-18 fw-medium"> Заказ </p>
                        <div class="d-flex align-items-start gap-2 mb-6">
                            <div class="d-flex gap-3 align-items-center">
                                <span class="material-symbols-outlined mat-icon"> sell </span>
                                <h3 class="mb-0">
                                    <?php $price = CurrencyHelper::convertToCurrentCurrency($modelTourForm->getPrice()); ?>
                                    <?= str_replace('USD', '$', $price) ?>
                                </h3>
                            </div>
                            <span class="material-symbols-outlined mat-icon"> info </span>
                        </div>
                        <div class="tab-content mb-8">
                            <div class="d-flex align-items-center justify-content-between mb-4">
                                <p class="mb-0 clr-neutral-500"> Количество туров: </p>
                                <p class="mb-0 fw-medium"> 1 </p>
                            </div>
                            <div
                                class="btn-widget-page-tour-view-order btn link d-inline-flex align-items-center gap-2 py-3 px-6 rounded-pill bg-primary-300 clr-neutral-0 :bg-primary-400 :clr-neutral-0 fw-medium w-100 justify-content-center mb-6">
                                <span class="d-inline-block">Забронировать </span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

