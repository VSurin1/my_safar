<?php

use yii\helpers\Html;

/* @var $this yii\web\View */
/* @var $model common\models\Country */
/* @var $languages [] */
/* @var $exchangeRates [] */

$this->title = 'Добавление страны';
$this->params['breadcrumbs'][] = ['label' => 'Страны', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="country-create">

    <h1><?= Html::encode($this->title) ?></h1>

    <?= $this->render('_form', [
        'model' => $model,
        'languages' => $languages,
        'exchangeRates' => $exchangeRates,
    ]) ?>

</div>
