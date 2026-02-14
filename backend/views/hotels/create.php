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





                        <?= $this->render('_form', [
                            'model' => $model,
                            'resorts' => $resorts,
                            'modelHotelImage' => $modelHotelImage,
                            'excursionDaysInfo' => $excursionDaysInfo,
                            'modelHotelRestaurant' => $modelHotelRestaurant,
                            'modelHotelSpa' => $modelHotelSpa,
                            'imageLinks' => '',
                            'hotelParams' => $hotelParams,
                            'hotelTopParams' => $hotelTopParams,
                            'hotelPlacesNearby' => $hotelPlacesNearby,
                            'hotelPlacesNearbyItemModel' => $hotelPlacesNearbyItemModel,
                        ]) ?>



</div>
