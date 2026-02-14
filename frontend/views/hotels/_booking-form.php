<?php

use common\models\modules\ModulesState;
use frontend\models\form\HotelForm;
use frontend\helpers\Words;
use common\models\service\AdditionalService;
use yii\web\View;

/* @var $modelHotel common\models\Hotel */
/* @var $filterFromSession array */
/* @var $hotelForm HotelForm */
/* @var $modelAdditional AdditionalService */

$this->registerCssFile('@web/css/template_first/datepicker/datepicker.min.css');
$this->registerJsFile('@web/js/template_first/datepicker/datepicker-full.min.js', ['position' => View::POS_END]);
$this->registerJsFile('@web/js/template_first/datepicker/language.js', ['position' => View::POS_END]);
$moduleStateAdditionalServices = ModulesState::getState(7);
?>

<div class="container" id="booking_section">
    <hr>
    <div class="row justify-content-between">
        <div class="col-xl-12 chose-rooms <?php if ($modelAdditional) { echo 'have-additional'; } ?>">
            <div class="col-xl-12 d-flex align-items-center justify-content-between">
                <h4 style="margin-bottom: 15px;"><?= Yii::t('app', 'Выбор номеров в отеле') ?> "<?= $modelHotel->title ?>":</h4>
                <div class="count-clients">
                    <?= Yii::t('app', 'В этом отеле можно разместить максимум') ?>:
                    <b class="form-rooms-count-data">0</b>
                </div>
            </div>
            <div id="rooms-form-table-ajax">
                <?= $this->render('rooms-form', [
                    'modelHotel' => $modelHotel,
                    'filterFromSession' => $filterFromSession,
                    'hotelForm' => $hotelForm,
                ]) ?>
            </div>
        </div>
    </div>

    <hr>
    <?= $this->render('_booking-form-calendar', [
        'modelHotel' => $modelHotel,
        'filterFromSession' => $filterFromSession,
        'hotelForm' => $hotelForm
    ]); ?>

    <hr>
    <div class="row justify-content-between">
        <div class="col-xl-12 chose-rooms">
            <div class="booking-information">
                <div class="information">
                    <div class="information__price">
                        <span style="font-weight: 700; color: #000; "><?= Yii::t('app', 'Заказ') ?>:</span>
                        <span style="font-weight: 400;">
                            <?= Yii::t('app', 'Бронирование') ?>: <b class="hotel-rooms-title"></b>
                            <br>
                            <?= Yii::t('app', 'В отеле') ?>
                            <span style="width: 290px; height: auto; display: inline-block; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; line-height: 17px;">
                                <b>"<?= $modelHotel->title ?>"</b>.
                            </span>
                            <?= Yii::t('app', 'За') ?> <b class="hotel-days-count"><?= $hotelForm::getCountDay() ?></b>
                            <span class="hotel-days-count-label"><?= Words::trueWordForm($hotelForm::getCountDay(), Yii::t('app', 'ночь'), Yii::t('app', 'ночи'), Yii::t('app', 'ночей'), false) ?></span>. <?= Yii::t('app', 'К оплате') ?>:
                        </span>
                        <b>$</b>
                        <span><b class="hotel-rooms-price price_product">0</b></span>
                    </div>
                </div>
            </div>
        </div>

        <?php if ($modelAdditional && $moduleStateAdditionalServices == 1) { ?>
            <?= $this->render('@frontend/views/common/services/additional-services/form', ['modelAdditional' => $modelAdditional]) ?>
        <?php } ?>

        <div class="col-xl-12 order-box">
            <div class="row">
                <div class="col-lg-6">
                    <div class="form-group">
                        <input type="text" name="first_name" id="first_name" class="form-control" placeholder="<?= Yii::t('app', 'Имя') ?>" value="<?= Yii::$app->user->identity->userDetail->first_name ?>">
                        <div class="error" style="position: absolute; font-size: 9px; color: #8b0e0e; display: none;"><?= Yii::t('app', 'Поле обязательное') ?></div>
                    </div>
                </div>
                <div class="col-lg-6">
                    <div class="form-group">
                        <input type="text" name="last_name" id="last_name" class="form-control" placeholder="<?= Yii::t('app', 'Фамилия') ?>" value="<?= Yii::$app->user->identity->userDetail->last_name ?>">
                        <div class="error" style="position: absolute; font-size: 9px; color: #8b0e0e; display: none;"><?= Yii::t('app', 'Поле обязательное') ?></div>
                    </div>
                </div>
                <div class="col-lg-4 hidden">
                    <div class="form-group">
                        <input type="hidden" name="middle_name" id="middle_name" class="form-control" placeholder="<?= Yii::t('app', 'Отчество') ?>" value="-">
                        <div class="error" style="position: absolute; font-size: 9px; color: #8b0e0e; display: none;"><?= Yii::t('app', 'Поле обязательное') ?></div>
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-lg-6">
                    <div class="form-group">
                        <input type="phone" name="phone_booking" id="phone_booking" class="form-control" placeholder="<?= Yii::t('app', 'Номер телефона') ?>" value="<?= Yii::$app->user->identity->userDetail->phone ?>">
                        <div class="error" style="position: absolute; font-size: 9px; color: #8b0e0e; display: none;"><?= Yii::t('app', 'Поле обязательное') ?></div>
                    </div>
                </div>
                <div class="col-lg-6">
                    <div class="form-group">
                        <input type="email" name="email_booking" id="email_booking" class="form-control" placeholder="Email" value="<?= Yii::$app->user->identity->email ?>">
                        <div class="error" style="position: absolute; font-size: 9px; color: #8b0e0e; display: none;"><?= Yii::t('app', 'Поле обязательное') ?></div>
                    </div>
                </div>
            </div>
            <!-- / booking_wrapper -->
            <div class="block__personal-data">
                <div class="block__personal-main">
                    <input type="checkbox" name="personal-data" id="checkbox__personal-data">
                    <label for="checkbox__personal-data"><?= Yii::t('app', 'Согласен на <a href="#" class="btn-privacy-polucy btn__for-personal-data">обработку персональных данных</a>') ?></label>
                </div>
                <div class="block__personal-error"></div>
            </div>
            <div class="block__offerta">
                <div class="block__offerta-main">
                    <input type="checkbox" name="offerta" id="checkbox__offerta">
                    <label for="checkbox__offerta"><?= Yii::t('app', 'Ознакомлен с <a href="#" class="btn-offerta btn__for-offerta">условиями оформления</a>') ?></label>
                </div>
                <div class="block__offerta-error"></div>
            </div>
            <hr>

            <?php if (!Yii::$app->user->isGuest && \common\models\User::checkDetails() === true) { ?>
                <p class="text-end mt-4">
                    <input class="btn_1 outline" type="submit" value="<?= Yii::t('app', 'Забронировать') ?>" id="submit-booking" style="padding-left: 32px;padding-right: 32px;">
                </p>
            <?php } ?>

            <?php if (Yii::$app->user->isGuest) { ?>
                <div class="ino-ourclient-auth mb-5" style="width: 100%; margin-top: 40px; background: #e581817a;padding: 10px 15px;color: #000;border-left: 4px solid #ee1d23;"><?= Yii::t('app', 'Здравствуйте, Авторизуйтесь чтобы продолжить заказ') ?></div>
            <?php } ?>

            <?php if (\common\models\User::checkDetails() === false) { ?>
                <?= $this->render('/common/notifications/order/check_details') ?>
            <?php } ?>
        </div>
        <!-- /col -->
    </div>
    <!-- /row -->
