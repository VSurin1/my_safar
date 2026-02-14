<?php

use common\models\Discount;
use yii\helpers\Html;

/* @var $this yii\web\View */
/* @var $model common\models\Discount */

$discountClasses = Discount::getClasses();
$title = $discountClasses[$model->class] . ' (' . $model->start_date . ' - ' . $model->end_date . ')';

$this->title = 'Редактирование скидки: ' . $title;
$this->params['breadcrumbs'][] = ['label' => 'Скидки', 'url' => ['index']];
$this->params['breadcrumbs'][] = ['label' => $title, 'url' => ['view', 'id' => $model->id]];
$this->params['breadcrumbs'][] = 'Редактировать';
?>
<div class="discount-update">

    <h1><?= Html::encode($this->title) ?></h1>

    <?= $this->render('_form', [
        'model' => $model,
    ]) ?>

</div>
