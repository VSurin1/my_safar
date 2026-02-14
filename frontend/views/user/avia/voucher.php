<?php

use common\models\avia\AviaTicketOrder;
use common\models\UserDetail;
use common\models\User;

/* @var $modelAviaOrder AviaTicketOrder */
/* @var $userDetail UserDetail */
/* @var $user User */
/* @var $modelVoucherLogo \common\models\voucher\VoucherLogo */
?>

<div class="ticket">
    <div class="ticket-header">
        <table style="width: 100%;">
            <?php if (!Yii::$app->user->isGuest && Yii::$app->user->identity->isAgent()) { ?>
                <tr>
                    <td style="width: 33%; text-align: left;">
                        <img src="<?= Yii::$app->params['frontSite'] . '/uploads/voucher-logo/' . $modelVoucherLogo->logo ?>" style="width: 25%;height: auto; object-fit: cover;">
                    </td>
                    <td style="width: 33%; text-align: center;">
                        <h2>Voucher: №<?= date('dmy') . ' - ' . $modelAviaOrder->id ?></h2>
                    </td>
                    <td style="width: 33%; text-align: right;">
                        <?php if ($userDetail->img === false) { ?>
                            <img src="<?= Yii::$app->params['frontSite'] . '/img/icons/default_man.png' ?>" alt="Safar Travel" style="height: 50px;"/>
                        <?php } else { ?>
                            <img src="<?= Yii::$app->params['frontSite'] . '/uploads/users/' . $userDetail->img ?>" alt="Safar Travel" style="height: 50px;" />
                        <?php } ?>
                    </td>
                </tr>
            <?php } else { ?>
                <tr>
                    <td style="width: 50%; text-align: left;">
                        <img src="<?= Yii::$app->params['frontSite'] . '/uploads/voucher-logo/' . $modelVoucherLogo->logo ?>" style="width: 25%;height: auto; object-fit: cover;">
                    </td>
                    <td style="width: 50%; text-align: right;">
                        <h2>Voucher: №<?= date('dmy') . ' - ' . $modelAviaOrder->id ?></h2>
                    </td>
                </tr>
            <?php } ?>

        </table>
    </div>
    <div class="flight-details">
        <table>
            <tr>
                <th style="border-bottom: none; font-size: 24px; font-weight: 600;" colspan="7">
                    <?= !empty($modelVoucherInfo->avia_first_title) ? $modelVoucherInfo->avia_first_title : 'Информация по ваучеру'; ?>
                </th>
            </tr>
            <tr>
                <th>Номер PNR</th>
                <th>Номер билета</th>
                <th>Дата выписки билета</th>
            </tr>
            <tr>
                <td><?= $modelAviaOrder->pnr ?></td>
                <td><?= $modelAviaOrder->id ?></td>
                <td><?= date('d.m.y h:i:s') ?></td>
            </tr>
        </table>
    </div>
    <div class="decorative-line"></div>
    <div class="flight-details">
        <table style="margin-bottom: 10px;">
            <tr>
                <th style="border-bottom: none; font-size: 22px; font-weight: 600;" colspan="7">
                    <?= !empty($modelVoucherInfo->avia_second_title) ? $modelVoucherInfo->avia_second_title : 'Информация по туристам'; ?>
                </th>
            </tr>
            <tr>
                <th>Фамилия и имя</th>
                <th>Тип документа и номер</th>
                <th>Информация по багажу</th>
            </tr>
            <?php foreach ($modelAviaOrder->aviaTicketOrderTourists as $key => $aviaTicketOrderTourist) { ?>
                <tr>
                    <td><?= $aviaTicketOrderTourist->last_name . ' ' . $aviaTicketOrderTourist->first_name ?></td>
                    <td>Паспорт, <?= $aviaTicketOrderTourist->passport_series . '' . $aviaTicketOrderTourist->passport_number ?></td>
                    <td>
                        <?php
                            $baggageTypeLuggage = $aviaTicketOrderTourist->aviaTicketOrder->aviaTicket->getAviaLuggageByType('luggage')->weight ? 'Багаж: ' . $aviaTicketOrderTourist->aviaTicketOrder->aviaTicket->getAviaLuggageByType('luggage')->weight . 'кг' . '<br>' : '';
                            $baggageTypeHand = $aviaTicketOrderTourist->aviaTicketOrder->aviaTicket->getAviaLuggageByType('hand')->weight ? 'Ручная кладь: ' . $aviaTicketOrderTourist->aviaTicketOrder->aviaTicket->getAviaLuggageByType('hand')->weight . 'кг' . '<br>' : '';
                            $baggageTypeOversize = $aviaTicketOrderTourist->aviaTicketOrder->aviaTicket->getAviaLuggageByType('oversize')->weight ? 'Негабаритный багаж : ' . $aviaTicketOrderTourist->aviaTicketOrder->aviaTicket->getAviaLuggageByType('oversize')->weight . 'кг' : '';

                            echo $baggageTypeLuggage . $baggageTypeHand . $baggageTypeOversize;
                        ?>
                    </td>
                </tr>
            <?php } ?>
        </table>
    </div>
    <div class="decorative-line"></div>
    <div class="flight-details">
        <table style="margin-bottom: 10px;">
            <tr>
                <th style="border-bottom: none; font-size: 22px; font-weight: 600;" colspan="7">
                    <?= !empty($modelVoucherInfo->avia_third_title) ? $modelVoucherInfo->avia_third_title : 'Данные по рейсу'; ?>
                </th>
            </tr>
            <tr>
                <th colspan="1">Название авиакомпании</th>
                <th colspan="1">Номер рейса</th>
                <th colspan="2">Направление (откуда - куда)</th>
                <th colspan="1">Длительность перелета</th>
                <th colspan="1">Время вылета</th>
                <th colspan="1">Время прилета</th>
                <th colspan="1">Класс перелета</th>
            </tr>
            <tr>
                <td colspan="1"><?= $modelAviaOrder->aviaTicket->aviaAirline->name ?></td>
                <td colspan="1"><?= $modelAviaOrder->aviaTicket->flight_name ?></td>
                <td colspan="2"><?= $modelAviaOrder->aviaTicket->cityDeparture->title . ' - ' . $modelAviaOrder->aviaTicket->cityArrival->title ?></td>
                <td colspan="1"><?= $modelAviaOrder->aviaTicket->calculateTimeDifference() ?></td>
                <td colspan="1"><?= date('d.m.y H:i', strtotime($modelAviaOrder->aviaTicket->time_departure)) ?></td>
                <td colspan="1"><?= date('d.m.y H:i', strtotime($modelAviaOrder->aviaTicket->time_arrival)) ?></td>
                <td colspan="1"><?= $modelAviaOrder->aviaTicket->getClassArray($modelAviaOrder->aviaTicket->class) ?></td>
            </tr>
            <?php if ($modelAviaOrder->aviaTicket->aviaTransfers) { ?>
                <tr>
                    <th style="border-bottom: none; font-size: 20px; font-weight: 600; padding-top: 30px;" colspan="7">
                        <?= !empty($modelVoucherInfo->avia_five_title) ? $modelVoucherInfo->avia_five_title : 'Перелет'; ?>
                    </th>
                </tr>
                <tr>
                    <th>Город пересадки</th>
                    <th>Время прибытия</th>
                    <th>Время ожидания</th>
                    <th>Время отправления</th>
                    <th>Номер рейса</th>
                    <th>Класс перелета</th>
                    <th>Название авиакомпании</th>
                    <th>Описание</th>
                </tr>
                <?php foreach ($modelAviaOrder->aviaTicket->aviaTransfers as $key => $aviaTransfer) { ?>
                    <tr>
                        <td><?= $aviaTransfer->cityDeparture->title ?></td>
                        <td><?= date('d.m.y H:i', strtotime($aviaTransfer->time_arrival)) ?></td>
                        <td><?= substr($aviaTransfer->flight_wait_time, 0, 5) ?></td>
                        <td><?= date('d.m.y H:i', strtotime($aviaTransfer->time_departure)) ?></td>
                        <td><?= $aviaTransfer->flight_name ?></td>
                        <td><?= $aviaTransfer->aviaTicket->getClassArray($aviaTransfer->aviaTicket->class) ?></td>
                        <td><?= $aviaTransfer->aviaAirline->name ?></td>
                        <td><?= $aviaTransfer->desc_avia_company ?></td>
                    </tr>
                <?php } ?>
            <?php } ?>
            <?php if ($modelAviaOrder->aviaTicketBack) { ?>
                <tr>
                    <th style="border-bottom: none; font-size: 22px; font-weight: 600; padding-top: 30px;" colspan="8">
                        <?= !empty($modelVoucherInfo->avia_four_title) ? $modelVoucherInfo->avia_four_title : 'Обратный вылет'; ?>
                    </th>
                </tr>
                <tr>
                    <th colspan="1">Название авиакомпании</th>
                    <th colspan="1">Номер рейса</th>
                    <th colspan="2">Направление (откуда - куда)</th>
                    <th colspan="1">Длительность перелета</th>
                    <th colspan="1">Время вылета</th>
                    <th colspan="1">Время прилета</th>
                    <th colspan="1">Класс перелета</th>
                </tr>
                <tr>
                    <td colspan="1"><?= $modelAviaOrder->aviaTicketBack->aviaAirline->name ?></td>
                    <td colspan="1"><?= $modelAviaOrder->aviaTicketBack->flight_name ?></td>
                    <td colspan="2"><?= $modelAviaOrder->aviaTicketBack->cityDeparture->title . ' - ' . $modelAviaOrder->aviaTicketBack->cityArrival->title ?></td>
                    <td colspan="1"><?= $modelAviaOrder->aviaTicketBack->calculateTimeDifference() ?></td>
                    <td colspan="1"><?= date('d.m.y H:i', strtotime($modelAviaOrder->aviaTicketBack->time_departure)) ?></td>
                    <td colspan="1"><?= date('d.m.y H:i', strtotime($modelAviaOrder->aviaTicketBack->time_arrival)) ?></td>
                    <td colspan="1"><?= $modelAviaOrder->aviaTicketBack->getClassArray($modelAviaOrder->aviaTicketBack->class) ?></td>
                </tr>
            <?php } ?>
            <?php if ($modelAviaOrder->aviaTicketBack->aviaTransfers) { ?>
                <tr>
                    <th style="border-bottom: none; font-size: 20px; font-weight: 600; padding-top: 30px;" colspan="8">
                        <?= !empty($modelVoucherInfo->avia_five_title) ? $modelVoucherInfo->avia_five_title : 'Перелет'; ?>
                    </th>
                </tr>
                <tr>
                    <th>Город пересадки</th>
                    <th>Время прибытия</th>
                    <th>Время ожидания</th>
                    <th>Время отправления</th>
                    <th>Номер рейса</th>
                    <th>Класс перелета</th>
                    <th>Название авиакомпании</th>
                    <th>Описание</th>
                </tr>
                <?php foreach ($modelAviaOrder->aviaTicketBack->aviaTransfers as $key => $aviaBackTransfer) { ?>
                    <tr>
                        <td><?= $aviaBackTransfer->cityDeparture->title ?></td>
                        <td><?= date('d.m.y H:i', strtotime($aviaBackTransfer->time_arrival)) ?></td>
                        <td><?= substr($aviaBackTransfer->flight_wait_time, 0, 5) ?></td>
                        <td><?= date('d.m.y H:i', strtotime($aviaBackTransfer->time_departure)) ?></td>
                        <td><?= $aviaBackTransfer->flight_name ?></td>
                        <td><?= $aviaBackTransfer->aviaTicket->getClassArray($aviaBackTransfer->aviaTicket->class) ?></td>
                        <td><?= $aviaBackTransfer->aviaAirline->name ?></td>
                        <td><?= $aviaBackTransfer->desc_avia_company ?></td>
                    </tr>
                <?php } ?>
            <?php } ?>
        </table>
    </div>
    <div class="decorative-line"></div>
    <div class="flight-details">
        <table style="margin-bottom: 10px;">
            <tr>
                <th style="border-bottom: none; font-size: 22px; font-weight: 600;" colspan="7">
                    <?= !empty($modelVoucherInfo->avia_six_title) ? $modelVoucherInfo->avia_six_title : 'Цена'; ?>
                </th>
            </tr>
            <tr>
                <th>Общая стоимость за одного человека</th>
                <th>Итого к оплате</th>
            </tr>
            <tr>
                <td>
                    <?php foreach ($modelAviaOrder->aviaTicketOrderTourists as $key => $tourist) {
                        if ($tourist->person_category == $modelAviaOrder::TYPE_PERSON_MR) {
                            echo $tourist->last_name . ' ' . $tourist->first_name . ' - $' . $modelAviaOrder->getPriceForPerson($modelAviaOrder::TYPE_PERSON_MR) . '<br>';
                        } else if ($tourist->person_category == $modelAviaOrder::TYPE_PERSON_MRS) {
                            echo $tourist->last_name . ' ' . $tourist->first_name . ' - $' . $modelAviaOrder->getPriceForPerson($modelAviaOrder::TYPE_PERSON_MRS) . '<br>';
                        } else if ($tourist->person_category == $modelAviaOrder::TYPE_PERSON_CHD) {
                            echo $tourist->last_name . ' ' . $tourist->first_name . ' - $' . $modelAviaOrder->getPriceForPerson($modelAviaOrder::TYPE_PERSON_CHD) . '<br>';
                        } else if ($tourist->person_category == $modelAviaOrder::TYPE_PERSON_INF) {
                            echo $tourist->last_name . ' ' . $tourist->first_name . ' - $' . $modelAviaOrder->getPriceForPerson($modelAviaOrder::TYPE_PERSON_INF) . '<br>';
                        }
                    } ?>
                </td>
                <td>
                    $<?= $modelAviaOrder->getPriceWithSale() ?>
                </td>
            </tr>
        </table>
    </div>
    <div class="decorative-line"></div>
    <?php if(!empty($modelVoucherContacts->contacts_info)) { ?>
        <div class="flight-details">
            <table style="margin-bottom: 10px;">
                <tr>
                    <th style="border-bottom: none; font-size: 22px; font-weight: 600;" colspan="7">
                        Контакты
                    </th>
                </tr>
                <tr>
                    <td colspan="7"><?= $modelVoucherContacts->contacts_info; ?></td>
                </tr>
            </table>
        </div>
        <div class="decorative-line"></div>
    <?php } ?>
    <?php if ($modelAviaOrder->aviaTicket->aviaDirection->voucher_policy || $modelAviaOrder->aviaTicket->aviaDirection->voucher_flight_rules || $modelAviaOrder->aviaTicket->aviaDirection->aviaDirectionVoucherNote) { ?>
        <div class="flight-details">
            <table style="margin-bottom: 10px;">
                <tr>
                    <th style="border-bottom: none; font-size: 22px; font-weight: 600;" colspan="7">
                        <?= !empty($modelVoucherInfo->avia_seven_title) ? $modelVoucherInfo->avia_seven_title : 'Условия билета'; ?>
                    </th>
                </tr>
                <tr>
                    <th>Правила возврата и обмена</th>
                </tr>
                <tr>
                    <td><?= $modelAviaOrder->aviaTicket->aviaDirection->voucher_policy ?></td>
                </tr>
                <tr>
                    <th>Правила перелета</th>
                </tr>
                <tr>
                    <td><?= $modelAviaOrder->aviaTicket->aviaDirection->voucher_flight_rules ?></td>
                </tr>
                <tr>
                    <th>Доп. примечания</th>
                </tr>
                <tr>
                    <td>
                        <?php foreach ($modelAviaOrder->aviaTicket->aviaDirection->aviaDirectionVoucherNote as $item) { ?>
                            <?= $item->note_text ?> <br>
                        <?php } ?>
                    </td>
                </tr>
            </table>
        </div>
        <div class="decorative-line last"></div>
    <?php } ?>
    <div class="ticket-footer">
        <p><?= !empty($modelVoucherInfo->avia_ticket_message) ? $modelVoucherInfo->avia_ticket_message : 'Этот билет не подлежит возврату и на него распространяются правила и условия.'; ?></p>
    </div>
</div>
