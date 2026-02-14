<?php

use yii\helpers\Html;

/* @var $this yii\web\View */
/* @var $model common\models\visa\VisaCountry */

$this->title = 'Добавить страну visa';
$this->params['breadcrumbs'][] = ['label' => 'Страны visa', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="visa-country-create">
    <h1><?= Html::encode($this->title) ?></h1>

    <?= $this->render('_form', [
        'model' => $model,
    ]) ?>
</div>
