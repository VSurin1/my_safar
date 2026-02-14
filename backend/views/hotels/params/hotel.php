<?php

use yii\helpers\Html;
use common\models\HotelImage;

/* @var $this yii\web\View */
/* @var $model common\models\Hotel */
/* @var $resorts [] */
/* @var $modelHotelImage HotelImage[] */

$this->title = 'Добавление отеля';
$this->params['breadcrumbs'][] = ['label' => 'Отели', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="hotel-create">

    <h1><?= Html::encode($this->title) ?></h1>

    <ul class="nav nav-tabs" role="tablist">
        <li class="nav-item active">
            <a class="nav-link active" data-toggle="tab" href="#link-0" role="tab">Основная информация</a>
        </li>
        <li class="nav-item">
            <a class="nav-link" data-toggle="tab" href="#link-1" role="tab">2</a>
        </li>
        <li class="nav-item">
            <a class="nav-link" data-toggle="tab" href="#link-2" role="tab">3</a>
        </li>
    </ul>


    <div class="tab-content mt-3 mb-5">
        <div class="tab-pane fade active in" id="link-0" role="tabpanel">
            <div class="container-fluid">
                <div class="row">
                    <div class="col-12 p-3">
                        <?= $this->render('_form', [
                            'model' => $model,
                            'resorts' => $resorts,
                            'modelHotelImage' => $modelHotelImage,
                            'excursionDaysInfo' => $excursionDaysInfo,
                            'modelHotelRestaurant' => $modelHotelRestaurant,
                            'modelHotelSpa' => $modelHotelSpa,
                            'imageLinks' => '',
                        ]) ?>
                    </div>
                </div>
            </div>
        </div>
        <div class="tab-pane fade in" id="link-1" role="tabpanel">
            <div class="container-fluid">
                <div class="row">
                    <div class="col-12 p-3">
                        2
                    </div>
                </div>
            </div>
        </div>
        <div class="tab-pane fade in" id="link-2" role="tabpanel">
            <div class="container-fluid">
                <div class="row">
                    <div class="col-12 p-3">
                        3
                    </div>
                </div>
            </div>
        </div>
    </div>


</div>
