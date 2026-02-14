<?php

use yii\helpers\Html;

/* @var $this yii\web\View */
/* @var $model common\models\HotelRoom */
/* @var $hotelModel common\models\Hotel */

$this->title = 'Редактирование номера: ' . $model->title;
$this->params['breadcrumbs'][] = ['label' => 'Отели', 'url' => ['index']];
$this->params['breadcrumbs'][] = ['label' => $hotelModel->title, 'url' => ['view', 'id' => $hotelModel->id]];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="hotel-room-update">

    <h1><?= Html::encode($this->title) ?></h1>

    <?= $this->render('_room-form', [
        'model' => $model,
        'roomDaysRange' => $roomDaysRange,
        'roomQa' => $roomQa,
        'advice' => $advice,
        'aboutParams' => $aboutParams,
        'additionalItems' => $additionalItems,
        'roomImage' => $roomImage,
        'imagLinks' => $imagLinks,
        'modelBeds' => $modelBeds,
    ]) ?>

</div>
