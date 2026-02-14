<?php

use common\models\HotelImage;
use yii\helpers\Html;

/* @var $this yii\web\View */
/* @var $model common\models\Hotel */
/* @var $cities [] */
/* @var $modelHotelImage HotelImage[] */

$this->title = 'Редактирование отеля: ' . $model->title;
$this->params['breadcrumbs'][] = ['label' => 'Отели', 'url' => ['index']];
$this->params['breadcrumbs'][] = ['label' => $model->title, 'url' => ['view', 'id' => $model->id]];
$this->params['breadcrumbs'][] = 'Редактирование';
?>
<div class="hotel-update">

    <h1><?= Html::encode($this->title) ?></h1>

    

    <?= $this->render('_form', [
        'model' => $model,
        'modelHotelImage' => $modelHotelImage,
        'imageLinks' => $model->imageLinks,
        'hotelParams' => $hotelParams,
        'hotelTopParams' => $hotelTopParams,
        'hotelPlacesNearby' =>  $hotelPlacesNearby,
        'hotelPlacesNearbyItemModel' => $hotelPlacesNearbyItemModel,
        'modelHotelRestaurant' => $modelHotelRestaurant,
        'modelHotelSpa' => $modelHotelSpa,
    ]) ?>

</div>
