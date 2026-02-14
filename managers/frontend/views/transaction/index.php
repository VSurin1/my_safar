<?php

use managers\frontend\models\search\PaUserTransactionSearch;
use common\models\partners\PaUserTransaction;
use yii\grid\GridView;
use yii\helpers\Html;
use yii\widgets\ActiveForm;

/* @var $searchModel PaUserTransactionSearch */
/* @var $model PaUserTransaction */
/* @var $dataProvider yii\data\ActiveDataProvider */
/* @var $searchWaitingConfirmDataProvider yii\data\ActiveDataProvider */
?>

<div class="row row-cols-1 row-cols-md-2 row-cols-xl-4">
    <div class="col">
        <div class="card radius-10 bg-success bg-gradient">
            <div class="card-body">
                <div class="d-flex align-items-center">
                    <div>
                        <p class="mb-0 text-white color-text-white">Баланс всех партнеров</p>
                        <h4 class="my-1 text-white color-text-white">
                            <?php if (!empty(\managers\frontend\models\PaUserTransaction::find()->sum('commission'))) {
                                echo \managers\frontend\models\PaUserTransaction::find()->sum('commission');
                            } else {
                                echo '0.00';
                            } ?>
                        </h4>
                    </div>
                    <div class="text-white ms-auto font-35 color-text-white"><i class='bx bx-dollar'></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col">
        <div class="card radius-10 bg-warning bg-gradient">
            <div class="card-body">
                <div class="d-flex align-items-center">
                    <div>
                        <p class="mb-0 text-dark color-text-white">Количество продаж</p>
                        <h4 class="text-dark my-1 color-text-white"><?= $searchModel->getCountSales() ?></h4>
                    </div>
                    <div class="text-dark ms-auto font-35 color-text-white"><i class='bx bx-user-pin'></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-xl-12 d-flex">
        <div class="card radius-10 w-100">
            <div class="card-body">
                <div class="d-flex align-items-center">
                    <div>
                        <h5 class="mb-1">Все транзакции</h5>
                        <p class="mb-0 font-13"><i class='bx bxs-calendar'></i> &nbsp;За все время
                        </p>
                    </div>
                </div>
                <div class="table-responsive mt-4">
                    <?= GridView::widget([
                        'dataProvider' => $dataProvider,
                        'tableOptions' => ['class' => 'table mb-0'],
                        'headerRowOptions' => ['class' => 'table-light'],
                        'options' => [
                            'class' => 'dataTables_wrapper dt-bootstrap5 no-footer',
                            'id' => 'Transaction-History_wrapper',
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
                                    <div class='dataTables_info' id='Transaction-History_info' role='status' aria-live='polite'>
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
                                'label' => 'Транзакция',
                                'value' => function(PaUserTransaction $model) {
                                    $result = !empty($model::typeListForManager()[$model->type])
                                        ? $model::typeListForManager()[$model->type]
                                        : '';

                                    $result = ($model->type == $model::TYPE_ORDER && $model->order_id)
                                        ? $result . ' #' . $model->order_id
                                        : $result;

                                    return '
                                        <div class="d-flex align-items-center">
                                            <div class="ms-2 name-transaction">
                                                <h6 class="mb-1 font-14">'.$result.'</h6>
                                                <p class="mb-0 font-13">Id #'.$model->id.'</p>
                                            </div>
                                        </div>
                                    ';
                                },
                                'template' => '{value}',
                            ],
                            [
                                'class' => 'partners\frontend\components\grid\DataColumn',
                                'label' => 'Дата & Время',
                                'value' => function(PaUserTransaction $model) {
                                    return Yii::$app->formatter->asDate($model->created_at, 'php:F j, Y');
                                },
                                'template' => '{value}',
                            ],
                            [
                                'class' => 'partners\frontend\components\grid\DataColumn',
                                'label' => 'Цена',
                                'value' => function(PaUserTransaction $model) {
                                    return Yii::$app->formatter->asCurrency($model->amount, 'USD');
                                },
                                'template' => '{value}',
                            ],
                            [
                                'class' => 'partners\frontend\components\grid\DataColumn',
                                'label' => 'Статус',
                                'value' => function(PaUserTransaction $model) {
                                    $types = !empty($model::statusList()[$model->status])
                                        ? $model::statusList()[$model->status]
                                        : '';

                                    $color = !empty($model::statusColor()[$model->status])
                                        ? $model::statusColor()[$model->status]
                                        : ['color' => '#00000026', 'background' => '#ffffff26'];

                                    $color = $color["background"];

                                    return '
                                        <div class="badge rounded-pill bg-light text-white w-100 border" style="background-color: '.$color.'!important; ">
                                            ' . $types . '
                                        </div>
                                    ';
                                },
                                'template' => '{value}',
                            ],

                        ],
                    ]); ?>
                </div>
            </div>
        </div>
    </div>
</div>

<?php
$js = "
    $('.btn-decline-transaction').on('click', function() {
        let id = $(this).data('id'); 
        $('#modal_decline_transaction form').attr('action', '/transaction/decline/?id=' + id);
    });    
";
$this->registerJs($js);
?>

<div class="modal fade" id="modal_decline_transaction" tabindex="-1" style="display: none;" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content bg-dark">
            <div class="modal-header">
                <h5 class="modal-title text-white">Напишите причину отказа</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body text-white">
                <div class="p-4 rounded" style="padding-top: 5px!important;">
                    <?php $form = ActiveForm::begin([
                        'options' => [
                            'class' => 'row g-3 needs-validation',
                            'novalidate' => '',
                        ],
                    ]); ?>
                        <div class="col-md-12 position-relative">
                            <?= $form->field($model, 'rejection_reason')->textarea([
                                'class' => 'form-control',
                                'id' => 'inputAddress2',
                                'placeholder' => 'Указать',
                                'rows' => 3,
                                'style' => 'height: 200px;',
                            ])->label(false) ?>
                        </div>
                        <div class="col-12">
                            <?= Html::submitButton('Отправить', ['class' => 'btn btn-light']) ?>
                        </div>
                    <?php ActiveForm::end(); ?>
                </div>
            </div>
        </div>
    </div>
</div>