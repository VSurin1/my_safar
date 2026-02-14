<?php

use yii\widgets\ActiveForm;
use common\models\LoginForm;
use frontend\widgets\CustomPhoneInput;

/* @var $model LoginForm */
?>

<div class="popupBack popup-form-login">
    <div class="popup login-autorisation">
        <div class="popup__close">
            <svg width="16" height="16" viewBox="0 0 16 16" fill="currentColor" aria-hidden="true"
                 xmlns="http://www.w3.org/2000/svg" class="icon_2e34a4d">
                <path
                    d="M11.9 2.913A.84.84 0 0113.086 4.1L9.187 8l3.9 3.9a.84.84 0 11-1.188 1.187L8 9.187l-3.899 3.9A.84.84 0 112.912 11.9l3.9-3.9-3.9-3.9A.84.84 0 114.1 2.913l3.9 3.9 3.9-3.9z">
                </path>
            </svg>
        </div>
        <div class="popup__title">
            <?= Yii::t('app', 'Вход') ?>
        </div>
        <div class="popup__description">
            <?= Yii::t('app', 'Спасибо, что вы с нами') ?>
        </div>
        <div class="popup__form">
            <?php $form = ActiveForm::begin([
                'action' => ['site/login'],
                'id' => 'login-form',
                'enableAjaxValidation' => true,
            ]); ?>
            <ul class="custom-tabs">
                <li class="custom-tab active" data-tab="emailTab"><?= Yii::t('app', 'Вход по почте') ?></li>
                <li class="custom-tab" data-tab="phoneTab"><?= Yii::t('app', 'Вход по номеру') ?></li>
            </ul>

            <div class="tab-content">
                <div id="emailTab" class="custom-tab-content active">
                    <div class="popup__block">
                        <?= $form->field($model, 'username', [
                            'template' => '{input}<div class="popup__error">{error}</div>',
                        ])->textInput(['placeholder' => 'Email'])->label(false) ?>
                    </div>
                </div>
                <div id="phoneTab" class="custom-tab-content">
                    <div class="popup__block">
                        <?= $form->field($model, 'phone', [
                            'template' => '{input}<div class="popup__error">{error}</div>',
                        ])->widget(CustomPhoneInput::className(), [
                            'jsOptions' => [
                                'initialCountry' => 'KG',
                                'preferredCountries' => [],
                                'separateDialCode' => true,
                            ],
                            'options' => [
                                'style' => 'padding-left: 52px;',
                            ],
                        ])

                            ->label(false) ?>
                    </div>
                </div>
            </div>
                <div class="popup__block">
                    <!--?= $form->field($model, 'username', [
                        'template' => '{input}<div class="popup__error">{error}</div>',
                    ])->textInput(['placeholder' => 'Email'])->label(false) ?-->
                </div>
            <div class="popup__block">
                <!--?= $form->field($model, 'username', [
                    'template' => '{input}<div class="popup__error">{error}</div>',
                ])->textInput(['placeholder' => 'Телефон'])->label(false) ?-->
            </div>
                <div class="popup__block">
                    <?= $form->field($model, 'password', [
                        'template' => '{input}<div class="popup__error">{error}</div>',
                    ])->passwordInput(['placeholder' => Yii::t('app', 'Пароль')])->label(false) ?>
                    <div class="toggle-password-icon"></div>
                </div>
                <button class="unique-hover-btn"><?= Yii::t('app', 'Вход') ?></button>
            <?php ActiveForm::end(); ?>

            <a href="javascript;" class="popup__link btn-open-popup-recover-password"><?= Yii::t('app', 'Забыли пароль?') ?></a>
        </div>
    </div>
</div>

<style>
    .iti {
        display: flex;
    }
    .popup-form-login .iti__selected-flag,
    .popup-form-registry .iti__selected-flag {
        border-top-left-radius: 10px;
        border-bottom-left-radius: 10px;
    }
    .popup__block {
        position: relative;
    }
    .toggle-password-icon {
        position: absolute;
        top: 50%;
        right: 10px;
        transform: translateY(-50%);
        width: 24px;
        height: 24px;
        background-image: url('/img/password/eye.svg');
        background-size: contain;
        cursor: pointer;
    }
    .toggle-password-icon.show-password {
        position: absolute;
        top: 50%;
        right: 10px;
        transform: translateY(-50%);
        width: 24px;
        height: 24px;
        background-image: url('/img/password/eye-slash.svg');
        background-size: contain;
        cursor: pointer;
    }
</style>

<?php
    $this->registerJs("
        $(document).ready(function(){
            $('.toggle-password-icon').click(function(){
                let passwordField = $(this).closest('.popup__block').find('#loginform-password');
                let fieldType = passwordField.attr('type');

                if (fieldType === 'password') {
                    passwordField.attr('type', 'text');
                    $(this).addClass('show-password');
                } else {
                    passwordField.attr('type', 'password');
                    $(this).removeClass('show-password');
                }
            });
        });
    ");
?>