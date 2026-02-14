<?php

use common\models\PlaneFlightPlace;
use yii\helpers\Html;

/* @var $this yii\web\View */
/* @var $model common\models\PlaneFlight */
/* @var $airports array */
/* @var $statuses array */
/* @var $places PlaneFlightPlace[] */
/* @var $classes array */

$flightName = $model->title;

$this->title = 'Редактирование рейса: ' . $flightName;
$this->params['breadcrumbs'][] = ['label' => 'Рейсы', 'url' => ['index']];
$this->params['breadcrumbs'][] = ['label' => $flightName, 'url' => ['view', 'id' => $model->id]];
$this->params['breadcrumbs'][] = 'Редактирование';
?>
<div class="plane-flight-update">

    <h1><?= Html::encode($this->title) ?></h1>

    <?= $this->render('_form', [
        'model' => $model,
        'airports' => $airports,
        'statuses' => $statuses,
        'places' => $places,
        'classes' => $classes,
    ]) ?>

</div>
