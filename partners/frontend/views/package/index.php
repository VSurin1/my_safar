<?php

use \yii\helpers\Url;
use yii\grid\GridView;
use partners\frontend\models\search\PackageSearch;

/* @var $searchModel PackageSearch */
/* @var $dataProvider yii\data\ActiveDataProvider */
?>

<div class="page-breadcrumb d-none d-sm-flex align-items-center mb-3">
    <div class="ps-3">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb mb-0 p-0">
                <li class="breadcrumb-item"><a href="/"><i class="bx bx-home-alt"></i></a></li>
                <li class="breadcrumb-item active" aria-current="page">Пакеты</li>
            </ol>
        </nav>
    </div>
</div>
<a href="<?= Url::to(['package/create']) ?>" class="btn btn-success px-5" style="margin-bottom: 15px;">
    <i class="bx bx-message-square-edit" style="margin-top: -22px;"></i>
    Добавить</a>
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
                                    <h6 class="mb-0 font-14 name-user-order">{value}</h6>
                                </div>
                            </div>
                        ',
                    ],
                    [
                        'class' => 'partners\frontend\components\grid\DataColumn',
                        'attribute' => 'price_adult',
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
                        'attribute' => 'price_child',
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
                        'attribute' => 'price_baby',
                        'template' => '
                            <div class="d-flex align-items-center">
                                <div class="ms-2">
                                    <h6 class="mb-0 font-14 name-user-order">{value}</h6>
                                </div>
                            </div>
                        ',
                    ],
                    // [
                    //     'class' => 'partners\frontend\components\grid\DataColumn',
                    //     'attribute' => 'nutrition',
                    //     'template' => '
                    //         <div class="d-flex align-items-center">
                    //             <div class="ms-2">
                    //                 <h6 class="mb-0 font-14 name-user-order">{value}</h6>
                    //             </div>
                    //         </div>
                    //     ',
                    // ],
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
                                               href="' . Url::to(['/package/update', 'id' => $model->id]) . '"
                                               style="font-size: 12px;display: flex;margin-left: 15px;width: 9px;height: 15px;justify-content: flex-start;align-items: center;padding: 8px;margin-bottom: 12.8px;margin-top: 8px;"
                                            >
                                                <span style="margin-left: 17px;margin-top: 1.2px;">Редактировать</span>
                                            </a>
                                            
                                            <div class="dropdown-divider"></div> 
                                            
                                            <a class="dropdown-item"
                                               href="' . Url::to(['/package/delete', 'id' => $model->id]) . '" 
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