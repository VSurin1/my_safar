<?php

use common\models\Order;
use common\models\Package;

/* @var $modelTourCore common\models\TourCore */
/* @var $numberVoucher string */
/* @var $model Order */
/* @var $userDetail common\models\UserDetail */
/* @var $tourBasket common\models\TourBasket */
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
                    <?php if (!Yii::$app->user->isGuest && Yii::$app->user->identity->isAgent()) { ?>
                        <?php if ($userDetail->img === false) { ?>
                            <img src="https://umrahajj.online/img/icons/default_man.png" alt="Safar Travel" class="vaucher__photo" style="height: 50px" />
                        <?php } else { ?>
                            <img src="<?= Yii::$app->params['frontSite'] . '/uploads/users/' . $userDetail->img ?>" alt="Safar Travel" class="vaucher__photo" style="height: 50px" />
                        <?php } ?>
                    <?php } ?>
                </td>
                <td style="text-align: right">
                    <img src="https://umrahajj.online/img/logo.png" alt="Safar Travel" class="vaucher__photo" style="height: 50px" />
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
                <td style="width: 25%;"><b>Дата заказа</b></td>
                <td style="width: 25%;"><?= Yii::$app->formatter->asDateTime($model->created_at, 'php:M d, Y G:i:s') ?></td>
            </tr>
            </thead>
            <tbody>
            <tr>
                <td style="width: 25%;"><b>ФИО</b></td>
                <td style="width: 25%;"><?php
                    if (!empty(current($model->user->userDetail)['full_name'])) {
                        echo (current($model->user->userDetail)['full_name']);
                    } else {
                        echo ($model->user->userDetail->last_name . ' ' . $model->user->userDetail->first_name . ' ' . $model->user->userDetail->middle_name);
                    }
                    ?></td>
                <td style="width: 25%;"><b>Телефон</b></td>
                <td style="width: 25%;"><?= $model->customer_phone ? $model->customer_phone : current($model->orderCustomer)->phone ?></td>
            </tr>
            </tbody>
        </table>
    </div>
    <div class="vaucher__title">
        Tour Details / Детали тура
    </div>
    <div class="vaucher__table">
        <table>
            <thead>
            <tr>
                <td style="width: 25%;"><b>С перелетом или без</b></td>
                <td style="width: 25%;">
                    <?php foreach ($model->orderPackage as $item) { ?>
                        <?= ((!empty(current($model->orderItems)->model->from_city)) ? 'Тур с перелетом' : 'Тур без перелета') ?>
                    <?php }?>
                </td>
                <td style="width: 25%;"><b>Дата тура</b></td>
                <td style="width: 25%;"><?= current($model->orderItems)->model->startDate ?></td>
            </tr>
            </thead>
            <tbody>
            <tr>
                <td style="width: 25%;"><b>Время пересадки</b></td>
                <td style="width: 25%;"><?= $modelTourCore->transfer_time ?></td>
                <td style="width: 25%;"><b>Количество человек</b></td>
                <td style="width: 25%;"><?= $countTourist ?></td>
            </tr>
            <tr>
                <td style="width: 25%;"><b>Виза</b></td>
                <td style="width: 25%;"><?= current($model->orderItems)->model->tourCore->getVisa(current($model->orderItems)->model->tourCore->visa) ?></td>
                <td style="width: 25%;"><b>Ночей</b></td>
                <td style="width: 25%;"><?= current($model->orderItems)->model->numberOfNights ?></td>
            </tr>
            <tr>
                <td style="width: 25%;"><b>Пакет</b></td>
                <td style="width: 25%;"><?= current($model->orderItems)->model->title ?></td>
                <td style="width: 25%;"><b>Заезд</b></td>
                <td style="width: 25%;"><?= current($model->orderItems)->model->startDate . ' / ' . current($model->orderItems)->model->tours['start_time'] ?></td>
            </tr>
            <tr>
                <td style="width: 25%;"><b>Проживание в отелях</b></td>
                <td style="width: 25%;"><?= current($model->orderPackage)->package->name ?></td>
                <td style="width: 25%;"><b>Туроператор группы</b></td>
                <td style="width: 25%;">
                    <?php
                    if (empty(current($model->orderItems)->model->modelTour->guide->leader_group)) {
                        echo current($model->orderItems)->model->tourCore->guide->leader_group;
                    } else {
                        echo current($model->orderItems)->model->modelTour->guide->leader_group;
                    }
                    ?>
                </td>
            </tr>
            <tr>
                <td style="width: 25%;"><b>Размещение</b></td>
                <td style="width: 25%;"><?= current($model->orderPackage)->typesRoomNameX ?></td>
                <td style="width: 25%;"><b>Питание</b></td>
                <td style="width: 25%;"><?= current($model->orderItems)->model->tourCore->food ?></td>
            </tr>
            </tbody>
        </table>
    </div>
    <?php if ((!empty(current($model->orderItems)->model->from_city))) { ?>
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
                            <table>
                                <tr>
                                    <td>
                                        <div style="padding-left: 10px; margin-right: 40px; width: 210px;">
                                            <h3 style="font-size: 16px; text-align: left; color: #000000;">Вылет:</h3>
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
                                        </div>
                                    </td>
                                    <td>
                                        <div style="padding-left: 10px; width: 210px;">
                                            <h3 style=" font-size: 16px; text-align: left; color: #000000;">Прилет:</h3>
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
                                        </div>
                                    </td>
                                </tr>
                            </table>
                        </div>
                    </td>
                    <td style="width: 30%;"><?= $tour->baggage . ' кг' ?></td>
                </tr>
                </tbody>
            </table>
        </div>
    <?php } ?>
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
                            <td style="width: 50%"><b>Name / Название отеля</b></td>
                        <?php } else { ?>
                            <td style="width: 50%"><b>Name / Название отеля</b></td>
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
                        <?php if (!empty(trim($item->meal)) && current($model->orderItems)->model->has_food) { ?>
                            <td style="width: 25%;"><b>Room Type / Тип номера</b></td>
                            <td style="width: 25%;"><b>Board Type / Тип питания</b></td>
                        <?php } else { ?>
                            <td style="width: 50%;"><b>Room Type / Тип номера</b></td>
                        <?php } ?>
                        <td style="width: 25%;"><b>Check-in / Дата заезда</b></td>
                        <td style="width: 25%;"><b>Check- out / Дата выезда</b></td>
                    </tr>
                    </tbody>
                </table>
            </div>
            <div class="vaucher__table">
                <table>
                    <thead>
                    <tr>
                        <?php if (!empty(trim($item->meal)) && current($model->orderItems)->model->has_food) { ?>
                            <td style="width: 25%;"><?= $item->type_of_room ?></td>
                            <td style="width: 25%;"><?= $item->meal ?></td>
                        <?php } else { ?>
                            <td style="width: 50%;"><?= $item->type_of_room ?></td>
                        <?php } ?>
                        <td style="width: 25%;"><?= date('d.m.Y', strtotime($item->check_in)) ?></td>
                        <td style="width: 25%;"><?= date('d.m.Y', strtotime($item->check_out)) ?></td>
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
    <div class="vaucher__title">
        Guests Details / Информация по гостям
    </div>
    <div class="vaucher__table">
        <table>
            <thead>
            <tr>
                <td style="width: 12.5%;"><b>Пол</b></td>
                <td style="width: 12.5%;"><b>ФИО</b></td>
                <td style="width: 12.5%;"><b>E-mail</b></td>
                <td style="width: 12.5%;"><b>Телефон</b></td>
                <td style="width: 12.5%;"><b>Дата рождения</b></td>
                <td style="width: 12.5%;"><b>Номер и серия паспорта</b></td>
                <td style="width: 12.5%;"><b>Срок окончания паспорта</b></td>
                <td style="width: 12.5%;"><b>Гражданство</b></td>
            </tr>
            </thead>
            <tbody>
            <?php foreach ($model->orderTourist as $key => $tourist) { ?>
                <tr>
                    <td style="width: 12.5%;"><?= $tourist->gender == 1 ? 'Мужской' : 'Женский' ?></td>
                    <td style="width: 12.5%;"><?= $tourist->first_name . (empty($tourist->last_name) ? '' : ' ' . $tourist->last_name) ?></td>
                    <td style="width: 12.5%;"><?= $tourist->email ?></td>
                    <td style="width: 12.5%;"><?= $tourist->phone ?></td>
                    <td style="width: 12.5%;"><?= Yii::$app->formatter->asDateTime($tourist->date_of_birth, 'php:d.m.Y') ?></td>
                    <td style="width: 12.5%;"><?= $tourist->passport_number ?></td>
                    <td style="width: 12.5%;"><?= Yii::$app->formatter->asDateTime($tourist->passport_validity_period, 'php:d.m.Y') ?></td>
                    <td style="width: 12.5%;"><?= $tourist->countryName ?></td>
                </tr>
            <?php } ?>
            </tbody>
        </table>
    </div>
    <?php if (!empty($modelTourCore->call_center) && !empty($modelTourCore->baggage)) { ?>
        <div class="vaucher__title">
            Наши адреса
        </div>
        <div class="vaucher__table">
            <table>
                <thead>
                <tr>
                    <td style="width: 50%"><?php
                        echo $modelTourCore->call_center;
                        ?></td>
                    <td style="width: 33%">
                        <?php
                        echo $modelTourCore->baggage;
                        ?>
                    </td>
                </tr>
                </thead>
            </table>
        </div>
    <?php } ?>

    <?php foreach ($modelTourCore->tourCoreVoucherInfo as $item) { ?>
        <div class="vaucher__title">
            <?= $item->title ?>
        </div>
        <div class="vaucher__table">
            <table>
                <thead>
                <tr>
                    <td class="table-desc"><?= nl2br($item->desc) ?></td>
                </tr>
                </thead>
            </table>
        </div>
    <?php } ?>
</div>