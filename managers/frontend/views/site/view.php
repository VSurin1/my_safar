<?php

use yii\helpers\Html;
use common\models\site\Site;

/* @var $model Site */
?>

<div class="modal-header">
    <h5 class="modal-title">Информация по сайту</h5>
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
                                <dt class="col-sm-3">Имя шаблона</dt>
                                <dd class="col-sm-9"><?= $model->name ?></dd>
                                <dt class="col-sm-3">Информация по хостингу</dt>
                                <dd class="col-sm-9"><?= $model->host_info ?></dd>
                                <dt class="col-sm-3">Стату</dt>
                                <dd class="col-sm-9"><?= $model->statusText ?></dd>
                                <dt class="col-sm-3">Дополнительная информация</dt>
                                <dd class="col-sm-9"><?= $model->dop_info ?></dd>
                                <br><br><br>
                            </dl>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<div class="modal-footer">
    <?= Html::a('Отменить', ['delete', 'id' => $model->id], [
        'class' => 'btn btn-white',
        'style' => 'background: #ca1919; color: #fff; border: 2px solid #ca1919;margin-right: auto;',
        'data' => [
            'confirm' => 'Вы уверены что хотите отменить?',
            'method' => 'post',
        ],
    ]) ?>
    <button type="button" class="btn btn-dark" data-bs-toggle="modal" data-bs-target="#modalViewSiteRequestDopInfo"
            style="background: #835819; color: #fff; border: 2px solid #835819;">Запросить информацию</span></button>
</div>

<div class="modal fade" id="modalViewSiteRequestDopInfo" tabindex="-1" aria-hidden="true" style="display: none;">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content bg-dark">
            <div class="modal-header">
                <h5 class="modal-title text-white">Что необходимо партнеру указать?</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body text-white">
                <div class="border p-4 rounded">
                    <div class="col-sm-12">
							<textarea class="form-control" id="inputAddress4" rows="3" placeholder="Напишите пожалуйста подробнее"
                                      style="height: 300px;"></textarea>
                    </div>
                    <div class="row">
                        <label class="col-sm-3 mt-1 col-form-label"></label>
                        <div class="col-sm-12">
                            <button type="submit" class="btn btn-light px-5">Отправить</button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>