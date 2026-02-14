<?php

use partners\frontend\models\search\PaUserTransactionSearch;
use yii\grid\GridView;
use partners\frontend\models\search\OrderSearch;
use partners\frontend\assets\OrderAssets;
use yii\helpers\Url;
use yii\i18n\Formatter;

/* @var $searchModel OrderSearch */
/* @var $dataProvider yii\data\ActiveDataProvider */

OrderAssets::register($this);
?>

<div class="page-breadcrumb d-none d-sm-flex align-items-center mb-3">
    <div class="ps-3">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb mb-0 p-0">
                <li class="breadcrumb-item">
                    <a href="/"><i class="bx bx-home-alt"></i></a>
                </li>
                <li class="breadcrumb-item active" aria-current="page">Заказы</li>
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
                        'attribute' => 'id',
                        'label' => 'Заказ',
                        'template' => '
                            <div class="d-flex align-items-center">
                                <div class="ms-2">
                                    <h6 class="mb-0 font-14 name-user-order">№{value}</h6>
                                </div>
                            </div>
                        ',
                    ],
                    [
                        'class' => 'partners\frontend\components\grid\DataColumn',
                        'label' => 'Заказчик',
                        'value' => function($model) {
                            return $model->email ?? $model->user->email;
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
                            /* @var OrderSearch $model */
                            switch ($model->status) {
                                case $model::STATUS_WAIT_MODERATOR:
                                    return $this->render('partials/status/wait-moderator');
                                case $model::STATUS_WAIT_PAID:
                                    return $this->render('partials/status/wait-paid');
                                case $model::STATUS_CANCEL:
                                    return $this->render('partials/status/cancel');
                                case $model::STATUS_CONFIRMED:
                                    return $this->render('partials/status/confirmed');
                                case $model::STATUS_PAID:
                                    return $this->render('partials/status/paid');
                                case $model::STATUS_DONE:
                                    return $this->render('partials/status/done');
                                case $model::STATUS_WAIT_CONFIRM_EMAIL:
                                    return $this->render('partials/status/wait-confirm-email');
                                default:
                                    return false;
                            }
                        }
                    ],
                    [
                        'class' => 'partners\frontend\components\grid\DataColumn',
                        'attribute' => 'orderPrice',
                        'label' => 'Цена',
                        'value' => function($model) {
                            return '$' . Yii::$app->formatter->asCurrency($model->orderPrice, '');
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
                        'class' => 'partners\frontend\components\grid\DataColumn',
                        'label' => 'Дата',
                        'value' => function($model) {
                            $formatter = new Formatter();
                            $formatter->locale = 'ru-RU';
                            return $formatter->asDate($model->created_at, 'd MMMM / H-mm');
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
                        'label' => 'Просмотр деталей',
                        'format' => 'raw',
                        'value' => function ($model) {
                            return '
                                <button 
                                    type="button"                                     
                                    class="btn btn-light btn-sm radius-30 px-4 btnModalViewOrderView" 
                                    data-id="' . $model->id . '" 
                                    data-bs-toggle="modal" 
                                    data-bs-target="#modalViewOrderView"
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
                            if (!in_array($model->status, [$model::STATUS_WAIT_MODERATOR])) {
                                return '';
                            }

                            $btnDelete = '';
                            if ($model->status == $model::STATUS_WAIT_MODERATOR) {
                                $btnDelete = '
                                    <a class="dropdown-item" 
                                       href="' . Url::to(['order/delete', 'id' => $model->id]) . '"
                                       style="font-size: 12px;display: flex;margin-left: 15px;width: 9px;height: 15px;justify-content: flex-start;align-items: center;padding: 8px;margin-bottom: 12.8px;margin-top: 8px;"
                                    >
                                        <span style="margin-left: 17px;margin-top: 1.2px;">Отменить</span>
                                    </a> 
                                ';
                            }

                            $btnAccept = '';
                            if ($model->status == $model::STATUS_WAIT_MODERATOR) {
                                $modelPaUserTransaction = new PaUserTransactionSearch();

                                if (
                                    $modelPaUserTransaction->getEarned([], false, Yii::$app->user->id) >= $model->orderPrice
                                ) {
                                    $btnAccept = '
                                        <a class="dropdown-item" 
                                           href="' . Url::to(['order/accept', 'id' => $model->id]) . '"
                                           style="font-size: 12px;display: flex;margin-left: 15px;width: 9px;height: 15px;justify-content: flex-start;align-items: center;padding: 8px;margin-bottom: 12.8px;margin-top: 8px;"
                                        >
                                            <span style="margin-left: 17px;margin-top: 1.2px;">Подтвердить</span>
                                        </a>
                                    ';
                                }
                            }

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
                                            ' . $btnAccept . '
                                            ' . $btnDelete . '                                            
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

<div class="modal fade" id="modalViewOrderView" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-fullscreen">
        <div class="modal-content modal-content-order-info">
            <!-- Ajax Content -->
        </div>
    </div>
</div>