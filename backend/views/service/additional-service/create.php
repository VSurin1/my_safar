<?php

use yii\helpers\Html;

/* @var $this yii\web\View */
/* @var $model common\models\service\AdditionalService */
/* @var $additionalServiceGallery \common\models\service\AdditionalServiceGallery */

$this->title = 'Добавление дополнительной услуги';
$this->params['breadcrumbs'][] = ['label' => 'Дополнительной услуги', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="additional-service-create">
    <h1><?= Html::encode($this->title) ?></h1>

    <?= $this->render('_form', [
        'model' => $model,
        'additionalServiceGallery' => $additionalServiceGallery,
    ]) ?>
</div>
