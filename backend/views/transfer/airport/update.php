<?php

use yii\helpers\Html;

/* @var $this yii\web\View */
/* @var $model common\models\transfer\TransferAirport */
/* @var $cities array */

$this->title = 'Редактирование аэропорта: ' . $model->title;
$this->params['breadcrumbs'][] = ['label' => 'Аэропорты', 'url' => ['index']];
$this->params['breadcrumbs'][] = ['label' => $model->title, 'url' => ['view', 'id' => $model->id]];
$this->params['breadcrumbs'][] = 'Редактирование';
?>
<div class="airport-update">

    <h1><?= Html::encode($this->title) ?></h1>

    <?= $this->render('_form', [
        'model' => $model,
        'cities' => $cities
    ]) ?>

</div>
