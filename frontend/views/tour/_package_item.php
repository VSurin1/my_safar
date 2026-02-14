<?php

use common\models\TourBasket;
use common\models\TransferType;
use yii\web\View;
use frontend\models\form\TourForm;
use common\models\Package;
use frontend\widgets\BuyButton;

/**
 * @var $this View
 * @var $model TourBasket
 * @var $modelTourForm TourForm
 */

$package = (new Package())->getPackage($modelTourForm->package);
?>

<?php foreach ($model->tours as $key => $tour): ?>
    <div class="results-list-item">
        <div class="results-wrapper-list-item package_items">
            <div class="package_items__date">
                <p class="tour-table-label">Заезд</p>
                <?= Yii::$app->formatter->asDate($tour->start_date, 'php:d.m.y') ?>
                <?= Yii::$app->formatter->asDate($tour->start_time, 'php:H:i') ?>
                <img src="/img/items-pages-icons/icon-19.png">
            </div>
            <div class="package_items__tour">
                <p class="tour-table-label">Тур</p>
                <?= $tour->tourCore->title ?>
                <p class="package_items__link" data-key="<?= $tour->id ?>">&nbsp;Смотреть тур&nbsp;</p>
            </div>
            <div class="package_items__night">
                <p class="tour-table-label">Ночей</p>
                <?= $tour->tourCore->number_of_nights ?>
            </div>
            <div class="package_items__package">
                <p class="tour-table-label">Пакет</p>
                <?= $package->name ?>
            </div>
            <div class="package_items__accommodation">
                <p class="tour-table-label">Размещение</p>
                <div class="accommodation"><?= $modelTourForm->typesRoomNameX ?></div>
            </div>
            <div class="package_items__food">
                <p class="tour-table-label">Питание</p>
                <?= $package->nutrition ?>
            </div>
            <div class="package_items__price">
                <p class="tour-table-label">Цена</p>
                <span><?= $modelTourForm->priceFormat ?></span>
                <?php if ($modelTourForm->price < $modelTourForm->originPrice ) { ?>
                    <span class="sale"><?= $modelTourForm->originPriceFormat ?></span>
                <?php } ?>
            </div>
            <div class="package_items__transfer">
                <p class="tour-table-label">Транспорт</p>
                <?= TransferType::getArrayForDropdown()[$modelTourForm->transfer_type] ?>
            </div>

            <?php if (current($model->tours)->number_of_seats >= ($modelTourForm->number_of_adults + $modelTourForm->number_of_children)) { ?>
                <?= BuyButton::widget([
                    'basketItem' => $model,
                    'link' => true,
                ]) ?>
            <?php } else { ?>
                <p style="color: red; text-align: center">На эту дату осталось <br> <?= current($model->tours)->number_of_seats ?> мест </p>
            <?php } ?>

            <?php if (!Yii::$app->user->isGuest && Yii::$app->user->identity->isAgent()) { ?>
                <div style="position: absolute; right: 21px; top: 62px; font-weight: 600; color: #00a156; font-style: italic;">
                    Ваш доход <?= $package->getAgentEarnFormat($modelTourForm->price) ?>
                </div>
            <?php } ?>
        </div>

        <?php if ($model->hotelBasketModels) { ?>
            <?= $this->render('hotel', ['hotelBasketModels' => $model->hotelBasketModels]) ?>
        <?php } ?>
    </div>



    <div class="tour-popup tour-popup__hide tour-popup-<?= $tour->id ?>">
        <div class="popup">
            <p class="popup__close" data-key="<?= $tour->id ?>"><img src="/img/icons/close.svg" alt="close"></p>
            <div class="popup__name"><img src="/img/icons/name.svg" alt="name"><?= $tour->tourCore->title ?> - <span>Пакет <?= (new Package())->getPackage($modelTourForm->package)->name ?></span></div>
            <div class="popup__data"><?= Yii::$app->formatter->asDate($tour->start_date, 'php:d.m.y') ?></div>
            <div class="popup__box">
                <div class="popup__content">
                    <div class="popup__title"><img src="/img/icons/description.svg" alt="description">
                        Описание
                    </div>
                    <div class="popup__description">
                        <?= (new Package())->getPackage($modelTourForm->package)->desc ?>
                    </div>

                    <div class="popup__button">
                        <?php if (current($model->tours)->number_of_seats >= ($modelTourForm->number_of_adults + $modelTourForm->number_of_children)) { ?>
                            <?= BuyButton::widget([
                                'basketItem' => $model,
                                'link' => true,
                            ]) ?>
                        <?php } ?>
                    </div>
                </div>
                <div class="popup__info">
                    <ul class="popup__items">
                        <li><img src="/img/icons/clock.svg" alt="clock">Заезд
                            <span><?= Yii::$app->formatter->asDate($tour->start_date, 'php:d.m.y') ?></span>
                        </li>
                        <li><img src="/img/icons/per.svg" alt="per">Перелёт
                            <span><?= (new Package())->getPackage($modelTourForm->package)->flight ?></span>
                        </li>
                        <li><img src="/img/icons/tyr.svg" alt="tyr">Компания
                            <span><?= $tour->tourCore->title ?></span>
                        </li>
                        <li><img src="/img/icons/gost.svg" alt="gost">Пакет
                            <span><?= (new Package())->getPackage($modelTourForm->package)->name ?></span>
                        </li>
                        <li><img src="/img/icons/night.svg" alt="night">Ночей
                            <span><?= $tour->tourCore->number_of_nights ?></span>
                        </li>
                        <li><img src="/img/icons/pit.svg" alt="pit">Питание
                            <span><?= (new Package())->getPackage($modelTourForm->package)->nutrition ?></span>
                        </li>
                        <li>
                            <img src="/img/icons/raz.svg" alt="raz">Размещение
                            <span><?= $modelTourForm->typesRoomNameX ?></span>
                        </li>
                        <li>
                            <img src="/img/icons/car.svg" alt="car">Трансфер
                            <span><?= TransferType::getArrayForDropdown()[$modelTourForm->transfer_type] ?></span>
                        </li>
                        <li>
                            <img src="/img/icons/price.svg" alt="price">Цена
                            <?php if ($modelTourForm->price < $modelTourForm->originPrice ) { ?>
                                <span class="price"><?= $modelTourForm->priceFormat ?></span>
                            <?php } else { ?>
                                <span class="price"><?= $modelTourForm->originPriceFormat ?></span>
                            <?php } ?>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
<?php endforeach; ?>

<div class="wrapper_blur tour-popup__hide"></div>
