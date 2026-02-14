<?php

use yii\helpers\Html;

/* @var $this yii\web\View */
/* @var $model common\models\Station */
/* @var $cities array */

$this->title = 'Добавить вокзал';
$this->params['breadcrumbs'][] = ['label' => 'Вокзалы', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="station-create">

    <h1><?= Html::encode($this->title) ?></h1>

    <?= $this->render('_form', [
        'model' => $model,
        'cities' => $cities
    ]) ?>

</div>
