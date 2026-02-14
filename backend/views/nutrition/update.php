<?php

use yii\helpers\Html;

/* @var $this yii\web\View */
/* @var $model common\models\Nutrition */

$this->title = 'Редактирование вида питания Nutrition: ' . $model->abbr;
$this->params['breadcrumbs'][] = ['label' => 'Отели', 'url' => ['hotel/index']];
$this->params['breadcrumbs'][] = ['label' => 'Виды питания', 'url' => ['index']];
$this->params['breadcrumbs'][] = ['label' => $model->abbr, 'url' => ['view', 'id' => $model->id]];
$this->params['breadcrumbs'][] = 'Редактирование';
?>
<div class="nutrition-update">

    <h1><?= Html::encode($this->title) ?></h1>

    <?= $this->render('_form', [
        'model' => $model,
    ]) ?>

</div>
