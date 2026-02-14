<?php

use yii\helpers\Html;

/* @var $this yii\web\View */
/* @var $model common\models\Excursion */


$this->title = 'Редактирование экскурсии: ' . $model->title;
$this->params['breadcrumbs'][] = ['label' => 'Экскурсии', 'url' => ['index']];
$this->params['breadcrumbs'][] = ['label' => $model->title, 'url' => ['view', 'id' => $model->id]];
$this->params['breadcrumbs'][] = 'Редактирование';
?>

<div class="tour-core-update">
    <h1><?= Html::encode($this->title) ?></h1>

    <?= $this->render('_form', compact(
        'model', 'cities', 'countries', 'excursionGallery', 'excursionDaysInfo', 'excursionDaysRange', 'excursionDaysRangeRepeat'
    )) ?>
</div>
