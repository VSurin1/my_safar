<?php

use common\models\avia\AviaLuggage;
use common\models\avia\AviaTicket;
use yii\web\View;

/* @var $aviaTicket AviaTicket */
/* @var $aviaLuggageHand AviaLuggage */
/* @var $aviaLuggageLuggage AviaLuggage */
/* @var $aviaLuggageOversize AviaLuggage */
?>

<div class="flight-card__schedule d-flex gap-6">
    <div class="d-flex gap-3 gap-md-7 text-center text-md-start flex-grow-2 flight-block__company-image"
         style="margin-right: 30px;">
        <div class="d-grid place-content-center w-15 h-15 rounded-circle bg-neutral-0 box-shadow mx-auto ms-md-0 info-popover" data-bs-toggle="popover" data-bs-trigger="hover" data-bs-title="<?= Yii::t('app', 'Компания, которая осуществляет перелет') ?>" data-bs-content="<?= $aviaTicket->aviaAirline->name ?? '' ?>">
            <?php if ($aviaTicket->image_avia_company) { ?>
                <img src="<?= $aviaTicket->getLinkToImageAviaCompany() ?>">
            <?php } else { ?>
                <svg width="20" height="20" viewBox="0 0 16 16" version="1.1" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink">
                    <path fill="#243756" d="M12.57 2.26c-0.65 0.29-1.66 0.85-2.8 1.5l-5.46-0.76c-0.093-0.014-0.2-0.022-0.309-0.022-0.211 0-0.414 0.030-0.607 0.086l-1.185 0.336c-0.1 0-0.1 0.1 0 0.14l4.56 2c-1.54 0.92-2.91 1.76-3.51 2.14-0.13 0.082-0.288 0.13-0.458 0.13-0.094 0-0.184-0.015-0.268-0.042l-1.194-0.378c-0.086-0.031-0.186-0.049-0.29-0.049s-0.204 0.018-0.296 0.051l-0.754 0.308 2.52 2.1c0.152 0.127 0.349 0.205 0.565 0.205 0.129 0 0.251-0.028 0.361-0.077 1.204-0.538 4.374-1.998 6.734-3.228 5.24-2.78 5.82-3.26 5.82-3.7 0-0.69-2-1.4-3.43-0.74z"></path>
                    <path fill="#243756" d="M0 13h16v1h-16v-1z"></path>
                </svg>
            <?php } ?>
        </div>
    </div>
    <div class="d-flex flex-column justify-content-between gap-2 my-6 my-md-0 flex-grow-1 flight-block__from">
        <span class="d-block clr-primary-300"> <?= Yii::t('app', 'Откуда') ?> </span>
        <h4 class="mb-0" style="display:flex; flex-direction: column; text-transform: lowercase;">
            <span style="width: fit-content;" class="info-popover" data-bs-toggle="popover" data-bs-trigger="hover" data-bs-content="<?= Yii::t('app', 'Дата отправления') ?>"><?= Yii::$app->formatter->asDate($aviaTicket->time_departure, 'php: d.m.Y') ?></span>
            <span style="width: fit-content;" class="info-popover" data-bs-toggle="popover" data-bs-trigger="hover" data-bs-content="<?= Yii::t('app', 'Время отправления') ?>"><?= $aviaTicket->getTimeFormat($aviaTicket->time_departure, 'php:h:i a') ?></span>
        </h4>
        <span class="d-block clr-neutral-700"> <span class="info-popover" data-bs-toggle="popover" data-bs-trigger="hover" data-bs-content="<?= Yii::t('app', 'Город отправления') ?>"><?= $aviaTicket->cityDeparture->title ?></span>, <b class="info-popover" data-bs-toggle="popover" data-bs-trigger="hover" data-bs-content="<?= $aviaTicket->aviaAirline->name ?? '' ?>"><?= $aviaTicket->short_name_avia_company ?></b> </span>
        <span><?= Yii::t('app', 'Рейс') ?>: <?= $aviaTicket->flight_name ?></span>
    </div>
    <div class="d-flex gap-2 flex-grow-1 flight-block__transplant">
        <?php if ($aviaTicket->aviaTransfers) { ?>
            <?php foreach ($aviaTicket->aviaTransfers as $key => $aviaTransfer) { ?>
                <div class="<?= $key > 0 ? 'ml-4' : '' ?>" style="display: flex; flex-direction: column; align-items: center;">
                    <div class="d-grid place-content-center w-12 h-12 box-shadow rounded-circle info-popover" data-bs-toggle="popover" data-bs-trigger="hover" data-bs-title="<?= Yii::t('app', 'Информации о пересадке') ?>"
                         data-bs-content="<?= Yii::t('app', 'Город пересадки') ?>: <?= $aviaTransfer->cityDeparture->title ?>. <br>
                            <?= Yii::t('app', 'Время прибытия') ?>: <?= $aviaTransfer->getTimeFormat($aviaTransfer->time_arrival) ?>. <br>
                            <?= Yii::t('app', 'Время отправления') ?>: <?= $aviaTransfer->getTimeFormat($aviaTransfer->time_departure) ?>. <br>
                            <?= Yii::t('app', 'Время ожидания') ?>: <?= $aviaTransfer->flight_wait_time ?>. <br>
                            <?= Yii::t('app', 'Рейс') ?>: <?= $aviaTransfer->flight_name ?>. <br>
                            <?= Yii::t('app', 'Класс') ?>: <?= $aviaTransfer->aviaTicket->getClassArray($aviaTransfer->aviaTicket->class) ?>. <br>
                            <?= Yii::t('app', 'Авиакомпания') ?>: <?= $aviaTransfer->aviaAirline->name ?>. <br>
                            <?= $aviaTransfer->desc_avia_company ?>">
                        <div class="d-grid place-content-center w-10 h-10 bg-primary-50 clr-primary-300 rounded-circle">
                    <span>
                        <svg fill="#000000" width="24" height="24" viewBox="0 0 32 32" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink"><path d="M8 0.99804688L8 4.9980469L5 4.9980469 A 1.0001 1.0001 0 0 0 4 5.9980469L4 8.9980469 A 1.0001 1.0001 0 0 0 4.1679688 9.5527344L5.1308594 10.998047L5 10.998047 A 1.0001 1.0001 0 0 0 4 11.998047L4 18.998047L3 18.998047 A 1.0001 1.0001 0 0 0 2 19.998047L2 28.998047 A 1.0001 1.0001 0 0 0 3 29.998047L29.017578 29.998047 A 1.0001 1.0001 0 0 0 30.017578 28.998047L30.017578 19.998047 A 1.0001 1.0001 0 0 0 29.017578 18.998047L14 18.998047L14 11.998047 A 1.0001 1.0001 0 0 0 13 10.998047L12.869141 10.998047L13.832031 9.5527344 A 1.0001 1.0001 0 0 0 14 8.9980469L14 5.9980469 A 1.0001 1.0001 0 0 0 13 4.9980469L10 4.9980469L10 0.99804688L8 0.99804688 z M 20.255859 1.9980469L24.025391 5.7480469L22.501953 6.5820312C22.42144 6.6262379 22.362163 6.6936181 22.298828 6.7558594L19 6.171875L21.214844 8.4472656L21.695312 11.671875L23.140625 8.5058594C23.228409 8.4874455 23.316052 8.461384 23.400391 8.4160156L24.917969 7.5859375L25.644531 12.998047L27.736328 6.0449219L29.472656 5.09375C29.951656 4.83075 30.138625 4.2081719 29.890625 3.7011719C29.642625 3.1951719 29.055219 2.9957656 28.574219 3.2597656L26.837891 4.2089844L20.255859 1.9980469 z M 6 6.9980469L12 6.9980469L12 8.6953125L10.464844 10.998047L7.5351562 10.998047L6 8.6953125L6 6.9980469 z M 6 12.998047L7 12.998047L11 12.998047L12 12.998047L12 18.998047L6 18.998047L6 12.998047 z M 4 20.998047L28.017578 20.998047L28.017578 27.998047L26 27.998047L26 22.998047L23 22.998047L23 27.998047L4 27.998047L4 20.998047 z M 6 22.998047L6 24.998047L12 24.998047L12 22.998047L6 22.998047 z M 15 22.998047L15 24.998047L21 24.998047L21 22.998047L15 22.998047 z"/></svg>                    </span>
                        </div>
                    </div>
                    <span class="d-block fw-medium info-popover" data-bs-toggle="popover" data-bs-trigger="hover" data-bs-title="<?= Yii::t('app', 'Информации о пересадке') ?>"
                            data-bs-content="<?= Yii::t('app', 'Город пересадки') ?>: <?= $aviaTransfer->cityDeparture->title ?>. <br>
                            <?= Yii::t('app', 'Время прибытия') ?>: <?= $aviaTransfer->getTimeFormat($aviaTransfer->time_arrival) ?>. <br>
                            <?= Yii::t('app', 'Время отправления') ?>: <?= $aviaTransfer->getTimeFormat($aviaTransfer->time_departure) ?>. <br>
                            <?= Yii::t('app', 'Время ожидания') ?>: <?= $aviaTransfer->flight_wait_time ?>. <br>
                            <?= Yii::t('app', 'Рейс') ?>: <?= $aviaTransfer->flight_name ?>. <br>
                            <?= Yii::t('app', 'Класс') ?>: <?= $aviaTransfer->aviaTicket->getClassArray($aviaTransfer->aviaTicket->class) ?>. <br>
                            <?= Yii::t('app', 'Авиакомпания') ?>: <?= $aviaTransfer->aviaAirline->name ?>. <br>
                            <?= $aviaTransfer->desc_avia_company ?>">
                        <span><?= Yii::t('app', 'Пересадка') ?></span></b>
                    </span>
                </div>
            <?php } ?>
        <?php } else { ?>
            <div>
                <div class="d-grid place-content-center w-12 h-12 box-shadow rounded-circle">
                    <div class="d-grid place-content-center w-10 h-10 bg-primary-50 clr-primary-300 rounded-circle">
                    <span>
                        <svg width="20" height="20" viewBox="0 0 16 16" version="1.1" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink">
                            <path fill="#243756" d="M12.57 2.26c-0.65 0.29-1.66 0.85-2.8 1.5l-5.46-0.76c-0.093-0.014-0.2-0.022-0.309-0.022-0.211 0-0.414 0.030-0.607 0.086l-1.185 0.336c-0.1 0-0.1 0.1 0 0.14l4.56 2c-1.54 0.92-2.91 1.76-3.51 2.14-0.13 0.082-0.288 0.13-0.458 0.13-0.094 0-0.184-0.015-0.268-0.042l-1.194-0.378c-0.086-0.031-0.186-0.049-0.29-0.049s-0.204 0.018-0.296 0.051l-0.754 0.308 2.52 2.1c0.152 0.127 0.349 0.205 0.565 0.205 0.129 0 0.251-0.028 0.361-0.077 1.204-0.538 4.374-1.998 6.734-3.228 5.24-2.78 5.82-3.26 5.82-3.7 0-0.69-2-1.4-3.43-0.74z"></path>
                            <path fill="#243756" d="M0 13h16v1h-16v-1z"></path>
                        </svg>
                    </span>
                    </div>
                </div>
                <span class="d-block fw-medium info-popover" data-bs-toggle="popover" data-bs-trigger="hover" data-bs-content="<?= Yii::t('app', 'Данный рейс без пересадок') ?>"><?= Yii::t('app', 'Прямой') ?></span>
            </div>
        <?php } ?>
    </div>
    <div class="d-flex flex-column justify-content-start gap-2 my-6 my-md-0 flex-grow-1 flight-block__to">
        <span class="d-block clr-primary-300"> <?= Yii::t('app', 'Куда') ?> </span>
        <h4 class="mb-0" style="display:flex; flex-direction: column; text-transform: lowercase;">
            <span style="width: fit-content;" class="info-popover" data-bs-toggle="popover" data-bs-trigger="hover" data-bs-content="<?= Yii::t('app', 'Дата прибытия') ?>"><?= Yii::$app->formatter->asDate($aviaTicket->time_arrival, 'php: d.m.Y') ?></span>
            <span style="width: fit-content;" class="info-popover" data-bs-toggle="popover" data-bs-trigger="hover" data-bs-content="<?= Yii::t('app', 'Время прибытия') ?>"><?= $aviaTicket->getTimeFormat($aviaTicket->time_arrival, 'php:h:i a') ?></span>
        </h4>
        <span class="d-block clr-neutral-700"> <span class="info-popover" data-bs-toggle="popover" data-bs-trigger="hover" data-bs-content="<?= Yii::t('app', 'Город прибытия') ?>"><?= $aviaTicket->cityArrival->title ?></span>, <b class="info-popover" data-bs-toggle="popover" data-bs-trigger="hover" data-bs-content="<?= $aviaTicket->aviaAirline->name ?? '' ?>"><?= $aviaTicket->short_name_avia_company ?></b> </span>
    </div>
