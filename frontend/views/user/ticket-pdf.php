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
    $logo = '<img src="https://ourtest.wts.online/img/users/profile/img_not_found.png" class="logo" />';
    if (!empty(Yii::$app->user->identity->userDetail->img)) {
        $logo = '<img class="logo" src="https://ourtest.wts.online/uploads/users/'.Yii::$app->user->identity->userDetail->img.'">';
    }
}
?>
<?php foreach ($modelOrder->orderItems as $orderItem) { ?>
    <?php
    $model = $orderItem->model;
    $modelPackage = Package::findOne(current($modelOrder->orderPackage)->package_id);
    $modelPackage->setTour($model->modelTour);
    $modeTypeRoom = RoomTypePlacement::findOne(['id' => $model->typesRoom]);
    $transfer = TransferType::findOne(['id' => $model->transferType]);
    $endDate = date('d.m.Y', strtotime("+".$model->numberOfNights." day", strtotime($model->startDate)));
    ?>

    <div class="ticket">
        <table>
            <tr>
                <td class="va-top">
                    <img src="https://jazeera.travel/img/mail/header_logo.png" class="header-logo">
                    <?= $logo ?>

                    <table style="width: 100%;">
                        <tr>
                            <td align="center" style="text-align: center">
                                <h1 class="title"><?= $model->title ?></h1> <br>
                            </td>
                        </tr>
                    </table>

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
                                    <?= !empty($modelPackage->tour->flight) ? $modelPackage->tour->flight : '' ?>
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

