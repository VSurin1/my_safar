<?php
/**
 * @var $this View
 * @var $model TransferRoute
 */

use common\models\BasketItem;
use frontend\widgets\Price;
use yii\bootstrap4\Html;
use yii\web\View;
use common\models\TransferRoute;

?>
<div class="cart_item">
    <div class="cart_item_header collapsed" role="tab" id="headingThreeH" href="#transfer-<?= $model->basketId ?>"
         data-toggle="collapse" data-parent="#accordionH" aria-expanded="false" aria-controls="collapseThreeH">
        <div class="cart_item_content">
            <div class="cart_item_name">
                <i class="icons_transfer"></i><span class="ml-4">Трансфер</span>
            </div>
            <div class="cart_item_count">
                <span class="cart_count">Количество</span><span
                        class="font-weight-bold"><?= $model->numberOfVehicles ?></span>
                <!-- TODO: implement update count
                    <i class="pencil_ico"></i>
                -->
            </div>
            <div class="cart_item_price">
                <span>Сумма</span><span
                        class="cart_item_price_sum"><?= Price::widget(['price' => $model->price]) ?></span>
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
    <div class="collapse" id="transfer-<?= $model->basketId ?>" role="tabpanel" aria-labelledby="headingThreeH"
         style="">
        <div class="cart-body transfer_vis">
            <div class="transfer_vis_item">
                <ul>
                    <li>
                        <span>Пассажиры:</span>
                        <span class="transfer_vis_item_passenger">Взрослых</span><span
                                class="font-weight-bold"><?= $model->numberOfPassengers ?></span>
                    </li>
                </ul>

                <?php foreach ($model->transferBasketModels as $i => $transferBasket): ?>
                    <?php if ($i == 0): ?>
                        <div class="transfer_vis_item_content">
                            <div class="d-flex align-items-center transfer_vis_item_border ">
                                <i class="fly_ico2"></i>
                                <div class="ml-3"><span>Вокзал/</span><span>Аэропорт:</span></div>
                            </div>

                            <div class="transfer_vis_item_content_right">
                                <div class="w-50">
                                    <span class="f-cursive">Название</span>
                                    <span class="font-weight-bold"><?= $transferBasket->from ?></span>
                                </div>
                                <div class="w-25">
                                    <span class="f-cursive">Дата прилёта</span>
                                    <span class="font-weight-bold"><?= Yii::$app->formatter->asDate($transferBasket->dateTimeAsTimestamp) ?></span>
                                </div>
                                <div class="w-25">
                                    <span class="f-cursive">Время прилёта</span>
                                    <span class="font-weight-bold"><?= Yii::$app->formatter->asTime($transferBasket->dateTimeAsTimestamp) ?></span>
                                </div>
                            </div>
                        </div>
                    <?php else: ?>
                        <div class="transfer_vis_item_content">
                            <div class="d-flex align-items-center transfer_vis_item_left">
                                <span>Гостинница <?= $i ?>:</span>
                            </div>

                            <div class="transfer_vis_item_content_right">
                                <div class="w-50">
                                    <span class="f-cursive">Название</span>
                                    <span class="font-weight-bold"><?= $transferBasket->from ?></span>
                                </div>
                            </div>
                        </div>

                        <div class="transfer_vis_item_content">
                            <div class="d-flex align-items-center transfer_vis_item_border transfer_vis_item_left">
                                <span>Подача  трансфера:</span>
                            </div>

                            <div class="transfer_vis_item_content_right">
                                <div class="w-50 d-flex">
                                    <div class="w-50">
                                        <span class="f-cursive">Дата</span>
                                        <span class="font-weight-bold"><?= Yii::$app->formatter->asDate($transferBasket->dateTimeAsTimestamp) ?></span>
                                    </div>
                                    <div class="w-50">
                                        <span class="f-cursive">Время</span>
                                        <span class="font-weight-bold"><?= Yii::$app->formatter->asTime($transferBasket->dateTimeAsTimestamp) ?></span>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <?php if ($i == count($model->transferBasketModels) - 1): ?>
                            <div class="transfer_vis_item_content">
                                <div class="d-flex align-items-center">
                                    <i class="fly_ico1"></i>
                                    <div class="ml-3"><span>Вокзал/</span><span>Аэропорт:</span></div>
                                </div>

                                <div class="transfer_vis_item_content_right">
                                    <div class="w-50 d-flex">
                                        <div class="w-50">
                                            <span class="f-cursive">Название</span>
                                            <span class="font-weight-bold"><?= $transferBasket->to ?></span>
                                        </div>
                                        <div class="w-50">
                                            <span class="f-cursive">Количество</span>
                                            <span class="font-weight-bold"><?= $model->numberOfVehicles ?></span>
                                        </div>
                                    </div>
                                    <div class="w-25">
                                        <span class="f-cursive">Вид транспорта</span>
                                        <span class="font-weight-bold"><?= $model->transferTypeAsString ?></span>
                                    </div>
                                </div>
                            </div>
                        <?php endif; ?>

                    <?php endif; ?>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
</div>
