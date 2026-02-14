<?php

use common\models\RoomTypePlacement;
use common\models\Tour;
use partners\frontend\assets\widget\CommonAssets;
use partners\frontend\assets\widget\pages\tour\ViewAssets;
use frontend\models\form\TourForm;
use yii\web\View;
use common\helpers\CurrencyHelper;
use yii\helpers\Html;

/* @var $tour Tour */
/* @var $this View */
/* @var $tourImages array */
/* @var $touristCount int */
/* @var $typeRoom int */
/* @var $roomTypePlacement RoomTypePlacement */

CommonAssets::register($this);
ViewAssets::register($this);

$modelTourForm = new TourForm(['types_room' => $roomTypePlacement->id]);
$modelTourForm->setTour($tour);
?>

<div class="bg-primary-5p widget-page-tour-view">
    <div class="bg-primary-5p">
        <?php if (!empty($tour->tourCore->img) || $tourImages['gallery']) { ?>
            <div class="py-4" style="padding-top: 100px !important;">
                <div class="container-fluid">
                    <div class="row g-4">
                        <div class="col-xl-4">
                            <div class="row g-4">
                                <?php if (!empty($tourImages['gallery'][0])) { ?>
                                    <div class="col-sm-6 col-xl-12">
                                        <img src="<?= $tourImages['gallery'][0] ?>" alt="image" class="img-fluid w-100 rounded-3">
                                    </div>
                                <?php } else { ?>
                                    <div class="col-sm-6 col-xl-12">
                                        <img src="<?= $tourImages['main'] ?>" alt="image" class="img-fluid w-100 rounded-3">
                                    </div>
                                <?php } ?>

                                <?php if (!empty($tourImages['gallery'][1])) { ?>
                                    <div class="col-sm-6 col-xl-12">
                                        <img src="<?= $tourImages['gallery'][1] ?>" alt="image" class="img-fluid w-100 rounded-3">
                                    </div>
                                <?php } else { ?>
                                    <div class="col-sm-6 col-xl-12">
                                        <img src="<?= $tourImages['main'] ?>" alt="image" class="img-fluid w-100 rounded-3">
                                    </div>
                                <?php } ?>
                            </div>
                        </div>
                        <?php if (!empty($tour->tourCore->img)) { ?>
                            <div class="col-md-6 col-xl-4">
                                <img src="<?= $tourImages['main'] ?>" alt="image" class="img-fluid w-100 h-100 object-fit-cover rounded-3">
                            </div>
                        <?php } else { ?>
                            <div class="col-md-6 col-xl-4">
                                <img src="<?= $tourImages['gallery'][0] ?>" alt="image" class="img-fluid w-100 h-100 object-fit-cover rounded-3">
                            </div>
                        <?php } ?>
                        <div class="col-md-6 col-xl-4">
                            <div class="row g-4">
                                <?php if (!empty($tourImages['gallery'][2])) { ?>
                                    <div class="col-sm-6 col-xl-12">
                                        <img src="<?= $tourImages['gallery'][2] ?>" alt="image" class="img-fluid w-100 rounded-3">
                                    </div>
                                <?php } else { ?>
                                    <div class="col-sm-6 col-xl-12">
                                        <img src="<?= $tourImages['main'] ?>" alt="image" class="img-fluid w-100 rounded-3">
                                    </div>
                                <?php } ?>

                                <?php if (!empty($tourImages['gallery'][3])) { ?>
                                    <div class="col-sm-6 col-xl-12">
                                        <img src="<?= $tourImages['gallery'][3] ?>" alt="image" class="img-fluid w-100 rounded-3">
                                    </div>
                                <?php } else { ?>
                                    <div class="col-sm-6 col-xl-12">
                                        <img src="<?= $tourImages['main'] ?>" alt="image" class="img-fluid w-100 rounded-3">
                                    </div>
                                <?php } ?>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        <?php } ?>
        <div class="container widget-page-tour-index-content">
            <div class="row">
                <div class="col-xl-8">
                    <div class="section-space--sm">
                        <div class="bg-neutral-0 rounded-4 py-8 px-5">
                            <div class="p-6 bg-primary-3p rounded-4 border border-neutral-40 mb-10">
                                <div class="d-flex align-items-center justify-content-between flex-wrap gap-3 mb-8">
                                    <h2 class="m-0">
                                        <?= $tour->tourCore->title ?>
                                    </h2>
                                </div>
                                <ul class="list list-row flex-wrap align-items-center list-divider-dot gap-4 gap-md-0">
                                    <li>
                                        <div class="d-flex align-items-center gap-2">
                                            <?php foreach ($tour->tourCore->tourCoreCountryTo as $tourCoreCountryTo) { ?>
                                                <span class="material-symbols-outlined mat-icon clr-secondary-400"> distance </span>
                                                <p class="mb-0">
                                                    <?= $tourCoreCountryTo->country->title ?>
                                                </p>
                                            <?php } ?>
                                        </div>
                                    </li>
                                    <li>
                                        <p class="mb-0">
                                            Ночей: <span class="clr-primary-300"> <?= $tour->tourCore->number_of_nights ?> </span>
                                        </p>
                                    </li>
                                </ul>
                            </div>

                            <div class="p-6 bg-primary-3p rounded-4 border border-neutral-40 mb-10">
                                <p class="mb-5 clr-neutral-500">
                                    <?= $tour->tourCore->desc ?>
                                </p>
                            </div>

                            <div class="bg-primary-3p view-table rounded-4 border border-neutral-40 mb-10">
                                <h4 class="p-6 mb-5">Проживание</h4>
                                <table>
                                    <thead>
                                        <tr>
                                            <th scope="col">Гостиница</th>
                                            <th scope="col">Город</th>
                                            <th scope="col">Номер</th>
                                            <th scope="col">Размещение</th>
                                            <th scope="col">Питание</th>
                                            <th scope="col">Период проживания</th>
                                            <th scope="col">Пометка</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php foreach ($tour->tourAccommodation as $tourAccommodation) { ?>
                                            <tr>
                                                <td data-label="Гостиница"><?= $tourAccommodation->name ?></td>
                                                <td data-label="Город"><?= $tourAccommodation->city ?></td>
                                                <td data-label="Номер"><?= $tourAccommodation->type_of_room ?></td>
                                                <td data-label="Размещение"><?= $tourAccommodation->accommodation ?></td>
                                                <td data-label="Питание"><?= $tourAccommodation->meal ?></td>
                                                <td data-label="Период проживания"><?= $tourAccommodation->check_in ?>--<?= $tourAccommodation->check_out ?></td>
                                                <td data-label="Пометка"><?= $tourAccommodation->note ?></td>
                                            </tr>
                                        <?php } ?>
                                    </tbody>
                                </table>
                            </div>
                            <div class="bg-primary-3p rounded-4 border border-neutral-40 mb-10 view-table">
                                <h4 class="p-6 mb-5">Перелет</h4>
                                <table>
                                    <thead>
                                        <tr>
                                            <th scope="col" rowspan="2">Рейс</th>
                                            <th scope="col" rowspan="2">Время пути</th>
                                            <th scope="col" colspan="2" class="flight__table-column right-border">Город</th>
                                            <th scope="col" colspan="2" class="flight__table-column right-border">Время</th>
                                            <th scope="col" rowspan="2">Название авиакомании</th>
                                            <th scope="col" rowspan="2">Класс</th>
                                            <th scope="col" rowspan="2">Багаж</th>
                                        </tr>
                                        <tr>
                                            <th>Вылета</th>
                                            <th class="right-border">Прибытия</th>
                                            <th>Вылета</th>
                                            <th class="right-border">Прибытия</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php foreach ($tour->tourAirline as $key => $tourAirline) { ?>
                                            <tr>
                                                <td data-label="Рейс">
                                                    <?php if ($key == 0) { ?>
                                                        <span class="span-trip">
                                                            <svg width="23" height="14" viewBox="0 0 23 14" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                                <path d="M9.74592 13.069L11.5797 12.5777C11.6697 12.5536 11.7465 12.4947 11.7931 12.4139L15.0763 6.72725L22.2707 4.79953C22.4582 4.74926 22.5695 4.55647 22.5193 4.36895C22.497 4.2861 21.9448 2.33021 19.3108 1.63698C19.2517 1.62136 19.1895 1.62152 19.1304 1.63736L13.4119 3.16961L8.55467 0.321115C8.47349 0.273497 8.37666 0.260424 8.28579 0.284773L6.14641 0.858017C6.03062 0.889045 5.93858 0.976964 5.9023 1.09122C5.86601 1.20547 5.89053 1.33036 5.96719 1.42251L8.51413 4.48197L4.60118 5.53044L3.17718 4.7083C3.09642 4.66173 3.00044 4.64909 2.91039 4.67322L1.07663 5.16457C0.966202 5.19416 0.877092 5.27562 0.83764 5.38293C0.798187 5.49024 0.813404 5.61006 0.878416 5.70409L3.55303 9.57338C3.63745 9.69554 3.78965 9.7515 3.93316 9.71305L9.57452 8.20145L9.30396 12.7084C9.29727 12.8212 9.34509 12.9304 9.43267 13.0019C9.52024 13.0733 9.63677 13.0983 9.74592 13.069Z" fill="#2575BF"/>
                                                            </svg>
                                                        </span>
                                                    <?php } else { ?>
                                                        <span class="span-trip">
                                                            <svg width="23" height="14" viewBox="0 0 23 14" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                                <path d="M13.093 13.069L11.2592 12.5777C11.1691 12.5536 11.0923 12.4947 11.0458 12.4139L7.76255 6.72725L0.568208 4.79953C0.380623 4.74926 0.269371 4.55647 0.319616 4.36895C0.341818 4.2861 0.894066 2.33021 3.52806 1.63698C3.58713 1.62136 3.6494 1.62152 3.70848 1.63736L9.42693 3.16961L14.2842 0.321115C14.3654 0.273497 14.4622 0.260424 14.5531 0.284773L16.6925 0.858017C16.8083 0.889045 16.9003 0.976964 16.9366 1.09122C16.9729 1.20547 16.9483 1.33036 16.8717 1.42251L14.3247 4.48197L18.2377 5.53044L19.6617 4.7083C19.7424 4.66173 19.8384 4.64909 19.9285 4.67322L21.7622 5.16457C21.8727 5.19416 21.9618 5.27562 22.0012 5.38293C22.0407 5.49024 22.0255 5.61006 21.9605 5.70409L19.2858 9.57338C19.2014 9.69554 19.0492 9.7515 18.9057 9.71305L13.2643 8.20145L13.5349 12.7084C13.5416 12.8212 13.4938 12.9304 13.4062 13.0019C13.3186 13.0733 13.2021 13.0983 13.093 13.069Z" fill="#2575BF"/>
                                                            </svg>
                                                        </span>
                                                    <?php } ?>
                                                    <?= $tourAirline->flight_name ?>
                                                </td>
                                                <td data-label="Время пути"><?= $tourAirline->time_of_travel ?></td>
                                                <td data-label="Город вылета"><?= $tourAirline->cityFrom->title ?></td>
                                                <td data-label="Город прилета"><?= $tourAirline->cityTo->title ?></td>
                                                <td data-label="Время вылета"><?= str_replace(' ', '<br>', $tourAirline->time_departure) ?></td>
                                                <td data-label="Время прибытия"><?= str_replace(' ', '<br>', $tourAirline->time_arrival) ?></td>
                                                <td data-label="Название авиакомании"><?= $tourAirline->company_name ?></td>
                                                <td data-label="Класс" style="text-transform: capitalize;"><?= $tourAirline->class ?></td>
                                                <td data-label="Багаж">
                                                    <span class="span-luggage">
                                                        <svg width="23" height="23" viewBox="0 0 23 23" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                            <path d="M17.877 6.90942H17.8137V19.2395H17.877C18.6257 19.2394 19.3437 18.942 19.8732 18.4125C20.4026 17.883 20.7 17.165 20.7 16.4162V9.73267C20.7 8.98394 20.4026 8.26587 19.8732 7.73642C19.3437 7.20696 18.6257 6.90948 17.877 6.90942Z" fill="#2575BF"/>
                                                            <path d="M5.18632 6.90942H5.12307C4.37434 6.90948 3.65629 7.20696 3.12688 7.73642C2.59747 8.26587 2.30005 8.98394 2.30005 9.73267V16.4162C2.30005 17.165 2.59747 17.883 3.12688 18.4125C3.65629 18.942 4.37434 19.2394 5.12307 19.2395H5.18632V6.90942Z" fill="#2575BF"/>
                                                            <path d="M15.6415 7.7625C15.5207 7.76247 15.403 7.72442 15.3051 7.65374C15.2072 7.58306 15.134 7.48335 15.0959 7.36874C14.6065 5.89858 13.3415 4.9105 11.9479 4.9105H11.0523C10.1659 4.9105 9.32935 5.29667 8.69662 5.99771C8.34131 6.39565 8.07161 6.8624 7.90427 7.36897C7.85608 7.51366 7.75239 7.63328 7.616 7.70152C7.47961 7.76976 7.32171 7.78102 7.17701 7.73283C7.03232 7.68464 6.9127 7.58094 6.84446 7.44456C6.77623 7.30817 6.76496 7.15026 6.81315 7.00557C7.03111 6.34853 7.38166 5.74324 7.84309 5.22721C8.69685 4.28145 9.8365 3.7605 11.0525 3.7605H11.9481C12.899 3.7605 13.8084 4.0802 14.578 4.6851C15.3195 5.26792 15.8761 6.07039 16.188 7.00557C16.2168 7.09201 16.2247 7.18407 16.2109 7.27416C16.1972 7.36425 16.1622 7.44978 16.109 7.52371C16.0557 7.59763 15.9856 7.65784 15.9045 7.69935C15.8233 7.74087 15.7335 7.76251 15.6424 7.7625H15.6415Z" fill="#2575BF"/>
                                                            <path d="M5.64624 6.90942V19.2395H17.3532V6.90942H5.64624ZM10.6832 15.4578L8.55712 13.3317L9.56544 12.3234L10.6832 13.441L13.4338 10.6911L14.4421 11.6994L10.6832 15.4578Z" fill="#2575BF"/>
                                                        </svg>
                                                    </span>
                                                    <?= $tourAirline->weight ?> kg
                                                </td>
                                            </tr>
                                        <?php } ?>
                                    </tbody>
                                </table>
                            </div>
                            <div class="bg-primary-3p rounded-4 border border-neutral-40 mb-10 view-table">
                                <h4 class="mb-5 p-6">Трансфер</h4>
                                <table>
                                    <thead>
                                        <tr>
                                            <th scope="col">Отправление</th>
                                            <th scope="col">Прибытие</th>
                                            <th scope="col">Время и дата</th>
                                            <th scope="col">Номер рейса</th>
                                            <th scope="col">Трансфер</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php foreach ($tour->tourTransport as $tourTransport) { ?>
                                            <tr>
                                                <td data-label="Отправление"><?= $tourTransport->from ?></td>
                                                <td data-label="Прибытие"><?= $tourTransport->to ?></td>
                                                <td data-label="Время и дата">
                                                    <?php $parts = explode(' ', $tourTransport->date_time) ?>
                                                    <?= $parts[0] ?><br>
                                                    <?= $parts[1] ?>
                                                </td>
                                                <td data-label="Номер рейса"><?= $tourTransport->flight_number ?></td>
                                                <td data-label="Трансфер"><?= $tourTransport->bus ?></td>
                                            </tr>
                                        <?php } ?>
                                    </tbody>
                                </table>
                            </div>

                            <div class="p-6 bg-primary-3p rounded-4 border border-neutral-40 mb-10">
                                <h4 class="mb-6">Программа тура</h4>
                                <ul class="list gap-6 itinerary-list">
                                    <?php foreach ($tour->tourCore->tourCoreProgram as $kye => $tourCoreProgram) { ?>
                                        <li>
                                            <div class="d-flex flex-column flex-md-row gap-6 gap-md-10 itinerary-card">
                                                <div class="d-grid place-content-center w-26 h-26 rounded-circle bg-primary-300 clr-neutral-0 itinerary-card__number flex-shrink-0">
                                                    <div class="text-center">
                                                        <p class="fs-18 mb-0"> День </p>
                                                        <h2 class="mb-0 clr-neutral-0"> <?= sprintf('%02d', $key) ?> </h2>
                                                    </div>
                                                </div>
                                                <div class="itinerary-card__content flex-grow-1 rounded-4 bg-neutral-0 box-shadow p-6">
                                                    <h5><?= $tourCoreProgram->title ?></h5>
                                                    <div class="hr-dashed my-6"></div>
                                                    <div class="d-flex flex-column flex-lg-row align-items-md-center gap-5">
                                                        <div class="flex-grow-1">
                                                            <p class="mb-0 clr-neutral-500 fs-16"><?= $tourCoreProgram->desc ?></p>
                                                        </div>
                                                    </div>
                                                    <div class="hr-dashed my-6"></div>
                                                </div>
                                            </div>
                                        </li>
                                    <?php } ?>
                                </ul>
                            </div>
                            <div class="p-6 bg-primary-3p rounded-4 border border-neutral-40 mb-10">
                                <h4 class="mb-0">Условия тура</h4>
                                <div class="hr-dashed my-5"></div>
                                <ul class="list gap-4 mb-10">
                                    <li>
                                        <div class="d-flex align-items-center gap-2">
                                            <?= $tour->tourCore->condition ?>
                                        </div>
                                    </li>
                                </ul>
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
                                    <h3 class="mb-0">
                                        <?php $price = CurrencyHelper::convertToCurrentCurrency($modelTourForm->getPrice()); ?>
                                        <?= str_replace('USD', '$', $price) ?>
                                    </h3>
                                </div>
                                <span class="material-symbols-outlined mat-icon"> info </span>
                            </div>
                            <div class="list-group about-tab mb-7">
                            </div>
                            <div class="d-flex align-items-center justify-content-between mb-4">
                                <p class="mb-0 clr-neutral-500"> Заезд </p>
                                <p class="mb-0 fw-medium">
                                    <?= Yii::$app->formatter->asDate($tour->start_date, 'php:d.m.y') ?>
                                    <?= '/' ?>
                                    <?= date('H:i', strtotime($tour->start_time)) ?>
                                </p>
                            </div>
                            <div class="d-flex align-items-center justify-content-between mb-4">
                                <p class="mb-0 clr-neutral-500"> Размещение </p>
                                <p class="mb-0 fw-medium">
                                    <?= $roomTypePlacement->name ?>
                                </p>
                            </div>
                            <div class="d-flex align-items-center justify-content-between mb-4">
                                <p class="mb-0 clr-neutral-500"> Транспорт</p>
                                <p class="mb-0 fw-medium">
                                    <?= $tour->tourCore->transfer->title ?>
                                </p>
                            </div>
                            <div class="d-flex align-items-center justify-content-between mb-4">
                                <p class="mb-0 clr-neutral-500"> Ночей</p>
                                <p class="mb-0 fw-medium">
                                    <?= $tour->tourCore->number_of_nights ?>
                                </p>
                            </div>
                            <div class="d-flex align-items-center justify-content-between mb-4">
                                <p class="mb-0 clr-neutral-500"> Пакет</p>
                                <p class="mb-0 fw-medium">
                                    <?= $tour->tourCore->package->name ?>
                                </p>
                            </div>

                            <?php if ($tour->tourCore->is_flight) { ?>
                                <div class="d-flex align-items-center justify-content-between mb-4">
                                    <p class="mb-0 clr-neutral-500"> <b>С перелетом <?= $tour->tourCore->is_flight ?></b></p>
                                </div>
                            <?php } ?>

                            <div class="hr-dashed my-4"></div>
                            <div class="btn-tour-checkout  btn link d-inline-flex align-items-center gap-2 py-3 px-6 rounded-pill bg-primary-300 clr-neutral-0 :bg-primary-400 :clr-neutral-0 fw-medium w-100 justify-content-center mb-6""
                                 data-id="<?= $tour->id ?>"
                            >
                                <span class="d-inline-block"> Забронировать </span>

                                <?= Html::hiddenInput('type_room', $roomTypePlacement->id, ['data-title' => $roomTypePlacement->name]) ?>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

