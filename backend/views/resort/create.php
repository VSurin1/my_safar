<?php

use yii\helpers\Html;

/* @var $this yii\web\View */
/* @var $model common\models\Resort */
/* @var $countries array */

$this->title = 'Create Resort';
$this->params['breadcrumbs'][] = ['label' => 'Resorts', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="resort-create">

    <h1><?= Html::encode($this->title) ?></h1>

    <?= $this->render('_form', [
        'model' => $model,
        'countries' => $countries,
    ]) ?>

</div>
