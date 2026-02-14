<?php

use yii\helpers\Html;

/* @var $this yii\web\View */
/* @var $model common\models\avia\AviaAirline */

$this->title = 'Добавление авиакомпании';
$this->params['breadcrumbs'][] = ['label' => 'Список авиакомпаний', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="avia-airline-create">
    <h1><?= Html::encode($this->title) ?></h1>

    <?= $this->render('_form', [
        'model' => $model,
    ]) ?>
</div>
