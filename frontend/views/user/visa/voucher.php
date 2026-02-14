<?php

use common\models\visa\VisaOrder;
use common\models\UserDetail;
use common\models\User;

/* @var $modelVisaOrder VisaOrder */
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
                            <h1 style="font-weight: normal">Voucher: №<?= date('dmy') . ' - ' . $modelVisaOrder->id ?></h1>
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
                            <h1 style="font-weight: normal">Voucher: №<?= date('dmy') . ' - ' . $modelVisaOrder->id ?></h1>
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
            <h2><?= !empty($modelVoucherInfo->visa_first_title) ? $modelVoucherInfo->visa_first_title : 'Информация о заказе'; ?></h2>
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
                        <?= VisaOrder::getStatuses()[$modelVisaOrder->status] ?>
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

            <h2><?= !empty($modelVoucherInfo->visa_second_title) ? $modelVoucherInfo->visa_second_title : 'Детали визы'; ?></h2>
            <table class="second-table">
                <tr>
                    <td class="row-label">Гражданин страны</td>
                    <td><?= $modelVisaOrder->country ? $modelVisaOrder->country->title : '' ?></td>
                    <td class="row-label">Вид визы</td>
                    <td><?= $modelVisaOrder->visaView ? $modelVisaOrder->visaView->title : '' ?></td>
                </tr>
                <tr>
                    <td class="row-label">Количество человек</td>
                    <td><?= $modelVisaOrder->people_count ?></td>
                    <td class="row-label">Цена</td>
                    <td><?= Yii::$app->formatter->asCurrency($modelVisaOrder->fullPrice, 'USD') ?></td>
                </tr>
            </table>

            <h2><?= !empty($modelVoucherInfo->visa_third_title) ? $modelVoucherInfo->visa_third_title : 'Информация по туристам'; ?></h2>
            <table class="third-table">
                <tr>
                    <td class="row-label" style="width: 25%;"><b>Имя</b></td>
                    <td class="row-label" style="width: 25%;"><b>Фамилия</b></td>
                    <td class="row-label" style="width: 25%;"><b>Отчество</b></td>
                    <td class="row-label" style="width: 25%;"><b>Телефон</b></td>
                </tr>
                <?php foreach ($modelVisaOrder->orderPersons as $key => $person) { ?>
                    <tr>
                        <td style="width: 25%;"><?= $person->first_name ?></td>
                        <td style="width: 25%;"><?= $person->last_name ?></td>
                        <td style="width: 25%;"><?= $person->middle_name ?></td>
                        <td style="width: 25%;"><?= $person->phone ?></td>
                    </tr>
                <?php } ?>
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