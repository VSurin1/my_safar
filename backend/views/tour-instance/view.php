<?php

use common\models\Tour;
use common\models\TourHotel;
use common\models\TourTransfer;
use kartik\grid\GridView;
use yii\data\ArrayDataProvider;
use yii\helpers\Html;
use yii\widgets\DetailView;

/* @var $this yii\web\View */
/* @var $model common\models\Tour */

$this->title = $model->tourCore->title . ' (' . $model->startDate . ')';
$this->params['breadcrumbs'][] = ['label' => 'Туры', 'url' => ['tour-core/index']];
$this->params['breadcrumbs'][] = ['label' => $model->tourCore->title, 'url' => ['tour-core/view', 'id' => $model->tourCore->id]];
$this->params['breadcrumbs'][] = ['label' => $model->startDate, 'url' => ['view', 'id' => $model->id]];
?>
<div class="tour-view">

    <h1><?= Html::encode($this->title) ?></h1>

    <p>
        <?= Html::a('Редактировать', ['update', 'id' => $model->id], ['class' => 'btn btn-primary']) ?>
        <?= Html::a('Удалить', ['delete', 'id' => $model->id], [
            'class' => 'btn btn-danger',
            'data' => [
                'confirm' => 'Вы уверены что хотите удалить экземпляр тура?',
                'method' => 'post',
            ],
        ]) ?>
    </p>

    <div class="row">
        <div class="col-lg-12">
            <div class="panel panel-default">
                <div class="panel-heading">Основная информация</div>
                <?= DetailView::widget([
                    'model' => $model,
                    'options' => ['class' => 'table table-striped table-bordered detail-view panel-body'],
                    'attributes' => [
                        'id',
                        'tourCore.title',
                        // [
                        //     'attribute' => 'tourCore.country_id',
                        //     'value' => function (Tour $model) {
                        //         return $model->tourCore->country->title;
                        //     },
                        // ],
                        'tourCore.number_of_nights',
                        [
                            'label' => 'Дата',
                            'value' => function (Tour $model) {
                                return $model->startDate;
                            },
                        ],
                        [
                            'attribute' => 'status',
                            'value' => function (Tour $model) {
                                return Tour::getStatuses()[$model->status];
                            },
                        ],
                        // [
                        //     'attribute' => 'type_tour',
                        //     'value' => function (Tour $model) {
                        //             return Tour::getTypetour()[$model->type_tour];
                        //     },
                        // ],
                    ],
                ]) ?>
            </div>
        </div>

    </div>

</div>
