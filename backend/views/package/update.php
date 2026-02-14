<?php

use yii\helpers\Html;

/* @var $this yii\web\View */
/* @var $model common\models\Package */
/* @var $packageCountry common\models\PackageCountry */
/* @var $form yii\widgets\ActiveForm */

$this->title = 'Редактирование пакета: ' . $model->name;
$this->params['breadcrumbs'][] = ['label' => 'Пакеты', 'url' => ['index']];
$this->params['breadcrumbs'][] = ['label' => $model->name, 'url' => ['view', 'id' => $model->id]];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="package-update">

    <h1><?= Html::encode($this->title) ?></h1>

    <?= $this->render('_form', [
        'model' => $model,
        'packageCountry' => $packageCountry,
        'form' => $form,
    ]) ?>

</div>
