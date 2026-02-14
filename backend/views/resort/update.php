<?php

use yii\helpers\Html;

/* @var $this yii\web\View */
/* @var $model common\models\Resort */
/* @var $countries array */

$this->title = 'Update Resort: ' . $model->name;
$this->params['breadcrumbs'][] = ['label' => 'Resorts', 'url' => ['index']];
$this->params['breadcrumbs'][] = ['label' => $model->name, 'url' => ['view', 'id' => $model->id]];
$this->params['breadcrumbs'][] = 'Update';
?>
<div class="resort-update">

    <h1><?= Html::encode($this->title) ?></h1>

    <?= $this->render('_form', [
        'model' => $model,
        'countries' => $countries,
    ]) ?>

</div>
