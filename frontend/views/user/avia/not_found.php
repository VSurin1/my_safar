<?php

use yii\web\View;
use yii\bootstrap4\Html;

/**
 * @var $this View
 */
?>

<div class="col-sm-12" style=" text-align: center; ">
    <h3> <?= Yii::t('app', 'Заказов не найдено') ?></h3>
    <p class="information-box" style=" width: 30%; margin: 18px auto; "><?= Yii::t('app', 'Вы еще не заказывали авиабилетов. Нажмите на кнопку ниже, чтобы перейти к заказам') ?></p>
    <?= Html::a('<span class="icon-face-smile" style="margin-right: 5px;"></span>'. Yii::t('app', 'Перейти к заказам'), ['site/index'], [
        'class' => 'btn btn-success btn-lg',
        'style' => 'display: inline-flex; align-items: center;',
    ]) ?>
</div>