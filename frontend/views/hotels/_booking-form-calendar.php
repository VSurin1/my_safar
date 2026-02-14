<?php

use frontend\models\form\HotelForm;
use common\helpers\ParamsHelper;

/* @var $modelHotel common\models\Hotel */
/* @var $filterFromSession array */
/* @var $hotelForm HotelForm */
?>

<div class="container" id="booking_section">
    <div class="row justify-content-between">
        <div class="col-xl-12">
            <div data-cue="slideInUp">
                <div class="title">
                    <small><?= Yii::t('app', 'Бронирование') ?>
                    </small>
                    <h3><?= Yii::t('app', 'Отель + Номера') ?>:
                    </h3>
                </div>
                <div class="row justify-content-between">
                    <div class="col-xl-6">
                        <div class="hotel">
                            <div class="hotel__union">
                                <div class="hotel__chose">
                                    <?= Yii::t('app', 'Ваш выбор отеля') ?>
                                </div>
                                <div class="hotel__photo">
                                    <img src="<?= $modelHotel->getMainImage() ?>" >
                                </div>
                                <div class="hotel__box">
                                    <div class="hotel__block">
                                        <div class="hotel__name"><?= Yii::t('app', 'Отель') ?></div>
                                    </div>
                                    <h5 class="hotel__title">
                                        <?= $modelHotel->title ?>
                                    </h5>
                                    <div class="hotel__adress">
                                        <?= $modelHotel->address_string ?>
                                    </div>
                                    <div class="hotel__information">
                                        <?= Yii::t('app', 'Заезд: С') ?> <?= substr($modelHotel->settlement_time, 0, -3) ?> / <?= Yii::t('app', 'Выезд: До') ?> <?= substr($modelHotel->eviction_time, 0, -3) ?>
                                    </div>
                                    <div class="hotel__items">
                                        <div class="hotel__item">
                                            <svg width="11" height="15" viewBox="0 0 11 15" fill="none"
                                                 xmlns="http://www.w3.org/2000/svg">
                                                <path
                                                        d="M0 15V0H5.92308C7.33333 0 8.53205 0.486111 9.51923 1.45833C10.5064 2.43056 11 3.61111 11 5C11 6.38889 10.5064 7.56944 9.51923 8.54167C8.53205 9.51389 7.33333 10 5.92308 10H3.38462V15H0ZM3.38462 6.66667H6.09231C6.55769 6.66667 6.95609 6.50347 7.2875 6.17708C7.61891 5.85069 7.78462 5.45833 7.78462 5C7.78462 4.54167 7.61891 4.14931 7.2875 3.82292C6.95609 3.49653 6.55769 3.33333 6.09231 3.33333H3.38462V6.66667Z"
                                                        fill="#262626" />
                                            </svg>
                                            <?php if($modelHotel->hasParam(ParamsHelper::PARKING_KEY)) { ?>
                                                <span><?= Yii::t('app', 'Паркинг') ?></span>
                                            <?php } else { ?>
                                                <span><?= Yii::t('app', 'Без парковки') ?></span>
                                            <?php } ?>
                                        </div>
                                        <div class="hotel__item">
                                            <svg width="13" height="14" viewBox="0 0 13 14" fill="none"
                                                 xmlns="http://www.w3.org/2000/svg">
                                                <path
                                                        d="M2.6 14V7.595C1.86333 7.43167 1.24583 7.105 0.7475 6.615C0.249167 6.125 0 5.55333 0 4.9V0H1.73333V4.9H2.6V0H4.33333V4.9H5.2V0H6.93333V4.9C6.93333 5.55333 6.68417 6.125 6.18583 6.615C5.6875 7.105 5.07 7.43167 4.33333 7.595V14H2.6ZM11.2667 14V8.4H8.66667V3.5C8.66667 2.53167 9.08917 1.70625 9.93417 1.02375C10.7792 0.34125 11.8011 0 13 0V14H11.2667Z"
                                                        fill="#262626" />
                                            </svg>
                                            <?php if($modelHotel->hasParam(ParamsHelper::RESTAURANT_KEY)) { ?>
                                                <span><?= Yii::t('app', 'Ресторан') ?></span>
                                            <?php } else { ?>
                                                <span><?= Yii::t('app', 'Без ресторана') ?></span>
                                            <?php } ?>
                                        </div>
                                        <div class="hotel__item">
                                            <svg width="14" height="13" viewBox="0 0 14 13" fill="none"
                                                 xmlns="http://www.w3.org/2000/svg">
                                                <path
                                                        d="M7 13C6.26139 13 5.6291 12.7171 5.10312 12.1514C4.57714 11.5856 4.31415 10.9056 4.31415 10.1111C4.31415 9.31667 4.57714 8.63657 5.10312 8.07083C5.6291 7.50509 6.26139 7.22222 7 7.22222C7.73861 7.22222 8.3709 7.50509 8.89688 8.07083C9.42286 8.63657 9.68585 9.31667 9.68585 10.1111C9.68585 10.9056 9.42286 11.5856 8.89688 12.1514C8.3709 12.7171 7.73861 13 7 13ZM7 11.5556C7.3693 11.5556 7.68545 11.4141 7.94844 11.1313C8.21143 10.8484 8.34293 10.5083 8.34293 10.1111C8.34293 9.71389 8.21143 9.37384 7.94844 9.09097C7.68545 8.8081 7.3693 8.66667 7 8.66667C6.6307 8.66667 6.31455 8.8081 6.05156 9.09097C5.78857 9.37384 5.65707 9.71389 5.65707 10.1111C5.65707 10.5083 5.78857 10.8484 6.05156 11.1313C6.31455 11.4141 6.6307 11.5556 7 11.5556ZM0.990408 4.04444L0 3.05139C0.906475 2.10046 1.95843 1.35417 3.15588 0.8125C4.35332 0.270833 5.63469 0 7 0C8.36531 0 9.64668 0.270833 10.8441 0.8125C12.0416 1.35417 13.0935 2.10046 14 3.05139L13.0096 4.04444C12.215 3.23796 11.3086 2.60301 10.2902 2.13958C9.27178 1.67616 8.17506 1.44444 7 1.44444C5.82494 1.44444 4.72822 1.67616 3.70983 2.13958C2.69145 2.60301 1.78497 3.23796 0.990408 4.04444ZM10.5588 6.51806C10.0887 6.06065 9.55156 5.70255 8.94724 5.44375C8.34293 5.18495 7.69384 5.05556 7 5.05556C6.30616 5.05556 5.65987 5.18495 5.06115 5.44375C4.46243 5.70255 3.92246 6.06065 3.44125 6.51806L2.45084 5.525C3.05516 4.92315 3.7462 4.4537 4.52398 4.11667C5.30176 3.77963 6.1271 3.61111 7 3.61111C7.8729 3.61111 8.69544 3.77963 9.46763 4.11667C10.2398 4.4537 10.9281 4.92315 11.5324 5.525L10.5588 6.51806Z"
                                                        fill="#262626" />
                                            </svg>
                                            <?php if($modelHotel->hasParam(ParamsHelper::WIFI_KEY)) { ?>
                                                <span><?= Yii::t('app', 'Бесплатный WiFi') ?></span>
                                            <?php } else { ?>
                                                <span><?= Yii::t('app', 'Без WiFi') ?></span>
                                            <?php } ?>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="hotel__description">
                                <?= $modelHotel->about_big_desc ?>
                            </div>
                            <div class="hotel__photos">
                                <?php foreach ($modelHotel->imageLinks as $key => $imageLink) { ?>
                                    <?php if ($key <= 5) { ?>
                                        <img src="<?= $imageLink ?>">
                                    <?php } ?>
                                <?php } ?>

                                <?php if (count($modelHotel->imageLinks) == 1 ) { ?>
                                    <img src="<?= $modelHotel->imageLinks[0] ?>">
                                    <img src="<?= $modelHotel->imageLinks[0] ?>">
                                <?php } elseif (count($modelHotel->imageLinks) == 2 ) { ?>
                                    <img src="<?= $modelHotel->imageLinks[0] ?>">
                                <?php } ?>
                            </div>
                        </div>
                    </div>
                    <div class="col-xl-6">
                        <?= $this->render('calendar', [
                                'filterFromSession' => $filterFromSession,
                                'hotelForm' => $hotelForm,
                                'modelHotel' => $modelHotel,
                        ]) ?>
                    </div>
                </div>
            </div>
        </div>
        <!-- /col -->
    </div>
    <!-- /row -->
</div>
<!-- /container -->