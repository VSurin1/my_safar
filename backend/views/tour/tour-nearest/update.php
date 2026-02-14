<?php

use yii\helpers\Html;

/* @var $this yii\web\View */
/* @var $model common\models\tour\TourNearest */

$this->title = 'Редактировать ближайшию дату: ' . $model->title;
$this->params['breadcrumbs'][] = ['label' => 'Ближайшие даты', 'url' => ['index']];
$this->params['breadcrumbs'][] = ['label' => $model->title, 'url' => ['view', 'id' => $model->id]];
$this->params['breadcrumbs'][] = 'Редактировать';
?>
<div class="tour-nearest-update">
    <h1><?= Html::encode($this->title) ?></h1>

    <?= $this->render('_form', [
        'model' => $model,
    ]) ?>
</div>
