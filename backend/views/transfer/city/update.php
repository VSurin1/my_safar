<?php

use yii\helpers\Html;

/* @var $this yii\web\View */
/* @var $model common\models\transfer\TransferCity */
/* @var $countries array */

$this->title = 'Обновить город трансфера: ' . $model->title;
$this->params['breadcrumbs'][] = ['label' => 'Города трансферов', 'url' => ['index']];
$this->params['breadcrumbs'][] = ['label' => $model->title, 'url' => ['view', 'id' => $model->id]];
$this->params['breadcrumbs'][] = 'Обновить';
?>
<div class="transfer-city-update">
    <h1><?= Html::encode($this->title) ?></h1>

    <?= $this->render('_form', [
        'model' => $model,
        'countries' => $countries,
    ]) ?>
</div>
