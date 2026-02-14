<?php

use yii\web\View;
use yii\bootstrap4\Html;
use yii\bootstrap4\ActiveForm;
use managers\frontend\models\form\partner\SignupForm;
use common\models\Country;

/** @var View $this */
/** @var ActiveForm $form */
/** @var SignupForm $model */

$this->params['breadcrumbs'][] = $this->title;
?>

<a href="/" class="btn btn-light px-5" style="position: absolute;left: 30px;top: 30px;"><i class="bx bx-share"></i>Назад</a>

<div class="page-sign_up d-flex align-items-center justify-content-center my-5 my-lg-0">
    <div class="container">
        <div class="row row-cols-1 row-cols-lg-2 row-cols-xl-2">
            <div class="col mx-auto">
                <div class="mt-7 text-center" style="margin-top: 80px;">
                </div>
                <div class="card">
                    <div class="card-body">
                        <div class="border p-4 rounded">
                            <div class="text-center">
                                <h3 class="">Регистрация партнера</h3>
                            </div>
                            <div class="form-body">
                                <?php $form = ActiveForm::begin([
                                        'options' => ['class' => 'row g-3'],
                                        'id' => 'form-signup-partner',
                                ]); ?>
                                    <div class="col-sm-6">
                                        <?= $form->field($model, 'name', ['labelOptions' => ['class' => 'form-label']])->textInput(['autofocus' => true, 'placeholder' => 'Введите имя']) ?>
                                    </div>
                                    <div class="col-sm-6">
                                        <?= $form->field($model, 'lastname', ['labelOptions' => ['class' => 'form-label']])->textInput(['autofocus' => true, 'placeholder' => 'Введите фамилию']) ?>
                                    </div>
                                    <div class="row g-3">
                                        <div class="col-sm-6">
                                            <?= $form->field($model, 'phone', ['labelOptions' => ['class' => 'form-label']])->textInput(['autofocus' => true, 'placeholder' => 'Введите телефон']) ?>
                                        </div>
                                        <div class="col-sm-6">
                                            <div class="col-12">
                                                <div class="mb-3">
                                                    <?= $form->field($model, 'country_id', ['labelOptions' => ['class' => 'form-label']])->dropDownList(Country::getArrayForDropdown(), ['prompt' => 'Выберите страну...', 'class' => 'single-select']); ?>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="row g-3">
                                        <div class="col-sm-6">
                                            <div class="col-12">
                                                <?= $form->field($model, 'email', ['labelOptions' => ['class' => 'form-label']])->textInput(['autofocus' => true, 'placeholder' => 'Указать']) ?>
                                            </div>
                                        </div>
                                        <div class="col-sm-6">
                                            <div class="col-12">
                                                <?= $form->field($model, 'site', ['labelOptions' => ['class' => 'form-label']])->textInput(['autofocus' => true, 'placeholder' => 'Введите сайт']) ?>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="row g-3">
                                        <div class="col-sm-6">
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
                                        </div>
                                        <div class="col-sm-6">
                                            <div class="col-12">
                                                <?= $form->field($model, 'password_repeat', [
                                                    'template' => "
                                                            {label}\n
                                                            <div class='input-group' id='show_hide_password'>{input} <a href='javascript:;' class='input-group-text bg-transparent bg-unique'><i class='bx bx-hide'></i></a></div>\n
                                                            {hint}\n
                                                            {error}
                                                        ",
                                                    'labelOptions' => ['class' => 'form-label'],
                                                    'inputOptions' => ['class' => 'form-control border-end-0'],
                                                ])->textInput(['autofocus' => true, 'placeholder' => 'Повторить пароль'])->passwordInput() ?>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-12" style="margin-top: 30px;">
                                        <div class="d-grid">
                                            <?= Html::submitButton(
                                                    "<i class='bx bx-user'></i>Регистрация",
                                                    ['class' => 'btn btn-light', 'name' => 'signup-button'],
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
        <!--end row-->
    </div>
</div>