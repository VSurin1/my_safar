<?php

use common\models\ExcursionRequest;
use common\models\UserDetail;
use common\models\User;

/* @var $modelExcursionRequest ExcursionRequest */
/* @var $userDetail UserDetail */
/* @var $user User */
?>

<div class="vaucher">
    <div class="vaucher__union">
        <table>
            <tr>
                <td style="width: 900px">
                    <?php if (!Yii::$app->user->isGuest && Yii::$app->user->identity->isAgent()) { ?>
                        <?php if ($userDetail->img === false) { ?>
                            <img src="https://ourtest.wts.online/img/icons/default_man.png" alt="jazeera" class="vaucher__photo" style="height: 50px" />
                        <?php } else { ?>
                            <img src="<?= Yii::$app->params['frontSite'] . '/uploads/users/' . $userDetail->img ?>" alt="jazeera" class="vaucher__photo" style="height: 50px" />
                        <?php } ?>
                    <?php } ?>
                </td>
                <td style="text-align: right">
                    <img src="https://jazeera.travel/img/logo.png" alt="jazeera" class="vaucher__photo" style="height: 50px" />
                </td>
            </tr>
        </table>
    </div>
    <div class="vaucher__data">
        Issue Date: <?= date('Y-m-d') ?>
    </div>
    <div class="vaucher__title_main">
        Sale Voucher
    </div>
    <div class="vaucher__table">
        <table>
            <thead>
                <tr>
                    <td style="width: 25%;"><b>Voucher No / Номер ваучера</b></td>
                    <td style="width: 25%;"><?= date('dmy') . ' - ' . $modelExcursionRequest->id ?></td>
                    <td style="width: 25%;"><b>Роль</b></td>
                    <td style="width: 25%;">
                        <?php
                            if ($modelExcursionRequest->user->firstRole->description == 'Пользователь') {
                                echo 'Турист';
                            } else {
                                echo ($modelExcursionRequest->user->firstRole->description);
                            }
                        ?>
                    </td>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td style="width: 25%;"><b>Статус</b></td>
                    <td style="width: 25%;"><?= $modelExcursionRequest->getStatuses($modelExcursionRequest->status) ?></td>
                    <td style="width: 25%;"><b>ФИО</b></td>
                    <td style="width: 25%;"><?= $userDetail->full_name ? $userDetail->full_name : $userDetail->last_name . ' ' . $userDetail->first_name . ' ' . $userDetail->middle_name ?></td>
                </tr>
                <tr>
                    <td style="width: 25%;"><b>E-mail</b></td>
                    <td style="width: 25%;"><?= $user ? $user->email : '' ?></td>
                    <td style="width: 25%;"><b>Телефон</b></td>
                    <td style="width: 25%;"><?= $user->userDetail->phone ?></td>
                </tr>
            </tbody>
        </table>
    </div>
    <div class="vaucher__title">
        Excursion Details / Детали экскурсии
    </div>
    <div class="vaucher__table">
        <table>
            <thead>
            <tr>
                <td style="width: 25%;"><b>Название экскурсии</b></td>
                <td style="width: 25%;"><b>Учасники</b></td>
                <td style="width: 25%;"><b>Дата</b></td>
                <td style="width: 25%;"><b>Цена</b></td>
            </tr>
            </thead>
            <tbody>
            <tr>
                <td style="width: 25%;"><?= $modelExcursionRequest->excursion->title ?></td>
                <td style="width: 25%;"><?= $modelExcursionRequest->users ?></td>
                <td style="width: 25%;">
                    <?php echo Yii::$app->formatter->asDate($modelExcursionRequest->date, 'php:d.m.Y') . ' / ' . date('H:i:s', strtotime($modelExcursionRequest->date)); ?>
                </td>
                <td style="width: 25%;">
                    <?php
                        $priceExcursion = '$' . $modelExcursionRequest->excursion->getPriceByDate($modelExcursionRequest->date, false);
                        if ($modelExcursionRequest->excursion->getDiscount()) {
                            $priceExcursion .= ' (Скидка ' . $modelExcursionRequest->excursion->getDiscount(true) . ')';
                        }
                        echo $priceExcursion;
                    ?>
                </td>
            </tr>
            </tbody>
        </table>
    </div>
</div>