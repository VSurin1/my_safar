<?php

use managers\frontend\models\search\PartnerRequestRegisterSearch;
use partners\frontend\models\User;
use yii\grid\GridView;

/* @var $searchModel PartnerRequestRegisterSearch */
/* @var $dataProvider yii\data\ActiveDataProvider */
?>

<div class="page-breadcrumb d-none d-sm-flex align-items-center mb-3">
    <div class="ps-3">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb mb-0 p-0">
                <li class="breadcrumb-item">
                    <a href="/"><i class="bx bx-home-alt"></i></a>
                </li>
                <li class="breadcrumb-item active" aria-current="page">Заявки ожидают проверки</li>
            </ol>
        </nav>
    </div>
</div>


<div class="row">
    <div class="col-xl-12 d-flex">
        <div class="card radius-10 w-100">
            <div class="card-body">
                <div class="table-responsive mt-4">
                    <?= GridView::widget([
                        'dataProvider' => $dataProvider,
                        'tableOptions' => ['class' => 'table mb-0'],
                        'headerRowOptions' => ['class' => 'table-light'],
                        'options' => [
                            'class' => 'dataTables_wrapper dt-bootstrap5 no-footer',
                        ],
                        'pager' => [
                            'class' => 'yii\widgets\LinkPager',
                            'options' => [
                                'class' => 'pagination',
                            ],
                            'prevPageCssClass' => 'paginate_button page-item previous',
                            'nextPageCssClass' => 'paginate_button page-item next',
                            'activePageCssClass' => 'paginate_button page-item active',
                            'disabledPageCssClass' => 'paginate_button page-item',
                            'linkOptions' => [
                                'class' => 'page-link',
                                'tabindex' => '0',
                            ],
                            'prevPageLabel' => 'Предыдущая',
                            'nextPageLabel' => 'Следующая',
                        ],
                        'summary' => 'Показано {begin} из {end} всего {totalCount}',
                        'emptyText' => 'Результатов не найдено.',
                        'layout' => "
                            <div class='row'>
                                <div class='col-sm-12'>
                                    {items}
                                </div>                               
                            </div>
                            <div class='row mt-1'>
                                <div class='col-sm-12 col-md-5'>
                                    <div class='dataTables_info' role='status' aria-live='polite'>
                                        {summary}
                                    </div>                                    
                                </div>
                                <div class='col-sm-12 col-md-7'>
                                    <div class='dataTables_paginate paging_simple_numbers'>
                                        {pager}
                                    </div>
                                </div> 
                            </div>
                        ",
                        'columns' => [
                            [
                                'class' => 'partners\frontend\components\grid\DataColumn',
                                'label' => 'Название компании',
                                'value' => function(User $model) {
                                    return $model->company_name;
                                },
                                'template' => '{value}',
                            ],
                            [
                                'class' => 'partners\frontend\components\grid\DataColumn',
                                'label' => 'Имя',
                                'value' => function(User $model) {
                                    return $model->name;
                                },
                                'template' => '{value}',
                            ],
                            [
                                'class' => 'partners\frontend\components\grid\DataColumn',
                                'label' => 'Фамилия',
                                'value' => function(User $model) {
                                    return $model->lastname;
                                },
                                'template' => '{value}',
                            ],
                            [
                                'class' => 'partners\frontend\components\grid\DataColumn',
                                'label' => 'Номер телефона',
                                'value' => function(User $model) {
                                    return $model->phone;
                                },
                                'template' => '{value}',
                            ],
                            [
                                'class' => 'partners\frontend\components\grid\DataColumn',
                                'label' => 'Почта',
                                'value' => function(User $model) {
                                    return $model->email;
                                },
                                'template' => '{value}',
                            ],
                            [
                                'label' => 'Просмотр деталей',
                                'format' => 'raw',
                                'value' => function ($model) {
                                    return '
                                        <button 
                                            type="button"                                     
                                            class="btn btn-light btn-sm radius-30 px-4 btnModalViewRequestView" 
                                            data-id="' . $model->id . '" 
                                            data-bs-toggle="modal" 
                                            data-bs-target="#modalViewRequestView"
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
</div>

<div class="modal fade" id="modalViewRequestView" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-fullscreen">
        <div class="modal-content modal-content-order-info">
            <!-- Ajax Content -->
        </div>
    </div>
</div>

