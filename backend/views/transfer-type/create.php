<?php

use yii\helpers\Html;

/* @var $this yii\web\View */
/* @var $model common\models\TransferType */

$this->title = 'Добавление вида трансфера';
$this->params['breadcrumbs'][] = ['label' => 'Трансфер', 'url' => ['transfer/index']];
$this->params['breadcrumbs'][] = ['label' => 'Виды трансфера', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="transfer-type-create">

    <h1><?= Html::encode($this->title) ?></h1>

    <?= $this->render('_form', [
        'model' => $model,
    ]) ?>

</div>
