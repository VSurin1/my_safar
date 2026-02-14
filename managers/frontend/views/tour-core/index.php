<?php 

use yii\grid\GridView;
use managers\frontend\models\search\TourCoreSearch;
use managers\frontend\assets\TourCoreAssets;
use common\models\TourCore;
use yii\helpers\Html;

/* @var $searchModel TourCoreSearch */
/* @var $dataProvider yii\data\ActiveDataProvider */

TourCoreAssets::register($this);
?>

<div class="page-breadcrumb d-none d-sm-flex align-items-center mb-3">
    <div class="ps-3">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb mb-0 p-0">
                <li class="breadcrumb-item">
                    <a href="/"><i class="bx bx-home-alt"></i></a>
                </li>
                <li class="breadcrumb-item active" aria-current="page">Все туры</li>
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
                        'attribute' => 'title',
                        'template' => '
                            <div class="d-flex align-items-center">
                                <div class="ms-2">
                                    <h6 class="mb-0 font-14 name-user-order">{value}</h6>
                                </div>
                            </div>
                        ',
                    ],
                    [
                        'class' => 'partners\frontend\components\grid\DataColumn',
                        'label' => 'Страна отправления',
                        'value' => function($model) {
                            return $model->departureCountriesAsString;
                        },
                        'template' => '
                            <div class="d-flex align-items-center">
                                <div class="ms-2">
                                    <h6 class="mb-0 font-14 name-user-order">{value}</h6>
                                </div>
                            </div>
                        ',
                    ],
                    'number_of_nights',
                    [
                        'attribute' => 'status',
                        'format' => 'raw',
                        'value' => function ($model) {
                            /* @var TourCoreSearch $model */
                            switch ($model->status) {
                                case $model::STATUS_WAIT_ACCEPT:
                                    return $this->render('partials/status/wait-accept');
                                case $model::STATUS_PUBLISHED:
                                    return $this->render('partials/status/published');
                                case $model::STATUS_NEED_EDIT:
                                    return $this->render('partials/status/need-edit', [
                                        'title' => 'Что Вам необходимо поправить в туре ?',
                                        'content' => $model->desc_for_edit,
                                    ]);
                                case $model::STATUS_ADMIN_REJECT:
                                    return $this->render('partials/status/admin-reject', [
                                        'msg' => 'Ошибка в картинках',
                                    ]);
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
                                    class="btn btn-light btn-sm radius-30 px-4 btnModalViewTourCoreView" 
                                    data-id="' . $model->id . '" 
                                    data-bs-toggle="modal" 
                                    data-bs-target="#modalViewTourCoreView"
                                >
                                    Подробнее
                                </button>                             
                            ';
                        }
                    ],
                ],
            ]); ?>
        </div>
    </div>
</div>

<div class="modal fade" id="modalViewTourCoreView" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-fullscreen">
        <div class="modal-content modal-content-order-info">
            <!-- Ajax Content -->
        </div>
    </div>
</div>

<div class="modal fade" id="remakeModalForm" tabindex="-1" aria-hidden="true" style="display: none;">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content bg-dark">
            <!-- Ajax content -->
        </div>
    </div>
</div>