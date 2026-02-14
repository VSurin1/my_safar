<?php

use yii\helpers\Html;

/* @var $this yii\web\View */
/* @var $model common\models\tour\TourNearestStatistic */

$this->title = 'Создать статистику';
$this->params['breadcrumbs'][] = ['label' => 'Создать статистику', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="tour-nearest-statistic-create">

    <h1><?= Html::encode($this->title) ?></h1>

    <?= $this->render('_form', [
        'model' => $model,
    ]) ?>

</div>
