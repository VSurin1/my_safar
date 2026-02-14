<?php

use common\models\modules\ModuleSettings;
use kartik\form\ActiveForm;

$keys = ['installment_fix_price', 'first_financing_period', 'first_percentage', 'second_financing_period', 'second_percentage', 'third_financing_period', 'third_percentage'];

$valuesForKeys = ModuleSettings::getValuesByKeys(1, $keys);
?>

<form id="steps" method="post" enctype="multipart/form-data" action="/installment/save-order/">
    <div class="show-section">
        <section class="steps step1" id="step1">
            <div class="step-counter">
                <div class="step-counter-inner">
                    <div class="step-number active">
                        1
                    </div>
                    <div class="step-number no-line">
                        2
                    </div>
                </div>
            </div>
            <div class="container">
                <article class="text-content">
                    <h2 class="main-heading">
                        <?= Yii::t('app', 'Заявка на оформление рассрочки') ?>
                    </h2>
                </article>
                <div class="steps-inner">
                    <div class="lightSpeedIn row">
                        <div class="tab-50 col-md-4 mb-3">
                            <div class="step1_radio">
                                <img src="/img/installment/ico.png" alt="service" style="width: 100px;">
                                <label><?= Yii::t('app', 'На {valuesForKeys["first_financing_period"} месяца', ['valuesForKeys["first_financing_period"' => $valuesForKeys['first_financing_period']]) ?></label>
                                <input type="radio" name="months_installment" class="termInstallment" value="<?= $valuesForKeys['first_financing_period']; ?>">
                            </div>
                        </div>
                        <div class="tab-50 col-md-4 mb-3">
                            <div class="step1_radio">
                                <img src="/img/installment/ico.png" alt="service" style="width: 100px;">
                                <label><?= Yii::t('app', 'На {valuesForKeys["second_financing_period"} месяцев', ['valuesForKeys["second_financing_period"' => $valuesForKeys['second_financing_period']]) ?></label>
                                <input type="radio" name="months_installment" class="termInstallment" value="<?= $valuesForKeys['second_financing_period']; ?>">
                            </div>
                        </div>
                        <div class="tab-50 col-md-4 mb-3">
                            <div class="step1_radio">
                                <img src="/img/installment/ico.png" alt="service" style="width: 100px;">
                                <label><?= Yii::t('app', 'На {valuesForKeys["third_financing_period"} месяцев', ['valuesForKeys["third_financing_period"' => $valuesForKeys['third_financing_period']]) ?></label>
                                <input type="radio" name="months_installment" class="termInstallment" value="<?= $valuesForKeys['third_financing_period']; ?>">
                            </div>
                        </div>
                    </div>
                    <article class="text-content mt-5">
                        <p class="main-text">
                            <?= Yii::t('app', 'Выберите пожалуйста период рассрочки') ?>
                        </p>
                    </article>
                    <div class="next-prev">
                        <button class="next" id="step1btn" type="button" disabled><?= Yii::t('app', 'Дальше') ?><i
                                class="fa-solid fa-arrow-right"></i></button>
                    </div>
                </div>
            </div>
            <div class="step1-img">
                <img src="/img/installment/step1-img-1.png" alt="">
            </div>
            <div class="step1-img-2">
                <img src="/img/installment/step1-img-2.png" alt="">
            </div>
            <div class="progress-counter">
                <div class="progress-pin">0%</div>
                <div class="counter-inner">
                </div>
            </div>
        </section>
        <section class="steps step2" id="step2">
            <div class="step-counter">
                <div class="step-counter-inner">
                    <div class="step-number">
                        1
                    </div>
                    <div class="step-number active no-line">
                        2
                    </div>
                </div>
            </div>
            <div class="container">
                <article class="text-content">
                    <h2 class="main-heading">
                        <?= Yii::t('app', 'Заявка на оформление рассрочки') ?>
                    </h2>
                </article>
                <div class="steps-inner">
                    <div class="lightSpeedIn row">
                        <?php if (Yii::$app->user->identity && Yii::$app->user->identity->isAgent()) { ?>
                            <div class="col-md-12">
                                <div class="row justify-content-center">
                                    <div class="col-md-12">
                                        <div class="form-group">
                                            <div class="text_input mb-4">
                                                <label><?= Yii::t('app', 'Укажите название своей компании') ?></label>
                                                <input type="text" name="full_name" id="mail-name" class="form-control inputReq" placeholder="<?= Yii::t('app', 'Имя') ?>" value="<?= Yii::$app->user->identity->userDetail->full_name ?>"
                                                    required>
                                                <div class="error" id="email-error" style="position: absolute; font-size: 9px; color: #8b0e0e;">
                                                    <?= Yii::t('app', 'Поле обязательное') ?>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        <?php } else { ?>
                            <div class="col-md-12">
                                <div class="row justify-content-center">
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <div class="text_input mb-4">
                                                <label><?= Yii::t('app', 'Укажите свое имя') ?></label>
                                                <input type="text" name="first_name" id="mail-name" class="form-control inputReq" placeholder="<?= Yii::t('app', 'Имя') ?>" value="<?= Yii::$app->user->identity->userDetail->first_name ?>"
                                                    required>
                                                <div class="error" id="email-error" style="position: absolute; font-size: 9px; color: #8b0e0e;">
                                                    <?= Yii::t('app', 'Поле обязательное') ?>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="text_input mb-4">
                                            <label><?= Yii::t('app', 'Укажите свою фамилию') ?></label>
                                            <input type="text" name="last_name" class="form-control inputReq" id="mail-name"
                                                placeholder="<?= Yii::t('app', 'Фамилия') ?>" required value="<?= Yii::$app->user->identity->userDetail->last_name ?>">
                                            <div class="error" id="email-error" style="position: absolute; font-size: 9px; color: #8b0e0e;"><?= Yii::t('app', 'Поле обязательное') ?></div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        <?php } ?>
                        <div class="col-md-12">
                            <div class="row justify-content-center">
                                <div class="col-md-6">
                                    <div class="text_input mb-4">
                                        <label><?= Yii::t('app', 'Телефон') ?></label>
                                        <input type="text" name="phone" class="form-control inputReq" id="phone-mail" placeholder="<?= Yii::t('app', 'Телефон') ?>"
                                            required value="<?= Yii::$app->user->identity->userDetail->phone ?>">
                                            <div class="error" id="email-error" style="position: absolute; font-size: 9px; color: #8b0e0e;"><?= Yii::t('app', 'Поле обязательное') ?></div>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="text_input mb-4">
                                        <label>Email </label>
                                        <input type="email" name="email" class="form-control inputReq" id="mail-email" placeholder="Email"
                                            required value="<?= Yii::$app->user->identity->email ?>">
                                        <div class="error" id="email-error" style="position: absolute; font-size: 9px; color: #8b0e0e;"><?= Yii::t('app', 'Поле обязательное') ?></div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="upload-area" style="margin: 20px 0px; margin-bottom: 30px">
                            <div class="info-text"><i class="fa-solid fa-info"></i><?= Yii::t('app', 'Загрузите фотографию паспорта') ?> <span>( JPG, PNG )</span>
                            </div>
                            <div class="upload-area-inner">
                                <label for="image" class="installment-passport-photo">
                                    <input type="file" name="passportPhoto" id="image" class="inputReq" accept=".jpg, .png" required="">
                                    <img id="preview-image" src="/img/installment/thumb.jpg" class="form-control" alt="">
                                    <span class="text"><span><i
                                                class="fa-solid fa-cloud-arrow-up"></i><?= Yii::t('app', 'Прикрепить</span> файл</span>') ?>
                                    <span><?= Yii::t('app', 'Поддержка') ?>: JPG, PNG</span>
                                    <div class="error" id="email-error" style="font-size: 9px; color: #8b0e0e;"><?= Yii::t('app', 'Поле обязательное') ?></div>
                                </label>
                            </div>
                        </div>
                        <div class="col-md-12">
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="text_input mb-4">
                                        <label><?= Yii::t('app', 'Укажите название тура') ?></label>
                                        <input type="text" name="name_tour" class="form-control inputReq" id="mail-name"
                                            placeholder="<?= Yii::t('app', 'Укажите название тура') ?>" required="" value="<?= $tourName ?>">
                                        <div class="error" id="email-error" style="position: absolute; font-size: 9px; color: #8b0e0e;"><?= Yii::t('app', 'Поле обязательное') ?></div>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="text_input mb-4">
                                        <label style="opacity: 1;" class="labelInstallment"><?= Yii::t('app', 'Сумма рассрочки') ?></label>
                                        <input type="number" name="sum_installment" id="sumInstallment"
                                            placeholder="1000" required="" class="form-control inputReq" value="" disabled>
                                        <div class="error" id="email-error" style="position: absolute; font-size: 9px; color: #8b0e0e;"><?= Yii::t('app', 'Поле обязательное') ?></div>
                                        <span class="installment-text-price"><?= Yii::t('app', 'Цена указана в') ?> СОМ</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <?php if (empty($tourPrice)) { ?>
                            <div class="col-md-12">
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="text_input mb-4">
                                            <label style="opacity: 1;" class="lablePriceTour"><?= Yii::t('app', 'Цена тура') ?></label>
                                            <input type="text" name="price_tour_origin" class="form-control inputReq" id="priceTour"
                                                placeholder="<?= Yii::t('app', 'Укажите цену тура') ?>" required="" value="">
                                            <input type="hidden" class="price-tour-hidden" name="price_tour">
                                            <div class="error" id="email-error" style="position: absolute; font-size: 9px; color: #8b0e0e;"><?= Yii::t('app', 'Поле обязательное') ?></div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        <?php } else { ?>
                            <input type="hidden" class="price-tour-hidden" name="price_tour">
                        <?php } ?>
                        <input type="hidden" class="sum-installment-hidden" name="sum_installment">
                        <input type="hidden" name="<?= Yii::$app->request->csrfParam; ?>" value="<?= Yii::$app->request->csrfToken; ?>">
                        <div class="tab-100 col-md-8 package" style="margin-top: 30px;">
                            <div class="info-text"><i class="fa-solid fa-info"></i><?= Yii::t('app', 'Вы даете подтверждение на обработку персональных данных?') ?>
                            </div>
                            <div class="row mt-3">
                                <div class="mob-50 col-md-3">
                                    <div class="package-single">
                                        <input type="radio" name="package" id="btnOffPersonalData">
                                        <h3><?= Yii::t('app', 'Нет') ?></h3>
                                    </div>
                                </div>
                                <div class="mob-50 col-md-3 mb-3">
                                    <div class="package-single">
                                        <input type="radio" name="package" id="btnOnPersonalData">
                                        <h3><?= Yii::t('app', 'Да') ?></h3>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="next-prev">
                        <button class="prev" type="button"><i
                                class="fa-solid fa-arrow-left"></i><?= Yii::t('app', 'Назад') ?></button>
                        <span><?= Yii::t('app', 'Шаг') ?> 2 / 2</span>
                        <button class="next" id="step2btn" type="submit" disabled><?= Yii::t('app', 'Заказать') ?><i
                                class="fa-solid fa-arrow-right"></i></button>
                    </div>
                </div>
            </div>
            <div class="step1-img-2">
                <img src="/img/installment/step2-img-2.png" alt="">
            </div>
            <div class="progress-counter">
                <div class="progress-pin pin-move80">100%</div>
                <div class="count-bar100 counter-inner">
                </div>
            </div>
        </section>
    </div>
</form>

<div class="div__current-currency" style="display:none;">
    <?php foreach ($modelCurrency as $currencyItem) {
        echo '<div class=current__currency-' . $currencyItem->slug . '>' . $currencyItem->rate . '</div>';
    } ?>
</div>

<script>
    var settingsInstallment = <?= json_encode($valuesForKeys); ?>;
</script>