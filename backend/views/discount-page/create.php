<?php

use yii\helpers\Html;

/* @var $this yii\web\View */
/* @var $model common\models\DiscountPage */

$this->title = 'Добавить страницу скидок';
$this->params['breadcrumbs'][] = ['label' => 'Страницы скидок', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="discount-page-create">

    <h1><?= Html::encode($this->title) ?></h1>

    <?= $this->render('_form', [
        'model' => $model,
    ]) ?>

</div>
