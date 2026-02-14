<?php
/* @var $this \yii\web\View */

use yii\bootstrap4\Html;

/* @var $model \common\models\DiscountPage */
?>
<div class="stocks-list-item">
    <div class="stocks-list-item__icon">
        <img src="/img/stocks-icon.png" alt="Stock">
    </div>
    <div class="stocks-list-item__info">
        <h5 class="stocks-list-item__date">
            <?= date('d/m/Y', strtotime($model->date)) ?>
        </h5>
        <h3 class="stocks-list-item__title">
            <?= $model->title ?>
        </h3>
        <?= Html::a('Подробнее', ['promotion/view', 'id' => $model->id], ['class' => 'stocks-list-item__link']) ?>
    </div>
</div>