</div>
<!-- /container -->

<a href="#rooms" class="btn_1 btn_1_global outline mt-2" data-cue="slideInUp" data-delay="150"><?= Yii::t('app', 'Забронировать номер') ?></a>

<style>
    .select2-container .select2-selection--single .select2-selection__rendered {
        width: 170px;
        padding: 5px 5px;
        text-align: center;
    }
    .select2-container--default .select2-selection--single .select2-selection__arrow {
        top: 7px;
    }
</style>

<?php
$languageMessageSource = Yii::$app->i18n->getMessageSource('app');
$reflection = new ReflectionMethod($languageMessageSource, 'loadMessages');
$reflection->setAccessible(true);
$translations = $reflection->invoke($languageMessageSource, 'app', $_SESSION['lang'] . '-' . strtoupper($_SESSION['lang']));
$jsTranslations = json_encode($translations);
?>
<script>
    var translations = <?php echo $jsTranslations; ?>;
</script>

<script>
<?php
    $this->registerJs('
            function initializeDatepicker(inputElement) {
            return new Datepicker(inputElement, {
                autohide: true,
                startView: 2,
                format: "dd.mm.yyyy",
                language: currentLang,
            });
            }
            const datepickerElements = document.querySelectorAll("input.date-input");

            datepickerElements.forEach(function (elem) {
            initializeDatepicker(elem);
            });
            
            
    ', View::POS_READY);
?>
</script>