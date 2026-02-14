<?php

use frontend\widgets\CustomPhoneInput;
use common\models\CityType;
use yii\widgets\ActiveForm;
use backend\models\form\registry\RegistryAgentForm;
use kartik\select2\Select2;
use common\models\City;
use kartik\file\FileInput;

/* @var $agentModel RegistryAgentForm */
/* @var $role */
?>

<div class="card card-primary">
    <div class="card-header">
        <h3 class="card-title">Регистрация агента</h3>
    </div>
    <?php $form = ActiveForm::begin([
        'action' => ['/registry-user/registry-agent'],
        'id' => 'form-signup-agent',
        'enableAjaxValidation' => true,
    ]); ?>

    <div class="card-body">
        <?= $form->field($agentModel, 'legal_name', [
            'template' => '{label}{input}<div class="popup__error">{error}</div>',
        ])->textInput(['autocomplete' => 'off', 'placeholder' => Yii::t('app', 'Название компании')])->label() ?>

        <?= $form->field($agentModel, 'password', [
            'template' => '{label}{input}<div class="popup__error">{error}</div>',
        ])->passwordInput(['autocomplete' => 'off', 'placeholder' => Yii::t('app', 'Придумайте пароль'), 'id' => 'password-field'])->label(); ?>

        <?= $form->field($agentModel, 'inn', [
            'template' => '{label}{input}<div class="popup__error">{error}</div>',
        ])->textInput(['type' => 'number', 'autocomplete' => 'off', 'placeholder' => Yii::t('app', 'ИНН')])->label() ?>

        <?= $form->field($agentModel, 'city_id', [
            'template' => '{label}{input}<div class="popup__error">{error}</div>',
        ])->widget(Select2::class, [
            'theme' => Select2::THEME_KRAJEE_BS3,
            'data' => City::getArrayForDropdown([CityType::TYPE_USER_AGENT]),
            'options' => ['placeholder' => Yii::t('app', 'Город'), 'class' => 'js-example-basic-single'],
        ])->label(); ?>

        <?= $form->field($agentModel, 'email', [
            'template' => '{label}{input}<div class="popup__error">{error}</div>',
        ])->textInput(['autocomplete' => 'off', 'placeholder' => 'E-mail'])->label() ?>

        <?= $form->field($agentModel, 'phone', [
            'template' => '{label}{input}<div class="popup__error">{error}</div>',
        ])->widget(CustomPhoneInput::className(), [
            'jsOptions' => [
                'initialCountry' => 'KG',
                'preferredCountries' => [],
                'separateDialCode' => true,
            ],
            'options' => [
                'id' => 'phone-agent',
            ],
        ])->label() ?>

        <?= $form->field($agentModel, 'img')->widget(FileInput::classname(), [
            'options' => ['accept' => 'image/*'],
            'language' => 'ru',
            'pluginOptions' => [
                'showPreview' => false,
                'showRemove' => false,
                'showUpload' => false,
                'browseLabel' => 'Browse',
                'mainClass' => 'input-group-lg'
            ]
        ]); ?>

        <?= $form->field($agentModel, 'role')->hiddenInput(['value'=> $role])->label(false) ?>
        <?= $form->field($agentModel, 'company_name')->hiddenInput(['value'=> Yii::$app->user->identity->userDetail->company_name])->label(false) ?>
    </div>

    <?= $form->field($agentModel, 'gender')->hiddenInput(['value' => '1'])->label(false); ?>

    <div class="card-footer">
        <button class="btn__registry btn btn-primary"><?= Yii::t('app', 'Зарегистрироваться') ?></button>
    </div>

    <?php ActiveForm::end(); ?>
</div>

<style>
    .iti {
       display: block;
    }
    #phone-agent {
        padding-left: 88px !important;
    }
    .card {
        background-color: #fff;
    }
    .card-header {
        background-color: #a6a6a6;
        color: #fff;
    }
    .iti__country-list {
        z-index: 3;
    }
</style>
