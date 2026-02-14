<?php

use yii\helpers\Html;

/* @var $this yii\web\View */
/* @var $model common\models\City */
/* @var $countries string */
/* @var $cityType common\models\CityType[] */

$this->title = 'Редактирование города: ' . $model->title;
$this->params['breadcrumbs'][] = ['label' => 'Города', 'url' => ['index']];
$this->params['breadcrumbs'][] = ['label' => $model->title, 'url' => ['view', 'id' => $model->id]];
$this->params['breadcrumbs'][] = 'Редактирование';
?>
<div class="city-update">

    <h1><?= Html::encode($this->title) ?></h1>

    <?= $this->render('_form', [
        'model' => $model,
        'countries' => $countries,
        'cityType' => $cityType,
    ]) ?>

</div>
