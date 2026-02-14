<?php
/**
 * @var $this View
 * @var $model VisaBasket
 */

use common\models\BasketItem;
use common\models\VisaBasket;
use frontend\widgets\Price;
use yii\bootstrap4\Html;
use yii\bootstrap4\Modal;
use yii\web\View;

?>
<div class="cart_item">
    <div class="cart_item_header collapsed" role="tab" id="headingThree4" href="#visa-<?= $model->basketId ?>"
         data-toggle="collapse" data-parent="#accordionH" aria-expanded="false" aria-controls="collapseThree4">
        <div class="cart_item_content">
            <div class="cart_item_name">
                <i class="icons_visa"></i><span class="ml-4"><?= $model->visaModel->typeAsString ?></span>
            </div>
            <div class="cart_item_count">
                <span class="cart_count">Количество</span><span class="font-weight-bold">1</span>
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
    <div class="collapse" id="visa-<?= $model->basketId ?>" role="tabpanel" aria-labelledby="headingThree4">
        <div class="cart-body cart_vis">
            <div class="cart_vis_item">
                <ul>
                    <li>
                        <span class="d-block">ФИО</span>
                        <span class="d-block"><?= $model->visaModel->full_name ?></span>
                    </li>

                    <li>
                        <span class="d-block">Гражданин страны</span>
                        <span class="d-block"><?= $model->visaModel->nationality ?></span>
                    </li>

                    <li>
                        <span class="d-block">Дата рождения</span>
                        <span class="d-block"><?= $model->visaModel->date_of_birth ?></span>
                    </li>
                </ul>
            </div>

            <div class="cart_vis_item">
                <ul>
                    <li>
                        <span>Телефон</span>
                        <span><?= $model->visaModel->phone ?></span>
                    </li>

                    <li>
                        <span>Серия и номер паспорта</span>
                        <span><?= $model->visaModel->series_and_passport_number ?></span>
                    </li>

                    <li>
                        <span>Кем выдан</span>
                        <span><?= $model->visaModel->issued_by ?></span>
                    </li>
                </ul>
            </div>

            <div class="cart_vis_item">
                <h6>Загруженые файлы</h6>
                <?php Modal::begin([
                    'toggleButton' => ['class' => 'cart_vis_download_link', 'label' => '', 'tag' => 'a'],
                    'size' => Modal::SIZE_EXTRA_LARGE,
                ]) ?>
                <div class="row">
                    <div class="col-lg-6">
                        <div class="text-center">
                            Скан паспорта
                        </div>
                        <div class="d-flex align-items-center justify-content-center">
                            <?= Html::img($model->visaModel->passportScanUrl, ['class' => 'img-fluid rounded']) ?>
                        </div>
                    </div>
                    <div class="col-lg-6">
                        <div class="text-center">
                            Электронное фото
                        </div>
                        <div class="d-flex align-items-center justify-content-center">
                            <?= Html::img($model->visaModel->photoUrl, ['class' => 'img-fluid rounded']) ?>
                        </div>
                    </div>
                </div>
                <?php Modal::end() ?>

            </div>

        </div>
    </div>
</div>
