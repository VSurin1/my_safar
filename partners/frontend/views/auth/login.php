<?php

/** @var yii\web\View $this */
/** @var yii\bootstrap4\ActiveForm $form */
/** @var \common\models\LoginForm $model */

use yii\bootstrap4\Html;
use yii\bootstrap4\ActiveForm;

$this->title = 'Login';
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="row row-cols-1 row-cols-lg-2 row-cols-xl-3">
    <div class="col mx-auto">
        <div class="card">
            <div class="card-body">
                <div class="border p-4 rounded">
                    <div class="text-center">
                        <h3 class="">Вход</h3>
                    </div>
                    <div class="form-body">
                        <?php $form = ActiveForm::begin([
                            'options' => ['class' => 'row g-3'],
                            'id' => 'form-signup-partner',
                        ]); ?>
                            <div class="col-12">
                                <?= $form->field($model, 'email', ['labelOptions' => ['class' => 'form-label']])->textInput(['autofocus' => true, 'placeholder' => 'Указать']) ?>
                            </div>
                            <div class="col-12">
                                <?= $form->field($model, 'password', [
                                    'template' => "
                                        {label}\n
                                        <div class='input-group' id='show_hide_password'>{input} <a href='javascript:;' class='input-group-text bg-transparent'><i class='bx bx-hide'></i></a></div>\n
                                        {hint}\n
                                        {error}
                                    ",
                                    'labelOptions' => ['class' => 'form-label'],
                                    'inputOptions' => ['class' => 'form-control border-end-0'],
                                ])->textInput(['autofocus' => true, 'placeholder' => 'Пароль'])->passwordInput() ?>
                            </div>
                            <div class="col-md-6">
                                <?= $form->field($model, 'rememberMe', [
                                    'template' => "
                                        {input}\n
                                        {label}\n                                        
                                        {hint}\n
                                        {error}
                                    ",
                                    'options' => ['class' => 'form-check form-switch'],
                                ])->checkbox(['id' => 'flexSwitchCheckChecked', 'class' => 'form-check-input', 'labelOptions' => ['class' => 'form-check-label', 'for' => 'flexSwitchCheckChecked'],]) ?>
                            </div>
                            <div class="col-md-6 text-end"> <?= Html::a('Забыли пароль?', ['auth/request-password-reset']) ?>
                            </div>
                            <div class="col-12">
                                <div class="d-grid">
                                    <?= Html::submitButton(
                                        "<i class='bx bxs-lock-open'></i>Войти",
                                        ['class' => 'btn btn-light', 'name' => 'login-button'],
                                    ) ?>
                                </div>
                            </div>
                        <?php ActiveForm::end(); ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>