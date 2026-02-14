<?php

use common\models\avia\AviaTicket;
use common\models\avia\search\AviaTicketSearch;
use common\models\City;
use kartik\grid\GridView;

/* @var $modelAviaTicketSearch AviaTicketSearch */
/* @var $aviaTicketDataProvider yii\data\ActiveDataProvider */
?>

<h3>Авиабилеты</h3>

<?= GridView::widget([
    'dataProvider' => $aviaTicketDataProvider,
    'filterModel' => $modelAviaTicketSearch,
    'pjax' => true,
    'columns' => [
        ['class' => 'yii\grid\SerialColumn'],
        'id',
        'aviaAirline.name',
        'flight_name',
        [
            'attribute' => 'city_departure_id',
            'filter' => City::getArrayForDropdown(),
            'filterType' => GridView::FILTER_SELECT2,
            'filterWidgetOptions' => [
                'theme' => kartik\select2\Select2::THEME_DEFAULT,
                'options' => ['prompt' => ''],
                'pluginOptions' => ['allowClear' => true],
                'hideSearch' => true,
            ],
            'value' => function (AviaTicket $model) {
                return City::getArrayForDropdown()[$model->city_departure_id];
            },
        ],
        [
            'attribute' => 'city_arrival_id',
            'filter' => City::getArrayForDropdown(),
            'filterType' => GridView::FILTER_SELECT2,
            'filterWidgetOptions' => [
                'theme' => kartik\select2\Select2::THEME_DEFAULT,
                'options' => ['prompt' => ''],
                'pluginOptions' => ['allowClear' => true],
                'hideSearch' => true,
            ],
            'value' => function (AviaTicket $model) {
                return City::getArrayForDropdown()[$model->city_arrival_id];
            },
        ],
        [
            'label' => 'Действия',
            'format' => 'raw',
            'visible' => (Yii::$app->controller->action->id === 'update'),
            'value' => function (AviaTicket $model) {
                return '
                    <a href="/avia/ticket/view?id='.$model->id.'" title="Просмотр" aria-label="Просмотр" data-pjax="0"><span class="glyphicon glyphicon-eye-open" aria-hidden="true"></span></a>
                    <a href="/avia/ticket/update?id='.$model->id.'" title="Изменить" aria-label="Изменить" data-pjax="0"><span class="glyphicon glyphicon-pencil" aria-hidden="true"></span></a>
                    <a href="/avia/ticket/delete?id='.$model->id.'" title="Удалить" aria-label="Удалить" data-pjax="0" data-method="post" data-confirm="Вы действительно хотите удалить данную запись?"><span class="glyphicon glyphicon-trash" aria-hidden="true"></span></a>                  
                ';
            }
        ],
    ],
]); ?>