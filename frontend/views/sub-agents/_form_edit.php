<?php

use common\models\City;
use common\models\CityType;
use kartik\form\ActiveForm; 
use kartik\select2\Select2;
use borales\extensions\phoneInput\PhoneInput;
use frontend\widgets\CustomPhoneInput;
use common\models\User;
use common\models\UserDetail;
use yii\helpers\Url;
use yii\helpers\Html;

/* @var User $modelUser */
/* @var UserDetail $modelUserDetail */
?>

<div class="contact-editform">
    <?php $form = ActiveForm::begin([
        'id' => 'sub-agent-form-user',
        'enableAjaxValidation' => true,
        'validationUrl' => Url::toRoute('sub-agents/save-user-form/'),
    ]); ?>
        <div class="row g-2">
            <div class="mt-0 mb-3 col-md-12">
                <div class="row">
                    <div class="col-sm-6">
                        <?= $form->field($modelUserDetail, 'first_name')->textInput(['autocomplete' => 'off', 'placeholder' =>  Yii::t('app', 'Имя')])->label(Yii::t('app', 'Имя')) ?>
                    </div>
                    <div class="col-sm-6">
                        <?= $form->field($modelUserDetail, 'last_name')->textInput(['autocomplete' => 'off', 'placeholder' =>  Yii::t('app', 'Фамилия')])->label(Yii::t('app', 'Фамилия')) ?>
                    </div>
                </div>
            </div>
            <div class="mt-0 mb-3 col-md-12">
                <div class="row">
                    <div class="col-sm-6">
                        <?= $form->field($modelUserDetail, 'middle_name')->textInput(['autocomplete' => 'off', 'placeholder' =>  Yii::t('app', 'Отчество')])->label(Yii::t('app', 'Отчество')) ?>
                    </div>
                    <div class="col-sm-6">
                        <?= $form->field($modelUser, 'email')->textInput(['autocomplete' => 'off', 'placeholder' => 'Email'])->label('Email') ?>
                    </div>
                </div>
            </div>
            <div class="mt-0 mb-3 col-md-12">
                <div class="row">
                    <div class="col-sm-6">
                    <?= $form->field($modelUserDetail, 'phone')->widget(CustomPhoneInput::className(), [
                            'jsOptions' => [
                                'initialCountry' => 'KG',
                                'preferredCountries' => [],
                                'separateDialCode' => true,
                            ],
                            'options' => ['class' => 'form-control form-input-phone']
                        ])->label(Yii::t('app', 'Телефон')) ?>
                    </div>
                    <div class="col-sm-6">
                        <?= $form->field($modelUserDetail, 'city_id', [
                            'template' => '{label}{input}<div class="popup__error">{error}</div>',
                        ])->widget(Select2::class, [
                            'theme' => Select2::THEME_DEFAULT,
                            'data' => City::getArrayForDropdown([CityType::TYPE_USER_AGENT]),
                            'options' => ['placeholder' =>  Yii::t('app', 'Город')],
                        ])->label(Yii::t('app', 'Город')) ?>
                    </div>
                </div>
            </div>
            <div class="mt-0 mb-3 col-md-12">
                <div class="row">
                    <div class="col-sm-6">
                        <?= $form->field($modelUser, 'password', [
                            'addon' => ['prepend' => ['content'=>'<i class="icofont icofont-ui-password"></i>']]
                        ])->passwordInput(['autocomplete' => 'off', 'placeholder' =>  Yii::t('app', 'Пароль')])->label(Yii::t('app', 'Пароль')) ?>
                    </div>
                </div>
            </div>
        </div>

        <?= $form->field($modelUser, 'id')->hiddenInput()->label(false) ?>

        <?= Html::submitButton(Yii::t('app', 'Сохранить'), ['class' => 'btn btn-primary update-contact btn-update-sub_agent_form_edit']) ?>
        <button class="btn btn-secondary btn-close-sub_agent_form_edit" type="button"><?= Yii::t('app', 'Закрыть') ?></button>
    <?php ActiveForm::end(); ?>
</div>

<style>
    .field-userdetail-phone label, .field-userdetail-phone .iti--allow-dropdown {
        width: 100%;
    }
    .contact-editform .select2-container .select2-selection--single {
        background-color: transparent !important;
        color: #000;
    }
    .contact-editform .select2-container--default .select2-selection--single .select2-selection__placeholder {
        color: #999;
        font-size: 14px;
        border-color: #e6edef;
        color: #717171;
        font-weight: 100;
    }
    .contact-editform .select2-container .select2-selection--single {
        height: 36px !important;
    }
</style>