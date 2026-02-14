<?php

use common\models\Country;
use common\models\Order;
use common\models\service\AdditionalService;
use common\models\Package;
use common\models\Tour;
use yii\helpers\Html;
use common\models\voucher\VoucherLogo;

/* @var $modelTourCore common\models\TourCore */
/* @var $numberVoucher string */
/* @var $model Order */
/* @var $userDetail common\models\UserDetail */
/* @var $user common\models\User */
/* @var $tourBasket common\models\TourBasket */
/* @var $tour common\models\Tour */
/* @var $isAgent bool */
/* @var $agentLogo string|bool */
/* @var $isOrderByFlight bool */
/* @var $countTourist int */
/* @var $modelAdditionalService AdditionalService */
/* @var $modelVoucherInfo \common\models\voucher\VoucherInfo */
/* @var $modelVoucherContacts \common\models\voucher\VoucherContacts */
/* @var $modelVoucherLogo \common\models\voucher\VoucherLogo */

$modelVoucherLogo = VoucherLogo::findOne(1);
?>

<body>
<div class="rebrand-voucher-body">
    <div class="rebrand-voucher__header">
        <table class="rebrand-voucher__header-info-table">
            <tr>
                <td class="rebrand-voucher__header-logo">
                    <img src="<?= $modelVoucherLogo->getVoucherLogo() ?>" width="250" alt="voucher-logo">
                </td>
                <td class="rebrand-voucher__header-info" style="font-size: 18pt;">
                    <span class="bold stroke" style="font-size: 28pt; text-transform: uppercase;">Voucher: №<?= $numberVoucher ?></span>
                    <br>
                    Принципал/пользователь: <?= $userDetail->full_name ?>
                    <br>
                    Дата выписки: <?= date('d.m.Y') ?>
                </td>
            </tr>
        </table>
    </div>
    <div class="rebrand-voucher__info">
        <table class="rebrand-table-order__info">
            <?php
            $preferredCityName = 'Медина';
            $numberOfNights = $modelTourCore->number_of_nights;

            $tourHotels = $modelTourCore->tourHotels;

            usort($tourHotels, function ($firstCity, $secondCity) use ($preferredCityName) {
                $firstPriorityCity = ($firstCity->hotel->city->title == $preferredCityName) ? 0 : 1;
                $secondPriorityCity = ($secondCity->hotel->city->title == $preferredCityName) ? 0 : 1;

                return $firstPriorityCity - $secondPriorityCity;
            });

            $firstPriorityCity = false;
            $hotelLastDate = null;
            $key = 0;

            $hotels = [];
            foreach ($tourHotels as $tourHotel) {
                $modelRoomTypePlacement = \common\models\RoomTypePlacement::getRoomTypePlacement((int)current($model->orderItems)->model->typesRoom);

                $tourDate = new DateTime($tour->start_date);

                if (count($tourHotels) === 1) {
                    $hotelStartDate = $tourDate;
                    $hotelEndDate = new DateTime($tourDate->format('Y-m-d'));
                    $hotelEndDate->modify('+' . $numberOfNights . ' days');
                } else {
                    if ($tourHotel->hotel->city->title == $preferredCityName) {
                        $hotelStartDate = $tourDate;

                        $hotelEndDate = new DateTime($hotelStartDate->format('Y-m-d'));
                        $hotelEndDate->modify('+3 days');

                        $firstPriorityCity = true;
                        $hotelLastDate = $hotelEndDate;
                    } else {
                        if ($firstPriorityCity) {
                            $hotelStartDate = new DateTime($hotelLastDate->format('Y-m-d'));
                            $hotelStartDate->modify('+1 day');

                            $hotelEndDate = new DateTime($hotelStartDate->format('Y-m-d'));
                            $hotelEndDate->modify('+' . ($numberOfNights - 4) . ' days');
                        } else {
                            $hotelStartDate = $tourDate;
                            $hotelEndDate = new DateTime($tourDate->format('Y-m-d'));
                            $hotelEndDate->modify('+' . $numberOfNights . ' days');
                        }
                    }
                }

                $hotels[] = $tourHotel->hotel->title;
            }

            $formattedHotelStartDate = !empty($hotelStartDate) ? $hotelStartDate->format('d.m.y') : '';
            $formattedHotelEndDate = !empty($hotelEndDate) ? $hotelEndDate->format('d.m.y') : '';
            ?>
            <tr>
                <th class="bold" colspan="4">Общая информация о заказе:</th>
            </tr>
            <tr>
                <td class="bold">Компания</td>
                <td>
                    <?= $modelTourCore->company_name ?>
                </td>
                <td class="bold">Страна</td>
                <td>
                    <?php
                    $result = [];
                    foreach ($modelTourCore->tourCoreCountryTo as $item) {
                        $result[] = $item->country->title;
                    }

                    echo implode(', ', $result);
                    ?>
                </td>
            </tr>
            <tr>
                <td class="bold">Багаж</td>
                <td><?= $tour->tourAirline[0]->weight ?? '' ?></td>
                <td class="bold">Виза</td>
                <td><?= $visa ?? null?></td>
            </tr>
        </table>
    </div>

    <?php if ($tour->tourAirline) { ?>
        <?php $last_key = array_key_last($tour->tourAirline); ?>
        <?php if ($tour->bus == 1) {
            $detailFlightTitle = 'Детали переезда:';
        } else {
            $detailFlightTitle = 'Детали перелета:';
        } ?>
        <div>
            <table class="rebrand-table-detail-flight" style="page-break-inside: avoid;">
                <tr>
                    <th class="bold" colspan="8" style="font-size: 32px"><?= $detailFlightTitle ?></th>
                </tr>
                <tr>
                    <td class="bold" rowspan="2" style="font-size: 20px">Рейс</td>
                    <td class="bold" rowspan="2" style="font-size: 20px">Время в пути</td>
                    <td class="bold" colspan="2" style="font-size: 20px">Город</td>
                    <td class="bold" colspan="2" style="font-size: 20px">Время</td>
                    <td class="bold" rowspan="2" style="font-size: 20px">Название авиакомпании</td>
                    <td class="bold" rowspan="2" style="font-size: 20px">Класс</td>
                </tr>
                <tr>
                    <td class="bold" style="font-size: 20px">Вылета</td>
                    <td class="bold" style="font-size: 20px">Прибытия</td>
                    <td class="bold" style="font-size: 20px">Вылета</td>
                    <td class="bold" style="font-size: 20px">Прибытия</td>
                </tr>

                <?php foreach ($tour->tourAirline as $key => $item) { ?>
                    <tr>
                        <td style="font-size: 20px"><?= $item->flight_name ?></td>
                        <td style="font-size: 20px"><?= $item->time_of_travel ?></td>
                        <td style="font-size: 20px"><?= $item->cityFrom->title ?></td>
                        <td style="font-size: 20px"><?= $item->cityTo->title ?></td>
                        <td style="font-size: 20px">
                            <?php
                            $timestampTimeDeparture = strtotime($item->time_departure);
                            $timeDeparture = date('H:i:s', $timestampTimeDeparture);

                            echo $timeDeparture;
                            ?>
                        </td>
                        <td style="font-size: 20px">
                            <?php
                            $timestampTimeArrival = strtotime($item->time_arrival);
                            $timeArrival = date('H:i:s', $timestampTimeArrival);

                            echo $timeArrival;
                            ?>
                        </td>
                        <td style="font-size: 20px"><?= $item->company_name ?></td>
                        <td style="font-size: 20px"><?= $item->class == 'economy' ? 'Эконом' : 'Бизнес'?></td>
                    </tr>
                <?php } ?>
            </table>
        </div>
    <?php } ?>

    <?php if ($model->orderTourist) { ?>
        <div>
            <table class="rebrand-table-tourist-info">
                <tr>
                    <th class="bold" colspan="7" style="font-size:28px">Проживание:</th>
                </tr>
                <tr>
                    <td class="bold" style="font-size:18px">Гостиница</td>
                    <td class="bold" style="font-size:18px">Город</td>
                    <td class="bold" style="font-size:18px">Размещение</td>
                    <td class="bold" style="font-size:18px">Тип номера</td>
                    <td class="bold" style="font-size:18px">Питание</td>
                    <td class="bold" style="font-size:18px">Период проживания</td>
                    <td class="bold" style="font-size:18px">Пометка</td>
                </tr>
                <?php
                $preferredCityName = 'Медина';
                $numberOfNights = $tour->tourCore->number_of_nights;


                $firstPriorityCity = false;
                $hotelLastDate = null;
                $key = 0;
                ?>

                <?php foreach ($tourHotels as $key => $tourHotel) {
                    $tourDate = new DateTime($tour->start_date);

                    if (count($tourHotels) === 1) {
                        $hotelStartDate = $tourDate;
                        $hotelEndDate = new DateTime($tourDate->format('Y-m-d'));
                        $hotelEndDate->modify('+' . $numberOfNights . ' days');
                    } else {
                        if ($tourHotel->hotel->city->title == $preferredCityName) {
                            $hotelStartDate = $tourDate;

                            $hotelEndDate = new DateTime($hotelStartDate->format('Y-m-d'));
                            $hotelEndDate->modify('+3 days');

                            $firstPriorityCity = true;
                            $hotelLastDate = $hotelEndDate;
                        } else {
                            if ($firstPriorityCity) {
                                $hotelStartDate = new DateTime($hotelLastDate->format('Y-m-d'));
                                $hotelStartDate->modify('+1 day');

                                $hotelEndDate = new DateTime($hotelStartDate->format('Y-m-d'));
                                $hotelEndDate->modify('+' . ($numberOfNights - 4) . ' days');
                            } else {
                                $hotelStartDate = $tourDate;
                                $hotelEndDate = new DateTime($tourDate->format('Y-m-d'));
                                $hotelEndDate->modify('+' . $numberOfNights . ' days');
                            }
                        }
                    }

                    $formattedHotelStartDate = $hotelStartDate->format('d.m.y');
                    $formattedHotelEndDate = $hotelEndDate->format('d.m.y');
                    ?>
                    <tr>
                        <td style="font-size:18px"><?= $tourHotel->hotel->title ?></td>
                        <td style="font-size:18px"><?= $tourHotel->hotel->city->title ?></td>
                            <?php if (!empty($modelRoomTypePlacement) && !empty($modelRoomTypePlacement->name)) { ?>
                                <?= \common\models\RoomTypePlacement::getTypeRoom($modelRoomTypePlacement->name) ?>
                            <?php } ?>
                        <td style="font-size:18px"><?= $tour->getFoodArrayForDropdown(current($model->orderItems)->model->tour_food_id) ?></td>
                        <td style="font-size:18px">
                            <?php if ($key == 0) { ?>
                                <?= $tour->getRangeDaysMedina() ?>
                            <?php } else { ?>
                                <?= $tour->getRangeDaysMecca() ?>
                            <?php } ?>
                        </td>
                        <td style="font-size:18px"><?= $tour->tourAccommodation[$key]->note ?? '' ?></td>
                    </tr>
                <?php } ?>
            </table>
        </div>
    <?php } ?>

    <?php if ($model->orderTourist) { ?>
        <div>
            <table class="rebrand-table-tourist-info">
                <tr>
                    <th class="bold" colspan="6">Список туристов:</th>
                </tr>
                <tr>
                    <td class="bold">Имя фамилия:</td>
                    <td class="bold">Пол:</td>
                    <td class="bold">Дата рождения:</td>
                    <td class="bold">Номер паспорта:</td>
                    <td class="bold">Срок окончания паспорта:</td>
                    <td class="bold">Гражданство:</td>
                </tr>
                <?php foreach ($model->orderTourist as $key => $tourist) { ?>
                    <tr>
                        <td><?= $tourist->last_name . ' ' . $tourist->first_name ?></td>
                        <td><?= $result->gender == 1 ? 'Мужской' : 'Женский' ?></td>
                        <td><?= Yii::$app->formatter->asDateTime($tourist->date_of_birth, 'php:d.m.Y') ?></td>
                        <td>
                            <?php if ($tourist->not_document == 1) { ?>
                                <?= 'Не выдан' ?>
                            <?php } else { ?>
                                <?= $tourist->passport_number ?>
                            <?php } ?>
                        </td>
                        <td>
                            <?php if (!empty($tourist->passport_validity_period)) { ?>
                                <?= Yii::$app->formatter->asDateTime($tourist->passport_validity_period, 'php:d.m.Y') ?>
                            <?php } ?>
                        </td>
                        <td>
                            <?php $country = Country::findOne($tourist->nationality); ?>
                            <?= $country->title ?? '' ?>
                        </td>
                    </tr>
                <?php } ?>
            </table>
        </div>
    <?php } ?>

    <?php if ($tour->tourTransport || $model->orderAdditionalStandardServices || $model->orderAdditionalTrainServices || $model->orderAdditionalTransferServices) { ?>
        <div>
            <table class="rebrand-table-transfer-info" style="page-break-inside: avoid;">
                <tr>
                    <th class="bold" colspan="6">Трансфер и дополнительные услуги</th>
                </tr>
                <?php if ($tour->tourTransport) { ?>
                    <?php foreach ($tour->tourTransport as $key => $item) { ?>
                        <tr>
                            <?php if ($key === 0) { ?>
                                <td class="bold">Трансфер:</td>
                            <?php } else { ?>
                                <td></td>
                            <?php } ?>
                            <td><?= $item->bus ?></td>
                            <td><?= $item->from . ' - ' . $item->to ?></td>
                            <td></td>
                            <td></td>
                            <td></td>
                        </tr>
                    <?php } ?>
                <?php } ?>

                <?php if ($model->orderAdditionalStandardServices || $model->orderAdditionalTrainServices || $model->orderAdditionalTransferServices) { ?>
                    <?php
                    $result = [];

                    $methodAdditionalService = [
                        'getOrdersAddServiceTransfer',
                        'getOrdersAddServiceTrain',
                        'getOrdersAddServiceStandard',
                    ];

                    $typeAdditionalService = [
                        AdditionalService::TYPE_TRANSFER,
                        AdditionalService::TYPE_TRAIN,
                        AdditionalService::TYPE_STANDARD,
                    ];

                    foreach($methodAdditionalService as $method) {
                        foreach ($typeAdditionalService as $type) {
                            $modelOrdersAddService = $modelAdditionalService->$method(
                                $type,
                                $model->id
                            );

                            foreach ($modelOrdersAddService as $item) {
                                $result[] = $item->additionalService->name;
                            }
                        }
                    }
                    ?>

                    <?php foreach ($result as $key => $item) { ?>
                        <tr>
                            <?php if ($key === 0) { ?>
                                <td class="bold">Дополнительные услуги:</td>
                            <?php } else { ?>
                                <td></td>
                            <?php } ?>
                            <td><?= $item ?></td>
                            <td></td>
                            <td></td>
                            <td></td>
                            <td></td>
                        </tr>
                    <?php } ?>
                <?php } ?>
            </table>
        </div>
    <?php } ?>

    <?php if ($modelTourCore->tourCoreVoucherInfo) { ?>
        <div style="width: 90%; margin: 0 auto;">
            <div class="rebrand-additional-information__title"><i>Дополнительная информация</i></div>
            <?php
            $last_key = array_key_last($modelTourCore->tourCoreVoucherInfo);
            foreach ($modelTourCore->tourCoreVoucherInfo as $key => $item) { ?>
                <table style="<?= $key === 0 ? 'padding-top: 0; padding-bottom: 20pt;' : 'padding-top: 20pt;' ?>page-break-inside: avoid;" class="no-border rebrand-additional-info__table">
                    <tr>
                        <td class="no-border" style="text-align: left;">
                            <span class="bold" style="font-size: 11pt;"><?= $item->title; ?></span>
                            <br>
                            <span style="font-size: 10pt;"><?= nl2br($item->desc); ?></span>
                        </td>
                    </tr>
                </table>
            <?php } ?>
        </div>
    <?php } ?>
</div>
</body>