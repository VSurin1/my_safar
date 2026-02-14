<?php

use common\models\service\AdditionalService;
use yii\helpers\Html;
use yii\grid\GridView;

/* @var $this yii\web\View */
/* @var $searchModel common\models\service\search\AdditionalServiceSearch */
/* @var $dataProvider yii\data\ActiveDataProvider */

$this->title = 'Дополнительные услуги';
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="additional-service-index">

    <h1><?= Html::encode($this->title) ?></h1>

    <p>
        <?= Html::a('Добавить дополнительную услугу', ['create'], ['class' => 'btn btn-success']) ?>
    </p>

    <?= GridView::widget([
        'dataProvider' => $dataProvider,
        'filterModel' => $searchModel,
        'columns' => [
            'name',
            [
                'attribute' => 'type',
                'format' => 'raw',
                'value' => function (AdditionalService $model) {
                    return $model->getTypes()[$model->type] ?? null;
                },
            ],
            'price',
            [
                'attribute' => 'price_business',
                'value' => function ($model) {
                    return $model->type === AdditionalService::TYPE_TRAIN
                        ? $model->price_business
                        : '';
                }
            ],
            [
                'attribute' => 'enabled_in_tour',
                'format' => 'raw',
                'value' => function ($model) {
                    return Html::checkbox('enabled_in_tour', $model->enabled_in_tour, [
                        'data-id' => $model->id,
                        'class' => 'ajax-service-display-update',
                    ]);
                },
            ],
            [
                'attribute' => 'enabled_in_transfer',
                'format' => 'raw',
                'value' => function ($model) {
                    return Html::checkbox('enabled_in_transfer', $model->enabled_in_transfer, [
                        'data-id' => $model->id,
                        'class' => 'ajax-service-display-update',
                    ]);
                },
                'visible' => false,
            ],
            [
                'attribute' => 'enabled_in_visa',
                'format' => 'raw',
                'value' => function ($model) {
                    return Html::checkbox('enabled_in_visa', $model->enabled_in_visa, [
                        'data-id' => $model->id,
                        'class' => 'ajax-service-display-update',
                    ]);
                },
                'visible' => false,
            ],
            [
                'attribute' => 'enabled_in_hotel',
                'format' => 'raw',
                'value' => function ($model) {
                    return Html::checkbox('enabled_in_hotel', $model->enabled_in_hotel, [
                        'data-id' => $model->id,
                        'class' => 'ajax-service-display-update',
                    ]);
                },
                'visible' => false,
            ],
            [
                'attribute' => 'enabled_in_avia_ticket',
                'format' => 'raw',
                'value' => function ($model) {
                    return Html::checkbox('enabled_in_avia_ticket', $model->enabled_in_avia_ticket, [
                        'data-id' => $model->id,
                        'class' => 'ajax-service-display-update',
                    ]);
                },
                'visible' => false,
            ],

            ['class' => 'yii\grid\ActionColumn'],
        ],
    ]); ?>
</div>

<style>
    table {
        display: block;
        overflow-x: auto;
    }
    table::-webkit-scrollbar {
        background: rgba(215, 221, 227, 0.43);
        height: 5px;
    }

    table::-webkit-scrollbar-thumb {
        background-color: #9f9a9a;
    }
</style>

<?php
$this->registerJs("
    $(document).ready(function() {
        $('input[type=checkbox].ajax-service-display-update').change(function() {
            let checkboxValue = $(this).prop('checked');
            let serviceId = $(this).data('id');
            let inputName = $(this).attr('name');

            $.ajax({
                url: '/service/additional-service/ajax-display-update/',
                method: 'POST',
                data: { id: serviceId, name: inputName, checked: checkboxValue },
                success: function(response) {
                    console.log('Состояние checkbox сохранено.');
                },
                error: function(xhr, status, error) {
                    console.error('Ошибка сохранения состояния checkbox:', error);
                }
            });
        });
    });
");