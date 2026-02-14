<?php

use common\models\Tour;
use common\models\RoomTypePlacement;
use frontend\models\form\TourForm;
use partners\frontend\models\search\TourSearch;
use common\helpers\CurrencyHelper;
use frontend\helpers\Words;
use yii\helpers\ArrayHelper;

/* @var $dataProvider ArrayDataProvider */
/* @var $model Tour */
/* @var $linkImageDir string */
/* @var $searchModel TourSearch */
/* @var $allTemperatureMekka array */
/* @var $allTemperatureMedina array */

$roomTypePlacement = RoomTypePlacement::getPackagesForDropdown();
$modelTourForm = new TourForm(['types_room' => $searchModel->types_room]);
$modelTourForm->setTour($model);
?>

<div class="col-12 mb-5 old__design-card">
    <div class="flight-card d-md-flex bg-neutral-0 border border-neutral-40 rounded-4">
        <div class="flight-card__body d-flex flex-column gap-6 px-4 px-sm-6 py-6 flex-grow-1">
            <div class="flight-card__schedule d-md-flex gap-6">
                <div class="d-flex flex-column gap-3 gap-md-7 text-center text-md-start flex-grow-1">
                    <div
                        class="d-grid place-content-center w-15 h-15 rounded-circle bg-neutral-0 box-shadow mx-auto ms-md-0">
                        <img src="<?= $model->tourCore->getTourLogoLink() ?>" alt="image" class="img-fluid object-fit-contain"
                             style=" border-radius: 50%; ">
                    </div>
                </div>
                <div class="d-flex flex-md-column justify-content-between gap-2 my-6 my-md-0 flex-grow-1">
                    <h4 class="mb-0"><?= $model->tourCore->fromCountry->title ?></h4>
                    <span class="d-block clr-primary-300">
                        <?= !empty($model->tourAirline[0]->time_departure) ? date('d.m.Y', strtotime($model->tourAirline[0]->time_departure)) : '' ?>
                    </span>
                    <span class="d-block clr-neutral-700">
                        <?= !empty($model->tourAirline[0]->time_departure) ? date('H:i', strtotime($model->tourAirline[0]->time_departure)) : '' ?>
                    </span>
                </div>
                <div class="d-flex flex-column gap-2 text-center flex-grow-1">
                    <div class="d-grid place-content-center w-12 h-12 box-shadow rounded-circle mx-auto">
                        <div class="d-grid place-content-center w-10 h-10 bg-primary-50 clr-primary-300 rounded-circle">
                            <span class="material-symbols-outlined mat-icon"> flight_takeoff </span>
                        </div>
                    </div>
                    <span class="d-block fw-medium"> </span>
                </div>
                <div class="d-flex flex-md-column justify-content-between gap-2 my-6 my-md-0 flex-grow-1">
                    <h4 class="mb-0"> Саудовская Аравия</h4>
                    <span class="d-block clr-primary-300">
                        <?= !empty(end($model->tourAirline)->time_arrival) ? date('d.m.Y', strtotime(end($model->tourAirline)->time_arrival)) : '' ?>
                    </span>
                    <span class="d-block clr-neutral-700">
                        <?= !empty(end($model->tourAirline)->time_arrival) ? date('H:i', strtotime(end($model->tourAirline)->time_arrival)) : '' ?>
                    </span>
                </div>
            </div>
            <div class="flight-card__info">
                <p class="mb-0"> <?= $model->tourCore->title ?>
                    <b>
                        <?=
                            $model->tourCore->is_flight === $model->tourCore::IS_FLIGHT
                                ? '(c перелетом)'
                                : '(без перелета)'
                        ?>
                    </b>
                </p>
            </div>
            <div class="flight-card__price d-md-flex justify-content-between">
                <p class="mb-0" style="min-width: 120px;">
                    <b>Заезд: </b> <br>
                    <span class="clr-primary-700"><?= $model->startDate ?> <?= $model->start_time ?></span>
                </p>
                <p class="mb-0" style="min-width: 120px;"> <b>Размещение:</b><br>
                    <span class="clr-primary-700"><?= Yii::$app->request->post('tour_type') ?></span>
                </p>
                <p class="mb-0" style="min-width: 120px;">
                    <b>Транспорт:</b> <br>
                    <span class="clr-primary-700"><?= $model->tourCore->transfer->title ?></span>
                </p>
            </div>
            <div class="flight-card__price d-md-flex justify-content-between">
                <p class="mb-0" style="min-width: 120px;">
                    <b>Ночей:</b> <br>
                    <span class="clr-primary-700"><?= $model->tourCore->number_of_nights ?></span>
                </p>
                <p class="mb-0" style="min-width: 120px;">
                    <b>Пакет:</b> <br>
                    <span class="clr-primary-700"><?= $model->tourCore->package->name ?></span>
                </p>
                <p class="mb-0" style="min-width: 120px;">
                    <b>Лидер групы:</b> <br>
                    <span class="clr-primary-700"><?= $model->guide->leader_group ?? null ?></span>
                </p>
            </div>
        </div>
        <div class="flight-card__footer d-md-flex flex-column justify-content-center bg-primary-5p px-4 px-sm-6 py-6 text-center text-md-start">
            <?php if ($modelTourForm->originPrice != $modelTourForm->price) { ?>
                <p class="clr-neutral-200 text-decoration-line-through"><?= $modelTourForm->originPriceFormat ?></p>
            <?php } ?>
            <div class="d-flex align-items-center justify-content-center justify-content-md-start gap-2 mb-6">
                <h2 class="mb-0 clr-neutral-700 price">
                    <?php $price = CurrencyHelper::convertToCurrentCurrency($modelTourForm->getPrice()); ?>
                    <?= str_replace('USD', '$', $price) ?>
                </h2>
            </div>
            <div
               class="btn-tour-show-detail btn btn-outline-primary py-3 px-6 rounded-pill d-inline-flex align-items-center gap-1 fw-semibold justify-content-center"
               data-id="<?= $model->id ?>"
            >
                Забронировать
            </div>
        </div>
    </div>
</div>

