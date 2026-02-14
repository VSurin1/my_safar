<?php

use yii\bootstrap4\ActiveForm;
use frontend\models\form\PasswordResetRequestForm;

/* @var $model PasswordResetRequestForm */
?>

<div class="popupBack popup-form-recover-password">
    <div class="popup login-recover-password">
        <div class="popup__close">
            <svg width="16" height="16" viewBox="0 0 16 16" fill="currentColor" aria-hidden="true"
                 xmlns="http://www.w3.org/2000/svg" class="icon_2e34a4d">
                <path
                        d="M11.9 2.913A.84.84 0 0113.086 4.1L9.187 8l3.9 3.9a.84.84 0 11-1.188 1.187L8 9.187l-3.899 3.9A.84.84 0 112.912 11.9l3.9-3.9-3.9-3.9A.84.84 0 114.1 2.913l3.9 3.9 3.9-3.9z">
                </path>
            </svg>
        </div>
        <div class="popup__title">
            <?= Yii::t('app', 'Забыли пароль?') ?>
        </div>
        <div class="popup__description">
            <?= Yii::t('app', 'Восстановите пароль за 5 минут') ?>
        </div>
        <div class="popup__form">
            <?php $form = ActiveForm::begin([
                'action' => ['site/request-password-reset'],
                'id' => 'request-password-reset-form',
                'enableAjaxValidation' => true,
            ]); ?>
                <div class="popup__block">
                    <?= $form->field($model, 'email', [
                        'template' => '{input}<div class="popup__error">{error}</div>',
                    ])->textInput(['autofocus' => true, 'placeholder' => 'Email'])->label(false) ?>
                </div>
                <button class="unique-hover-btn"><?= Yii::t('app', 'Восстановить') ?></button>
            <?php ActiveForm::end(); ?>
        </div>
    </div>
</div>