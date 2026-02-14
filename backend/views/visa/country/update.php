<?php

use yii\helpers\Html;

/* @var $this yii\web\View */
/* @var $model common\models\visa\VisaCountry */

$this->title = 'Обновить страну visa: ' . $model->title;
$this->params['breadcrumbs'][] = ['label' => 'Страны visa', 'url' => ['index']];
$this->params['breadcrumbs'][] = ['label' => $model->title, 'url' => ['view', 'id' => $model->id]];
$this->params['breadcrumbs'][] = 'Обновление';
?>
<div class="visa-country-update">
    <h1><?= Html::encode($this->title) ?></h1>

    <?= $this->render('_form', [
        'model' => $model,
    ]) ?>
</div>
