<?php

use yii\helpers\Html;

/* @var $this yii\web\View */
/* @var $model common\models\Country */
/* @var $languages [] */
/* @var $exchangeRates [] */
/* @var $countryType common\models\CountryType[] */

$this->title = 'Редактирование страны: ' . $model->title;
$this->params['breadcrumbs'][] = ['label' => 'Страны', 'url' => ['index']];
$this->params['breadcrumbs'][] = ['label' => $model->title, 'url' => ['view', 'id' => $model->id]];
$this->params['breadcrumbs'][] = 'Редактирование';
?>
<div class="country-update">

    <h1><?= Html::encode($this->title) ?></h1>

    <?= $this->render('_form', [
        'model' => $model,
        'languages' => $languages,
        'exchangeRates' => $exchangeRates,
        'countryType' => $countryType,
    ]) ?>

</div>
