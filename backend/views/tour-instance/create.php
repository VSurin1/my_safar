<?php

use common\models\TourFlight;
use yii\helpers\Html;

/* @var $this yii\web\View */
/* @var $model common\models\Tour */
/* @var $tourFlightsArrival TourFlight[] */
/* @var $tourFlightsDeparture TourFlight[] */
/* @var $tourAccommodations common\models\TourAccommodation[] */
/* @var $tourTransports common\models\TourTransport[] */
/* @var $tourMadinahs common\models\tour\TourMadinah[] */
/* @var $tourMakkahs common\models\tour\TourMakkah[] */
/* @var $tourAirline common\models\tour\TourAirline[] */
/* @var $tourBasketInfoAdditionally common\models\tour\TourBasketInfoAdditionally[] */
/* @var $tourBasketInfoBenefit common\models\tour\TourBasketInfoBenefit[] */
/* @var $tourBasketInfoFlight common\models\tour\TourBasketInfoFlight[] */
/* @var $tourBasketInfoVoyage common\models\tour\TourBasketInfoVoyage[] */
/* @var $tourFoods common\models\tour\TourFood[] */
/* @var $tourVisas common\models\tour\TourVisa[] */

$this->title = 'Добавление экземпляра тура';
$this->params['breadcrumbs'][] = ['label' => 'Туры', 'url' => ['tour-core/index']];
$this->params['breadcrumbs'][] = ['label' => $model->tourCore->title, 'url' => ['tour-core/view', 'id' => $model->tourCore->id]];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="tour-create">

    <h1><?= Html::encode($this->title) ?></h1>

    <?= $this->render('_form', compact(
        'model',
        'tourFlightsArrival',
        'tourFlightsDeparture',
        'tourAccommodations',
        'tourTransports',
        'tourMadinahs',
        'tourMakkahs',
        'tourAirline',
        'tourBasketInfoAdditionally',
        'tourBasketInfoBenefit',
        'tourBasketInfoFlight',
        'tourBasketInfoVoyage',
        'tourFoods',
        'tourVisas',
    )) ?>

</div>
