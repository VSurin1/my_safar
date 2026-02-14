<?php

use common\models\Order;

/* @var $modelTourCore common\models\TourCore */
/* @var $numberVoucher string */
/* @var $model Order */
/* @var $tour common\models\Tour */
/* @var $isAgent bool */
/* @var $agentLogo string|bool */
/* @var $isOrderByFlight bool */
/* @var $countTourist int */
?>

<div class="vaucher">
    <div class="vaucher__union">
        <table>
            <tr>
                <td style="width: 900px">
                    <img src="https://ourtest.wts.online/img/icons/default_man.png" alt="Safar Travel" class="vaucher__photo" style="height: 50px" />
                </td>
                <td style="text-align: right">
                    <img src="https://jazeera.travel/img/logo.png" alt="Safar Travel" class="vaucher__photo" style="height: 50px" />
                </td>
            </tr>
        </table>
    </div>
    <div class="vaucher__data">
        Issue Date: <?= date('d/m/Y', $model->created_at) ?>
    </div>
    <div class="vaucher__title_main">
        Sale Voucher
    </div>
    <div class="vaucher__table">
        <table>
            <thead>
            <tr>
                <td style="width: 25%; font-family: 'Open Sans', sans-serif;"><b>Voucher No / Номер ваучера</b></td>
                <td style="width: 25%;"><?= $numberVoucher ?></td>
                <td style="width: 25%;"><b>Total Pax / Количество человек</b></td>
                <td style="width: 25%;"><?= $countTourist ?></td>
            </tr>
            </thead>
            <tbody>
            <tr>
                <td style="width: 25%;"><b>Туроператор группы</b></td>
                <td style="width: 25%;"><?= $tour->guide->leader_group ?></td>
                <td style="width: 25%;"><b>Operator Name / Название оператора</b></td>
                <td style="width: 25%;"><?= $tour->name_operator ?></td>
            </tr>
            <tr>
                <td style="width: 25%;"><b>Время пересадки</b></td>
                <td style="width: 25%;"><?= $modelTourCore->transfer_time ?></td>
                <td style="width: 25%;"><b>С перелетом или без</b></td>
                <td style="width: 25%;"><?php foreach ($model->orderPackage as $item) { ?>
                        <?= ((!empty(current($model->orderItems)->model->from_city)) ? 'Тур с перелетом - ' . current($model->orderItems)->model->tourCore->flight : 'Тур без перелета') ?>
                    <?php }?></td>
            </tr>
            </tbody>
        </table>
    </div>
    <div class="vaucher__title">
        Flight Details / Детали рейсов
    </div>
    <div class="vaucher__table">
        <table>
            <thead>
            <tr>
                <td style="width: 20%;"><b>Airlines / Авиакомпания</b></td>
                <td style="width: 50%;"><b>Flight data / Данные о полёте</b></td>
                <td style="width: 30%;"><b>Baggage / Багаж</b></td>
            </tr>
            </thead>
            <tbody>
            <tr>
                <td style="width: 20%;"><?= !empty($tour->tourBasketInfoVoyage[1]) ? $tour->tourBasketInfoVoyage[1]->airlines : '' ?></td>
                <td style="width: 50%;">
                    <div class="vaucher__table_union">
                        <table style="border: 0">
                            <tr  style="border: 0">
                                <td  style="border: 0">
                                    <div style="padding-left: 10px; margin-right: 40px; width: 210px;">
                                        <h3 style="font-size: 16px; text-align: left; color: #000000;">Вылет:</h3>
                                        <?php if ($tour->tourFlightsDeparture) { ?>
                                            <?php foreach ($tour->tourFlightsDeparture as $item) { ?>
                                                <div style="font-size: 12px; color: #000; text-align: left;">
                                                    Откуда: <?= $item->from ?>
                                                    <div style="font-size: 12px; color: #000; text-align: left;">
                                                        Дата <?= date('d-m-Y', strtotime($item->date)) ?>
                                                    </div>
                                                </div>
                                                <div style="font-size: 12px; color: #000; text-align: left;">
                                                    Куда: <?= $item->to ?>
                                                    <div style="font-size: 12px; color: #000; text-align: left;">
                                                        Дата <?= date('d-m-Y', strtotime($item->date_to)) ?>
                                                    </div>
                                                </div>
                                                <div style="margin-bottom: 3px"></div>
                                            <?php } ?>
                                        <?php } ?>
                                    </div>
                                </td>
                                <td  style="border: 0">
                                    <div style="padding-left: 10px; width: 210px;">
                                        <h3 style=" font-size: 16px; text-align: left; color: #000000;">Прилет:</h3>
                                        <?php if ($tour->tourFlightsArrival) { ?>
                                            <?php foreach ($tour->tourFlightsArrival as $item) { ?>
                                                <div style="font-size: 12px; color: #000; text-align: left;">
                                                    <div style="height: 5px"></div>
                                                    Откуда: <?= $item->from ?>
                                                    <div style="font-size: 12px; color: #000; text-align: left;">
                                                        <div style="height: 5px"></div>
                                                        Дата <?= date('d-m-Y', strtotime($item->date)) ?>
                                                    </div>
                                                </div>
                                                <div style="font-size: 12px; color: #000; text-align: left;">
                                                    <div style="height: 5px"></div>
                                                    Куда: <?= $item->to ?>
                                                    <div style="font-size: 12px; color: #000; text-align: left;">
                                                        Дата <?= date('d-m-Y', strtotime($item->date_to)) ?>
                                                    </div>
                                                </div>
                                                <div style="margin-bottom: 3px"></div>
                                            <?php } ?>
                                        <?php } ?>
                                    </div>
                                </td>
                            </tr>
                        </table>
                    </div>
                </td>
                <td style="width: 30%;"><?= $tour->baggage ?></td>
            </tr>
            </tbody>
        </table>
    </div>
    <?php if ($tour->tourAccommodation) { ?>
        <div class="vaucher__title">
            Hotel Information / Информация по отелям
        </div>
        <?php foreach ($tour->tourAccommodation as $key => $item) { ?>
            <div class="vaucher__table">
                <table>
                    <thead>
                    <tr>
                        <?php if ($key == 0) { ?>
                            <td style="width: 50%"><b>Name / Название отеля в Медина</b></td>
                        <?php } else { ?>
                            <td style="width: 50%"><b>Name / Название отеля в Мекке</b></td>
                        <?php } ?>
                        <td style="width: 50%"><?= $item->name ?></td>
                    </tr>
                    </thead>
                </table>
            </div>
            <div class="vaucher__table">
                <table>
                    <tbody>
                    <tr>
                        <?php if (!empty(trim($item->meal))) { ?>
                            <td style="width: 16.6666666667%;"><b>Room Type / Тип номера</b></td>
                            <td style="width: 16.6666666667%;"><b>Board Type / Тип питания</b></td>
                        <?php } else { ?>
                            <td style="width: 33.333%;"><b>Room Type / Тип номера</b></td>
                        <?php } ?>
                        <td style="width: 16.6666666667%;"><b>Check-in / Дата заезда</b></td>
                        <td style="width: 25%;"><b>Check- out / Дата выезда</b></td>
                        <td style="width: 25%;"><b>Guests / Имена гостей</b></td>
                    </tr>
                    </tbody>
                </table>
            </div>
            <div class="vaucher__table">
                <table>
                    <thead>
                    <tr>
                        <?php if (!empty(trim($item->meal))) { ?>
                            <td style="width: 16.6666666667%;"><?= $item->type_of_room ?></td>
                            <td style="width: 16.6666666667%;"><?= $item->meal ?></td>
                        <?php } else { ?>
                            <td style="width: 33.333%;"><?= $item->type_of_room ?></td>
                        <?php } ?>
                        <td style="width: 16.6666666667%;"><?= date('d.m.Y', strtotime($item->check_in)) ?></td>
                        <td style="width: 25%;"><?= date('d.m.Y', strtotime($item->check_out)) ?></td>
                        <td style="width: 25%;">
                            <?php foreach ($model->orderTourist as $item) { ?>
                                <div style="margin-bottom: 10px; display: block;"><?= $item->last_name . ' ' . $item->first_name ?></div>
                            <?php } ?>
                        </td>
                    </tr>
                    </thead>
                </table>
            </div>
        <?php } ?>
    <?php } ?>

    <div class="vaucher__title">
        Transfer Details / Детали трансфера
    </div>
    <div class="vaucher__table">
        <table>
            <thead>
            <tr>
                <td style="width: 16.6666666667%;"><b>Date / Дата</b></td>
                <td style="width: 16.6666666667%;"><b>Type / Тип</b></td>
                <td style="width: 16.6666666667%;"><b>Vehicle / Транспорт</b></td>
                <td style="width: 16.6666666667%;"><b>Description / Описание</b></td>
                <td style="width: 16.6666666667%;"><b>Flight Code / Номер рейса</b></td>
                <td style="width: 16.6666666667%;"><b>Pickup / Время трансфера</b></td>
            </tr>
            </thead>
            <tbody>
            <tr>
                <td style="width: 16.6666666667%;"><?= date('d.m.Y', strtotime($tour->start_date)) ?></td>
                <td style="width: 16.6666666667%;"><?= $modelTourCore->transfer->type ?></td>
                <td style="width: 16.6666666667%;"><?= $modelTourCore->transfer->title ?></td>
                <td style="width: 16.6666666667%;"><?= $modelTourCore->transfer->desc ?></td>
                <td style="width: 16.6666666667%;"><?= $modelTourCore->transfer->flight_code ?></td>
                <td style="width: 16.6666666667%;"><?= $modelTourCore->transfer->pick_up ?></td>
            </tr>
            </tbody>
        </table>
    </div>
    <div class="vaucher__table">
        <table>
            <thead>
            <tr>
                <td style="width: 100%"><?= $modelTourCore->transfer->desc_second ?></td>
            </tr>
            </thead>
        </table>
    </div>
    <div class="vaucher__title">
        Наши адреса
    </div>
    <div class="vaucher__table">
        <table>
            <thead>
            <tr>
                <td style="width: 50%"><?= $modelTourCore->call_center ?></td>
                <td style="width: 33%"><?= $modelTourCore->baggage ?></td>
            </tr>
            </thead>
        </table>
    </div>

    <?php foreach ($modelTourCore->tourCoreVoucherInfo as $item) { ?>
        <div class="vaucher__title">
            <?= $item->title ?>
        </div>
        <div class="vaucher__table">
            <table>
                <thead>
                <tr>
                    <td class="table-desc"><?= $item->desc ?></td>
                </tr>
                </thead>
            </table>
        </div>
    <?php } ?>
</div>