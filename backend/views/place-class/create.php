<?php

use yii\helpers\Html;

/* @var $this yii\web\View */
/* @var $model common\models\PlaceClass */

$this->title = 'Добавить класс';
$this->params['breadcrumbs'][] = ['label' => 'Классы', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="place-class-create">

    <h1><?= Html::encode($this->title) ?></h1>

    <?= $this->render('_form', [
        'model' => $model,
    ]) ?>

</div>
