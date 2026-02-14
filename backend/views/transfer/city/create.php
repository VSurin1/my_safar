<?php

use yii\helpers\Html;

/* @var $this yii\web\View */
/* @var $model common\models\transfer\TransferCity */
/* @var $countries array */

$this->title = 'Добавление город трансфера';
$this->params['breadcrumbs'][] = ['label' => 'Города трансферов', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="transfer-city-create">
    <h1><?= Html::encode($this->title) ?></h1>

    <?= $this->render('_form', [
        'model' => $model,
        'countries' => $countries,
    ]) ?>

</div>
