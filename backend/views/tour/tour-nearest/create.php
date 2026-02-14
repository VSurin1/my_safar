<?php

use yii\helpers\Html;

/* @var $this yii\web\View */
/* @var $model common\models\tour\TourNearest */

$this->title = 'Создать ближайшию дату';
$this->params['breadcrumbs'][] = ['label' => 'Ближайшие даты', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="tour-nearest-create">
    <h1><?= Html::encode($this->title) ?></h1>

    <?= $this->render('_form', [
        'model' => $model,
    ]) ?>
</div>