<div class="search__item search__item__another_day new-search__item">
    <div class="search__box">
        <div class="search__setting">
            <div class="search__discaunt">Цена с учетом Вашей скидки</div>
            <div class="search__price">
                <?php if ($modelTourForm->originPrice != $modelTourForm->price) { ?>
                    <p class="search__price-origin"><?= $modelTourForm->originPriceFormat ?></p>
                <?php } ?>
                <p class="search__price-sale"><?= $modelTourForm->priceFormat ?></p>
            </div>
            <div class="search__support">
                Поддержка включена <br>
            </div>
            <?php $countUser = (int)$modelTourForm->number_of_adults + (int)$modelTourForm->number_of_children + (int)$modelTourForm->number_of_baby; ?>

            <?php if ($model->number_of_seats >= $countUser) { ?>
                <div
                        class="btn-tour-show-detail btn-order"
                        data-id="<?= $model->id ?>"
                >
                    Забронировать
                </div>
            <?php } ?>
            <div class="search__info">
                Осталось <b
                        style="color:#EF4050;"><?= Words::trueWordForm($model->number_of_seats, 'место', 'места', 'мест') ?> </b>
                по
                этой цене

                <?php if ($model->number_of_seats < $countUser) { ?>
                    <br><br>
                    Пожалуйста укажите меньшее количество участников
                <?php } ?>
            </div>
        </div>
        <?php if (!empty($model->tourAirline) && $model->tourCore->is_flight == 1) { ?>
            <div class="block-plains-box">
                <div class="block-plains">
                    <div class="departure-arrival">
                        <div class="departure-arrival__body">
                            <?php $counter = 0; ?>
                            <?php foreach ($model->tourAirline as $key => $item) { ?>
                                <div class="departure-arrival__item item-plane">
                                    <div class="item-plane__wrapper">
                                        <div class="item-plane__info">
                                            <div class="item-plane__time"><?= date('H:i', strtotime($item->time_departure)) ?></div>
                                            <p class="item-plane__city"><?= $item->cityFrom->title ?></p>
                                            <time class="item-plane__date"
                                                  datetime="2022-07-08"><?= date('d.m.Y', strtotime($item->time_departure)) ?></time>
                                        </div>
                                    </div>
                                    <div class="item-plane__info-center">
                                        <?php if (!empty($item->tour->logo_airline)) { ?>
                                            <img class="search_tour_item_img"
                                                 src="<?= $item->tour->getImageLogoAirline() ?>" loading="lazy">
                                        <?php } ?>
                                        <div class="item-plane__icon">
                                            <img src="<?= $linkImageDir ?>/tour/new-airplane.png"
                                                 alt="flight takeoff" loading="lazy">
                                        </div>
                                        <?= ($key % 2 == 0) ? 'Вылет' : 'Прилет'; ?>
                                    </div>
                                    <div class="item-plane__wrapper">
                                        <div class="item-plane__info">
                                            <div class="item-plane__time"><?= date('H:i', strtotime($item->time_arrival)) ?></div>
                                            <p class="item-plane__city"><?= $item->cityTo->title ?></p>
                                            <time class="item-plane__date"
                                                  datetime="2022-07-08"><?= date('d.m.Y', strtotime($item->time_arrival)) ?></time>
                                        </div>
                                    </div>
                                </div>
                                <?php
                                $counter++;
                                if ($counter == 2) {
                                    echo '<a href="#" class="all-plains__btn">Смотреть весь маршрут</a>';
                                    break;
                                    $counter = 0;
                                }
                                ?>
                            <?php } ?>
                        </div>
                    </div>
                </div>
                <?php if (count($model->tourAirline) > 1) { ?>
                    <div class="all__plains">
                        <div class="departure-arrival">
                            <div class="departure-arrival__body">
                                <?php $counter = 0; ?>
                                <?php foreach ($model->tourAirline as $key => $item) { ?>
                                    <?php if ($counter == 0) {
                                        echo '<div class="plane__container">';
                                    } ?>
                                    <div class="departure-arrival__item item-plane">
                                        <div class="item-plane__wrapper">
                                            <div class="item-plane__info">
                                                <div class="item-plane__time"><?= date('H:i', strtotime($item->time_departure)) ?></div>
                                                <p class="item-plane__city"><?= $item->cityFrom->title ?></p>
                                                <time class="item-plane__date"
                                                      datetime="2022-07-08"><?= date('d.m.Y', strtotime($item->time_departure)) ?></time>
                                            </div>
                                        </div>
                                        <div class="item-plane__info-center">
                                            <?php if (!empty($item->tour->logo_airline)) { ?>
                                                <img class="search_tour_item_img"
                                                     src="<?= $item->tour->getImageLogoAirline() ?>" loading="lazy">
                                            <?php } ?>
                                            <div class="item-plane__icon">
                                                <img src="<?= $linkImageDir ?>/tour/new-airplane.png"
                                                     alt="flight takeoff" loading="lazy">
                                            </div>
                                            <?= ($key % 2 == 0) ? 'Вылет' : 'Прилет'; ?>
                                        </div>
                                        <div class="item-plane__wrapper">
                                            <div class="item-plane__info">
                                                <div class="item-plane__time"><?= date('H:i', strtotime($item->time_arrival)) ?></div>
                                                <p class="item-plane__city"><?= $item->cityTo->title ?></p>
                                                <time class="item-plane__date"
                                                      datetime="2022-07-08"><?= date('d.m.Y', strtotime($item->time_arrival)) ?></time>
                                            </div>
                                        </div>
                                    </div>
                                    <?php
                                    $counter++;
                                    if ($counter == 2) {
                                        echo '</div>';
                                        echo '<hr class="plane__vertical-line">';
                                        $counter = 0;
                                    }
                                    ?>
                                <?php } ?>
                            </div>
                        </div>
                        <div class="all__plains-block-hide">
                            <a href="#">Скрыть ></a>
                        </div>
                    </div>
                <?php } ?>
            </div>
        <?php } ?>
        <div class="search__information currentDateTour">
            <div class="search__block-information-main">
                <div class="search__block-image">
                    <div class="search__block_item search__block_item-main-logo">
                        <img src="<?= $model->tourCore->getWidgetTourLogoLink() ?>" alt="logo" class="tour-logo">
                    </div>
                </div>
                <div class="search__contant">
                    <div class="search__contant-row">
                        <div class="search__block_item_box">
                            <div class="search__block_item search__block_item-tour-info">
                                <div class="search__description">
                                    <h2 class="search__title">
                                        <div><?= $model->tourCore->title ?></div>
                                    </h2>
                                    <div class="search__description">
                                        <?= $model->tourCore->package->name ?>
                                    </div>
                                </div>
                                <div class="search__description current__date-tour">
                                                <span>
                                                    <svg width="16" height="16" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                        <path d="M11.1668 2.37334V1.33334C11.1668 1.06 10.9401 0.833336 10.6668 0.833336C10.3935 0.833336 10.1668 1.06 10.1668 1.33334V2.33334H5.83348V1.33334C5.83348 1.06 5.60681 0.833336 5.33348 0.833336C5.06014 0.833336 4.83348 1.06 4.83348 1.33334V2.37334C3.03348 2.54 2.16014 3.61334 2.02681 5.20667C2.01348 5.4 2.17348 5.56 2.36014 5.56H13.6401C13.8335 5.56 13.9935 5.39334 13.9735 5.20667C13.8401 3.61334 12.9668 2.54 11.1668 2.37334Z" fill="#2575BF"/>
                                                        <path d="M13.3333 6.56006H2.66667C2.3 6.56006 2 6.86007 2 7.22674V11.3334C2 13.3334 3 14.6667 5.33333 14.6667H10.6667C13 14.6667 14 13.3334 14 11.3334V7.22674C14 6.86007 13.7 6.56006 13.3333 6.56006ZM6.14 12.1401C6.10667 12.1667 6.07333 12.2001 6.04 12.2201C6 12.2467 5.96 12.2667 5.92 12.2801C5.88 12.3001 5.84 12.3134 5.8 12.3201C5.75333 12.3267 5.71333 12.3334 5.66667 12.3334C5.58 12.3334 5.49333 12.3134 5.41333 12.2801C5.32667 12.2467 5.26 12.2001 5.19333 12.1401C5.07333 12.0134 5 11.8401 5 11.6667C5 11.4934 5.07333 11.3201 5.19333 11.1934C5.26 11.1334 5.32667 11.0867 5.41333 11.0534C5.53333 11.0001 5.66667 10.9867 5.8 11.0134C5.84 11.0201 5.88 11.0334 5.92 11.0534C5.96 11.0667 6 11.0867 6.04 11.1134L6.14 11.1934C6.26 11.3201 6.33333 11.4934 6.33333 11.6667C6.33333 11.8401 6.26 12.0134 6.14 12.1401ZM6.14 9.80674C6.01333 9.92674 5.84 10.0001 5.66667 10.0001C5.49333 10.0001 5.32 9.92674 5.19333 9.80674C5.07333 9.68007 5 9.50674 5 9.3334C5 9.16007 5.07333 8.98674 5.19333 8.86007C5.38 8.6734 5.67333 8.6134 5.92 8.72007C6.00667 8.7534 6.08 8.80007 6.14 8.86007C6.26 8.98674 6.33333 9.16007 6.33333 9.3334C6.33333 9.50674 6.26 9.68007 6.14 9.80674ZM8.47333 12.1401C8.34667 12.2601 8.17333 12.3334 8 12.3334C7.82667 12.3334 7.65333 12.2601 7.52667 12.1401C7.40667 12.0134 7.33333 11.8401 7.33333 11.6667C7.33333 11.4934 7.40667 11.3201 7.52667 11.1934C7.77333 10.9467 8.22667 10.9467 8.47333 11.1934C8.59333 11.3201 8.66667 11.4934 8.66667 11.6667C8.66667 11.8401 8.59333 12.0134 8.47333 12.1401ZM8.47333 9.80674C8.44 9.8334 8.40667 9.86007 8.37333 9.88674C8.33333 9.9134 8.29333 9.9334 8.25333 9.94674C8.21333 9.96674 8.17333 9.98007 8.13333 9.98674C8.08667 9.9934 8.04667 10.0001 8 10.0001C7.82667 10.0001 7.65333 9.92674 7.52667 9.80674C7.40667 9.68007 7.33333 9.50674 7.33333 9.3334C7.33333 9.16007 7.40667 8.98674 7.52667 8.86007C7.58667 8.80007 7.66 8.7534 7.74667 8.72007C7.99333 8.6134 8.28667 8.6734 8.47333 8.86007C8.59333 8.98674 8.66667 9.16007 8.66667 9.3334C8.66667 9.50674 8.59333 9.68007 8.47333 9.80674ZM10.8067 12.1401C10.68 12.2601 10.5067 12.3334 10.3333 12.3334C10.16 12.3334 9.98667 12.2601 9.86 12.1401C9.74 12.0134 9.66667 11.8401 9.66667 11.6667C9.66667 11.4934 9.74 11.3201 9.86 11.1934C10.1067 10.9467 10.56 10.9467 10.8067 11.1934C10.9267 11.3201 11 11.4934 11 11.6667C11 11.8401 10.9267 12.0134 10.8067 12.1401ZM10.8067 9.80674C10.7733 9.8334 10.74 9.86007 10.7067 9.88674C10.6667 9.9134 10.6267 9.9334 10.5867 9.94674C10.5467 9.96674 10.5067 9.98007 10.4667 9.98674C10.42 9.9934 10.3733 10.0001 10.3333 10.0001C10.16 10.0001 9.98667 9.92674 9.86 9.80674C9.74 9.68007 9.66667 9.50674 9.66667 9.3334C9.66667 9.16007 9.74 8.98674 9.86 8.86007C9.92667 8.80007 9.99333 8.7534 10.08 8.72007C10.2 8.66674 10.3333 8.6534 10.4667 8.68007C10.5067 8.68674 10.5467 8.70007 10.5867 8.72007C10.6267 8.7334 10.6667 8.7534 10.7067 8.78007C10.74 8.80674 10.7733 8.8334 10.8067 8.86007C10.9267 8.98674 11 9.16007 11 9.3334C11 9.50674 10.9267 9.68007 10.8067 9.80674Z" fill="#2575BF"/>
                                                    </svg>
                                                </span>
                                    Заезд: <?= Yii::$app->formatter->asDate($model->start_date, 'php:d.m.y') ?>
                                    <?= '/' ?>
                                    <?= date('H:i', strtotime($model->start_time)) ?>
                                </div>
                            </div>
                            <div class="search__block_item search__block_item-tour-weather">
                                <div class="search__description">
                                                <span>
                                                    <svg width="15" height="15" viewBox="0 0 15 15" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                        <g clip-path="url(#clip0_1_660)">
                                                            <path d="M5.41239 2.78845C5.65509 2.78845 5.85185 2.59169 5.85185 2.34899V1.46408C5.85185 1.22139 5.65509 1.02463 5.41239 1.02463C5.1697 1.02463 4.97294 1.22139 4.97294 1.46408V2.34899C4.97294 2.59169 5.1697 2.78845 5.41239 2.78845Z" fill="#2575BF"/>
                                                            <path d="M1.42562 4.39705L0.659239 3.95458C0.449033 3.83317 0.180264 3.90524 0.0589456 4.11542C-0.0624021 4.32563 0.00960968 4.59439 0.219785 4.71571L0.986162 5.15818C1.19587 5.2793 1.46484 5.20802 1.58646 4.99734C1.7078 4.78714 1.63579 4.51837 1.42562 4.39705Z" fill="#2575BF"/>
                                                            <path d="M0.986162 9.25433L0.219785 9.69677C-0.168105 9.92068 -0.00884744 10.5169 0.439922 10.5169C0.639053 10.5169 0.689356 10.4206 1.42559 10.0155C1.63576 9.89411 1.70777 9.62537 1.58643 9.41517C1.46511 9.20499 1.1964 9.13289 0.986162 9.25433Z" fill="#2575BF"/>
                                                            <path d="M9.83859 5.15818L10.605 4.71571C10.8151 4.59437 10.8872 4.32563 10.7658 4.11542C10.6445 3.90524 10.3758 3.83317 10.1655 3.95458L9.39914 4.39705C9.18896 4.5184 9.11695 4.78714 9.2383 4.99734C9.36026 5.20857 9.62941 5.279 9.83859 5.15818Z" fill="#2575BF"/>
                                                            <path d="M4.52417 8.31887C4.85033 6.53194 6.28998 5.16319 8.08714 4.92747C7.44182 4.17111 6.48223 3.69061 5.41236 3.69061C3.47385 3.69061 1.89677 5.26772 1.89677 7.20624C1.89677 8.13208 2.25668 8.97533 2.84376 9.60384C3.2502 9.00738 3.84343 8.55222 4.52417 8.31887Z" fill="#2575BF"/>
                                                            <path d="M11.6867 7.83011C11.1891 6.60038 9.983 5.77069 8.63089 5.77069C6.81797 5.77069 5.35456 7.23161 5.3354 9.03307C4.08721 9.17001 3.13775 10.2403 3.13775 11.4959C3.13775 12.8622 4.24931 13.9738 5.61557 13.9738C12.53 13.9666 12.1516 13.9915 12.2721 13.9541C13.808 13.7809 15 12.4782 15 10.8977C15 9.09278 13.4578 7.69139 11.6867 7.83011Z" fill="#2575BF"/>
                                                        </g>
                                                        <defs>
                                                            <clipPath id="clip0_1_660">
                                                                <rect width="15" height="15" fill="white"/>
                                                            </clipPath>
                                                        </defs>
                                                    </svg>
                                                </span>
                                    <span class="search__description-weather">°C
                                                    <?php
                                                    $tempDatesMekka = ArrayHelper::map($allTemperatureMekka, 'datetime', function ($item) {
                                                        return intval($item['temp']);
                                                    });
                                                    $tourDate = Yii::$app->formatter->asDate($model->start_date, 'php:Y-m-d');
                                                    echo !empty($tempDatesMekka[$tourDate]) ? $tempDatesMekka[$tourDate] : end($tempDatesMekka);
                                                    ?>
                                                <span class="search__description-weather-city">Мекка</span></span>
                                    <span class="search__description-weather">°C
                                                    <?php
                                                    $tempDatesMedina = ArrayHelper::map($allTemperatureMedina, 'datetime', function ($item) {
                                                        return intval($item['temp']);
                                                    });
                                                    $tourDate = Yii::$app->formatter->asDate($model->start_date, 'php:Y-m-d');
                                                    echo !empty($tempDatesMedina[$tourDate]) ? $tempDatesMedina[$tourDate] : end($tempDatesMedina);
                                                    ?>
                                                <span class="search__description-weather-city">Медина</span></span>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="search__contant-row">
                        <div class="search__block_item_box">
                            <div class="search__block_item search__block_item-tour-options">
                                <?php if ($model->tourCore->number_of_nights) { ?>
                                    <div class="search__option-item search__option-item-night">
                                                    <span><svg width="11" height="10" viewBox="0 0 11 10" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                    <path d="M9.79755 5.69832C9.69482 5.67264 9.5921 5.69832 9.50221 5.76253C9.16835 6.04503 8.78312 6.27616 8.35938 6.43025C7.96131 6.58434 7.52472 6.66139 7.06245 6.66139C6.02235 6.66139 5.07213 6.23764 4.39156 5.55708C3.711 4.87651 3.28725 3.92629 3.28725 2.88619C3.28725 2.4496 3.3643 2.02585 3.4927 1.64063C3.63395 1.22972 3.83941 0.857335 4.10906 0.536315C4.22463 0.395066 4.19895 0.189613 4.0577 0.0740454C3.96781 0.0098413 3.86509 -0.0158403 3.76236 0.00984129C2.67089 0.30518 1.72067 0.960062 1.04011 1.83324C0.385225 2.69357 0 3.75936 0 4.91503C0 6.31468 0.564996 7.58593 1.48954 8.51046C2.41407 9.435 3.67248 10 5.08497 10C6.26632 10 7.35779 9.58909 8.23097 8.90853C9.11698 8.21513 9.75903 7.22638 10.0287 6.09639C10.08 5.91662 9.97732 5.73685 9.79755 5.69832Z" fill="#2575BF"/>
                                                    </svg>
                                                    </span>Ночей <?= $model->tourCore->number_of_nights ?>
                                    </div>
                                <?php } ?>
                                <?php if ($roomTypePlacement[$modelTourForm->types_room]) { ?>
                                    <div class="search__option-item search__option-item-placement">
                                                    <span>
                                                        <svg width="15" height="15" viewBox="0 0 15 15" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                            <path d="M14.0625 8.4375V11.7188C14.0625 11.9775 13.8525 12.1875 13.5938 12.1875C13.335 12.1875 13.125 11.9775 13.125 11.7188V11.25H1.875V11.7188C1.875 11.9775 1.665 12.1875 1.40625 12.1875C1.1475 12.1875 0.9375 11.9775 0.9375 11.7188V8.4375C0.9375 7.66219 1.56844 7.03125 2.34375 7.03125H12.6562C13.4316 7.03125 14.0625 7.66219 14.0625 8.4375Z" fill="#2575BF"/>
                                                            <path d="M2.34375 6.09375V3.28125C2.34375 3.0225 2.55375 2.8125 2.8125 2.8125H12.1875C12.4462 2.8125 12.6562 3.0225 12.6562 3.28125V6.09375H11.25V5.625C11.25 5.10797 10.8295 4.6875 10.3125 4.6875H8.90625C8.38922 4.6875 7.96875 5.10797 7.96875 5.625V6.09375H7.03125V5.625C7.03125 5.10797 6.61078 4.6875 6.09375 4.6875H4.6875C4.17047 4.6875 3.75 5.10797 3.75 5.625V6.09375H2.34375Z" fill="#2575BF"/>
                                                        </svg>
                                                    </span>
                                        <?= $roomTypePlacement[$modelTourForm->types_room] ?>
                                    </div>
                                <?php } ?>
                                <?php if ($model->tourCore->food && $model->tourCore->food !== "Без питания") { ?>
                                    <div class="search__option-item search__option-item-food">
                                                    <span>
                                                        <svg width="16" height="16" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                            <g clip-path="url(#clip0_1_800)">
                                                                <path d="M15.9506 11.158C15.8892 11.06 15.7819 11 15.6666 11H0.333273C0.217929 11 0.110616 11.06 0.049929 11.158C-0.0107273 11.256 -0.0167273 11.3787 0.0352727 11.482C0.503273 12.4187 1.44393 13 2.49058 13H13.5092C14.5552 13 15.4959 12.4187 15.9652 11.4827C16.0159 11.3787 16.0113 11.2567 15.9506 11.158Z" fill="#2575BF"/>
                                                                <path d="M8.91393 4.40266C8.96859 4.27931 8.99993 4.14331 8.99993 4C8.99993 3.44866 8.55128 3 7.99993 3C7.44859 3 6.99993 3.44866 6.99993 4C6.99993 4.14334 7.03128 4.27934 7.08593 4.40266C4.06528 4.818 1.67993 7.25 1.37393 10.3333H14.6253C14.3193 7.25134 11.9333 4.818 8.91393 4.40266ZM7.68859 6.33266C5.82393 6.456 4.21793 7.67331 3.59859 9.434C3.55059 9.57066 3.42124 9.65666 3.28393 9.65666C3.24728 9.65666 3.20993 9.65066 3.17328 9.638C2.99993 9.57666 2.90862 9.38666 2.96928 9.21266C3.67728 7.19931 5.51262 5.808 7.64462 5.66731C7.82128 5.65597 7.98662 5.79397 7.99928 5.97797C8.01128 6.162 7.87259 6.32066 7.68859 6.33266Z" fill="#2575BF"/>
                                                            </g>
                                                            <defs>
                                                                <clipPath id="clip0_1_800">
                                                                    <rect width="16" height="16" fill="white"/>
                                                                </clipPath>
                                                            </defs>
                                                        </svg>
                                                    </span>
                                        Питание - <?= $model->tourCore->food ?>
                                    </div>
                                <?php } ?>
                                <?php if ($model->baggage) { ?>
                                    <div class="search__option-item search__option-item-baggage">
                                                    <span>
                                                        <svg width="18" height="18" viewBox="0 0 18 18" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                            <path d="M13.9907 5.40738H13.9412V15.057H13.9907C14.5766 15.057 15.1386 14.8241 15.5529 14.4098C15.9672 13.9954 16.2 13.4335 16.2 12.8475V7.61688C16.2 7.03091 15.9672 6.46895 15.5529 6.05459C15.1386 5.64023 14.5766 5.40743 13.9907 5.40738Z" fill="#2575BF"/>
                                                            <path d="M4.05882 5.40738H4.00932C3.42336 5.40743 2.86141 5.64023 2.44709 6.05459C2.03276 6.46895 1.8 7.03091 1.8 7.61688V12.8475C1.8 13.4335 2.03276 13.9954 2.44709 14.4098C2.86141 14.8241 3.42336 15.057 4.00932 15.057H4.05882V5.40738Z" fill="#2575BF"/>
                                                            <path d="M12.2411 6.07499C12.1466 6.07497 12.0545 6.04519 11.9778 5.98988C11.9012 5.93457 11.8439 5.85653 11.8141 5.76683C11.4311 4.61627 10.4411 3.84299 9.35046 3.84299H8.64954C7.95582 3.84299 7.30116 4.14521 6.80598 4.69385C6.5279 5.00529 6.31683 5.37057 6.18588 5.76701C6.14816 5.88025 6.06701 5.97387 5.96027 6.02727C5.85353 6.08067 5.72995 6.08949 5.61672 6.05177C5.50348 6.01406 5.40986 5.93291 5.35646 5.82617C5.30306 5.71943 5.29424 5.59585 5.33196 5.48261C5.50253 4.96841 5.77687 4.4947 6.138 4.09085C6.80616 3.35069 7.69806 2.94299 8.64972 2.94299H9.35064C10.0948 2.94299 10.8065 3.19319 11.4088 3.66659C11.9891 4.12271 12.4247 4.75073 12.6688 5.48261C12.6913 5.55027 12.6975 5.62231 12.6867 5.69282C12.676 5.76332 12.6486 5.83026 12.6069 5.88811C12.5652 5.94597 12.5104 5.99308 12.4469 6.02558C12.3834 6.05807 12.3131 6.07501 12.2418 6.07499H12.2411Z" fill="#2575BF"/>
                                                            <path d="M4.41882 5.40738V15.057H13.5808V5.40738H4.41882ZM8.36082 12.0974L6.6969 10.4335L7.48602 9.6444L8.36082 10.519L10.5134 8.36694L11.3026 9.15606L8.36082 12.0974Z" fill="#2575BF"/>
                                                        </svg>
                                                    </span>
                                        Багаж - <?= $model->baggage ?>
                                    </div>
                                <?php } ?>
                                <div class="search__option-item search__option-item-visa">
                                                <span>
                                                    <svg width="16" height="16" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                        <path fill-rule="evenodd" clip-rule="evenodd" d="M2.95653 2.50163H10.1068C10.6493 2.50163 11.0931 2.94541 11.0931 3.48785V14.7638C11.0931 15.3062 10.6493 15.75 10.1068 15.75H2.95653C2.41409 15.75 1.97031 15.3062 1.97031 14.7638V3.48785C1.97031 2.94541 2.41409 2.50163 2.95653 2.50163ZM13.3436 2.47144L6.53209 0.296569C6.01534 0.131569 5.45763 0.419319 5.29266 0.936069L4.95241 2.00166H10.1069C10.9253 2.00166 11.5931 2.66948 11.5931 3.48788V11.1964L13.9832 3.71091C14.1482 3.19413 13.8604 2.63641 13.3436 2.47144ZM6.53172 3.92519C5.7285 3.92519 5.00128 4.25079 4.47491 4.77719C3.9485 5.3036 3.62291 6.03082 3.62291 6.83404C3.62291 7.63726 3.9485 8.36448 4.47491 8.89085C5.00131 9.41726 5.7285 9.74285 6.53172 9.74285C7.33494 9.74285 8.06216 9.41726 8.58856 8.89085C9.11494 8.36444 9.44056 7.63723 9.44056 6.83401C9.44056 6.03079 9.11497 5.30357 8.58856 4.77716C8.06216 4.25082 7.33494 3.92519 6.53172 3.92519ZM5.06269 14.6619H8.00072C8.13878 14.6619 8.25072 14.5499 8.25072 14.4119C8.25072 14.2738 8.13878 14.1619 8.00072 14.1619H5.06269C4.92462 14.1619 4.81269 14.2738 4.81269 14.4119C4.81269 14.5499 4.92462 14.6619 5.06269 14.6619ZM3.84303 13.1422H9.22034C9.35841 13.1422 9.47034 13.0303 9.47034 12.8922C9.47034 12.7541 9.35841 12.6422 9.22034 12.6422H3.84303C3.70497 12.6422 3.59303 12.7541 3.59303 12.8922C3.59303 13.0303 3.70497 13.1422 3.84303 13.1422ZM3.84303 11.6225H9.22034C9.35841 11.6225 9.47034 11.5106 9.47034 11.3725C9.47034 11.2344 9.35841 11.1225 9.22034 11.1225H3.84303C3.70497 11.1225 3.59303 11.2344 3.59303 11.3725C3.59303 11.5106 3.70497 11.6225 3.84303 11.6225ZM6.28172 4.64841C6.02163 4.8686 5.80109 5.13435 5.63275 5.43319C5.56372 5.55573 5.50347 5.68385 5.45288 5.81673H6.28169L6.28172 4.64841ZM5.31347 6.31673C5.28322 6.48285 5.26741 6.65394 5.26741 6.82866V6.83941C5.26741 7.01413 5.28322 7.18523 5.31347 7.35138H6.28172V6.31676H5.31347V6.31673ZM5.45291 7.85135C5.5035 7.98419 5.56372 8.11232 5.63275 8.23485C5.80109 8.53366 6.02163 8.79945 6.28172 9.01963V7.85135H5.45291ZM5.61222 9.06107C5.45422 8.88282 5.31481 8.68779 5.19719 8.47898C5.08575 8.28116 4.99378 8.07107 4.92391 7.85135H4.34756C4.46719 8.10779 4.63069 8.33966 4.82834 8.53735C5.05091 8.75985 5.31678 8.93898 5.61222 9.06107ZM4.80659 7.35135C4.78081 7.18435 4.76741 7.01338 4.76741 6.83938V6.82863C4.76741 6.65466 4.78081 6.4837 4.80659 6.3167H4.17859C4.14212 6.48332 4.12291 6.65641 4.12291 6.83401C4.12291 7.0116 4.14212 7.18469 4.17862 7.35135H4.80659ZM4.92394 5.81673C4.99381 5.59698 5.08578 5.38688 5.19722 5.18907C5.31484 4.98029 5.45422 4.78523 5.61222 4.60701C5.31678 4.7291 5.05091 4.90823 4.82841 5.13073C4.63072 5.32841 4.46725 5.56029 4.34759 5.81676H4.92394V5.81673ZM6.78172 7.35135H7.71078C7.74103 7.18519 7.75684 7.0141 7.75684 6.83938V6.82863C7.75684 6.65394 7.74103 6.48282 7.71081 6.3167H6.78172V7.35135ZM8.21766 7.35135H8.88484C8.92131 7.18469 8.94053 7.0116 8.94053 6.83401C8.94053 6.65641 8.92131 6.48332 8.88484 6.3167H8.21763C8.24341 6.4837 8.25681 6.65466 8.25681 6.82863V6.83938C8.25684 7.01338 8.24344 7.18435 8.21766 7.35135ZM8.71581 7.85135H8.10031C8.03044 8.07107 7.93847 8.28116 7.82703 8.47901C7.70406 8.69732 7.55728 8.90057 7.39031 9.08532C7.71016 8.96326 7.99731 8.77504 8.23503 8.53735C8.43269 8.33966 8.59619 8.10779 8.71581 7.85135ZM7.57134 7.85135H6.78169V8.98585C7.02478 8.77248 7.23166 8.51857 7.39147 8.23488C7.46053 8.11232 7.52075 7.98419 7.57134 7.85135ZM6.78172 5.81673H7.57137C7.52078 5.68388 7.46053 5.55576 7.3915 5.43319C7.23169 5.14948 7.02481 4.8956 6.78172 4.68223V5.81673ZM8.10031 5.81673H8.71581C8.59616 5.56026 8.43269 5.32838 8.235 5.13069C7.99731 4.89301 7.71016 4.70476 7.39028 4.58273C7.55725 4.76748 7.704 4.97076 7.827 5.18907C7.93847 5.38688 8.03044 5.59698 8.10031 5.81673Z" fill="#2575BF"/>
                                                    </svg>
                                                </span>
                                    Виза: <?= $model->tourCore->getVisa($model->tourCore->visa) ?>
                                </div>
                                <?php if ($model->tourCore->transfer->title) { ?>
                                    <div class="search__option-item search__option-item-transport">
                                                    <span>
                                                        <svg width="14" height="14" viewBox="0 0 14 14" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                            <path d="M12.25 3.0625H5.92156L5.17563 1.94469C5.13603 1.88464 5.08209 1.83539 5.0187 1.8014C4.9553 1.76741 4.88443 1.74975 4.8125 1.75H1.75C1.63407 1.75034 1.52299 1.79655 1.44102 1.87852C1.35904 1.96049 1.31284 2.07158 1.3125 2.1875V3.13907C1.05651 3.22893 0.834783 3.39615 0.678018 3.61758C0.521252 3.83901 0.437202 4.1037 0.437501 4.375V9.84375C0.437779 10.1918 0.576149 10.5254 0.82223 10.7715C1.06831 11.0176 1.40199 11.156 1.75 11.1563H2.25094C2.34525 11.4723 2.53904 11.7494 2.80349 11.9465C3.06795 12.1436 3.38895 12.25 3.71875 12.25C4.04855 12.25 4.36955 12.1436 4.63401 11.9465C4.89846 11.7494 5.09225 11.4723 5.18656 11.1563H8.37594C8.47025 11.4723 8.66404 11.7494 8.92849 11.9465C9.19295 12.1436 9.51395 12.25 9.84375 12.25C10.1736 12.25 10.4946 12.1436 10.759 11.9465C11.0235 11.7494 11.2173 11.4723 11.3116 11.1563H12.25C12.598 11.156 12.9317 11.0176 13.1778 10.7715C13.4239 10.5254 13.5622 10.1918 13.5625 9.84375V4.375C13.5622 4.02699 13.4239 3.69331 13.1778 3.44723C12.9317 3.20115 12.598 3.06278 12.25 3.0625ZM2.1875 2.625H4.57844L4.86938 3.0625H2.1875V2.625ZM1.3125 5.6875V4.8125H12.6875V5.6875H10.7188V7.35875L11.4603 7.65625H12.6875V8.53125H11.375C11.3196 8.53104 11.2648 8.52066 11.2131 8.50063L10.1959 8.09375H1.3125V7.21875H3.28125V5.6875H1.3125ZM3.71875 11.375C3.58896 11.375 3.46208 11.3365 3.35416 11.2644C3.24624 11.1923 3.16212 11.0898 3.11245 10.9699C3.06278 10.85 3.04979 10.718 3.07511 10.5907C3.10043 10.4634 3.16293 10.3465 3.25471 10.2547C3.34649 10.1629 3.46342 10.1004 3.59072 10.0751C3.71802 10.0498 3.84997 10.0628 3.96989 10.1125C4.0898 10.1621 4.19229 10.2462 4.2644 10.3542C4.33651 10.4621 4.375 10.589 4.375 10.7188C4.37449 10.8926 4.30519 11.0593 4.18223 11.1822C4.05927 11.3052 3.89264 11.3745 3.71875 11.375ZM9.84375 11.375C9.71396 11.375 9.58708 11.3365 9.47916 11.2644C9.37124 11.1923 9.28713 11.0898 9.23746 10.9699C9.18779 10.85 9.17479 10.718 9.20011 10.5907C9.22543 10.4634 9.28793 10.3465 9.37971 10.2547C9.47149 10.1629 9.58842 10.1004 9.71572 10.0751C9.84302 10.0498 9.97497 10.0628 10.0949 10.1125C10.2148 10.1621 10.3173 10.2462 10.3894 10.3542C10.4615 10.4621 10.5 10.589 10.5 10.7188C10.4995 10.8926 10.4302 11.0593 10.3072 11.1822C10.1843 11.3052 10.0176 11.3745 9.84375 11.375ZM12.25 9.84375C12.134 9.84375 12.0227 9.79766 11.9406 9.71561C11.8586 9.63356 11.8125 9.52228 11.8125 9.40625C11.8125 9.29022 11.8586 9.17894 11.9406 9.09689C12.0227 9.01485 12.134 8.96875 12.25 8.96875H12.6875V9.84375H12.25Z" fill="#2575BF"/>
                                                            <path d="M7.4375 5.6875H9.84375V7.21875H7.4375V5.6875Z" fill="#2575BF"/>
                                                            <path d="M4.15625 5.6875H6.5625V7.21875H4.15625V5.6875Z" fill="#2575BF"/>
                                                        </svg>
                                                    </span>
                                        <?= $model->tourCore->transfer->title ?>
                                    </div>
                                <?php } ?>
                            </div>
                        </div>
                    </div>
                    <div class="search__contant-row">
                        <div class="search__block_item_box">
                            <div class="search__block_item search__block_item-tour-more-options <?= $model->tourCore->tourHotels ? 'true__btns' : 'true__desc' ?>">
                                <?php if (!empty($model->tourCore->tourHotels)) { ?>
                                    <div class="search__hotels">
                                        <div class="hotels-placement">
                                            Проживание
                                        </div>
                                        <div class="hotels">
                                            <?php foreach ($model->tourCore->tourHotels as $keyHotel => $hotelBasketModel) { ?>
                                                <?php $hotel = $hotelBasketModel->hotel; ?>
                                                <?php if (!$hotel) {
                                                    continue;
                                                } ?>

                                                <a class="hotels__button"
                                                   href="/hotels/<?= $hotel->slug ?>" target="_blank">
                                                    <?php if ($hotel->imageLinks && !empty($hotel->imageLinks[0])) { ?>
                                                        <div class="hotels__ico"><img src="<?= $hotel->imageLinks[0] ?>"
                                                                                      alt="hotel" loading="lazy"></div>
                                                    <?php } ?>
                                                    <div class="hotels__box">
                                                        <div class="hotels__title">
                                                            <?= $hotel->title ?>
                                                        </div>
                                                        <div class="hotels__description">
                                                                        <span>
                                                                            <svg width="11" height="11" viewBox="0 0 11 11" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                                                <path d="M5.5 0C3.22534 0 1.375 1.85056 1.375 4.125C1.375 7.16818 5.18087 10.7852 5.34291 10.9378C5.38721 10.9792 5.4436 11 5.5 11C5.5564 11 5.61279 10.9792 5.65711 10.9378C5.81913 10.7852 9.625 7.16818 9.625 4.125C9.625 1.85056 7.77466 0 5.5 0ZM5.5 6.41667C4.23644 6.41667 3.20833 5.38856 3.20833 4.125C3.20833 2.86144 4.23646 1.83333 5.5 1.83333C6.76354 1.83333 7.79167 2.86146 7.79167 4.125C7.79167 5.38854 6.76356 6.41667 5.5 6.41667Z" fill="#2575BF"/>
                                                                            </svg>
                                                                        </span>
                                                            <?= $hotel->address_string ?>
                                                        </div>
                                                    </div>
                                                </a>
                                                <?php if ($keyHotel == 0) { ?>
                                                    <hr class="vertical-line">
                                                <?php } ?>
                                            <?php } ?>
                                        </div>
                                    </div>
                                <?php } else if ($model->tourCore->main_tour_text) { ?>
                                    <div class="search__hotels-text-body">
                                        <div class="search__hotels-text">
                                            <?= $model->tourCore->main_tour_text ?>
                                        </div>
                                    </div>
                                <?php } ?>
                                <div class="search__more-options">
                                    <div class="search__document viewMoreInformation">
                                        <div class="moreInformation"><span>Виза входит в тур</span></div>
                                        <svg width="16" height="16" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                                            <path fill-rule="evenodd" clip-rule="evenodd" d="M2.95653 2.50163H10.1068C10.6493 2.50163 11.0931 2.94541 11.0931 3.48785V14.7638C11.0931 15.3062 10.6493 15.75 10.1068 15.75H2.95653C2.41409 15.75 1.97031 15.3062 1.97031 14.7638V3.48785C1.97031 2.94541 2.41409 2.50163 2.95653 2.50163ZM13.3436 2.47144L6.53209 0.296569C6.01534 0.131569 5.45763 0.419319 5.29266 0.936069L4.95241 2.00166H10.1069C10.9253 2.00166 11.5931 2.66948 11.5931 3.48788V11.1964L13.9832 3.71091C14.1482 3.19413 13.8604 2.63641 13.3436 2.47144ZM6.53172 3.92519C5.7285 3.92519 5.00128 4.25079 4.47491 4.77719C3.9485 5.3036 3.62291 6.03082 3.62291 6.83404C3.62291 7.63726 3.9485 8.36448 4.47491 8.89085C5.00131 9.41726 5.7285 9.74285 6.53172 9.74285C7.33494 9.74285 8.06216 9.41726 8.58856 8.89085C9.11494 8.36444 9.44056 7.63723 9.44056 6.83401C9.44056 6.03079 9.11497 5.30357 8.58856 4.77716C8.06216 4.25082 7.33494 3.92519 6.53172 3.92519ZM5.06269 14.6619H8.00072C8.13878 14.6619 8.25072 14.5499 8.25072 14.4119C8.25072 14.2738 8.13878 14.1619 8.00072 14.1619H5.06269C4.92462 14.1619 4.81269 14.2738 4.81269 14.4119C4.81269 14.5499 4.92462 14.6619 5.06269 14.6619ZM3.84303 13.1422H9.22034C9.35841 13.1422 9.47034 13.0303 9.47034 12.8922C9.47034 12.7541 9.35841 12.6422 9.22034 12.6422H3.84303C3.70497 12.6422 3.59303 12.7541 3.59303 12.8922C3.59303 13.0303 3.70497 13.1422 3.84303 13.1422ZM3.84303 11.6225H9.22034C9.35841 11.6225 9.47034 11.5106 9.47034 11.3725C9.47034 11.2344 9.35841 11.1225 9.22034 11.1225H3.84303C3.70497 11.1225 3.59303 11.2344 3.59303 11.3725C3.59303 11.5106 3.70497 11.6225 3.84303 11.6225ZM6.28172 4.64841C6.02163 4.8686 5.80109 5.13435 5.63275 5.43319C5.56372 5.55573 5.50347 5.68385 5.45288 5.81673H6.28169L6.28172 4.64841ZM5.31347 6.31673C5.28322 6.48285 5.26741 6.65394 5.26741 6.82866V6.83941C5.26741 7.01413 5.28322 7.18523 5.31347 7.35138H6.28172V6.31676H5.31347V6.31673ZM5.45291 7.85135C5.5035 7.98419 5.56372 8.11232 5.63275 8.23485C5.80109 8.53366 6.02163 8.79945 6.28172 9.01963V7.85135H5.45291ZM5.61222 9.06107C5.45422 8.88282 5.31481 8.68779 5.19719 8.47898C5.08575 8.28116 4.99378 8.07107 4.92391 7.85135H4.34756C4.46719 8.10779 4.63069 8.33966 4.82834 8.53735C5.05091 8.75985 5.31678 8.93898 5.61222 9.06107ZM4.80659 7.35135C4.78081 7.18435 4.76741 7.01338 4.76741 6.83938V6.82863C4.76741 6.65466 4.78081 6.4837 4.80659 6.3167H4.17859C4.14212 6.48332 4.12291 6.65641 4.12291 6.83401C4.12291 7.0116 4.14212 7.18469 4.17862 7.35135H4.80659ZM4.92394 5.81673C4.99381 5.59698 5.08578 5.38688 5.19722 5.18907C5.31484 4.98029 5.45422 4.78523 5.61222 4.60701C5.31678 4.7291 5.05091 4.90823 4.82841 5.13073C4.63072 5.32841 4.46725 5.56029 4.34759 5.81676H4.92394V5.81673ZM6.78172 7.35135H7.71078C7.74103 7.18519 7.75684 7.0141 7.75684 6.83938V6.82863C7.75684 6.65394 7.74103 6.48282 7.71081 6.3167H6.78172V7.35135ZM8.21766 7.35135H8.88484C8.92131 7.18469 8.94053 7.0116 8.94053 6.83401C8.94053 6.65641 8.92131 6.48332 8.88484 6.3167H8.21763C8.24341 6.4837 8.25681 6.65466 8.25681 6.82863V6.83938C8.25684 7.01338 8.24344 7.18435 8.21766 7.35135ZM8.71581 7.85135H8.10031C8.03044 8.07107 7.93847 8.28116 7.82703 8.47901C7.70406 8.69732 7.55728 8.90057 7.39031 9.08532C7.71016 8.96326 7.99731 8.77504 8.23503 8.53735C8.43269 8.33966 8.59619 8.10779 8.71581 7.85135ZM7.57134 7.85135H6.78169V8.98585C7.02478 8.77248 7.23166 8.51857 7.39147 8.23488C7.46053 8.11232 7.52075 7.98419 7.57134 7.85135ZM6.78172 5.81673H7.57137C7.52078 5.68388 7.46053 5.55576 7.3915 5.43319C7.23169 5.14948 7.02481 4.8956 6.78172 4.68223V5.81673ZM8.10031 5.81673H8.71581C8.59616 5.56026 8.43269 5.32838 8.235 5.13069C7.99731 4.89301 7.71016 4.70476 7.39028 4.58273C7.55725 4.76748 7.704 4.97076 7.827 5.18907C7.93847 5.38688 8.03044 5.59698 8.10031 5.81673Z" fill="#2575BF"/>
                                        </svg>
                                    </div>
                                    <div class="search__bestoffer viewMoreInformation">
                                        <div class="moreInformation"><span>
                                                                Специальные условия
                                                            </span></div>
                                        <svg width="13" height="13" viewBox="0 0 13 13" fill="none" xmlns="http://www.w3.org/2000/svg">
                                            <path d="M8.54788 5.14929C9.40979 4.36348 10.5754 3.30071 10.6816 0.761719H11.4512V0H1.54883V0.761719H2.31839C2.42463 3.30071 3.59021 4.36348 4.45212 5.14929C5.03029 5.67643 5.35742 5.99907 5.35742 6.5C5.35742 7.00093 5.03029 7.32357 4.45212 7.8507C3.59021 8.63652 2.42463 9.6993 2.31839 12.2383H1.54883V13H11.4512V12.2383H10.6816C10.5754 9.6993 9.40979 8.63652 8.54788 7.8507C7.96971 7.32357 7.64258 7.00093 7.64258 6.5C7.64258 5.99907 7.96971 5.67643 8.54788 5.14929ZM6.11914 9.35487C6.00151 9.37914 5.88529 9.41446 5.77187 9.46138L3.43906 10.4267C3.82002 9.45806 4.43361 8.89837 4.96531 8.41362C5.55869 7.87262 6.11914 7.36163 6.11914 6.5V9.35487ZM8.03469 8.41362C8.56639 8.89837 9.17995 9.45806 9.56094 10.4267L7.22813 9.46136C7.11471 9.41444 6.99849 9.37912 6.88086 9.35485V6.5C6.88086 7.36163 7.44131 7.87262 8.03469 8.41362ZM3.42568 2.53906C3.24152 2.05921 3.11434 1.47982 3.08105 0.761719H9.91892C9.88564 1.47982 9.75848 2.05921 9.5743 2.53906H3.42568Z" fill="#2575BF"/>
                                        </svg>
                                    </div>
                                    <div class="search__goodoffer viewMoreInformation">
                                        <div class="moreInformation">
                                            <span>Гарантия качества</span>
                                        </div>
                                        <svg width="15" height="13" viewBox="0 0 15 13" fill="none" xmlns="http://www.w3.org/2000/svg">
                                            <g clip-path="url(#clip0_1_641)">
                                                <path d="M0 13H2.72727V5.2H0V13ZM15 5.85C15 5.135 14.3864 4.55 13.6364 4.55H9.33407L9.98179 1.5795L10.0023 1.3715C10.0023 1.105 9.88636 0.858 9.70229 0.6825L8.97957 0L4.49318 4.2835C4.24091 4.5175 4.09091 4.8425 4.09091 5.2V11.7C4.09091 12.415 4.70454 13 5.45454 13H11.5909C12.1568 13 12.6409 12.675 12.8454 12.207L14.9046 7.6245C14.9659 7.475 15 7.319 15 7.15V5.85Z" fill="#2575BF"/>
                                            </g>
                                            <defs>
                                                <clipPath id="clip0_1_641">
                                                    <rect width="15" height="13" fill="white"/>
                                                </clipPath>
                                            </defs>
                                        </svg>
                                    </div>
                                    <div class="search__bestprice viewMoreInformation">
                                        <div class="moreInformation"><span>Хорошая цена</span></div>
                                        <svg width="12" height="13" viewBox="0 0 12 13" fill="none" xmlns="http://www.w3.org/2000/svg">
                                            <g clip-path="url(#clip0_1_644)">
                                                <path d="M6.31576 0.328423L0.378947 6.5975C-0.126316 7.13104 -0.126316 7.96472 0.378947 8.49826L4.26316 12.5999C4.76842 13.1334 5.55791 13.1334 6.06316 12.5999L12 6.33073V1.66227C12 0.928653 11.4316 0.328423 10.7368 0.328423H6.31576ZM10.1053 2.99612C9.75791 2.99612 9.47367 2.69601 9.47367 2.3292C9.47367 1.96239 9.75791 1.66227 10.1053 1.66227C10.4527 1.66227 10.7368 1.96239 10.7368 2.3292C10.7368 2.69601 10.4527 2.99612 10.1053 2.99612Z" fill="#2575BF"/>
                                                <path d="M6.69464 8.66499C5.81046 9.59871 4.86307 8.83172 4.6736 8.66499L4.16833 9.19853L3.78938 8.7984L4.29465 8.26486C4.16833 8.09814 3.3157 6.99769 4.42096 5.86392L5.14728 6.63087C5.02096 6.76428 4.5157 7.29782 5.08412 7.86468C5.5578 8.36491 5.93673 7.96472 5.99989 7.89804C6.78938 7.06437 4.86307 5.6972 6.12622 4.36334C6.88413 3.56303 7.83147 4.02987 8.14729 4.32999L8.68413 3.76311L9.09464 4.19661L8.5578 4.76349C8.77887 5.06361 9.28413 5.99728 8.33673 6.99769L7.61046 6.23074C7.79989 6.03065 8.14729 5.53047 7.76831 5.09696C7.32622 4.63011 6.94729 5.03026 6.88413 5.09696C6.03147 5.96397 7.9578 7.33114 6.69464 8.66499Z" fill="white"/>
                                            </g>
                                            <defs>
                                                <clipPath id="clip0_1_644">
                                                    <rect width="12" height="13" fill="white"/>
                                                </clipPath>
                                            </defs>
                                        </svg>
                                    </div>
                                    <div class="search__backpay viewMoreInformation">
                                        <div class="moreInformation"><span>Возврат средств</span></div>
                                        <svg width="13" height="9" viewBox="0 0 13 9" fill="none" xmlns="http://www.w3.org/2000/svg">
                                            <g clip-path="url(#clip0_1_648)">
                                                <path d="M1.08333 2.66421H0.541668C0.398008 2.66421 0.260233 2.71556 0.158651 2.80695C0.0570681 2.89835 0 3.02232 0 3.15158V8.51261C0 8.64188 0.0570681 8.76585 0.158651 8.85724C0.260233 8.94866 0.398008 9 0.541668 9H10.2917C10.4353 9 10.5731 8.94866 10.6747 8.85724C10.7763 8.76585 10.8333 8.64188 10.8333 8.51261V8.02526H1.08333V2.66421Z" fill="#2575BF"/>
                                                <path d="M2.70833 1.20209H2.16667C2.02301 1.20209 1.88523 1.25343 1.78365 1.34483C1.68207 1.43623 1.625 1.5602 1.625 1.68945V7.05049C1.625 7.17975 1.68207 7.30372 1.78365 7.39511C1.88523 7.48654 2.02301 7.53787 2.16667 7.53787H11.375C11.5187 7.53787 11.6564 7.48654 11.758 7.39511C11.8596 7.30372 11.9167 7.17975 11.9167 7.05049V6.56314H2.70833V1.20209Z" fill="#2575BF"/>
                                                <path d="M12.4012 0.227371H3.84881C3.77018 0.227371 3.69231 0.241307 3.61965 0.268384C3.547 0.29546 3.48099 0.335147 3.42539 0.385178C3.36978 0.43521 3.32567 0.494603 3.29558 0.559973C3.26549 0.625343 3.25 0.695404 3.25 0.766155V5.53699C3.25 5.60775 3.26549 5.6778 3.29558 5.7432C3.32567 5.80856 3.36978 5.86796 3.42539 5.91799C3.48099 5.96801 3.547 6.00769 3.61965 6.03476C3.69231 6.06184 3.77018 6.07579 3.84881 6.07579H12.4012C12.56 6.07579 12.7123 6.01901 12.8246 5.91799C12.9369 5.81692 13 5.6799 13 5.53699V0.766155C13 0.623261 12.9369 0.486221 12.8246 0.385178C12.7123 0.284136 12.56 0.227371 12.4012 0.227371ZM5.41668 5.10105C5.41668 4.84252 5.30251 4.59461 5.09934 4.4118C4.89622 4.22902 4.62065 4.12631 4.33333 4.12631V2.17684C4.62065 2.17684 4.89622 2.07415 5.09934 1.89135C5.30251 1.70855 5.41668 1.46063 5.41668 1.20211H10.8333C10.8333 1.46063 10.9475 1.70855 11.1506 1.89135C11.3538 2.07415 11.6293 2.17684 11.9167 2.17684V4.12631C11.6293 4.12631 11.3538 4.22902 11.1506 4.4118C10.9475 4.59461 10.8333 4.84252 10.8333 5.10105H5.41668Z" fill="#2575BF"/>
                                                <path d="M8.125 4.61366C9.02246 4.61366 9.75 3.95906 9.75 3.15157C9.75 2.34408 9.02246 1.68947 8.125 1.68947C7.22754 1.68947 6.5 2.34408 6.5 3.15157C6.5 3.95906 7.22754 4.61366 8.125 4.61366Z" fill="#2575BF"/>
                                            </g>
                                            <defs>
                                                <clipPath id="clip0_1_648">
                                                    <rect width="13" height="9" fill="white"/>
                                                </clipPath>
                                            </defs>
                                        </svg>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

</div>

<style>
    .widget-container-wrapper--5ef9b197c865f .price {
        font-size: 28px;
    }
</style>