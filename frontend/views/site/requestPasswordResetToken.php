<?php

/* @var $this yii\web\View */
/* @var $form yii\bootstrap4\ActiveForm */

/* @var $model PasswordResetRequestForm */

use frontend\models\form\PasswordResetRequestForm;
use yii\helpers\Html;
use yii\bootstrap4\ActiveForm;

$this->title = 'Сбросить пароль';
$this->params['breadcrumbs'][] = $this->title;
?>
<section class="login-wrapper login-wrapper-reset">
    <div class="container">
            <?php $form = ActiveForm::begin(['id' => 'request-password-reset-form', 'options' => ['class' => 'login-form']]); ?>
            <h1 class="login-form__title">Восстановление пароля</h1>
            <?= $form->field($model, 'email')->textInput(['autofocus' => true, 'placeholder' => 'Email'])->label(false) ?>
            <button type="submit" class="btn btn-success">Отправить</button>
            <div class="login-form__links text-right">
                <?= Html::a('Воход', ['site/login']) ?> / <?= Html::a('Регистрация', ['site/signup']) ?>
            </div>
        <?php ActiveForm::end(); ?>
    </div>
</section>
<div class="login__wrapper-blur"></div>
