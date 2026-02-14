<?php

use common\models\BasketItem;
use common\models\Package;
use common\models\TourBasket;
use yii\bootstrap4\Html;
use yii\web\View;

/**
 * @var $this View
 * @var $model TourBasket
 */
?>

<div class="cart_item">

    <div class="cart_item_header collapsed" role="tab" id="headingTwo6" href="#tour-<?= $model->basketId ?>"
         data-toggle="collapse" data-parent="#accordionH" aria-expanded="true" aria-controls="collapseTwo6">
        <div class="cart_item_content">
            <div class="cart_item_name">
                <i class="icons_withe_fight"></i>
                <span class="ml-4"><?= $model->tourModel->tourCore->title ?></span>
            </div>
            <div class="cart_item_count">
                <span class="cart_count">Количество</span><span class="font-weight-bold"><?= $model->quantity ?></span>
                <!-- TODO: implement update count
                    <i class="pencil_ico"></i>
                -->
            </div>
            <div class="cart_item_price">
                <span>Сумма</span>
                <?php
                    $modelPackage = Package::find()->where(['id' => $model->package])->one();

                    $sum = $model->number_of_adults * $modelPackage->price_adult;
                    $sum += $model->number_of_children * $modelPackage->price_child;
                    $sum += $model->number_of_baby * $modelPackage->price_baby;
                ?>
                <span class="cart_item_price_sum"><?= Yii::$app->formatter->asCurrency($sum, 'USD') ?></span>
            </div>
            <?php if ($model->type != BasketItem::TYPE_ORDER): ?>
                <div class="cart_item_delete">
                    <?= Html::a('<span>Удалить</span><i class="del_ico"></i>', ['basket/delete', 'id' => $model->basketId], [
                        'data-confirm' => 'Вы уверены что хотите удалить эту позицию?',
                        'data-method' => 'post',
                        'class' => 'w-s',
                    ]) ?>
                </div>
            <?php endif; ?>
        </div>
    </div>


</div>
