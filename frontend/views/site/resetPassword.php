<?php

/* @var $this View */
/* @var $form ActiveForm */

/* @var $model ResetPasswordForm */

use frontend\models\form\ResetPasswordForm;
use yii\helpers\Html;
use yii\bootstrap4\ActiveForm;
use yii\web\View;

$this->title = 'Сбросить пароль';
$this->params['breadcrumbs'][] = $this->title;
?>
<section class="login-wrapper">
    <div class="container">
        <?php $form = ActiveForm::begin(['id' => 'reset-password-form', 'options' => ['class' => 'theme-form login-form']]); ?>
            <h4 class="mb-3">Придумайте новый пароль</h4>
            <div class="form-group">
                <label>Новый пароль</label>
                <div class="input-group"><span class="input-group-text"><i class="icon-lock"></i></span>
                    <?= \yii\helpers\Html::input('password', 'ResetPasswordForm[password]', null, [
                        'class' => 'form-control',
                        'placeholder' => '*********',
                        'required' => true,
                    ]) ?>
                    <div class="show-hide"><span class="show"></span></div>
                </div>
            </div>
            <div class="form-group">
                <label>Повторите пароль</label>
                <div class="input-group"><span class="input-group-text"><i class="icon-lock"></i></span>
                    <?= \yii\helpers\Html::input('password', 'ResetPasswordForm[password_repeat]', null, [
                        'class' => 'form-control',
                        'placeholder' => '*********',
                        'required' => true,
                    ]) ?>
                </div>
            </div>
            <div class="form-group">
                <button class="btn btn-primary btn-block" type="submit">Установить новый пароль</button>
            </div>
        <?php ActiveForm::end(); ?>
    </div>
</section>

<style>
    .login-wrapper {
        background: #fff;
        padding: 55px 50px 50px;
        position: fixed;
        z-index: 1041;
        left: 50%;
        top: 50%;
        transform: translate(-50%, -50%);
    }
    .login__wrapper-blur {
        position: fixed;
        top: 0;
        left: 0;
        z-index: 1040;
        width: 100vw;
        height: 100vh;
        backdrop-filter: blur(5px);
    }
    .login-wrapper .login-form input {
        border-radius: 0;
    }
    .login-wrapper .field-loginform-username {
        margin-bottom: 36px;
    }
    .login-wrapper .login-form__title {
        font-style: normal;
        font-weight: 400;
        font-size: 28px;
        line-height: 28px;
        text-align: center;
        margin-bottom: 59px;
    }
    .login-wrapper .invalid-feedback{
        text-align: right;
    }
    .login-wrapper .btn-success{
        width: 100%;
        border-radius: 0;
    }
    .login-wrapper .login-form__links {
        padding-top: 20px;
    }
    .login-wrapper .login-form__links a{
        font-style: normal;
        font-weight: 400;
        font-size: 19px;
        line-height: 19px;
        color: #53A451;
    }
    .login-wrapper .field-loginform-password {
        margin: 39px 0;
    }
</style>