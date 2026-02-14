<?php

use common\models\Order;
use common\models\Package;
use common\models\RoomTypePlacement;
use common\models\TransferType;

/* @var $this yii\web\View */
/* @var $orderId int */
/* @var $modelOrder Order */
/* @var $ticketNumber string */
?>

<?php
    $logo = '<img src="https://jazeera.travel/img/mail/logo_origin.png" class="logo" />';
    if (Yii::$app->user->identity->isAgent()) {
        $logo = '<img src="https://ourtest.wts.online/img/users/profile/img_not_found.png" class="logo-default" />';
        if (!empty(Yii::$app->user->identity->userDetail->img)) {
            $logo = '<div class="logo-user" style="background-image: url(https://ourtest.wts.online/uploads/users/'.Yii::$app->user->identity->userDetail->img.')"></div>';
        }
    }
?>
<?php foreach ($modelOrder->orderItems as $orderItem) { ?>
    <?php
        $model = $orderItem->model;
        $modelPackage = Package::findOne(current($modelOrder->orderPackage)->package_id);
        $modeTypeRoom = RoomTypePlacement::findOne(['id' => $model->typesRoom]);
        $transfer = TransferType::findOne(['id' => $model->transferType]);
        $endDate = date('d.m.Y', strtotime("+".$model->numberOfNights." day", strtotime($model->startDate)));
    ?>

    <div class="ticket">
        <table>
            <tr>
                <td class="va-top">
                    <div class="header_logo">
                        <?= $logo ?>
                    </div>

                    <h1 class="title"><?= $model->title ?></h1>

                    <div class="content">
                        <?= $modelPackage->ticket_desc ?>
                    </div>
                </td>
                <td class="ticket_sidebar va-top">
                    <p class="ticket_sidebar_title">№ <?= $ticketNumber ?></p>

                    <div class="info_item">
                        <table>
                            <tr>
                                <td class="ticket_item_img"><img src="https://ourtest.wts.online/img/mail/icon _clock time_.png"></td>
                                <td class="ticket_item_title">Заезд</td>
                                <td class="ticket_item_value"><?= $model->startDate ?></td>
                            </tr>
                        </table>
                    </div>
                    <div class="info_item">
                        <table>
                            <tr>
                                <td class="ticket_item_img"><img src="https://ourtest.wts.online/img/mail/icon _clock time_.png"></td>
                                <td class="ticket_item_title">Выезд</td>
                                <td class="ticket_item_value"><?= $endDate ?></td>
                            </tr>
                        </table>
                    </div>
                    <div class="info_item">
                        <table>
                            <tr>
                                <td class="ticket_item_img"><img src="https://ourtest.wts.online/img/mail/icon_bed_single_hotel_.png"></td>
                                <td class="ticket_item_title">Перелёт</td>
                                <td class="ticket_item_value">
                                    <?= $model->flight ?>
                                </td>
                            </tr>
                        </table>
                    </div>
                    <div class="info_item">
                        <table>
                            <tr>
                                <td class="ticket_item_img"><img src="https://ourtest.wts.online/img/mail/icon_tour.png"></td>
                                <td class="ticket_item_title">Тур</td>
                                <td class="ticket_item_value">
                                    <?= $model->title ?>
                                </td>
                            </tr>
                        </table>
                    </div>
                    <div class="info_item">
                        <table>
                            <tr>
                                <td class="ticket_item_img"><img src="https://ourtest.wts.online/img/mail/icon_weather_night.png"></td>
                                <td class="ticket_item_title">Ночей</td>
                                <td class="ticket_item_value">
                                    <?= $model->numberOfNights ?>
                                </td>
                            </tr>
                        </table>
                    </div>
                    <div class="info_item">
                        <table>
                            <tr>
                                <td class="ticket_item_img"><img src="https://ourtest.wts.online/img/mail/icon_restaurant_fine.png"></td>
                                <td class="ticket_item_title">Питание</td>
                                <td class="ticket_item_value">
                                    <?= $modelPackage->nutrition ?>
                                </td>
                            </tr>
                        </table>
                    </div>
                    <div class="info_item">
                        <table>
                            <tr>
                                <td class="ticket_item_img"><img src="https://ourtest.wts.online/img/mail/icon_conference_room.png"></td>
                                <td class="ticket_item_title">Размещение</td>
                                <td class="ticket_item_value">
                                    <?= $modeTypeRoom->name ?>
                                </td>
                            </tr>
                        </table>
                    </div>
                    <div class="info_item">
                        <table>
                            <tr>
                                <td class="ticket_item_img"><img src="https://ourtest.wts.online/img/mail/icon_car.png"></td>
                                <td class="ticket_item_title">Трансфер</td>
                                <td class="ticket_item_value">
                                    <?= $transfer->title ?> (<?= $transfer->place_count ?> мест)
                                </td>
                            </tr>
                        </table>
                    </div>
                </td>
            </tr>
        </table>
    </div>

<?php } ?>

<style>
    .ticket {
        background: #FFFFFF;
        border: 1px solid #B0B0B0;
        border-radius: 12px;
        padding: 12px;
        width: 754px;
    }
    .header_logo {
        background-image: url("https://jazeera.travel/img/mail/header_logo.png");
        width: 522px;
        height: 55px;
    }
    .logo {
        position: relative;
        left: 8px;
        top: 11px;
    }
    .logo-default {
        position: relative;
        left: 10px;
        top: 9px;
        height: 37px;
    }
    .logo-user {
        width: 50px;
        height: 50px;
        background-position: center;
        background-size: cover;
        border-radius: 50%;
        position: relative;
        left: 3px;
        top: 2px;
    }
    .content {
        background: rgba(171,171,171,0.33);
        border-radius: 5px;
        width: 472px;
        min-height: 209px;
        margin: 0 auto;
        padding: 10px;
        font-style: normal;
        font-weight: 400;
        font-size: 13px;
        line-height: 16px;
        color: #353A3F;
    }

    .title {
        text-align: center;
        font-style: normal;
        font-weight: 700;
        font-size: 22px;
        line-height: 13px;
        color: #000000;
    }

    .va-top {
        vertical-align: top;
    }

    .ticket_sidebar {
        width: 206px;
        padding-left: 14px;
    }

    .ticket_sidebar_title {
        font-style: normal;
        font-weight: 400;
        font-size: 21px;
        line-height: 13px;
        color: #000000;
        margin-top: 12px;
        margin-bottom: 15px;
    }

    .info_item {
        background: #E0DFDF;
        border: 1px solid #CFCFCF;
        border-radius: 3px;
        margin-bottom: 5px;
        padding: 0 5px;
    }

    .info_item table {
        width: 100%;
    }

    .ticket_item_img {
        width: 15px;
    }
    .ticket_item_title {
        font-style: normal;
        font-weight: 400;
        font-size: 12px;
        line-height: 13px;
        color: #353A3F;
    }

    .ticket_item_value{
        font-style: normal;
        font-weight: 400;
        font-size: 10px;
        line-height: 8px;
        color: #7F7F7F;
        text-align: right;
    }
</style>
