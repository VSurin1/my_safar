<?php

use common\models\Tour;
use common\models\TourCore;
use common\models\TourCoreHotel;
use common\models\TourCoreTransferRoute;
use kartik\grid\ActionColumn;
use kartik\grid\GridView;
use yii\data\ArrayDataProvider;
use yii\helpers\Html;
use yii\widgets\DetailView;

/* @var $this yii\web\View */
/* @var $model common\models\TourCore */
/* @var $searchModel backend\models\search\Tour */
/* @var $dataProvider yii\data\ActiveDataProvider */

$this->title = $model->title;
$this->params['breadcrumbs'][] = ['label' => 'Туры', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="tour-core-view">

    <h1><?= Html::encode($this->title) ?></h1>

    <p>
        <?= Html::a('Редактировать', ['update', 'id' => $model->id], ['class' => 'btn btn-primary']) ?>
        <?= Html::a('Удалить', ['delete', 'id' => $model->id], [
            'class' => 'btn btn-danger',
            'data' => [
                'confirm' => 'Are you sure you want to delete this item?',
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
                        'title',
                        [
                            'attribute' => 'from_country_id',
                            'label' => 'Страна отправления',
                            'value' => function (TourCore $model) {

                            },
                            'visible' => false,
                        ],
                        [
                            'attribute' => 'from_city_id',
                            'label' => 'Город отправления',
                            'value' => function (TourCore $model) {
                                return $model->fromCity->title;
                            },
                            'visible' => false,
                        ],
                        [
                            'attribute' => 'country_id',
                            'value' => function (TourCore $model) {
                                return $model->country->title;
                            },
                            'visible' => false,
                        ],
                        'number_of_nights',
                        'call_center',
                        'baggage',
                    ],
                ]) ?>
            </div>
        </div>

    </div>

    <?=
        $this->render('instances-views', ['searchModel' => $searchModel, 'dataProvider' => $dataProvider]);
    ?>

</div>
