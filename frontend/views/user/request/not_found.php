<?php

use yii\web\View;
use yii\bootstrap4\Html;

/**
 * @var $this View
 */
?>

<!-- <div class="callout callout-default p-5">
    <div class="row">
        <div class="col-12">
            <img src="/img/icons/tour_not_found.png" class="m-auto d-flex">
            <h3 class="pt-5 pb-3 text-center">К сожалению, пока список пуст</h3>
        </div>
        <div class="col-12">
            <div class="m-auto text-center">
                <?= Html::a('<button type="button" class="btn btn-info pl-5 pr-5 p-2">'. Yii::t('app', 'Оформить заказ') .'</button>', ['site/index'], [
                    'class' => 'w-s',
                ]) ?>
            </div>
        </div>
    </div>
</div> -->

<div class="col-sm-12" style=" text-align: center; ">
    <h3> <?= Yii::t('app', 'Заказов не найдено') ?> </h3>
    <p class="information-box" style=" width: 30%; margin: 18px auto; "><?= Yii::t('app', 'Вы еще не заказывали туры. Нажмите на кнопку ниже, чтобы перейти к заказам') ?></p>
        <?= Html::a('<span class="icon-face-smile" style="margin-right: 5px;"></span>' . Yii::t('app', 'Перейти к заказам'), ['site/index'], [
            'class' => 'btn btn-success btn-lg',
            'style' => 'display: inline-flex; align-items: center;',
        ]) ?>

</div>