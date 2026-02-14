<?php

use yii\widgets\ActiveForm;
use partners\frontend\assets\SiteAssets;
use yii\helpers\Html;

/* @var $this yii\web\View */
/* @var $model common\models\site\Site */
/* @var $form yii\widgets\ActiveForm */

SiteAssets::register($this);
?>

<div id="step-1" class="site-form tab-pane" role="tabpanel" aria-labelledby="step-1">
    <div class="row">
        <div class="col-lg-12">
            <div class="border border-3 p-4 rounded">
                <div class="mb-3">
                    <?php $form = ActiveForm::begin(['options' => ['class' => 'row g-3']]); ?>
                        <?= $form->field($model, 'name', [
                            'labelOptions' => ['class' => 'form-label'],
                            'inputOptions' => ['autofocus'=> true, 'id' => 'field-site-widget-name', 'class' => 'form-control']
                        ])->textInput(['placeholder' => 'Указать'])->label('Название виджета') ?>
                    <?php ActiveForm::end(); ?>
                </div>

                <div class="mb-3">
                    <label for="inputProductTitle" class="form-label">Выберите шаблон сайта</label>
                    <div id="carouselExampleDark" class="carousel carousel-dark slide" data-bs-ride="carousel">
                        <ol class="carousel-indicators">
                            <?php foreach ($model->getTemplates() as $key => $template) { ?>
                                <li data-bs-target="#carouselExampleDark" data-bs-slide-to="<?= $key ?>" class="<?= $key == 0 ? 'active' : '' ?>"></li>
                            <?php } ?>
                        </ol>
                        <div class="carousel-inner">
                            <?php foreach ($model->getTemplates() as $key => $template) { ?>
                                <div class="carousel-item <?= $key == 0 ? 'active' : '' ?>" data-bs-interval="10000">
                                    <img src="<?= $template->img ?>" class="d-block w-100" alt="...">
                                    <div class="carousel-caption d-none d-md-block">
                                        <h5 style=" background: #0000008c; display: inline-block; padding: 8px 21px; margin-bottom: 21px; ">
                                            <?= $template->name ?>
                                        </h5> <br>
                                        <div class="row g-3">
                                            <div class="col-md-12">
                                                <button type="button"
                                                        class="btn btn-success btnSiteFormCreateOrder"
                                                        data-bs-toggle="modal"
                                                        data-bs-target="#siteFormCreateOrder"
                                                        data-id="<?= $template->id ?>"
                                                        data-name="<?= $template->name ?>"
                                                >
                                                    Заказать этот сайт
                                                </button>
                                            </div>
                                            <div class="col-md-6 d-none">
                                                <a href="<?= $template->site_link ?>" target="_blank" type="button" class="btn btn-primary px-5">
                                                    Просмотреть сайт
                                                </a>
                                            </div>
                                        </div> <br>
                                    </div>
                                </div>

                                <a class="carousel-control-prev" href="#carouselExampleDark" role="button" data-bs-slide="prev">
                                    <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                                    <span class="visually-hidden">Предыдущий</span>
                                </a>
                                <a class="carousel-control-next" href="#carouselExampleDark" role="button" data-bs-slide="next">
                                    <span class="carousel-control-next-icon" aria-hidden="true"></span>
                                    <span class="visually-hidden">Следующий</span>
                                </a>
                            <?php } ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="siteFormCreateOrder" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content bg-dark">
            <div class="modal-header">
                <h5 class="modal-title text-white">Заказ сайта</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body text-white" style="padding: 0;">
                <div class="card border-top border-0 border-4 border-white">
                    <div class="card-body p-5">
                        <div class="card-title d-flex align-items-center">
                            <div><i class="bx bxs-user me-1 font-22 text-white"></i>
                            </div>
                            <h5 class="mb-0 text-white">Заполните пожалуйста информацию</h5>
                        </div>
                        <hr>
                        <?php $form = ActiveForm::begin(['options' => ['class' => 'row g-3']]); ?>
                            <div class="col-md-6">
                                <label for="inputFirstName" class="form-label">Имя</label>
                                <input type="text" class="form-control" id="inputFirstName" value="<?= Yii::$app->user->identity->name ?>" disabled>
                            </div>
                            <div class="col-md-6">
                                <label for="inputLastName" class="form-label">Фамилия</label>
                                <input type="text" class="form-control" id="inputLastName" value="<?= Yii::$app->user->identity->lastname ?>" disabled>
                            </div>
                            <div class="col-md-6">
                                <label for="inputTemplateName" class="form-label">Название шаблона</label>
                                <input type="text" class="form-control" id="inputTemplateName" value="Шаблон 1" disabled>
                            </div>
                            <div class="col-md-6">
                                <?= $form->field($model, 'site', [
                                    'labelOptions' => ['class' => 'form-label'],
                                ])->textInput(['placeholder' => 'Указать']) ?>
                            </div>
                            <div class="col-12">
                                <?= $form->field($model, 'host_info', [
                                    'labelOptions' => ['class' => 'form-label'],
                                ])->textarea(['placeholder' => 'Указать']) ?>
                            </div>
                            <div class="col-12">
                                <?= $form->field($model, 'host_info', [
                                    'labelOptions' => ['class' => 'form-label'],
                                ])->textarea(['placeholder' => 'Указать'])->label('Дополнительная информация (Если нужно)') ?>
                            </div>
                            <div class="col-12">
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" id="siteOrderAgree">
                                    <label class="form-check-label" for="siteOrderAgree">Я даю согласие для настройки сайта </label>
                                </div>
                            </div>
                            <div class="col-3" style='margin-left: auto; display: block;'>
                                <?= $form->field($model, 'template_id')->hiddenInput()->label(false) ?>
                                <?= $form->field($model, 'name', ['options' => ['style' => 'display: none']])->hiddenInput()->label(false) ?>
                                <?= Html::submitButton('Заказать', ['class' => 'btn btn-light px-5 btnSubmitSite', 'disabled' => 'disabled']) ?>
                            </div>
                        <?php ActiveForm::end(); ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

