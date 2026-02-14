<?php

use yii\helpers\Html;
use common\models\HotelImage;

/* @var $this yii\web\View */
/* @var $model common\models\Hotel */
/* @var $resorts [] */
/* @var $modelHotelImage HotelImage[] */

$this->title = 'Добавление параметра';
$this->params['breadcrumbs'][] = ['label' => 'Отели', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="hotel-create">

    <h1><?= Html::encode($this->title) ?></h1>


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


    </div>


</div>