</div>
<div class="flight-card__info text-center">
    <p class="mb-0 d-flex">
        <?php if ($aviaLuggageHand) { ?>
            <?= Yii::t('app', 'Ручная кладь') ?> : <span class="clr-primary-300"><?= $aviaLuggageHand->weight ?> <?= Yii::t('app', 'кг') ?></span>
        <?php } ?>
        <?php if ($aviaLuggageLuggage) { ?>
            <?= Yii::t('app', 'Багаж') ?> : <span class="clr-primary-300"><?= $aviaLuggageLuggage->weight ?> <?= Yii::t('app', 'кг') ?></span>
        <?php } ?>
        <?php if ($aviaLuggageOversize) { ?>
            <?= Yii::t('app', 'Негабаритный багаж') ?> : <span class="clr-primary-300"><?= $aviaLuggageOversize->weight ?> <?= Yii::t('app', 'кг') ?></span>
        <?php } ?>
    </p>
    <p class="mb-0 d-flex">
        <?= Yii::t('app', 'Класс') ?>:
        <span class="clr-primary-300">
            <?php $class[] = $aviaTicket->getClassArray($aviaTicket->class) ?>
            <?php if ($aviaTicket->aviaTransfers) { ?>
                <?php foreach ($aviaTicket->aviaTransfers as $key => $aviaTransfer) { ?>
                    <?php $class[] = $aviaTicket->getClassArray($aviaTransfer->class) ?>
                <?php } ?>
            <?php } ?>

            <?= implode(', ', array_unique($class)) ?>
        </span>
    </p>
    <p class="mb-0 d-flex">
        <?= Yii::t('app', 'В пути') ?>: <span class="d-block clr-primary-300" style="padding-left: 5px;"><?= $aviaTicket->calculateTimeDifference() ?></span>
    </p>
</div>

<?php

$this->registerJs('
    $(document).ready(function(){
        $(".info-popover").popover({
            html:true
        });
    });
', View::POS_READY);

?>