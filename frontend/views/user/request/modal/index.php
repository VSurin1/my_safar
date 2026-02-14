<?php 

use common\helpers\FlightsHelper;

?>

<div class="modal-header modal-header--order">
    <h4 class="modal-title" id="myLargeModalLabel"><?= Yii::t('app', 'Заказ') ?> <span
        style=" margin-left: auto; position: absolute; top: 23px; right: 75px; background: var(--red-color); color: #ffffff; padding: 3px 15px; font-size: 15px; border-radius: 20px; ">ID:<span
        style="margin-left: 5px;"><?= $modelOrder->id ?></span></span></h4>
    <button class="btn-close" type="button" data-bs-dismiss="modal" aria-label="Close"></button>
</div>
<div class="modal-body modal-body--order" style="overflow: hidden;">
    <div class="pro-group">
    <div class="row">
        <h6 class="modal-title" style="margin-bottom: 7px;font-weight: 700;color: var(--red-color);"><?= Yii::t('app', 'Основная информация') ?>:
        </h6>
        <div class="col-md-6">
        <table>
            <tbody>
            <tr style="margin-bottom: 12px; display: block;">
                <td> <b style="margin-right: 8px; width: 105px; display: block;"><?= Yii::t('app', 'Пакет') ?>:</b></td>
                <td><?= current($modelOrder->orderItems)->model->title ?></td>
            </tr>
            <tr style="margin-bottom: 12px; display: block;">
                <td> <b style="margin-right: 8px; width: 105px; display: block;"><?= Yii::t('app', 'Заезд') ?>:</b></td>
                <td><?= current($modelOrder->orderItems)->model->startDate . ' ' . current($modelOrder->orderItems)->model->tours['start_time']; ?></td>
            </tr>
            </tbody>
        </table>
        </div>
        <div class="col-md-6">
        <table>
            <tbody>
            <tr style="margin-bottom: 12px; display: block;">
                <td> <b style="margin-right: 8px; width: 105px; display: block;"><?= Yii::t('app', 'Размещение') ?>:</b></td>
                <td><?= current($modelOrder->orderPackage)->typesRoomNameX; ?>
                </td>
            </tr>
            <tr style="margin-bottom: 12px; display: block;">
                <td> <b style="margin-right: 8px; width: 105px; display: block;"><?= Yii::t('app', 'Ночей') ?>:</b></td>
                <td><?= current($modelOrder->orderItems)->model->numberOfNights; ?></td>
            </tr>
            </tbody>
        </table>
        </div>
        <div class="col-md-6">
        <table>
            <tbody>
            <tr style="margin-bottom: 12px; display: block;">
                <td><b style="margin-right: 8px; width: 105px; display: block;"><?= Yii::t('app', 'Трансфер') ?>:</b></td>
                <td><?= current($modelOrder->orderItems)->model->tourCore->transfer->title; ?>
                </td>
            </tr>
            <tr style="margin-bottom: 12px; display: block;">
                <td> <b style="margin-right: 8px; width: 105px; display: block;"><?= Yii::t('app', 'Проживание в отелях') ?>:</b></td>
                <td><?= current($modelOrder->orderPackage)->package->name; ?></td>
            </tr>
            </tbody>
        </table>
        </div>
        <div class="col-md-6">
        <table>
            <tbody>
            <tr style="margin-bottom: 12px; display: block;">
                <td> <b style="margin-right: 8px; width: 105px; display: block;"><?= Yii::t('app', 'Питание') ?>:</b></td>
                <td><?= current($modelOrder->orderItems)->model->modelTour->getFoodArrayForDropdown(current($modelOrder->orderItems)->model->tour_food_id) ?></td>
            </tr>
            <tr style="margin-bottom: 12px; display: block;">
                <td> <b style="margin-right: 8px; width: 105px; display: block;"><?= Yii::t('app', 'Виза') ?>:</b></td>
                <td><?= current($modelOrder->orderItems)->model->modelTour->getVisaArrayForDropdown(current($modelOrder->orderItems)->model->tour_visa_id) ?></td>
            </tr>
            </tbody>
        </table>
        </div>
        <div class="col-md-6">
            <table>
                <tbody>
                <tr style="margin-bottom: 12px; display: block;">
                    <td><b style="margin-right: 8px; width: 105px; display: block;"><?= Yii::t('app', 'Страховка') ?>:</b></td>
                    <td><?= current($modelOrder->orderItems)->model->modelTour->getInsuranceArrayForDropdown(current($modelOrder->orderItems)->model->modelTour->insurance) ?>
                    </td>
                </tr>
                </tbody>
            </table>
        </div>
        <?php
            $guide_name = current($modelOrder->orderItems)->model->modelTour->guide_name;
            $second_guide_name = current($modelOrder->orderItems)->model->modelTour->second_guide_name;

            if ($guide_name && $second_guide_name) {
        ?>
            <div class="col-md-6">
                <table>
                    <tbody>
                    <tr style="margin-bottom: 12px; display: block;">
                        <td> <b style="margin-right: 8px; width: 105px; display: block;"><?= Yii::t('app', 'Гиды') ?>:</b></td>
                        <td><?= $guide_name . ', ' . $second_guide_name ?></td>
                    </tr>
                    </tbody>
                </table>
            </div>
        <?php } elseif ($guide_name || $second_guide_name) { ?>
            <div class="col-md-6">
                <table>
                    <tbody>
                    <tr style="margin-bottom: 12px; display: block;">
                        <td> <b style="margin-right: 8px; width: 105px; display: block;"><?= Yii::t('app', 'Гид') ?>:</b></td>
                        <td><?= $guide_name ? $guide_name : $second_guide_name ?></td>
                    </tr>
                    </tbody>
                </table>
            </div>
        <?php } ?>
        <hr>
        <?php if (!empty(current($modelOrder->orderItems)->model->modelTour->tourAirline) && current($modelOrder->orderItems)->model->modelTour->tourCore->is_flight == 1) { ?>
            <?php foreach (current($modelOrder->orderItems)->model->modelTour->tourAirline as $key => $item) { ?>
                <div class="col-md-6">
                    <h6 class="modal-title" style="margin-bottom: 7px;font-weight: 700;color: var(--red-color);"><?= ($key % 2 == 0) ? Yii::t('app', 'Вылет') :  Yii::t('app', 'Прилет') ?>:</h6>
                    <table>
                        <tbody>
                        <tr style="margin-bottom: 12px; display: block;">
                            <td> <b style="margin-right: 8px; width: 105px; display: block;"><?= $item->cityFrom->title ?>:</b></td>
                            <td><?= date('d.m.Y', strtotime($item->time_departure)) . ' ' . date('H:i', strtotime($item->time_departure)) ?> </td>
                        </tr>
                        <tr style="margin-bottom: 12px; display: block;">
                            <td> <b style="margin-right: 8px; width: 105px; display: block;"><?= $item->cityTo->title ?>:</b></td>
                            <td><?= date('d.m.Y', strtotime($item->time_arrival)) . ' ' . date('H:i', strtotime($item->time_arrival)) ?> </td>
                        </tr>
                        </tbody>
                    </table>
                </div>
            <?php } ?>
            <hr>
        <?php } ?>
        <?php $tourists = $modelOrder->orderTourist;
        foreach ($tourists as $key => $tourist) { ?>
            <div class="col-md-6">
                <h6 class="modal-title" style="margin-bottom: 7px;font-weight: 700;color: var(--red-color);"><?= Yii::t('app', 'Турист') ?> <?= $key + 1 ?>:</h6>
                <table data-id="<?= $tourist->id ?>">
                    <tbody>
                    <?php if ($tourist->tourist_count > 0) { ?>
                        <tr style="margin-bottom: 12px; display: block;">
                            <td> <b style="margin-right: 8px; width: 105px; display: block;"><?= Yii::t('app', 'Этот клиент указан как основной для этого заказа') ?>:</b></td>
                            <td><?= Yii::t('app', 'Да') ?></td>
                        </tr>
                        <tr style="margin-bottom: 12px; display: block;">
                            <td> <b style="margin-right: 8px; width: 105px; display: block;"><?= Yii::t('app', 'Количество туристов') ?>:</b></td>
                            <td><?= $tourist->tourist_count; ?></td>
                        </tr>
                    <?php } ?>
                    <tr style="margin-bottom: 12px; display: block;">
                        <td> <b style="margin-right: 8px; width: 105px; display: block;"><?= Yii::t('app', 'Индивид') ?>:</b></td>
                        <td><?= $tourist->person_category; ?></td>
                    </tr>
                    <tr style="margin-bottom: 12px; display: block;">
                        <td> <b style="margin-right: 8px; width: 105px; display: block;"><?= Yii::t('app', 'Пол') ?>:</b></td>
                        <td><?= $tourist->gender == 1 ? Yii::t('app', 'Мужской') :  Yii::t('app', 'Женский') ?></td>
                    </tr>
                    <tr style="margin-bottom: 12px; display: block;">
                        <td> <b style="margin-right: 8px; width: 105px; display: block;"><?= Yii::t('app', 'Фамилия') ?>:</b></td>
                        <td><?= $tourist->last_name; ?></td>
                    </tr>
                    <tr style="margin-bottom: 12px; display: block;">
                        <td> <b style="margin-right: 8px; width: 105px; display: block;"><?= Yii::t('app', 'Имя') ?>:</b></td>
                        <td><?= $tourist->first_name; ?></td>
                    </tr>
                    <tr style="margin-bottom: 12px; display: block;">
                        <td> <b style="margin-right: 8px; width: 105px; display: block;"><?= Yii::t('app', 'Дата рождения') ?>:</b></td>
                        <td><?= Yii::$app->formatter->asDateTime($tourist->date_of_birth, 'php:d.m.Y'); ?></td>
                    </tr>
                    <tr style="margin-bottom: 12px; display: block;">
                        <td> <b style="margin-right: 8px; width: 105px; display: block;">Email:</b></td>
                        <td><?= $tourist->email; ?></td>
                    </tr>
                    <tr style="margin-bottom: 12px; display: block;">
                        <td> <b style="margin-right: 8px; width: 105px; display: block;"><?= Yii::t('app', 'Телефон') ?>:</b></td>
                        <td><?= $tourist->phone; ?></td>
                    </tr>
                    <tr style="margin-bottom: 12px; display: block;">
                        <td> <b style="margin-right: 8px; width: 105px; display: block;"><?= Yii::t('app', 'Гражданство') ?>:</b></td>
                        <td><?= $tourist->countryName; ?></td>
                    </tr>
                    <?php if ($tourist->not_document == 0) { ?>
                        <tr style="margin-bottom: 12px; display: block;">
                            <td> <b style="margin-right: 8px; width: 105px; display: block;"><?= Yii::t('app', 'Тип документа') ?>:</b></td>
                            <td><?= $tourist->type_of_document == 1 ? Yii::t('app', 'Паспорт') : ''; ?></td>
                        </tr>
                        <tr style="margin-bottom: 12px; display: block;">
                            <td> <b style="margin-right: 8px; width: 105px; display: block;"><?= Yii::t('app', 'Серия и номер паспорта') ?>:</b></td>
                            <td><?= $tourist->passport_number; ?></td>
                        </tr>
                        <tr style="margin-bottom: 12px; display: block;">
                            <td> <b style="margin-right: 8px; width: 105px; display: block;"><?= Yii::t('app', 'Срок окончания паспорта') ?>:</b></td>
                            <td><?= Yii::$app->formatter->asDateTime($tourist->passport_validity_period, 'php:d.m.Y'); ?></td>
                        </tr>
                        <tr style="margin-bottom: 12px; display: block;">
                            <td><b style="margin-right: 8px; width: 105px; display: block;"><?= Yii::t('app', 'Скан паспорта') ?>:</b></td>
                            <td><a href="<?= Yii::$app->params['passport_site_url'].'/uploads/passports/'.$tourist->order_id .'/'.$tourist->passport_scan ?>" class='btn btn-success' target="_blank"><?= Yii::t('app', 'Посмотреть') ?></a></td>
                        </tr>
                    <?php } else { ?>
                        <tr style="margin-bottom: 12px; display: block;">
                            <td> <b style="margin-right: 8px; width: 105px; display: block;"><?= Yii::t('app', 'Паспорт') ?>:</b></td>
                            <td><?= Yii::t('app', 'Паспорт не заполнен') ?></td>
                        </tr>
                    <?php } ?>
                    </tbody>
                </table>

                <?php $styleButtonEdit = 'background-color: #fff; color: var(--red-color) !important; font-weight: 600 !important; margin-top: 5px; padding-left: 0 !important;'; ?>
                <?php if ($tourist->not_document == 1) { ?>
                    <?php $styleButtonEdit = 'background-color: #fff; color: var(--red-color) !important; font-weight: 600 !important; margin-left: 10px;'; ?>

                    <a href="#" class="btn btn-dark add-documents__button"><?= Yii::t('app', 'Добавить документ') ?></a>
                <?php } ?>

                <a href="#"
                   class="btn btn-error edit-tourist__button"
                   style="<?= $styleButtonEdit ?>"
                >
                    <?= Yii::t('app', 'Редактировать') ?>
                </a>
            </div>
        <?php } ?>
    </div>
    </div>
</div>

<div id="add-documents__form"></div>
<div id="edit-tourist__form"></div>