<?php

use yii\helpers\Html;

/* @var $this yii\web\View */
/* @var $model common\models\blog\BlogTag */

$this->title = 'Редактировать тег блога: ' . $model->title;
$this->params['breadcrumbs'][] = ['label' => 'Теги блога', 'url' => ['index']];
$this->params['breadcrumbs'][] = ['label' => $model->title, 'url' => ['view', 'id' => $model->id]];
$this->params['breadcrumbs'][] = 'Редактирование';
?>
<div class="blog-tag-update">

    <h1><?= Html::encode($this->title) ?></h1>

    <?= $this->render('_form', [
        'model' => $model,
    ]) ?>

</div>
