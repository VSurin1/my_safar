<?php

use yii\helpers\Html;

/* @var $this yii\web\View */
/* @var $model common\models\TransferType */

$this->title = 'Редактирование вида трансфера: ' . $model->title;
$this->params['breadcrumbs'][] = ['label' => 'Трансфер', 'url' => ['transfer/index']];
$this->params['breadcrumbs'][] = ['label' => 'Виды трансфера', 'url' => ['index']];
$this->params['breadcrumbs'][] = ['label' => $model->title, 'url' => ['view', 'id' => $model->id]];
$this->params['breadcrumbs'][] = 'Редактирование';
?>
<div class="transfer-type-update">

    <h1><?= Html::encode($this->title) ?></h1>

    <?= $this->render('_form', [
        'model' => $model,
    ]) ?>

</div>
