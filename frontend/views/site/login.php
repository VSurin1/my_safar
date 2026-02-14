<?php

/* @var $this yii\web\View */
/* @var $form yii\bootstrap4\ActiveForm */

/* @var $model \common\models\LoginForm */
/* @var $alert bool */

use yii\helpers\Html;
use yii\bootstrap4\ActiveForm;

$this->title = 'Вход';
$this->params['breadcrumbs'][] = $this->title;
?>

<section class="login-wrapper">
    <?php if ($alert) { ?>
        <h1 class="login-form__title">
            <?php if(trim($alert, '/') == 'register') {
                echo 'Ваш заказ успешно оформлен, подвердите свою почту и телефон';
            } else {
                echo 'Авторизируйтесь';
            } ?>
        </h1>

        <div class="text-center">
            <?= Html::a('Авторизироватся', ['site/login/']) ?>
        </div>
    <?php } ?>

    <?php if (!$alert) { ?>
        <?php $form = ActiveForm::begin(['id' => 'login-form', 'options' => ['class' => 'login-form']]); ?>
            <h1 class="login-form__title">
                Вход
            </h1>
            <?= $form->field($model, 'username')->textInput(['placeholder' => 'Email'])->label(false) ?>
            <?= $form->field($model, 'password')->passwordInput(['placeholder' => 'Пароль'])->label(false) ?>
            <button type="submit" class="btn btn-success">Войти</button>
            <div class="login-form__links text-right">
                <?= Html::a('Забыли пароль?', ['site/request-password-reset']) ?> /
                <?= Html::a('Регистрация', ['site/signup/']) ?> /
                <?= Html::a('Подтвердить email', ['site/send-verify-email']) ?> /
                <?= Html::a('Подтвердить телефон', ['site/verify-phone']) ?>
            </div>
        <?php ActiveForm::end(); ?>
    <?php } ?>
</section>
<div class="login__wrapper-blur"></div>