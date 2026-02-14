<?php

use yii\helpers\Html;

/* @var $this yii\web\View */
/* @var $model common\models\chat\ChatDepartment */

$this->title = 'Добавить чать отдел';
$this->params['breadcrumbs'][] = ['label' => 'Chat Departments', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="chat-department-create">
    <h1><?= Html::encode($this->title) ?></h1>

    <?= $this->render('_form', [
        'model' => $model,
    ]) ?>
</div>
