<?php

use yii\helpers\Html;

/* @var $this yii\web\View */
/* @var $model common\models\chat\ChatDepartment */

$this->title = 'Редактировать отдел чата: ' . $model->name;
$this->params['breadcrumbs'][] = ['label' => 'Отделы чата', 'url' => ['index']];
$this->params['breadcrumbs'][] = ['label' => $model->name, 'url' => ['view', 'id' => $model->id]];
$this->params['breadcrumbs'][] = 'Редактировать';
?>
<div class="chat-department-update">

    <h1><?= Html::encode($this->title) ?></h1>

    <?= $this->render('_form', [
        'model' => $model,
    ]) ?>

</div>
