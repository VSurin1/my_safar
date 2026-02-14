<?php

use frontend\widgets\CustomPhoneInput;
use common\models\CityType;
use yii\widgets\ActiveForm;
use backend\models\form\registry\RegistryUserForm;
use kartik\select2\Select2;
use common\models\City;
use kartik\file\FileInput;

/* @var $model RegistryUserForm */
/* @var $role */
?>

<div class="card card-primary">
    <div class="card-header">
        <h3 class="card-title">
            Регистрация <?php if ($role == 'admin') {
                echo 'администратора';
            } else if ($role == 'accountant') {
                echo 'бухгалтера';
            } else if ($role == 'manager') {
                echo 'менеджера';
            } ?>
        </h3>
    </div>
    <?php $form = ActiveForm::begin([
        'action' => ['/registry-user/registry-user'],
        'id' => 'form-signup',
        'enableAjaxValidation' => true,
    ]); ?>

    <div class="card-body">
        <?= $form->field($model, 'first_name', [
            'template' => '{label}{input}<div class="popup__error">{error}</div>',
        ])->textInput(['autocomplete' => 'off', 'placeholder' => Yii::t('app', 'Имя')])->label() ?>

        <?= $form->field($model, 'last_name', [
            'template' => '{label}{input}<div class="popup__error">{error}</div>',
        ])->textInput(['autocomplete' => 'off', 'placeholder' => Yii::t('app', 'Фамилия')])->label() ?>

        <?= $form->field($model, 'password', [
            'template' => '{label}{input}<div class="popup__error">{error}</div>',
        ])->passwordInput(['autocomplete' => 'off', 'placeholder' => Yii::t('app', 'Придумайте пароль'), 'id' => 'password-field'])->label() ?>

        <?= $form->field($model, 'city_id', [
            'template' => '{label}{input}<div class="popup__error">{error}</div>',
        ])->widget(Select2::class, [
            'theme' => Select2::THEME_KRAJEE_BS3,
            'data' => City::getArrayForDropdown([CityType::TYPE_USER_AGENT]),
            'options' => ['placeholder' => Yii::t('app', 'Город пребывания'), 'class' => 'js-example-basic-single2'],
        ])->label(); ?>

        <?= $form->field($model, 'email', [
            'template' => '{label}{input}<div class="popup__error">{error}</div>',
        ])->textInput(['autocomplete' => 'off', 'placeholder' => 'E-mail'])->label() ?>

        <?= $form->field($model, 'phone', [
            'template' => '{label}{input}<div class="popup__error">{error}</div>',
        ])->widget(CustomPhoneInput::className(), [
            'jsOptions' => [
                'initialCountry' => 'KG',
                'preferredCountries' => [],
                'separateDialCode' => true,
            ]
        ])->label() ?>

        <?= $form->field($model, "date_of_birth", [
            'template' => "{label}{input}\n<div class='error-text'>{error}</div>\n",
        ])->textInput([
            'placeholder' => Yii::t('app', 'Дата рождения'),
            'onfocus' => "(this.type='date')",
        ])->label() ?>

        <?= $form->field($model, 'img')->widget(FileInput::classname(), [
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
        <?= $form->field($model, 'role')->hiddenInput(['value'=> $role])->label(false) ?>
        <?= $form->field($model, 'company_name')->hiddenInput(['value'=> Yii::$app->user->identity->userDetail->company_name])->label(false) ?>
    </div>
    <div class="card-footer">
        <button class="btn__registry btn btn-primary"><?= Yii::t('app', 'Зарегистрироваться') ?></button>
    </div>
    <?php ActiveForm::end(); ?>
</div>

<style>
    .iti {
        display: block;
    }
    #registryuserform-phone {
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