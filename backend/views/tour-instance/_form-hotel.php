<?php
/* @var $this yii\web\View */
/* @var $hotelModels common\models\TourCoreHotel[] */

/* @var $form kartik\form\ActiveForm */


use common\models\TourHotel;
use kartik\grid\GridView;
use yii\bootstrap\Html;
use yii\data\ArrayDataProvider;

?>
<div class="col-lg-3">
    <div class="panel panel-default">
        <div class="panel-heading">Отели</div>
        <?= GridView::widget([
            'layout' => "{items}",
            'tableOptions' => ['class' => 'panel-body'],
            'dataProvider' => new ArrayDataProvider([
                'allModels' => $hotelModels,
                'pagination' => false,
            ]),
            'columns' => [
                [
                    'attribute' => 'hotel',
                    'value' => function (TourHotel $model) {
                        return Html::a($model->hotelRoom->hotel->title, ['hotel/view', 'id' => $model->hotelRoom->hotel->id], ['target' => '_blank']);
                    },
                    'format' => 'raw',
                ],
                [
                    'attribute' => 'hotel_room_id',
                    'value' => function (TourHotel $model) {
                        return Html::a($model->hotelRoom->title, ['hotel/update-room', 'id' => $model->hotelRoom->id], ['target' => '_blank']);
                    },
                    'format' => 'raw',
                ],
                [
                    'attribute' => 'checkInDate',
                    'contentOptions' => function (TourHotel $model) {
                        return [
                            'class' => 'dep-date',
                            'data-r-date-in-day' => $model->tourCoreHotel->relative_check_in_date_in_day,
                        ];
                    },
                ],
                'number_of_nights',
                'number_of_rooms',
            ],
        ]) ?>
    </div>
</div>
