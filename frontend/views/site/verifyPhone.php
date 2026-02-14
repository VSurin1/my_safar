<?php

use frontend\models\form\VerifyPhoneForm;
use yii\helpers\Html;
use yii\bootstrap4\ActiveForm;

/* @var $this yii\web\View */
/* @var $form yii\bootstrap4\ActiveForm */
/* @var $model VerifyPhoneForm */



$this->title = 'Подтвердить телефон';
$this->params['breadcrumbs'][] = $this->title;
?>
<section class="login-wrapper login-wrapper-reset">
    <div class="container">
        <?php $form = ActiveForm::begin(['id' => 'verify-phone-form', 'options' => ['class' => 'login-form']]); ?>
            <h1 class="login-form__title">Подверждение Телефона</h1>
            <?= $form->field($model, 'phone')->textInput(['autofocus' => true, 'placeholder' => 'Телефон'])->label(false) ?>
            <?= $form->field($model, 'phone_verification_code')->textInput(['autofocus' => true, 'placeholder' => 'SMS Код'])->label(false) ?>
            <button type="submit" class="btn btn-success">Подтвердить</button>
            <div class="login-form__links text-right">
                <?= Html::a('Воход', ['site/login']) ?> / <?= Html::a('Регистрация', ['site/signup']) ?>
            </div>
        <?php ActiveForm::end(); ?>
    </div>
</section>
<div class="login__wrapper-blur"></div>

<style>
    .login-wrapper {
        width: 354px;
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
    .login-wrapper-reset .login-form__title {
        margin-bottom: 35px;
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