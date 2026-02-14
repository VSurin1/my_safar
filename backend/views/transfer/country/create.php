<?php

use yii\helpers\Html;

/* @var $this yii\web\View */
/* @var $model common\models\transfer\TransferCountry */

$this->title = 'Добавить страну трансфера';
$this->params['breadcrumbs'][] = ['label' => 'Страны трансферов', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="transfer-country-create">
    <h1><?= Html::encode($this->title) ?></h1>

    <?= $this->render('_form', [
        'model' => $model,
    ]) ?>
</div>
