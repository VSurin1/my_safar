<?php

use common\models\site\Site;
use managers\frontend\assets\SiteAssets;
use yii\helpers\Url;
use yii\helpers\Html;
use yii\grid\GridView;

/* @var $this yii\web\View */
/* @var $searchModel common\models\site\search\SiteSearch */
/* @var $dataProvider yii\data\ActiveDataProvider */

$this->title = 'Сайты ожидающие подключение';
SiteAssets::register($this);
?>

<div class="page-site page-site-index">
    <div class="page-breadcrumb d-none d-sm-flex align-items-center mb-3">
        <div class="ps-3">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb mb-0 p-0">
                    <li class="breadcrumb-item">
                        <?= Html::a('<i class="bx bx-home-alt"></i>', ['/']) ?>
                    </li>
                    <li class="breadcrumb-item active" aria-current="page"><?= $this->title ?></li>
                </ol>
            </nav>
        </div>
    </div>

    <div class="card">
        <div class="card-body">
            <div class="table-responsive">
                <?= GridView::widget([
                    'dataProvider' => $dataProvider,
                    'tableOptions' => ['class' => 'table mb-0'],
                    'headerRowOptions' => ['class' => 'table-light'],
                    'summary' => '',
                    'emptyText' => 'Результатов не найдено.',
                    'columns' => [
                        [
                            'class' => 'partners\frontend\components\grid\DataColumn',
                            'attribute' => 'name',
                            'template' => '
                                <div class="d-flex align-items-center">
                                    <div class="ms-2">
                                        <h6 class="mb-0 font-14">{value}</h6>
                                    </div>
                                </div>
                            ',
                        ],
                        [
                            'class' => 'partners\frontend\components\grid\DataColumn',
                            'attribute' => 'site',
                            'template' => '
                                <div class="d-flex align-items-center">
                                    <div class="ms-2">
                                        <h6 class="mb-0 font-14">{value}</h6>
                                    </div>
                                </div>
                            ',
                        ],
                        [
                            'class' => 'partners\frontend\components\grid\DataColumn',
                            'label' => 'Количество продаж',
                            'value' => function($model) {
                                return 1111111111;
                            },
                            'template' => '
                                <div class="d-flex align-items-center">
                                    <div class="ms-2">
                                        <h6 class="mb-0 font-14 name-user-order">{value}</h6>
                                    </div>
                                </div>
                            ',
                        ],
                        [
                            'attribute' => 'status',
                            'format' => 'raw',
                            'value' => function ($model) {
                                /* @var Site $model */
                                switch ($model->status) {
                                    case $model::$status_connecting:
                                        return $this->render('partials/status/connecting');
                                    case $model::$status_declined:
                                        return $this->render('partials/status/declined');
                                    case $model::$status_request_information:
                                        return $this->render('partials/status/request_information');
                                    case $model::$status_working:
                                        return $this->render('partials/status/working');
                                    default:
                                        return false;
                                }
                            }
                        ],
                        [
                            'label' => 'Просмотр деталей',
                            'format' => 'raw',
                            'value' => function ($model) {
                                return '
                                    <button 
                                        type="button"                                     
                                        class="btn btn-light btn-sm radius-30 px-4 btnModalViewSiteView" 
                                        data-id="' . $model->id . '" 
                                        data-bs-toggle="modal" 
                                        data-bs-target="#modalViewSiteView"
                                    >
                                        Подробнее
                                    </button>                             
                                ';
                            }
                        ],
                        [
                            'label' => 'Действия',
                            'format' => 'raw',
                            'value' => function($model) {
                                return '
                                <div class="d-flex order-actions actions-btn-group">
                                    <div class="btn-group">
                                        <button type="button"
                                            class="btn btn-light dropdown-toggle dropdown-toggle-split"
                                            data-bs-toggle="dropdown"
                                        ><i class="bx bxs-edit"></i></button>
                                        <div class="dropdown-menu dropdown-menu-right dropdown-menu-lg-end"
                                             style="position: absolute;inset: 0px auto auto 0px;margin: 0px;transform: translate(-244px, 40px);width: 300px;"
                                             data-popper-placement="bottom-end"
                                        >
                                            <a class="dropdown-item" 
                                               href="' . Url::to(['/site/change-status', 'id' => $model->id, 'status' => Site::$status_working]) . '"
                                               style="font-size: 12px;display: flex;margin-left: 15px;width: 9px;height: 15px;justify-content: flex-start;align-items: center;padding: 8px;margin-bottom: 12.8px;margin-top: 8px;"
                                            >
                                                <span style="margin-left: 17px;margin-top: 1.2px;">Сайт подключен</span>
                                            </a>
                                            
                                            <div class="dropdown-divider"></div> 
                                            
                                            <a class="dropdown-item"
                                               href="' . Url::to(['/site/change-status', 'id' => $model->id, 'status' => Site::$status_declined]) . '" 
                                               style="font-size: 12px;display: flex;margin-left: 15px;width: 9px;height: 15px;justify-content: flex-start;align-items: center;padding: 8px;margin-bottom: 10px;margin-top: 5px;"
                                            >
                                                <span style="margin-left: 17px;margin-top: 1.2px;">Отменить</span>
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            ';
                            },
                        ],
                    ],
                ]); ?>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="modalViewSiteView" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-fullscreen">
        <div class="modal-content modal-content-order-info">
            <!-- Ajax Content -->
        </div>
    </div>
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