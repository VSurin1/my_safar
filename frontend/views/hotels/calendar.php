<?php

use frontend\models\form\HotelForm;

/* @var $modelHotel common\models\Hotel */
/* @var $filterFromSession array */
/* @var $hotelForm HotelForm */
?>

<div data-cue="slideInUp">
    <div id="message-booking"></div>

    <div class="booking_wrapper">
        <p id="daterangepicker-result" class="d-none"></p>
        <input type="hidden" id="hotels-date_booking" name="hotels-date_booking" value="<?= $hotelForm::getDateRange()['startDate'] ?>">
        <input readonly type="hidden" class="hotelOrderFormDate" name="hotel-date"
               value="<?= $hotelForm::getDateRange()['startDate'] . ' - ' . $hotelForm::getDateRange()['endDate'] ?>">

        <div id="hotels-data-embedded-container"
             class="embedded-daterangepicker clearfix mb-4">
            <div class="error"
                 style="position: absolute;font-size: 9px;color: #8b0e0e;bottom: -16px;z-index: 11111;left: 1px; display:none;"
            >
                <?= Yii::t('app', 'На этот период бронирование невозможно') ?>
            </div>
        </div>
        <div class="row">
            <div class="col-3">
                <div class="form-group">
                    <div class="form-group">
                        <input type="text" name="chose_date" id="hotels-daterange"
                               class="form-control" placeholder="<?= Yii::t('app', '25 июня - 26 июня') ?>"
                               value="<?= $hotelForm::getFilterFromSession()['daterange'] ?>" disabled>
                        <div class="error" style="position: absolute; font-size: 9px; color: #24262d;" >
                            <?= Yii::t('app', 'Период бронирования') ?>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-3">
                <div class="qty-buttons mb-3 version_2">
                    <input type="button" value="+" class="qtyplus hoels-change-order" name="number">
                    <input type="text" name="number" id="hotels-number" value="<?= $hotelForm::getFilterFromSession()['rooms'] ?>" class="qty form-control" placeholder="1">
                    <input type="button" value="-" class="qtyminus hoels-change-order" name="number">
                    <div class="error" style="position: absolute; font-size: 9px; color: #8b0e0e; bottom: -15px; display: none;" >
                        <?= Yii::t('app', 'Поле обязательное') ?>
                    </div>
                    <div class="info" style="position: absolute; font-size: 9px; color: #24262d; bottom: -15px;" >
                        <?= Yii::t('app', 'Номеров') ?>
                    </div>
                </div>
            </div>
            <div class="col-3">
                <div class="qty-buttons mb-3 version_2">
                    <input type="button" value="+" class="qtyplus hoels-change-order" name="adults">
                    <input type="text" name="adults" id="hotels-adults" value="<?= $hotelForm::getFilterFromSession()['adults'] ?>" class="qty form-control" placeholder="1">
                    <input type="button" value="-" class="qtyminus hoels-change-order" name="adults">
                    <div class="error" style="position: absolute; font-size: 9px; color: #8b0e0e; bottom: -15px; display: none;">
                        <?= Yii::t('app', 'Поле обязательное') ?>
                    </div>
                    <div class="info" style="position: absolute; font-size: 9px; color: #24262d; bottom: -15px;">
                        <?= Yii::t('app', 'Взрослых') ?>
                    </div>
                </div>
            </div>
            <div class="col-3">
                <div class="mb-3 qty-buttons mb-3 version_2">
                    <input type="button" value="+" class="qtyplus hoels-change-order" name="childrens">
                    <input type="text" name="childrens" id="hotels-childrens" value="<?= $hotelForm::getFilterFromSession()['childrens'] ?>" class="qty form-control" placeholder="1">
                    <input type="button" value="-" class="qtyminus hoels-change-order" name="childrens">
                    <div class="error" style="position: absolute; font-size: 9px; color: #8b0e0e; bottom: -15px; display: none;" >
                        <?= Yii::t('app', 'Поле обязательное') ?>
                    </div>
                    <div class="info" style="position: absolute; font-size: 9px; color: #24262d; bottom: -15px;" >
                        <?= Yii::t('app', 'Детей') ?>
                    </div>
                </div>
            </div>

            <input type="hidden" name="babies" value="<?= $hotelForm::getFilterFromSession()['babies'] ?>">
        </div>
    </div>
</div>

<?php
    $this->registerJsFile('https://cdn.jsdelivr.net/npm/daterangepicker/daterangepicker.min.js', ['depends' => [\yii\web\JqueryAsset::class]]);
    $this->registerJsFile('@web/js/pages/hotels/calendar.js', ['depends' => [\yii\web\JqueryAsset::class]]);
    $this->registerCssFile('@web/css/pages/hotels/daterangepicker.css');
?>