<?php

use common\helpers\CurrencyHelper;
use frontend\models\form\HotelForm;
use common\helpers\ParamsHelper;

/* @var $modelHotel common\models\Hotel */
/* @var $hotelForm HotelForm */
/* @var $filterFromSession array */
?>

<div class="chose__table">
    <table>
        <tr>
            <th class="t-1"><?= Yii::t('app', 'Тип номера') ?></th>
            <th class="t-2"><?= Yii::t('app', 'Вмещает') ?></th>
            <th class="t-3"><?= Yii::t('app', 'Цена за') ?> <span class="hotels-day"><?= $hotelForm::getCountDay() ?></span></th>
            <th class="t-4"><?= Yii::t('app', 'На ваш выбор') ?></th>
            <th class="t-5"><?= Yii::t('app', 'Выберите количество номеров') ?></th>
        </tr>
        <?php foreach ($modelHotel->hotelRooms as $modelHotelRoom) { ?>
            <?php $price = $modelHotelRoom->price * $hotelForm::getCountDay() ?>
            <?php $roomsCount = $modelHotelRoom->getFreeCount($filterFromSession['hotelDate']) ?>
            <?php
                if ($roomsCount < 1) {
                    continue;
                }
            ?>

            <tr>
                <td>
                    <div class="title">
                        <a href="/hotels/<?= $modelHotel->slug ?>/rooms/<?= $modelHotelRoom->slug ?>"
                           target="_blank"
                        >
                            <?= $modelHotelRoom->title ?> <span><?= Yii::t('app', 'Подробнее') ?></span>
                        </a>
                    </div>
                    <div class="beds">
                        <?php foreach ($modelHotelRoom->beds as $modelBed) { ?>
                            <span>
                                <img src="/hotels-assets/img/icons/bed.svg" style="visibility: visible;width: 14px;height: 14px;margin-right: 5px;">
                                <?= $modelBed->bed->title ?>
                            </span>
                        <?php } ?>
                    </div>
                    <div class="category">
                        <ul style="display: flex; align-items: center; flex-wrap: wrap; padding: 0;">
                            <?php foreach ($modelHotelRoom->aboutParams as $modelRoomAboutParam) { ?>
                                <li style="list-style: none;margin-right: 10px; margin-bottom: 5px;">
                                    <img src="/hotels-assets/img/icons/check-2.svg" style="visibility: visible;width: 14px;height: 14px;margin-right: 5px;">
                                    <span style=" width: 85%; "><?= $modelRoomAboutParam->param->title ?></span>
                                </li>
                            <?php } ?>
                        </ul>
                    </div>
                </td>
                <td>
                    <span>
                        <i class="bi bi-person-fill"></i>
                        <span>×</span>
                        <span><?= $modelHotelRoom->place_count ?></span>
                    </span>
                </td>
                <td>
                    <span style="font-size: 16px!important; line-height: 24px!important; vertical-align: middle; color: #262626;">
                        <b style="color: var(--red-color);">
                            <?= CurrencyHelper::convertToCurrentCurrency($price) ?>
                        </b> <?= Yii::t('app', 'за') ?> <?= $hotelForm::getCountDay() ?>
                    </span>
                </td>
                <td>
                    <ul class="recomend">
                        <?php if($modelHotel->hasParam(ParamsHelper::PAYMENT_IS_NON_REFUNDABLE_KEY)) { ?>
                            <li>
                                <strong>
                                    <?= Yii::t('app', 'Оплата не возвращается') ?>
                                </strong>
                            </li>
                        <?php } elseif($modelHotel->hasParam(ParamsHelper::PAYMENT_IS_REFUNDABLE_KEY)) { ?>
                            <li>
                                <strong>
                                    <?= Yii::t('app', 'Оплата возвращается') ?>
                                </strong>
                            </li>
                        <?php } ?>

                        <?php if($modelHotel->hasParam(ParamsHelper::PAYMENT_IN_ADVANCE_KEY)) { ?>
                            <li>
                                <?= Yii::t('app', 'Оплата заранее') ?>
                            </li>
                        <?php } elseif($modelHotel->hasParam(ParamsHelper::PAYMENT_ON_THE_SPOT_KEY)) { ?>
                            <li>
                                <?= Yii::t('app', 'Оплата на месте') ?>
                            </li>
                        <?php } ?>
                        <li>
                            <div class="info">
                                <?= Yii::t('app', 'На нашем сайте осталось всего') ?>
                                <b class="form-rooms-count" data-room-count="<?= $modelHotelRoom->place_count * $roomsCount ?>">
                                    <?= $roomsCount ?>
                                </b>
                                <?= Yii::t('app', 'вариантов') ?>
                            </div>
                        </li>
                    </ul>
                </td>
                <td>
                    <div class="custom_select hotel-field-select-room" style="position: relative;">
                        <select class="wide" name="rooms[<?= $modelHotelRoom->id ?>]">
                            <option value="0">0</option>
                            <?php for ($i = 1, $priceOption = 0; $i <= $roomsCount; $i++) { ?>
                                <?php $priceOption = $i * $price ?>
                                <option
                                    value="<?= $i ?>"
                                    data-price="<?= $priceOption ?>"
                                    data-rooms-count="<?= $i ?>"
                                    data-room-title="<?= $modelHotelRoom->title ?>"
                                >
                                    <?=  $i . ' - ' . CurrencyHelper::convertToCurrentCurrency($priceOption) ?>
                                </option>
                            <?php } ?>
                        </select>
                        <div class="error" style="position: absolute;font-size: 9px;color: #8b0e0e;bottom: -65px; display: none;">
                            <?= Yii::t('app', 'Поле обязательное') ?>
                        </div>
                    </div>
                </td>
            </tr>
        <?php } ?>
    </table>
</div>

<script>
    /**
     * Склонение
     * Пример: console.log(getWordForm(1, 'гость', 'гостя', 'гостей'));
     */
    function getWordForm(n, one, few, many, withCount = true) {
        let nOrigin = n;
        n = Math.abs(n) % 100;
        let nX = n % 10;

        if (n > 10 && n < 20)
            return withCount ? `${nOrigin} ${many}` : many;
        if (nX > 1 && nX < 5)
            return withCount ? `${nOrigin} ${few}` : few;
        if (nX === 1)
            return withCount ? `${nOrigin} ${one}` : one;

        return withCount ? `${nOrigin} ${many}` : many;
    }

    let totalSum = 0;
    document.querySelectorAll('.form-rooms-count').forEach(function(element) {
        totalSum += parseInt(element.getAttribute('data-room-count'));
    });

    const countDataElement = document.querySelector('.form-rooms-count-data');
    if (countDataElement) {
        countDataElement.innerHTML = getWordForm(totalSum, '<?= Yii::t('app', 'гость') ?>', '<?= Yii::t('app', 'гостя') ?>', '<?= Yii::t('app', 'гостей') ?>');
    }
</script>