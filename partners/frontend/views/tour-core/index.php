<?php 

use yii\grid\GridView;
use partners\frontend\models\search\TourCoreSearch;
use partners\frontend\assets\TourCoreAssets;
use yii\helpers\Url;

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
                <li class="breadcrumb-item active" aria-current="page">Мои туры</li>
            </ol>
        </nav>
    </div>
</div>
<a href="<?= Url::to(['tour-core/create']) ?>" class="btn btn-success px-5" style="margin-bottom: 15px;">
    <i class="bx bx-message-square-edit" style="margin-top: -22px;"></i>Добавить
</a>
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
                            return $this->render('partials/status/in-work');
                            // switch ($model->status) {
                            //     case $model::STATUS_WAIT_ACCEPT:
                            //         return $this->render('partials/status/wait-accept');
                            //     case $model::STATUS_PUBLISHED:
                            //         return $this->render('partials/status/published');
                            //     case $model::STATUS_NEED_EDIT:
                            //         return $this->render('partials/status/need-edit', [
                            //             'title' => 'Что Вам необходимо поправить в туре ?',
                            //             'content' => $model->desc_for_edit,
                            //         ]);
                            //     case $model::STATUS_ADMIN_REJECT:
                            //         return $this->render('partials/status/admin-reject', [
                            //             'msg' => 'Ошибка в картинках',
                            //         ]);
                            //     default:
                            //         return false;
                            // }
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
                                               href="' . Url::to(['tour-core/update', 'tourCoreId' => $model->id]) . '"
                                               style="font-size: 12px;display: flex;margin-left: 15px;width: 9px;height: 15px;justify-content: flex-start;align-items: center;padding: 8px;margin-bottom: 12.8px;margin-top: 8px;"
                                            >
                                                <span style="margin-left: 17px;margin-top: 1.2px;">Редактировать</span>
                                            </a>
                                            
                                            <div class="dropdown-divider"></div> 
                                            
                                            <a class="dropdown-item"
                                               href="' . Url::to(['tour-core/delete', 'tourCoreId' => $model->id]) . '" 
                                               style="font-size: 12px;display: flex;margin-left: 15px;width: 9px;height: 15px;justify-content: flex-start;align-items: center;padding: 8px;margin-bottom: 10px;margin-top: 5px;"
                                            >
                                                <span style="margin-left: 17px;margin-top: 1.2px;">Удалить</span>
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

<div class="modal fade" id="modalViewTourCoreView" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-fullscreen">
        <div class="modal-content modal-content-order-info">
            <!-- Ajax Content -->
        </div>
    </div>
</div>