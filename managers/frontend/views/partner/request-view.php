<?php

use partners\frontend\models\User;
use yii\helpers\Url;

/* @var $model User */
/* @var $pass string */
?>

<div class="modal-header">
    <h5 class="modal-title">Подробнее по заявке</h5>
    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"
            style=" opacity: 1; color: #bf0000;font-size: 23px;"></button>
</div>
<div class="modal-body">
    <div class="card">
        <div class="row g-0">
            <div class="col-md-12">
                <div class="card-body">
                    <dl class="row">
                        <dt class="col-sm-3">Имя </dt>
                        <dd class="col-sm-9"><?= $model->name ?> </dd>

                        <dt class="col-sm-3"> Фамилия</dt>
                        <dd class="col-sm-9"><?= $model->lastname ?></dd>

                        <dt class="col-sm-3">Индекс</dt>
                        <dd class="col-sm-9"><?= $model->post_code ?></dd>

                        <dt class="col-sm-3">Номер телефона</dt>
                        <dd class="col-sm-9"><?= $model->phone ?></dd>

                        <dt class="col-sm-3">Почта</dt>
                        <dd class="col-sm-9"><?= $model->email ?></dd>

                        <dt class="col-sm-3">Адресс</dt>
                        <dd class="col-sm-9"><?= $model->address ?></dd>

                        <dt class="col-sm-3">Название компании</dt>
                        <dd class="col-sm-9"><?= $model->company_name ?></dd>

                        <dt class="col-sm-3">Веб сайт</dt>
                        <dd class="col-sm-9"><?= $model->site ?></dd>

                        <dt class="col-sm-3">Описание</dt>
                        <dd class="col-sm-9"><?= $model->desc ?></dd>
                    </dl>
                </div>
            </div>
        </div>
    </div>
</div>
<div class="modal-footer">
    <a href="<?= Url::to(['/partner/request-delete', 'id' => $model->id])?>" type="button" class="btn btn-dark" data-bs-toggle="modal" data-bs-target=""
            style="background: #b6372d;color: #fff;border: 2px solid #b6372d;margin-right: auto;">Удалить</a>
    <button type="button" class="btn btn-dark" data-bs-toggle="modal" data-bs-target="#infoRegister"
            style="background: #009688;color: #fff;border: 2px solid #009688;">Зарегистрировать партнера</button>
</div>


<div class="modal fade" id="infoRegister" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content bg-dark" style="background-color: #2575bf!important;">
            <div class="modal-header">
                <h5 class="modal-title text-white color-text-white">Выполнение регистрации</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body text-white color-text-white">
                <p>По клику на "Регистрация"</p>
                <p>Вы зарегистрируете партнера в партнерской системе</p>
                <p>Доступы партнера (для его входа) будут предоставлены ему на почту</p>
            </div>
            <div class="modal-footer modal-footer-register-close">
                <button type="button" class="btn btn-light" data-bs-dismiss="modal">Отмена</button>
                <button type="button" class="btn btn-dark btnActionRequestRegister" data-id="<?= $model->id ?>" data-pass="<?= $pass ?>"
                        style="background-color: #009688; border-color: #009688;">Регистрация</button>
                <button class="d-none btnModalCredentialsRegister" data-bs-toggle="modal" data-bs-target="#doneRegister"></button>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="doneRegister" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content bg-dark" style="background-color: #2575bf!important;">
            <div class="modal-header">
                <h5 class="modal-title text-white color-text-white">Успех</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body text-white color-text-white">
                <dt class="col-sm-12">Партнер зарегистрирован</dt>
                <dd class="col-sm-12">Доступы высланы ему на почту</dd>
                <dt class="col-sm-12">Почта партнера: <?= $model->email ?></dt>
            </div>
        </div>
    </div>
</div>

<style>
    .col-sm-3 {
        color: #000;
    }
</style>