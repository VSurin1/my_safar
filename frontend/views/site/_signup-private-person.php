<?php
/* @var $this View */

/* @var $model SignupUserForm */

use common\models\UserDetail;
use frontend\helpers\ActiveField;
use frontend\models\form\SignupUserForm;
use kartik\date\DatePicker;
use kartik\form\ActiveForm;
use yii\bootstrap4\Html;
use yii\web\View;
use borales\extensions\phoneInput\PhoneInput;

?>
<?php $form = ActiveForm::begin([
    'id' => 'form-signup',
    'options' => ['class' => 'registration-tabs__form'],
    'errorCssClass' => 'error',
    'fieldConfig' => [
        'options' => ['class' => 'registration-tabs__form-field'],
        'errorOptions' => [
            'tag' => 'span',
            'class' => 'error-text',
        ]
    ],
    'action' => ['site/signup'],
]); ?>

<?= $form->field($model, 'gender')->radioList(UserDetail::getGenders(), [
    'class' => 'row mt-5',
    'item' => ActiveField::getFormatterForRadioList(['class' => 'col-lg-2 text-lg-left']),
    'inline' => true,
])->label(false); ?>

    <div class="row">
        <div class="col-lg-5">
            <?= $form->field($model, 'username')->textInput(['autocomplete' => 'off', 'placeholder' => 'Логин'])->label(false) ?>
        </div>
        <div class="col-lg-5 offset-lg-1">
            <?= $form->field($model, 'email')->textInput(['type' => 'email', 'autocomplete' => 'off', 'placeholder' => 'Email'])->label(false) ?>
        </div>
    </div>

    <div class="row">
        <div class="col-lg-5">
            <?= $form->field($model, 'password')->passwordInput(['autocomplete' => 'off', 'placeholder' => 'Пароль',])->label(false) ?>
        </div>
        <div class="col-lg-5 offset-lg-1">
            <?= $form->field($model, 'password_repeat')->passwordInput(['placeholder' => 'Повторите пароль'])->label(false) ?>
        </div>
    </div>

    <div class="row">
        <div class="col-lg-5">
            <?= $form->field($model, 'full_name')->textInput(['autocomplete' => 'off', 'placeholder' => 'ФИО'])->label(false) ?>
        </div>
        <div class="col-lg-5 offset-lg-1">
            <?= $form->field($model, 'phone')->widget(PhoneInput::className(), [
                'jsOptions' => [
                    'preferredCountries' => [],
                ]
            ])->label(false) ?>
        </div>
    </div>

    <div class="row">
        <div class="col-lg-5">
            <?= $form->field($model, "date_of_birth")->widget(DatePicker::class, [
                'type' => DatePicker::TYPE_INPUT,
                'convertFormat' => true,
                'pluginOptions' => [
                    'autoclose' => true,
                    'format' => 'php:Y-m-d',
                ],
                'options' => [
                    'placeholder' => 'Дата рождения: гггг-мм-дд',
                    'autocomplete' => 'off',
                ],
            ])->label(false) ?>
        </div>

        <div class="col-lg-5 offset-lg-1 profile-img">
            <?= $form->field($model, 'img')->fileInput()->label('Фото') ?>
        </div>
    </div>

    <div class="registration-tabs__next d-flex justify-content-center">
        <button type="submit" class="btn btn-success">Создать аккаунт</button>
    </div>

<?php ActiveForm::end(); ?>

<style>
    .profile-img {
        margin-top: -23px;
    }
    .profile-img label {
        font-size: 1rem;
        font-weight: 400 !important;
        line-height: 1.5;
        color: #495057;
    }
</style>
