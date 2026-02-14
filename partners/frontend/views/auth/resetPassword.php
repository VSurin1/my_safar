
<?php

/** @var yii\web\View $this */
/** @var yii\bootstrap4\ActiveForm $form */
/** @var \partners\frontend\models\forms\ResetPasswordForm $model */

use yii\bootstrap4\Html;
use yii\bootstrap4\ActiveForm;

$this->title = 'Reset password';
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="authentication-reset-password d-flex align-items-center justify-content-center">
    <div class="row">
        <div class="col-12 col-lg-10 mx-auto">
            <div class="card">
                <div class="row g-0">
                    <div class="col-lg-5 border-end">
                        <div class="card-body">
                            <?php $form = ActiveForm::begin(['id' => 'reset-password-form']); ?>
                                <div class="p-5">
                                    <h4 class="mt-5 font-weight-bold">Придумайте новый пароль</h4>
                                    <div class="mb-3 mt-5">
                                        <?= $form->field($model, 'password', ['labelOptions' => ['class' => 'form-label']])->textInput(['class' => 'form-control form-control-lg', 'autofocus' => true, 'placeholder' => 'Указать']) ?>
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label">Повторить пароль</label>
                                        <input type="text" class="form-control" placeholder="Указать" />
                                    </div>
                                    <div class="d-grid gap-2">
                                        <?= Html::submitButton('Сохранить', ['class' => 'btn btn-light']) ?>
                                        <?= Html::a("<i class='bx bx-arrow-back me-1'></i>Назад", ['auth/login'], ['class' => 'btn btn-light btn-lg']) ?>
                                    </div>
                                </div>
                            <?php ActiveForm::end(); ?>
                        </div>
                    </div>
                    <div class="col-lg-7">
                        <img src="/images/login-images/forgot-password-frent-img.jpg"
                             class="card-img login-img h-100" alt="..." style=" object-fit: cover; ">
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>