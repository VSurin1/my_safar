<?php

use yii\helpers\Html;

/* @var $this yii\web\View */
/* @var $model common\models\tour\TourNearestStatistic */

$this->title = 'Редактировать статистику: ' . $model->id;
$this->params['breadcrumbs'][] = ['label' => 'Статистика', 'url' => ['index']];
$this->params['breadcrumbs'][] = ['label' => $model->id, 'url' => ['view', 'id' => $model->id]];
$this->params['breadcrumbs'][] = 'Редактировать';
?>
<div class="tour-nearest-statistic-update">

    <h1><?= Html::encode($this->title) ?></h1>

    <?= $this->render('_form', [
        'model' => $model,
    ]) ?>

</div>
