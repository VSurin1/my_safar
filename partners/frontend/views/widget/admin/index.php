<?php

use common\models\widget\Widget;
use partners\frontend\assets\widget\MainAssets;
use yii\grid\GridView;
use yii\helpers\Html;
use yii\helpers\Url;

/* @var $this yii\web\View */
/* @var $searchModel common\models\widget\search\WidgetSearch */
/* @var $dataProvider yii\data\ActiveDataProvider */

$this->title = 'Мои виджеты';
MainAssets::register($this);
?>

<div class="page-widget page-widget-index">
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

    <a href="<?= Url::to(['widget/admin/create']) ?>" class="btn btn-success px-5" style="margin-bottom: 15px;">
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
                            'attribute' => 'status',
                            'format' => 'raw',
                            'value' => function ($model) {
                                /* @var Widget $model */
                                switch ($model->status) {
                                    case $model::$status_connecting:
                                        return $this->render('partials/status/connecting');
                                    case $model::$status_disconnected:
                                        return $this->render('partials/status/disconnected');
                                    case $model::$status_not_serviced:
                                        return $this->render('partials/status/not_serviced');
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
                                        class="btn btn-light btn-sm radius-30 px-4 btnModalViewWidgetView" 
                                        data-id="' . $model->id . '" 
                                        data-bs-toggle="modal" 
                                        data-bs-target="#modalViewWidgetView"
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
</div>

<div class="modal fade" id="modalViewWidgetView" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-fullscreen">
        <div class="modal-content modal-content-order-info">
            <!-- Ajax Content -->
        </div>
    </div>
</div>