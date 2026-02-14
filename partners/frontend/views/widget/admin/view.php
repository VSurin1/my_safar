<?php

use common\models\widget\Widget;
use yii\helpers\Html;

/* @var $model Widget */
?>

<div class="modal-header">
    <h5 class="modal-title">Информация по виджету</h5>
    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close" style=" opacity: 1; color: #bf0000;font-size: 23px;"></button>
</div>
<div class="modal-body">
    <div class="card">
        <div class="row g-0">
            <div class="col-md-12">
                <div class="card-body">
                    <h4 class="card-title"><?= $model->name ?></h4>
                    <div class="d-flex gap-3 py-3">
                        <div>ID <?= $model->id ?></div>
                    </div>
                    <ul class="nav nav-tabs" role="tablist">
                        <li class="nav-item" role="presentation">
                            <a class="nav-link active" data-bs-toggle="tab" href="#osninfo" role="tab" aria-selected="true">
                                <div class="d-flex align-items-center">
                                    <div class="tab-icon">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24"
                                             fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                             stroke-linejoin="round" class="feather feather-eye text-white">
                                            <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z">
                                            </path>
                                            <circle cx="12" cy="12" r="3"></circle>
                                        </svg>&nbsp;&nbsp;
                                    </div>
                                    <div class="tab-title">Основная информация</div>
                                </div>
                            </a>
                        </li>
                    </ul>
                    <div class="tab-content py-3">
                        <div class="tab-pane fade show active" id="osninfo" role="tabpanel">
                            <dl class="row">
                                <dt class="col-sm-3">Сайт</dt>
                                <dd class="col-sm-9"><?= $model->site ?></dd>
                                <dt class="col-sm-3">Статус</dt>
                                <dd class="col-sm-9">
                                    <?= $model->statusText ?>
                                </dd>
                                <br><br><br>
                                <dt class="col-sm-3">Код для вставки</dt>
                                <dd class="col-sm-9">
                                    <div class="alert-widget border-0 alert-dismissible fade show py-2">
                                        <div class="d-flex align-items-center">
                                            <div class="font-35 text-white"><i class="bx bxs-check-circle"></i>
                                            </div>
                                            <div class="ms-3">
                                                <div class="text-white widget-text-code">
                                                    <?= htmlspecialchars($model->code, ENT_QUOTES, 'UTF-8'); ?>
                                                </div>
                                            </div>
                                            <a href="javascript:;" class="btn btn-success btn-widget-copy-code" style='margin-left: auto;'>Скопировать</a>
                                        </div>
                                    </div>
                                    <p>
                                        <em>Разместите этот код для вставки на вашем сайте. Где нужно отобразить виджет</em>
                                    </p>
                                </dd>
                            </dl>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<div class="modal-footer">
    <?= Html::a('Удалить виджет', ['delete', 'id' => $model->id], [
        'class' => 'btn btn-white',
        'style' => 'background: #ca1919; color: #fff; border: 2px solid #ca1919;margin-right: auto;',
        'data' => [
            'confirm' => 'Вы уверены что хотите удалить ?',
            'method' => 'post',
        ],
    ]) ?>
    <?= Html::a('Редактировать виджет', ['update', 'id' => $model->id], [
        'class' => 'btn btn-primary',
        'style' => 'background: #847035;color: #fff;border: 2px solid #847035;',
    ]) ?>
</div>

<style>
    .alert {
        background-color: #fff;
    }
</style>