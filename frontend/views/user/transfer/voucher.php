<?php

use common\models\transfer\TransferOrder;
use common\models\UserDetail;
use common\models\User;

/* @var $modelTransferOrder TransferOrder */
/* @var $userDetail UserDetail */
/* @var $user User */
/* @var $modelVoucherInfo \common\models\voucher\VoucherInfo */
/* @var $modelVoucherContacts \common\models\voucher\VoucherContacts */
/* @var $modelVoucherLogo \common\models\voucher\VoucherLogo */
?>

<body>
    <div class="voucher">
        <div class="voucher-header">
            <table class="no-border">
                <?php if (!Yii::$app->user->isGuest && Yii::$app->user->identity->isAgent()) { ?>
                    <tr>
                        <td class="no-border" style="text-align: left; width: 33%;">
                            <img src="<?= Yii::$app->params['frontSite'] . '/uploads/voucher-logo/' . $modelVoucherLogo->logo ?>" style="height: 70px; object-fit: cover;">
                        </td>
                        <td class="no-border" style="text-align: center; width: 33%;">
                            <h1 style="font-weight: normal">Voucher: №<?= date('dmy') . ' - ' . $modelTransferOrder->id ?></h1>
                        </td>
                        <td class="no-border" style="text-align: right; width: 28%;">
                            <p style="font-size: 11px;">Заказчик: <?= $userDetail->full_name ?></p>
                            <p style="font-size: 11px;">Дата печати ваучера: <?= date('d.m.Y') ?></p>
                        </td>
                        <td class="no-border" style="text-align: right; width: 5%;">
                            <?php if ($userDetail->img === false) { ?>
                                <img src="<?= Yii::$app->params['frontSite'] . '/img/icons/default_man.png' ?>" alt="Safar Travel" class="vaucher__photo" style="height: 50px;">
                            <?php } else { ?>
                                <img src="<?= Yii::$app->params['frontSite'] . '/uploads/users/' . $userDetail->img ?>" alt="Safar Travel" class="vaucher__photo" style="height: 50px;">
                            <?php } ?>
                        </td>
                    </tr>
                <?php } else { ?>
                    <tr>
                        <td class="no-border" style="text-align: left; width: 33%;">
                            <img src="<?= Yii::$app->params['frontSite'] . '/uploads/voucher-logo/' . $modelVoucherLogo->logo ?>" style="height: 70px; object-fit: cover;">
                        </td>
                        <td class="no-border" style="text-align: center; width: 33%;">
                            <h1 style="font-weight: normal">Voucher: №<?= date('dmy') . ' - ' . $modelTransferOrder->id ?></h1>
                        </td>
                        <td class="no-border" style="text-align: right; width: 33%;">
                            <p style="font-size: 11px;">Заказчик: <?= $userDetail->full_name ?></p>
                            <p style="font-size: 11px;">Дата печати ваучера: <?= date('d.m.Y') ?></p>
                        </td>
                    </tr>
                <?php } ?>
            </table>
        </div>

        <div class="voucher-body">
            <h2><?= !empty($modelVoucherInfo->transfer_first_title) ? $modelVoucherInfo->transfer_first_title : 'Информация о заказе'; ?></h2>
            <table class="first-table">
                <tr>
                    <td class="row-label">Роль</td>
                    <td>
                        <?php
                            if ($user->firstRole->description == 'Пользователь') {
                                echo 'Турист';
                            } else {
                                echo ($user->firstRole->description);
                            }
                        ?>
                    </td>
                    <td class="row-label">Статус</td>
                    <td>
                        <?= TransferOrder::getStatuses()[$modelTransferOrder->status] . ' ($' . $modelTransferOrder->fullPrice . ')' ?>
                    </td>
                    <td class="row-label">ФИО</td>
                    <td><?= $userDetail->full_name ? $userDetail->full_name : $userDetail->last_name . ' ' . $userDetail->first_name . ' ' . $userDetail->middle_name ?></td>
                </tr>
                <tr>
                    <td class="row-label">E-mail</td>
                    <td><?= $user->email ?></td>
                    <td class="row-label">Телефон</td>
                    <td>
                        <?= $userDetail->phone ?>
                    </td>
                </tr>
            </table>

            <h2><?= !empty($modelVoucherInfo->transfer_second_title) ? $modelVoucherInfo->transfer_second_title : 'Детали трансфера'; ?></h2>
            <table class="second-table">
                <tr>
                    <td class="row-label">Вид трансфера</td>
                    <td><?= $modelTransferOrder->transfer->title ?></td>
                    <td class="row-label">Город</td>
                    <td>
                        <?= $modelTransferOrder->fromCity ? $modelTransferOrder->fromCity->title : '' ?>
                    </td>
                    <td class="row-label">Маршрут</td>
                    <td><?= $modelTransferOrder->transferRoute->place_departure . ' - ' . $modelTransferOrder->transferRoute->place_arrival ?></td>
                </tr>
                <tr>
                    <td class="row-label">Дата и время прилёта</td>
                    <td><?= Yii::$app->formatter->asDate($modelTransferOrder->date_arrival, 'php:d.m.Y') . ' / ' . date('H:i:s', strtotime($modelTransferOrder->date_arrival)) ?></td>
                    <td class="row-label">Номер рейса</td>
                    <td><?= $modelTransferOrder->flight_number ?></td>
                </tr>
            </table>

            <?php if(!empty($modelVoucherContacts->contacts_info)) { ?>
                <table class="no-border seven-table" style="margin: 20px;">
                    <tr>
                        <td class="no-border contacts" style="text-align: left; padding: 10px;">
                            <strong>Контакты:</strong><br>
                            <?= $modelVoucherContacts->contacts_info; ?>
                        </td>
                    </tr>
                </table>
            <?php } ?>
        </div>
    </div>
</body>