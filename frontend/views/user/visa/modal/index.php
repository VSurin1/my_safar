<?php 

use common\helpers\FlightsHelper;

?>

<div class="modal-header">
    <h4 class="modal-title" id="myLargeModalLabel"><?= Yii::t('app', 'Заказ') ?> <span
        style=" margin-left: auto; position: absolute; top: 23px; right: 75px; background: var(--red-color); color: #ffffff; padding: 3px 15px; font-size: 15px; border-radius: 20px; ">ID:<span
        style="margin-left: 5px;"><?= $modelOrder->id ?></span></span></h4>
    <button class="btn-close" type="button" data-bs-dismiss="modal" aria-label="Close"></button>
</div>
<div class="modal-body" style="overflow: hidden;">
    <div class="pro-group">
    <div class="row">
        <?php $tourists = $modelOrder->orderPersons;
        foreach ($tourists as $key => $tourist) { ?>
            <div class="col-md-6" style="margin-bottom: 20px;">
                <table>
                    <h6 class="modal-title" style="margin-bottom: 7px;font-weight: 700;color: var(--red-color);"><?= Yii::t('app', 'Турист') ?> <?= $key + 1 ?>:</h6>
                    <tbody>
                    <tr style="margin-bottom: 12px; display: block;">
                        <td> <b style="margin-right: 8px; width: 105px; display: block;"><?= Yii::t('app', 'Имя') ?>:</b></td>
                        <td><?= $tourist->first_name ?></td>
                    </tr>
                    <tr style="margin-bottom: 12px; display: block;">
                        <td> <b style="margin-right: 8px; width: 105px; display: block;"><?= Yii::t('app', 'Фамилия') ?>:</b></td>
                        <td><?= $tourist->last_name ?></td>
                    </tr>
                    <tr style="margin-bottom: 12px; display: block;">
                        <td> <b style="margin-right: 8px; width: 105px; display: block;"><?= Yii::t('app', 'Номер телефона') ?>:</b></td>
                        <td><?= $tourist->phone ?></td>
                    </tr>
                    <?php if (!empty($tourist->passport)) { ?>
                        <tr style="margin-bottom: 12px; display: block;">
                            <td> <b style="margin-right: 8px; width: 105px; display: block;"><?= Yii::t('app', 'Паспорт') ?>:</b></td>
                            <td><a href="<?= Yii::$app->params['passport_site_url'].'/uploads/visa/passports/'.$tourist->visa_order_id .'/'.$tourist->passport ?>" class='btn btn-success' target="_blank"><?= Yii::t('app', 'Посмотреть') ?></a></td>
                        </tr>
                    <?php } ?>
                    <?php if (!empty($tourist->scan_photo)) { ?>
                        <tr style="margin-bottom: 12px; display: block;">
                            <td> <b style="margin-right: 8px; width: 105px; display: block;"><?= Yii::t('app', 'Скан фото') ?>:</b></td>
                            <td><a href="<?= Yii::$app->params['passport_site_url'].'/uploads/visa/photo/'.$tourist->visa_order_id .'/'.$tourist->scan_photo ?>" class='btn btn-success' target="_blank"><?= Yii::t('app', 'Посмотреть') ?></a></td>
                        </tr>
                    <?php } ?>
                    <?php if (!empty($tourist->tour_program)) { ?>
                        <tr style="margin-bottom: 12px; display: block;">
                            <td> <b style="margin-right: 8px; width: 105px; display: block;"><?= Yii::t('app', 'Авиабилет') ?>:</b></td>
                            <td><a href="<?= Yii::$app->params['passport_site_url'].'/uploads/visa/tour_program/'.$tourist->visa_order_id .'/'.$tourist->tour_program ?>" class='btn btn-success' target="_blank"><?= Yii::t('app', 'Посмотреть') ?></a></td>
                        </tr>
                    <?php } ?>
                    </tbody>
                </table>
            </div>
        <?php } ?>
    </div>
    </div>
</div>