<?php

/** @var yii\web\View $this */
/** @var yii\bootstrap4\ActiveForm $form */
/** @var partners\frontend\models\forms\PasswordResetRequestForm $model */

use yii\bootstrap4\Html;
use yii\bootstrap4\ActiveForm;

$this->title = 'Request password reset';
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="authentication-forgot d-flex align-items-center justify-content-center">
    <div class="card forgot-box">
        <div class="card-body">
            <div class="p-4 rounded  border">
                <div class="text-center">
                    <img src="assets/images/icons/forgot-2.png" width="120" alt="" />
                </div>
                <h4 class="mt-5 font-weight-bold">Забыли пароль?</h4>
                <p>Введите почту и получите ссылку на восстановление пароля</p>

                <?php $form = ActiveForm::begin(['id' => 'request-password-reset-form']); ?>
                    <div class="my-4">
                        <?= $form->field($model, 'email', ['labelOptions' => ['class' => 'form-label']])->textInput(['class' => 'form-control form-control-lg', 'autofocus' => true, 'placeholder' => 'example@user.com']) ?>
                    </div>
                    <div class="d-grid gap-2">
                        <?= Html::submitButton('Отправить', ['class' => 'b tn btn-light btn-lg']) ?>
                        <?= Html::a("<i class='bx bx-arrow-back me-1'></i>Назад", ['auth/login'], ['class' => 'btn btn-light btn-lg']) ?>
                    </div>
                <?php ActiveForm::end(); ?>
            </div>
        </div>
    </div>
</div>