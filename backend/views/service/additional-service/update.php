<?php

use yii\helpers\Html;

/* @var $this yii\web\View */
/* @var $model common\models\service\AdditionalService */
/* @var $additionalServiceGallery \common\models\service\AdditionalServiceGallery */

$this->title = 'Редактирование дополнительной услуги: ' . $model->name;
$this->params['breadcrumbs'][] = ['label' => 'Дополнительные услуги', 'url' => ['index']];
$this->params['breadcrumbs'][] = ['label' => $model->name, 'url' => ['view', 'id' => $model->id]];
$this->params['breadcrumbs'][] = 'Редактирование';
?>
<div class="additional-service-update">

    <h1><?= Html::encode($this->title) ?></h1>

    <?= $this->render('_form', [
        'model' => $model,
        'additionalServiceGallery' => $additionalServiceGallery,
    ]) ?>

</div>
