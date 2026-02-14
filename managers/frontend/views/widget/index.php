<?php

use common\models\widget\Widget;
use managers\frontend\assets\widget\MainAssets;
use yii\helpers\Html;
use yii\grid\GridView;

/* @var $this yii\web\View */
/* @var $searchModel common\models\widget\search\WidgetSearch */
/* @var $dataProvider yii\data\ActiveDataProvider */

$this->title = 'Все виджеты';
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
                            'label' => 'Адрес сайта',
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
                    ],
                ]); ?>
            </div>
        </div>
    </div>
</div>