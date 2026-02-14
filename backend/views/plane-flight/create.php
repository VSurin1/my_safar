<?php

use common\models\PlaneFlightPlace;
use yii\helpers\Html;

/* @var $this yii\web\View */
/* @var $model common\models\PlaneFlight */
/* @var $airports array */
/* @var $statuses array */
/* @var $places PlaneFlightPlace[] */
/* @var $classes array */

$this->title = 'Добавить рейсы';
$this->params['breadcrumbs'][] = ['label' => 'Рейсы', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="plane-flight-create">

    <h1><?= Html::encode($this->title) ?></h1>

    <?= $this->render('_form', [
        'model' => $model,
        'airports' => $airports,
        'statuses' => $statuses,
        'places' => $places,
        'classes' => $classes,
    ]) ?>

</div>
