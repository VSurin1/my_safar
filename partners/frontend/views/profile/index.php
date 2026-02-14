<?php

use common\models\Country;
use yii\helpers\Html;
use yii\widgets\ActiveForm;

/* @var $model partners\frontend\models\User */
?>

<div class="page-breadcrumb d-none d-sm-flex align-items-center mb-3">
    <div class="ps-3">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb mb-0 p-0">
                <li class="breadcrumb-item"><a href="/">
                    <i class="bx bx-home-alt"></i></a>
                </li>
                <li class="breadcrumb-item active" aria-current="page">Профиль</li>
            </ol>
        </nav>
    </div>
</div>
<div class="container">
    <div class="main-body">
        <div class="row">
            <div class="col-lg-4">
                <div class="card">
                    <div class="card-body">
                        <div class="d-flex flex-column align-items-center text-center">
                            <?php if ($model->img) { ?>
                                <img src="<?= $model->getPathImg() ?>" alt="Partner" class="rounded-circle p-1 bg-primary profile-avatar" width="110">
                            <?php } else { ?>
                                <img src="https://via.placeholder.com/110x110" alt="Partner" class="rounded-circle p-1 bg-primary" width="110">
                            <?php } ?>
                            <div class="mt-3">
                                <h4><?= $model->fullName ?></h4>
                                <p class="mb-1">Партнер</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-8">

                <?php $form = ActiveForm::begin(); ?>
                    <div class="card">
                        <div class="card-body">
                            <div class="row mb-3">
                                <div class="col-sm-3">
                                    <h6 class="mb-0">Имя</h6>
                                </div>
                                <div class="col-sm-9">
                                    <?= $form->field($model, 'name', [
                                        'options' => ['class' => 'form-label'],
                                    ])->textInput(['autofocus' => true])->label(false) ?>
                                </div>
                            </div>
                            <div class="row mb-3">
                                <div class="col-sm-3">
                                    <h6 class="mb-0">Фамилия</h6>
                                </div>
                                <div class="col-sm-9">
                                    <?= $form->field($model, 'lastname', [
                                        'options' => ['class' => 'form-label'],
                                    ])->textInput(['autofocus' => true])->label(false) ?>
                                </div>
                            </div>
                            <div class="row mb-3">
                                <div class="col-sm-3">
                                    <h6 class="mb-0">Почта</h6>
                                </div>
                                <div class="col-sm-9">
                                    <?= $form->field($model, 'email', [
                                        'options' => ['class' => 'form-label'],
                                    ])->textInput(['autofocus' => true])->label(false) ?>
                                </div>
                            </div>
                            <div class="row mb-3">
                                <div class="col-sm-3">
                                    <h6 class="mb-0">Телефон</h6>
                                </div>
                                <div class="col-sm-9">
                                    <?= $form->field($model, 'phone', [
                                        'options' => ['class' => 'form-label'],
                                    ])->textInput(['autofocus' => true])->label(false) ?>
                                </div>
                            </div>
                            <div class="row mb-3">
                                <div class="col-sm-3">
                                    <h6 class="mb-0">Адрес</h6>
                                </div>
                                <div class="col-sm-9">
                                    <?= $form->field($model, 'address', [
                                        'options' => ['class' => 'form-label'],
                                    ])->textInput(['autofocus' => true])->label(false) ?>
                                </div>
                            </div>
                            <div class="row mb-3">
                                <div class="col-sm-3">
                                    <h6 class="mb-0">Страна</h6>
                                </div>
                                <div class="col-sm-9">
                                    <div class="mb-3">
                                        <?= $form->field($model, 'country_id', [
                                            'labelOptions' => ['class' => 'form-label']
                                        ])->dropDownList(Country::getArrayForDropdown(), [
                                            'prompt' => 'Выберите страну...',
                                            'class' => 'single-select'
                                        ])->label(false); ?>
                                    </div>
                                </div>
                            </div>
                            <div class="row mb-3">
                                <div class="col-sm-3">
                                    <h6 class="mb-0">Фото</h6>
                                </div>
                                <div class="col-sm-9">
                                    <?= $form->field($model, 'imgInstance')->fileInput([
                                        'accept' => 'image/*',
                                        'id' => 'formFile',
                                        'class' => 'form-control',
                                    ])->label(false) ?>
                                </div>
                            </div>
                            <br>
                            <div class="row">
                                <div class="col-sm-3"></div>
                                <div class="col-sm-9">
                                    <?= Html::submitButton('Сохранить', ['class' => 'btn btn-light px-4']) ?>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php ActiveForm::end(); ?>
            </div>
        </div>
    </div>
</div>


<style>
    .profile-avatar {
        height: 110px;
        width: 110px;
        object-fit: cover;
    }
</style>