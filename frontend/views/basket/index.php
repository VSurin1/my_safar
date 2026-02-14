<?php

use common\models\Country;
use common\models\modules\ModulesState;
use common\models\tour\TourCoreServices;
use yii\bootstrap4\BootstrapPluginAsset;
use yii\helpers\ArrayHelper;
use yii\web\View;
use common\models\Order;
use frontend\models\Basket as BasketModel;
use \common\models\OrderTourist;
use kartik\form\ActiveForm;
use common\models\OrderCustomer;
use common\models\OrderNote;
use common\models\LoginForm;
use kartik\select2\Select2;
use frontend\widgets\CustomPhoneInput;
use common\models\service\AdditionalService;
use common\helpers\tour\TourPriceHelper;
use frontend\helpers\AdminPermission;

/* @var $this View */
/* @var $basket BasketModel[] */
/* @var $model Order */
/* @var $modelOrderTourists OrderTourist[] */
/* @var $modelOrderCustomer OrderCustomer */
/* @var $modelOrderNote OrderNote */
/* @var $loginForm LoginForm */
/* @var $modelAdditional AdditionalService */

BootstrapPluginAsset::register($this);

$this->registerCssFile('@web/css/basket/basket-style.css');
$this->registerJsFile('@web/js/basket/script.js');

$this->title = Yii::t('app', 'Заказ тура - Safar Travel');

array_sum(ArrayHelper::getColumn($basket, 'data.price'));

$tourPriceHelper = new TourPriceHelper(current($basket)->data->tourModel, [
    'countAdults' => current($basket)->data->number_of_adults ?? 0,
    'countChildren' => current($basket)->data->number_of_children ?? 0,
    'countBaby' => current($basket)->data->number_of_baby ?? 0,
    'idRoomTypePlacement' => current($basket)->data->types_room ?? 0,
    'visaId' => current($basket)->data->tour_visa_id ?? 1,
    'foodId' => current($basket)->data->tour_food_id ?? 1,
]);
$moduleStateAdditionalServices = ModulesState::getState(7);


$sortedCountries = Country::getSortedCountries();
?>
<?php if (count($basket) < 1): ?>
    <section class="main_section inner-page-wrapper">
        <div class="text-center"><?= Yii::t('app', 'Корзина пуста') ?></div>
    </section>
<?php else: ?>
<div class="bascket">
    <a href="javascript:history.back();" class="bascket__arrow-back">
<svg version="1.1" id="Layer_1" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" x="0px" y="0px"
	 viewBox="0 0 330 330" style="enable-background:new 0 0 330 330;" xml:space="preserve">
<path id="XMLID_224_" d="M325.606,229.393l-150.004-150C172.79,76.58,168.974,75,164.996,75c-3.979,0-7.794,1.581-10.607,4.394
	l-149.996,150c-5.858,5.858-5.858,15.355,0,21.213c5.857,5.857,15.355,5.858,21.213,0l139.39-139.393l139.397,139.393
	C307.322,253.536,311.161,255,315,255c3.839,0,7.678-1.464,10.607-4.394C331.464,244.748,331.464,235.251,325.606,229.393z"/>
<g>
</g>
<g>
</g>
<g>
</g>
<g>
</g>
<g>
</g>
<g>
</g>
<g>
</g>
<g>
</g>
<g>
</g>
<g>
</g>
<g>
</g>
<g>
</g>
<g>
</g>
<g>
</g>
<g>
</g>
</svg>
<?= Yii::t('app', 'Назад') ?></a>
    <div class="basket__cart-body">
        <div class="basket__box hide-basket">
            <div class="basket__title">
                <?= Yii::t('app', 'Ваш заказ') ?>:
            </div>
            <div class="basket__close">
                <svg width="800px" height="800px" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path d="M20.7457 3.32851C20.3552 2.93798 19.722 2.93798 19.3315 3.32851L12.0371 10.6229L4.74275 3.32851C4.35223 2.93798 3.71906 2.93798 3.32854 3.32851C2.93801 3.71903 2.93801 4.3522 3.32854 4.74272L10.6229 12.0371L3.32856 19.3314C2.93803 19.722 2.93803 20.3551 3.32856 20.7457C3.71908 21.1362 4.35225 21.1362 4.74277 20.7457L12.0371 13.4513L19.3315 20.7457C19.722 21.1362 20.3552 21.1362 20.7457 20.7457C21.1362 20.3551 21.1362 19.722 20.7457 19.3315L13.4513 12.0371L20.7457 4.74272C21.1362 4.3522 21.1362 3.71903 20.7457 3.32851Z"
                          fill="#0F0F0F"/>
                </svg>
            </div>
            <div class="basket__order">
                <div class="order">
                    <div class="order__union_box">
                        <div class="order__union">
                            <div class="order__union_title">
                                <?= current($basket)->data->tourModel->tourCore->title ?>
                            </div>
                            <div class="order__union_price">
                                $<?= $tourPriceHelper->calculateSalePrice() ?>
                            </div>
                            <div class="order__union_count">
                                1
                            </div>
                        </div>
                    </div>
                    <div class="order__box">
                        <div class="order__box_block">
                            <div class="order__img">
                                <svg width="800px" height="800px" viewBox="0 0 24 24" fill="none"
                                     xmlns="http://www.w3.org/2000/svg"
                                     style="width: 55px;height: 55px;margin-right: 10px;">
                                    <path d="M20 10L18.5145 17.4276C18.3312 18.3439 18.2396 18.8021 18.0004 19.1448C17.7894 19.447 17.499 19.685 17.1613 19.8326C16.7783 20 16.3111 20 15.3766 20H8.62337C7.6889 20 7.22166 20 6.83869 19.8326C6.50097 19.685 6.2106 19.447 5.99964 19.1448C5.76041 18.8021 5.66878 18.3439 5.48551 17.4276L4 10M20 10H18M20 10H21M4 10H3M4 10H6M6 10H18M6 10L9 4M18 10L15 4M9 13V16M12 13V16M15 13V16"
                                          stroke="#000000" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                                          style=" stroke: rgb(96 96 96); "></path>
                                </svg>
                            </div>
                        </div>
                        <div class="order__box_block">
                            <div class="order__prices">
                                <div class="order__price" data-price="<?= $tourPriceHelper->calculateSalePrice() ?>">
                                    $<?= $tourPriceHelper->calculateSalePrice() ?>
                                </div>
                                <div class="order__price_agent" data-price="<?= $tourPriceHelper->calculatePriceForAgent() ?>">
                                    $<?= $tourPriceHelper->calculatePriceForAgent() ?>
                                </div>
                            </div>
                            <?php if (!Yii::$app->user->isGuest && Yii::$app->user->identity->isAgent() && AdminPermission::adminHasAnyPermission(['backend-manage-maximum-subscription', 'backend-manage-unique-subscription'])) { ?>
                                <a href="#" class="order__agent"><?= Yii::t('app', 'Цена для агента') ?></a>
                                <a href="#" class="order__agent_close"><?= Yii::t('app', 'Скрыть цену для агента') ?></a>
                            <?php } elseif (!Yii::$app->user->isGuest && Yii::$app->user->identity->isSubAgent() && AdminPermission::adminHasAnyPermission(['backend-manage-maximum-subscription', 'backend-manage-unique-subscription'])) { ?>
                                <a href="#" class="order__agent"><?= Yii::t('app', 'Цена для агента') ?></a>
                                <a href="#" class="order__agent_close"><?= Yii::t('app', 'Скрыть цену для агента') ?></a>
                            <?php } ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="basket__open">
        <span><?= Yii::t('app', 'Ваш заказ') ?>
            <svg width="800px" height="800px" viewBox="0 0 24 24" fill="none"
                 xmlns="http://www.w3.org/2000/svg">
            <path opacity="0.5"
                  d="M10 2C9.0335 2 8.25 2.7835 8.25 3.75C8.25 4.7165 9.0335 5.5 10 5.5H14C14.9665 5.5 15.75 4.7165 15.75 3.75C15.75 2.7835 14.9665 2 14 2H10Z"
                  fill="#1C274C"/>
            <path opacity="0.5"
                  d="M3.86327 16.2052C3.00532 12.7734 2.57635 11.0575 3.47718 9.90376C4.37801 8.75 6.14672 8.75 9.68413 8.75H14.3148C17.8522 8.75 19.6209 8.75 20.5218 9.90376C21.4226 11.0575 20.9936 12.7734 20.1357 16.2052C19.59 18.3879 19.3172 19.4792 18.5034 20.1146C17.6896 20.75 16.5647 20.75 14.3148 20.75H9.68413C7.43427 20.75 6.30935 20.75 5.49556 20.1146C4.68178 19.4792 4.40894 18.3879 3.86327 16.2052Z"
                  fill="#1C274C"/>
            <path d="M15.5805 4.5023C15.6892 4.2744 15.75 4.01931 15.75 3.75C15.75 3.48195 15.6897 3.22797 15.582 3.00089C16.2655 3.00585 16.7983 3.03723 17.2738 3.22309C17.842 3.44516 18.3362 3.82266 18.6999 4.31242C19.0669 4.8065 19.2391 5.43979 19.4762 6.31144L19.5226 6.48181L20.0353 9.44479C19.6266 9.16286 19.0996 8.99533 18.418 8.89578L18.0567 6.80776C17.7729 5.76805 17.6699 5.44132 17.4957 5.20674C17.2999 4.94302 17.0337 4.73975 16.7278 4.62018C16.508 4.53427 16.2424 4.50899 15.5805 4.5023Z"
                  fill="#1C274C"/>
            <path d="M8.41799 3.00089C8.31027 3.22797 8.25 3.48195 8.25 3.75C8.25 4.01931 8.31083 4.27441 8.41951 4.50231C7.75766 4.509 7.49208 4.53427 7.27227 4.62018C6.96633 4.73975 6.70021 4.94302 6.50436 5.20674C6.33015 5.44132 6.22715 5.76805 5.94337 6.80776L5.58207 8.89569C4.90053 8.99518 4.37353 9.1626 3.96484 9.44433L4.47748 6.48181L4.52387 6.31145C4.76095 5.4398 4.9332 4.8065 5.30013 4.31242C5.66384 3.82266 6.15806 3.44516 6.72624 3.22309C7.20177 3.03724 7.73449 3.00586 8.41799 3.00089Z"
                  fill="#1C274C"/>
            <path d="M8.75 12.75C8.75 12.3358 8.41421 12 8 12C7.58579 12 7.25 12.3358 7.25 12.75V16.75C7.25 17.1642 7.58579 17.5 8 17.5C8.41421 17.5 8.75 17.1642 8.75 16.75V12.75Z"
                  fill="#1C274C"/>
            <path d="M16 12C16.4142 12 16.75 12.3358 16.75 12.75V16.75C16.75 17.1642 16.4142 17.5 16 17.5C15.5858 17.5 15.25 17.1642 15.25 16.75V12.75C15.25 12.3358 15.5858 12 16 12Z"
                  fill="#1C274C"/>
            <path d="M12.75 12.75C12.75 12.3358 12.4142 12 12 12C11.5858 12 11.25 12.3358 11.25 12.75V16.75C11.25 17.1642 11.5858 17.5 12 17.5C12.4142 17.5 12.75 17.1642 12.75 16.75V12.75Z"
                  fill="#1C274C"/>
        </svg></span>
            <a href="#" class="basket__open_btn"><?= Yii::t('app', 'Открыть корзину') ?></a>
            <?php if (!Yii::$app->user->isGuest && Yii::$app->user->identity->isAgent() && AdminPermission::adminHasAnyPermission(['backend-manage-maximum-subscription', 'backend-manage-unique-subscription'])) { ?>
                <a href="#" class="basket__agent"><?= Yii::t('app', 'Цена для агента') ?></a>
            <?php } elseif (!Yii::$app->user->isGuest && Yii::$app->user->identity->isSubAgent() && AdminPermission::adminHasAnyPermission(['backend-manage-maximum-subscription', 'backend-manage-unique-subscription'])) { ?>
                <a href="#" class="basket__agent"><?= Yii::t('app', 'Цена для агента') ?></a>
            <?php } ?>
            <div class="basket__close">
                <svg width="800px" height="800px" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path d="M20.7457 3.32851C20.3552 2.93798 19.722 2.93798 19.3315 3.32851L12.0371 10.6229L4.74275 3.32851C4.35223 2.93798 3.71906 2.93798 3.32854 3.32851C2.93801 3.71903 2.93801 4.3522 3.32854 4.74272L10.6229 12.0371L3.32856 19.3314C2.93803 19.722 2.93803 20.3551 3.32856 20.7457C3.71908 21.1362 4.35225 21.1362 4.74277 20.7457L12.0371 13.4513L19.3315 20.7457C19.722 21.1362 20.3552 21.1362 20.7457 20.7457C21.1362 20.3551 21.1362 19.722 20.7457 19.3315L13.4513 12.0371L20.7457 4.74272C21.1362 4.3522 21.1362 3.71903 20.7457 3.32851Z"
                          fill="#0F0F0F"></path>
                </svg>
            </div>
            <div class="basket__price">
                $<?= $tourPriceHelper->calculateSalePrice() ?>
            </div>
            <div class="agent__price">
                $<?= $tourPriceHelper->calculatePriceForAgent() ?>
            </div>
        </div>
    </div>
    <p class="order__date-tour" style="display: none">
        <svg width="16" height="15" viewBox="0 0 16 15" fill="none"
             xmlns="http://www.w3.org/2000/svg">
            <path fill-rule="evenodd" clip-rule="evenodd"
                  d="M2.37037 2.5H8.29631C8.95087 2.5 9.4815 1.94035 9.4815 1.25C9.4815 0.55965 8.95087 0 8.29631 0H2.37037C1.06125 0 0 1.11929 0 2.5V12.5C0 13.8807 1.06125 15 2.37037 15H11.8519C13.161 15 14.2222 13.8807 14.2222 12.5V10C14.2222 9.30964 13.6916 8.75 13.0371 8.75C12.3825 8.75 11.8519 9.30964 11.8519 10V12.5H2.37037V2.5ZM15.6529 0.366113C15.1901 -0.122037 14.4396 -0.122037 13.9768 0.366113L7.70372 6.98224L6.76399 5.99111C6.30114 5.50296 5.55073 5.50296 5.08788 5.99111C4.62504 6.47928 4.62504 7.27073 5.08788 7.75889L6.86566 9.63389C7.08793 9.8683 7.38938 10 7.70372 10C8.01805 10 8.31951 9.8683 8.54178 9.63389L15.6529 2.13389C16.1157 1.64572 16.1157 0.854275 15.6529 0.366113Z"
                  fill="#EE1D23" />
        </svg>
        <?= Yii::t('app', 'Заезд') ?> - <?= current($basket)->data->start_date ?>
        <?php list($startTimeHours, $startTimeMinutes) = explode(":", current($basket)->data->tourModel->start_time); ?>
        <?= $startTimeHours.':'.$startTimeMinutes ; ?>
    </p>
    <div class="container">
        <div class="main__basket-body">
            <div class="main__basket-breadcrumbs">
                <span><a href="/"><?= Yii::t('app', 'Главная') ?></a></span> | <span><a href="javascript:history.back();"><?= Yii::t('app', 'Страница туров') ?></a></span> | <span><?= Yii::t('app', 'Оформление тура') ?></span>
            </div>
            <div class="main__basket-title">
                <h1><?= Yii::t('app', 'Оформление тура') ?></h1>
            </div>
            <?php if (current($basket)->data->tourModel->tourCore->order_desc) { ?>
                <div class="main__basket-desc-container">
                    <div class="main__basket-title-desc">
                        <?= Yii::t('app', 'Описание') ?>
                    </div>
                    <div class="main__basket-desc-body">
                        <?php if (!empty(current($basket)->data->tourModel->guide_name)) { ?>
                            <div class="main__basket-tour-guide">
                                <?= Yii::t('app', 'Гид группы') ?>: <?= current($basket)->data->tourModel->guide_name ?>
                            </div>
                        <?php } ?>
                        <div class="main__basket-desc">
                            <?= current($basket)->data->tourModel->tourCore->order_desc ?>
                        </div>
                        <?php if(!empty(current($basket)->data->tourModel->tourCore->tourCoreMark)) { ?>
                            <div class="main__basket-marks">
                                <?php foreach (current($basket)->data->tourModel->tourCore->tourCoreMark as $item) { ?>
                                    <div class="mark-item">
                                        <svg width="19" height="19" viewBox="0 0 19 19" fill="none" xmlns="http://www.w3.org/2000/svg">
                                            <g clip-path="url(#clip0_26_133)">
                                                <path d="M9.39998 4.70001C11.985 4.70001 14.1 6.81501 14.1 9.40001C14.1 11.985 11.985 14.1 9.39998 14.1C6.81498 14.1 4.69998 11.985 4.69998 9.40001C4.69998 6.81501 6.81498 4.70001 9.39998 4.70001Z" fill="#444444"/>
                                                <path d="M9.39999 1.175C4.81749 1.175 1.17499 4.8175 1.17499 9.4C1.17499 13.9825 4.81749 17.625 9.39999 17.625C13.9825 17.625 17.625 13.9825 17.625 9.4C17.625 4.8175 13.9825 1.175 9.39999 1.175ZM9.39999 0C14.57 0 18.8 4.23 18.8 9.4C18.8 14.57 14.57 18.8 9.39999 18.8C4.22999 18.8 -1.14441e-05 14.57 -1.14441e-05 9.4C-1.14441e-05 4.23 4.22999 0 9.39999 0Z" fill="#444444"/>
                                            </g>
                                            <defs>
                                                <clipPath id="clip0_26_133">
                                                    <rect width="18.8" height="18.8" fill="white" transform="matrix(-1 0 0 1 18.8 0)"/>
                                                </clipPath>
                                            </defs>
                                        </svg>
                                        <div class="mark-title">
                                            <?= $item->title ?>
                                        </div>
                                    </div>
                                <?php } ?>
                            </div>
                        <?php } ?>
                        <?php if (current($basket)->data->tourModel->tourCore->order_notation) { ?>
                            <div class="main__basket-notation">
                                <?= current($basket)->data->tourModel->tourCore->order_notation ?>
                            </div>
                        <?php } ?>
                    </div>
                </div>
            <?php } ?>
            <?php if (!empty(current($basket)->data->tourModel->tourCore->tourHotels)) { ?>
                <div class="main__basket-living-body">
                    <div class="main__basket-living-title">
                        <?= Yii::t('app', 'Проживание') ?>
                    </div>
                    <div class="main__basket-living-table">
                        <table>
                            <thead>
                            <tr>
                                <th scope="col"><?= Yii::t('app', 'Гостиница') ?></th>
                                <th scope="col"><?= Yii::t('app', 'Город') ?></th>
                                <th scope="col"><?= Yii::t('app', 'Номер') ?></th>
                                <th scope="col"><?= Yii::t('app', 'Размещение') ?></th>
                                <th scope="col"><?= Yii::t('app', 'Питание') ?></th>
                                <th scope="col"><?= Yii::t('app', 'Период проживания') ?></th>
                                <th scope="col"><?= Yii::t('app', 'Пометка') ?></th>
                            </tr>
                            </thead>
                            <tbody>
                            <?php
                                $preferredCityName = 'Медина';
                                $numberOfNights = current($basket)->data->tourModel->tourCore->number_of_nights;

                                $tourHotels = current($basket)->data->tourModel->tourCore->tourHotels;

                                usort($tourHotels, function ($firstCity, $secondCity) use ($preferredCityName) {
                                    $firstPriorityCity = ($firstCity->hotel->city->title == $preferredCityName) ? 0 : 1;
                                    $secondPriorityCity = ($secondCity->hotel->city->title == $preferredCityName) ? 0 : 1;

                                    return $firstPriorityCity - $secondPriorityCity;
                                });

                                $firstPriorityCity = false;
                                $hotelLastDate = null;
                                $key = 0;
                                foreach ($tourHotels as $tourHotel) { ?>
                                    <?php $modelRoomTypePlacement = \common\models\RoomTypePlacement::getRoomTypePlacement((int)current($basket)->data->types_room); ?>

                                    <tr>
                                        <td data-label="Гостиница"><?= $tourHotel->hotel->title ?></td>
                                        <td data-label="Город"><?= $tourHotel->hotel->city->title ?></td>
                                        <td data-label="Номер">
                                            <?= \common\models\RoomTypePlacement::getTypeRoom($modelRoomTypePlacement ? $modelRoomTypePlacement->name : "") ?>
                                        </td>
                                        <td data-label="Размещение">
                                            <?= (int)current($basket)->data->types_room . ' ' . Yii::t('app', 'местное') ?>
                                        </td>
                                        <td data-label="Питание"><?= current($basket)->data->tourModel->getFoodArrayForDropdown(current($basket)->data->tour_food_id) ?></td>
                                        <td data-label="Период проживания">
                                            <?php if ($key == 0) { ?>
                                                <?= current($basket)->data->tourModel->getRangeDaysMedina() ?>
                                            <?php } else { ?>
                                                <?= current($basket)->data->tourModel->getRangeDaysMecca() ?>
                                            <?php } ?>
                                        </td>
                                        <td data-label="Пометка"><?= current($basket)->data->tourModel->tourAccommodation[$key]->note ?></td>
                                    </tr>

                                    <?php $key++; ?>
                                <?php } ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            <?php } ?>
            <?php if (!empty(current($basket)->data->tourModel->tourAirline) && !current($basket)->data->tourModel->tourCore->is_flight == 0) { ?>
                <?php if (current($basket)->data->tourModel->bus == 1) { ?>
                    <div class="main__basket-flight-body">
                        <div class="main__basket-flight-title">
                            <?= Yii::t('app', 'Переезд') ?>
                        </div>
                        <div class="main__basket-flight-table">
                            <table>
                                <thead>
                                <tr>
                                    <th scope="col" rowspan="2"></th>
                                    <th scope="col" rowspan="2"><?= Yii::t('app', 'Время пути') ?></th>
                                    <th scope="col" colspan="2" class="flight__table-column right-border"><?= Yii::t('app', 'Город') ?></th>
                                    <th scope="col" colspan="2" class="flight__table-column right-border"><?= Yii::t('app', 'Время') ?></th>
                                </tr>
                                <tr>
                                    <th><?= Yii::t('app', 'Выезда') ?></th>
                                    <th class="right-border"><?= Yii::t('app', 'Приезда') ?></th>
                                    <th><?= Yii::t('app', 'Выезда') ?></th>
                                    <th class="right-border"><?= Yii::t('app', 'Приезда') ?></th>
                                </tr>
                                </thead>
                                <tbody>
                                <?php foreach (current($basket)->data->tourModel->tourAirline as $key => $tourAirline) { ?>
                                    <tr>
                                        <td data-label="Рейс">
                                            <?php if ($key == 0) { ?>
                                                <span class="span-bus">
                                                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                        <path fill-rule="evenodd" clip-rule="evenodd"
                                                              d="M12 2C8.22876 2 6.34315 2 5.17157 3.17157C4.10848 4.23467 4.01004 5.8857 4.00093 9H3C2.44772 9 2 9.44772 2 10V11C2 11.3148 2.14819 11.6111 2.4 11.8L4 13C4.00911 16.1143 4.10848 17.7653 5.17157 18.8284C5.41375 19.0706 5.68645 19.2627 6 19.4151V20.9999C6 21.5522 6.44772 21.9999 7 21.9999H8.5C9.05228 21.9999 9.5 21.5522 9.5 20.9999V19.9815C10.2271 20 11.0542 20 12 20C12.9458 20 13.7729 20 14.5 19.9815V20.9999C14.5 21.5522 14.9477 21.9999 15.5 21.9999H17C17.5523 21.9999 18 21.5522 18 20.9999V19.4151C18.3136 19.2627 18.5862 19.0706 18.8284 18.8284C19.8915 17.7653 19.9909 16.1143 20 13L21.6 11.8C21.8518 11.6111 22 11.3148 22 11V10C22 9.44772 21.5523 9 21 9H19.9991C19.99 5.8857 19.8915 4.23467 18.8284 3.17157C17.6569 2 15.7712 2 12 2ZM5.5 9.5C5.5 10.9142 5.5 11.6213 5.93934 12.0607C6.37868 12.5 7.08579 12.5 8.5 12.5H12H15.5C16.9142 12.5 17.6213 12.5 18.0607 12.0607C18.5 11.6213 18.5 10.9142 18.5 9.5V7C18.5 5.58579 18.5 4.87868 18.0607 4.43934C17.6213 4 16.9142 4 15.5 4H12H8.5C7.08579 4 6.37868 4 5.93934 4.43934C5.5 4.87868 5.5 5.58579 5.5 7V9.5ZM6.25 16C6.25 15.5858 6.58579 15.25 7 15.25H8.5C8.91421 15.25 9.25 15.5858 9.25 16C9.25 16.4142 8.91421 16.75 8.5 16.75H7C6.58579 16.75 6.25 16.4142 6.25 16ZM17.75 16C17.75 15.5858 17.4142 15.25 17 15.25H15.5C15.0858 15.25 14.75 15.5858 14.75 16C14.75 16.4142 15.0858 16.75 15.5 16.75H17C17.4142 16.75 17.75 16.4142 17.75 16Z"
                                                              fill="var(--svg-color)"/>
                                                    </svg>
                                                </span>
                                            <?php } else { ?>
                                                <span class="span-bus">
                                                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                        <path fill-rule="evenodd" clip-rule="evenodd"
                                                              d="M12 2C8.22876 2 6.34315 2 5.17157 3.17157C4.10848 4.23467 4.01004 5.8857 4.00093 9H3C2.44772 9 2 9.44772 2 10V11C2 11.3148 2.14819 11.6111 2.4 11.8L4 13C4.00911 16.1143 4.10848 17.7653 5.17157 18.8284C5.41375 19.0706 5.68645 19.2627 6 19.4151V20.9999C6 21.5522 6.44772 21.9999 7 21.9999H8.5C9.05228 21.9999 9.5 21.5522 9.5 20.9999V19.9815C10.2271 20 11.0542 20 12 20C12.9458 20 13.7729 20 14.5 19.9815V20.9999C14.5 21.5522 14.9477 21.9999 15.5 21.9999H17C17.5523 21.9999 18 21.5522 18 20.9999V19.4151C18.3136 19.2627 18.5862 19.0706 18.8284 18.8284C19.8915 17.7653 19.9909 16.1143 20 13L21.6 11.8C21.8518 11.6111 22 11.3148 22 11V10C22 9.44772 21.5523 9 21 9H19.9991C19.99 5.8857 19.8915 4.23467 18.8284 3.17157C17.6569 2 15.7712 2 12 2ZM5.5 9.5C5.5 10.9142 5.5 11.6213 5.93934 12.0607C6.37868 12.5 7.08579 12.5 8.5 12.5H12H15.5C16.9142 12.5 17.6213 12.5 18.0607 12.0607C18.5 11.6213 18.5 10.9142 18.5 9.5V7C18.5 5.58579 18.5 4.87868 18.0607 4.43934C17.6213 4 16.9142 4 15.5 4H12H8.5C7.08579 4 6.37868 4 5.93934 4.43934C5.5 4.87868 5.5 5.58579 5.5 7V9.5ZM6.25 16C6.25 15.5858 6.58579 15.25 7 15.25H8.5C8.91421 15.25 9.25 15.5858 9.25 16C9.25 16.4142 8.91421 16.75 8.5 16.75H7C6.58579 16.75 6.25 16.4142 6.25 16ZM17.75 16C17.75 15.5858 17.4142 15.25 17 15.25H15.5C15.0858 15.25 14.75 15.5858 14.75 16C14.75 16.4142 15.0858 16.75 15.5 16.75H17C17.4142 16.75 17.75 16.4142 17.75 16Z"
                                                              fill="var(--svg-color)"/>
                                                    </svg>
                                                </span>
                                            <?php } ?>
                                        </td>
                                        <td data-label="Время пути"><?= $tourAirline->time_of_travel ?></td>
                                        <td data-label="Город выезда"><?= $tourAirline->cityFrom->title ?></td>
                                        <td data-label="Город приезда"><?= $tourAirline->cityTo->title ?></td>
                                        <td data-label="Время выезда">
                                            <?php
                                                $timestampTimeDeparture = strtotime($tourAirline->time_departure);
                                                $dateDeparture = date('d.m.y', $timestampTimeDeparture);
                                                $timeDeparture = date('H:i', $timestampTimeDeparture);
                                                $fullDateDeparture = $dateDeparture . '<br>' . $timeDeparture;
                                                echo $fullDateDeparture;
                                            ?>
                                        </td>
                                        <td data-label="Время приезда">
                                            <?php
                                                $timestampTimeArrival = strtotime($tourAirline->time_arrival);
                                                $dateArrival = date('d.m.y', $timestampTimeArrival);
                                                $timeArrival = date('H:i', $timestampTimeArrival);
                                                $fullDateArrival = $dateArrival . '<br>' . $timeArrival;
                                                echo $fullDateArrival;
                                            ?>
                                        </td>
                                    </tr>
                                <?php } ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                <?php } else { ?>
                    <div class="main__basket-flight-body">
                        <div class="main__basket-flight-title">
                            <?= Yii::t('app', 'Перелет') ?>
                        </div>
                        <div class="main__basket-flight-table">
                            <table>
                                <thead>
                                <tr>
                                    <th scope="col" rowspan="2"><?= Yii::t('app', 'Рейс') ?></th>
                                    <th scope="col" rowspan="2"><?= Yii::t('app', 'Время пути') ?></th>
                                    <th scope="col" colspan="2" class="flight__table-column right-border"><?= Yii::t('app', 'Город') ?></th>
                                    <th scope="col" colspan="2" class="flight__table-column right-border"><?= Yii::t('app', 'Время') ?></th>
                                    <th scope="col" rowspan="2"><?= Yii::t('app', 'Название авиакомании') ?></th>
                                    <th scope="col" rowspan="2"><?= Yii::t('app', 'Класс') ?></th>
                                    <th scope="col" rowspan="2"><?= Yii::t('app', 'Багаж') ?></th>
                                </tr>
                                <tr>
                                    <th><?= Yii::t('app', 'Вылета') ?></th>
                                    <th class="right-border"><?= Yii::t('app', 'Прибытия') ?></th>
                                    <th><?= Yii::t('app', 'Вылета') ?></th>
                                    <th class="right-border"><?= Yii::t('app', 'Прибытия') ?></th>
                                </tr>
                                </thead>
                                <tbody>
                                <?php foreach (current($basket)->data->tourModel->tourAirline as $key => $tourAirline) { ?>
                                    <tr>
                                        <td data-label="Рейс">
                                            <?php if ($key == 0) { ?>
                                                <span class="span-trip">
                                            <svg width="23" height="14" viewBox="0 0 23 14" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                <path d="M9.74592 13.069L11.5797 12.5777C11.6697 12.5536 11.7465 12.4947 11.7931 12.4139L15.0763 6.72725L22.2707 4.79953C22.4582 4.74926 22.5695 4.55647 22.5193 4.36895C22.497 4.2861 21.9448 2.33021 19.3108 1.63698C19.2517 1.62136 19.1895 1.62152 19.1304 1.63736L13.4119 3.16961L8.55467 0.321115C8.47349 0.273497 8.37666 0.260424 8.28579 0.284773L6.14641 0.858017C6.03062 0.889045 5.93858 0.976964 5.9023 1.09122C5.86601 1.20547 5.89053 1.33036 5.96719 1.42251L8.51413 4.48197L4.60118 5.53044L3.17718 4.7083C3.09642 4.66173 3.00044 4.64909 2.91039 4.67322L1.07663 5.16457C0.966202 5.19416 0.877092 5.27562 0.83764 5.38293C0.798187 5.49024 0.813404 5.61006 0.878416 5.70409L3.55303 9.57338C3.63745 9.69554 3.78965 9.7515 3.93316 9.71305L9.57452 8.20145L9.30396 12.7084C9.29727 12.8212 9.34509 12.9304 9.43267 13.0019C9.52024 13.0733 9.63677 13.0983 9.74592 13.069Z" fill="var(--svg-color)"/>
                                            </svg>
                                        </span>
                                            <?php } else { ?>
                                                <span class="span-trip">
                                            <svg width="23" height="14" viewBox="0 0 23 14" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                <path d="M13.093 13.069L11.2592 12.5777C11.1691 12.5536 11.0923 12.4947 11.0458 12.4139L7.76255 6.72725L0.568208 4.79953C0.380623 4.74926 0.269371 4.55647 0.319616 4.36895C0.341818 4.2861 0.894066 2.33021 3.52806 1.63698C3.58713 1.62136 3.6494 1.62152 3.70848 1.63736L9.42693 3.16961L14.2842 0.321115C14.3654 0.273497 14.4622 0.260424 14.5531 0.284773L16.6925 0.858017C16.8083 0.889045 16.9003 0.976964 16.9366 1.09122C16.9729 1.20547 16.9483 1.33036 16.8717 1.42251L14.3247 4.48197L18.2377 5.53044L19.6617 4.7083C19.7424 4.66173 19.8384 4.64909 19.9285 4.67322L21.7622 5.16457C21.8727 5.19416 21.9618 5.27562 22.0012 5.38293C22.0407 5.49024 22.0255 5.61006 21.9605 5.70409L19.2858 9.57338C19.2014 9.69554 19.0492 9.7515 18.9057 9.71305L13.2643 8.20145L13.5349 12.7084C13.5416 12.8212 13.4938 12.9304 13.4062 13.0019C13.3186 13.0733 13.2021 13.0983 13.093 13.069Z" fill="var(--svg-color)"/>
                                            </svg>
                                        </span>
                                            <?php } ?>
                                            <?= $tourAirline->flight_name ?>
                                        </td>
                                        <td data-label="Время пути"><?= $tourAirline->time_of_travel ?></td>
                                        <td data-label="Город вылета"><?= $tourAirline->cityFrom->title ?></td>
                                        <td data-label="Город прилета"><?= $tourAirline->cityTo->title ?></td>
                                        <td data-label="Время вылета">
                                            <?php
                                                $timestampTimeDeparture = strtotime($tourAirline->time_departure);
                                                $dateDeparture = date('d.m.y', $timestampTimeDeparture);
                                                $timeDeparture = date('H:i', $timestampTimeDeparture);
                                                $fullDateDeparture = $dateDeparture . '<br>' . $timeDeparture;
                                                echo $fullDateDeparture;
                                            ?>
                                        </td>
                                        <td data-label="Время прибытия">
                                            <?php
                                                $timestampTimeArrival = strtotime($tourAirline->time_arrival);
                                                $dateArrival = date('d.m.y', $timestampTimeArrival);
                                                $timeArrival = date('H:i', $timestampTimeArrival);
                                                $fullDateArrival = $dateArrival . '<br>' . $timeArrival;
                                                echo $fullDateArrival;
                                            ?>
                                        </td>
                                        <td data-label="Название авиакомании"><?= $tourAirline->company_name ?></td>
                                        <td data-label="Класс" style="text-transform: capitalize;"><?= $tourAirline->class ?></td>
                                        <td data-label="Багаж">
                                    <span class="span-luggage">
                                        <svg width="23" height="23" viewBox="0 0 23 23" fill="none" xmlns="http://www.w3.org/2000/svg">
                                            <path d="M17.877 6.90942H17.8137V19.2395H17.877C18.6257 19.2394 19.3437 18.942 19.8732 18.4125C20.4026 17.883 20.7 17.165 20.7 16.4162V9.73267C20.7 8.98394 20.4026 8.26587 19.8732 7.73642C19.3437 7.20696 18.6257 6.90948 17.877 6.90942Z" fill="var(--svg-color)"/>
                                            <path d="M5.18632 6.90942H5.12307C4.37434 6.90948 3.65629 7.20696 3.12688 7.73642C2.59747 8.26587 2.30005 8.98394 2.30005 9.73267V16.4162C2.30005 17.165 2.59747 17.883 3.12688 18.4125C3.65629 18.942 4.37434 19.2394 5.12307 19.2395H5.18632V6.90942Z" fill="var(--svg-color)"/>
                                            <path d="M15.6415 7.7625C15.5207 7.76247 15.403 7.72442 15.3051 7.65374C15.2072 7.58306 15.134 7.48335 15.0959 7.36874C14.6065 5.89858 13.3415 4.9105 11.9479 4.9105H11.0523C10.1659 4.9105 9.32935 5.29667 8.69662 5.99771C8.34131 6.39565 8.07161 6.8624 7.90427 7.36897C7.85608 7.51366 7.75239 7.63328 7.616 7.70152C7.47961 7.76976 7.32171 7.78102 7.17701 7.73283C7.03232 7.68464 6.9127 7.58094 6.84446 7.44456C6.77623 7.30817 6.76496 7.15026 6.81315 7.00557C7.03111 6.34853 7.38166 5.74324 7.84309 5.22721C8.69685 4.28145 9.8365 3.7605 11.0525 3.7605H11.9481C12.899 3.7605 13.8084 4.0802 14.578 4.6851C15.3195 5.26792 15.8761 6.07039 16.188 7.00557C16.2168 7.09201 16.2247 7.18407 16.2109 7.27416C16.1972 7.36425 16.1622 7.44978 16.109 7.52371C16.0557 7.59763 15.9856 7.65784 15.9045 7.69935C15.8233 7.74087 15.7335 7.76251 15.6424 7.7625H15.6415Z" fill="var(--svg-color)"/>
                                            <path d="M5.64624 6.90942V19.2395H17.3532V6.90942H5.64624ZM10.6832 15.4578L8.55712 13.3317L9.56544 12.3234L10.6832 13.441L13.4338 10.6911L14.4421 11.6994L10.6832 15.4578Z" fill="var(--svg-color)"/>
                                        </svg>
                                    </span>
                                            <?= $tourAirline->weight ?> kg
                                        </td>
                                    </tr>
                                <?php } ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                <?php } ?>
            <?php } ?>
            <?php if (!empty(current($basket)->data->tourModel->tourTransport)) { ?>
                <div class="main__basket-living-body">
                    <div class="main__basket-living-title">
                        <?= Yii::t('app', 'Трансфер') ?>
                    </div>
                    <div class="main__basket-living-table">
                        <table>
                            <thead>
                            <tr>
                                <th scope="col"><?= Yii::t('app', 'Отправление') ?></th>
                                <th scope="col"><?= Yii::t('app', 'Прибытие') ?></th>
                                <th scope="col"><?= Yii::t('app', 'Время и дата') ?></th>
                                <th scope="col"><?= Yii::t('app', 'Номер рейса') ?></th>
                                <th scope="col"><?= Yii::t('app', 'Трансфер') ?></th>
                                <th scope="col"><?= Yii::t('app', 'Место встречи (трансфера)') ?></th>
                            </tr>
                            </thead>
                            <tbody>
                            <?php foreach (current($basket)->data->tourModel->tourTransport as $tourTransport) { ?>
                                <tr>
                                    <td data-label="Отправление"><?= $tourTransport->from ?></td>
                                    <td data-label="Прибытие"><?= $tourTransport->to ?></td>
                                    <td data-label="Время и дата">
                                        <?php
                                            $timestampTimeTransfer = strtotime($tourTransport->date_time);
                                            $dateTourTransfer = date('d.m.y', $timestampTimeTransfer);
                                            $timeTourTransfer = date('H:i', $timestampTimeTransfer);
                                            $fullDateTourTransfer = $dateTourTransfer . '<br>' . $timeTourTransfer;
                                            echo $fullDateTourTransfer;
                                        ?>
                                    </td>
                                    <td data-label="Номер рейса"><?= $tourTransport->flight_number ?></td>
                                    <td data-label="Трансфер"><?= $tourTransport->bus ?></td>
                                    <td data-label="Место встречи (трансфера)"><?= $tourTransport->pickup_location ?></td>
                                </tr>
                            <?php } ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            <?php } ?>
            <?php $form = ActiveForm::begin(['options' => ['class' => 'basket-form', 'enctype' => 'multipart/form-data']]) ?>

                <?php if ($modelAdditional && $moduleStateAdditionalServices == 1) { ?>
                    <div class="main__basket-flight-body additional-service-body" style="display: none;">
                        <div class="main__basket-flight-title">
                            <?= Yii::t('app', 'Дополнительные услуги') ?>
                        </div>
                        <div class="main__basket-flight-table">
                            <?php $tourCoreId = current($basket)->data->tourModel->tourCore->id ?? false ?>
                            <?= $this->render('@frontend/views/common/services/additional-services/form', [
                                    'modelAdditional' => $modelAdditional,
                                    'tourCoreId' => $tourCoreId,
                            ]) ?>
                        </div>
                    </div>
                <?php } ?>
                <div class="main__basket-form-body">
                    <div class="main__basket-form-title">
                        <?= Yii::t('app', 'Информация о туристе') ?>
                    </div>
                    <div class="main__basket-form-message">
                        <?= Yii::t('app', '1. Корректировка ФИО и даты рождения могут вносится со штрафами согласно условий авиакомпании.') ?> <br>
                        <?= Yii::t('app', '2. При существенном изменении ФИО после выписки авиабилетов корректировка невозможна.') ?>
                    </div>
                    <div class="main__basket-form">
                        <div class="main__basket-form-tourists tour-form">
                            <?php if (Yii::$app->user->isGuest || Yii::$app->user->identity->isAgent() || Yii::$app->user->identity->isSubAgent()) { ?>
                                <?php foreach ($modelOrderTourists as $key => $modelOrderTourist) { ?>
                                    <div class="basket__form-container <?php if ($key == 0 && count($modelOrderTourists) > 1) { echo 'first__tourist'; } else if ($key > 0 && count($modelOrderTourists) > 1) { echo 'other__tourist'; } else {} ?>">
                                        <div class="basket__form-tourist-title">
                                            <?= Yii::t('app', 'Турист') ?> <?= $key + 1 ?>
                                        </div>
                                        <div class="basket__form-tourist-body">
                                            <div class="basket__form-left">
                                                <div class="basket__form-tourist">
                                                    <div class="form__block-field-title">
                                                        MR/MRS/CHD/INF
                                                    </div>
                                                    <div class="form__block-person-select form__block-input">
                                                        <?= $form->field($modelOrderTourist, "[$key]person_category", [
                                                            'template' => "{input}\n<div class='error-text'>{error}</div>\n",
                                                        ])->widget(Select2::class, [
                                                            'theme' => Select2::THEME_KRAJEE_BS5,
                                                            'data' => $modelOrderTourist::getPersonCategoryList(),
                                                            'options' => [
                                                                'placeholder' =>  Yii::t('app', 'Указать'),
                                                                'class' => 'js-example-basic-single',
                                                            ],
                                                            'pluginOptions' => [
                                                                'tags' => true,
                                                            ],
                                                        ])->label(false) ?>
                                                    </div>
                                                </div>
                                                <div class="basket__form-tourist">
                                                    <div class="form__block-field-title">
                                                        <?= Yii::t('app', 'Пол') ?>
                                                    </div>
                                                    <div class="form__block-gender-checkboxs form__block-input">
                                                        <div class="form__block-gender-checkbox form-group">
                                                            <input type="radio" name="OrderTourist[<?= $key ?>][gender]" id="gender-man-<?= $key ?>" value="1" class="gender__custom-checkbox gender__man-checkbox" />
                                                            <label for="gender-man-<?= $key ?>" class="gender__custom-label">
                                                                <span></span><?= Yii::t('app', 'Муж') ?>
                                                            </label>
                                                        </div>
                                                        <div class="form__block-gender-checkbox form-group">
                                                            <input type="radio" name="OrderTourist[<?= $key ?>][gender]" id="gender-woman-<?= $key ?>" value="2" class="gender__custom-checkbox gender__woman-checkbox" />
                                                            <label for="gender-woman-<?= $key ?>" class="gender__custom-label">
                                                                <span></span><?= Yii::t('app', 'Жен') ?>
                                                            </label>
                                                        </div>
                                                        <div class="gender-checkbox__error"></div>
                                                    </div>
                                                </div>
                                                <div class="basket__form-tourist">
                                                    <div class="form__block-field-title">
                                                        <?= Yii::t('app', 'Фамилия по-латински') ?>
                                                    </div>
                                                    <div class="form__block-surname-input form__block-input">
                                                        <?= $form->field($modelOrderTourist, "[$key]last_name", [
                                                            'template' => "{input}\n<div class='error-text'>{error}</div>\n",
                                                        ])->textInput([
                                                            'placeholder' =>  Yii::t('app', 'Фамилия по-латински'),
                                                            'autocomplete' => 'off',
                                                        ])->label(false) ?>
                                                    </div>
                                                </div>
                                                <div class="basket__form-tourist">
                                                    <div class="form__block-field-title">
                                                        <?= Yii::t('app', 'Имя по-латински') ?>
                                                    </div>
                                                    <div class="form__block-name-input form__block-input">
                                                        <?= $form->field($modelOrderTourist, "[$key]first_name", [
                                                            'template' => "{input}\n<div class='error-text'>{error}</div>\n",
                                                        ])->textInput([
                                                            'placeholder' =>  Yii::t('app', 'Имя по-латински'),
                                                            'autocomplete' => 'off',
                                                        ])->label(false) ?>
                                                    </div>
                                                </div>
                                                <div class="basket__form-tourist">
                                                    <div class="form__block-field-title">
                                                        <?= Yii::t('app', 'Дата рождения') ?>
                                                    </div>
                                                    <div class="form__block-birthday-input form__block-input form__block-input-date">
                                                        <?= $form->field($modelOrderTourist, "[$key]date_of_birth", [
                                                            'template' => "{input}\n<div class='error-text'>{error}</div>\n",
                                                        ])->textInput([
                                                            'placeholder' =>  Yii::t('app', 'ДД.ММ.ГГГГ'),
                                                            'class' => 'date-input',
                                                            'autocomplete' => 'off',
                                                        ])->label(false) ?>
                                                        <svg width="16" height="16" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                            <g clip-path="url(#clip0_71_244)">
                                                                <path fill-rule="evenodd" clip-rule="evenodd" d="M2.18619 2.17406H4.37753V0.96875C4.37753 0.796625 4.51791 0.65625 4.69003 0.65625H5.39441C5.56653 0.65625 5.70691 0.796625 5.70691 0.96875V2.17406H10.2931V0.96875C10.2931 0.796625 10.4335 0.65625 10.6056 0.65625H11.31C11.4821 0.65625 11.6225 0.796625 11.6225 0.96875V2.17406H13.8138C14.6565 2.17406 15.3438 2.86134 15.3438 3.704V4.68428H0.65625V3.704C0.65625 2.86134 1.34353 2.17406 2.18619 2.17406ZM15.3438 5.43431V13.8138C15.3438 14.6565 14.6565 15.3438 13.8138 15.3438H2.18619C1.34353 15.3438 0.65625 14.6565 0.65625 13.8138V5.43431H15.3438ZM3.10241 7.26297V9.16081H5.00022V7.26297H3.10241ZM3.10241 11.2423V13.1401H5.00022V11.2423H3.10241ZM10.9998 11.2423V13.1401H12.8976V11.2423H10.9998ZM7.05109 11.2423V13.1401H8.94891V11.2423H7.05109ZM10.9998 7.26297V9.16081H12.8976V7.26297H10.9998ZM7.05109 7.26297V9.16081H8.94891V7.26297H7.05109Z" fill="var(--svg-color)"/>
                                                            </g>
                                                            <defs>
                                                                <clipPath id="clip0_71_244">
                                                                    <rect width="16" height="16" fill="white"/>
                                                                </clipPath>
                                                            </defs>
                                                        </svg>
                                                    </div>
                                                </div>
                                                <div class="basket__form-tourist">
                                                    <div class="form__block-field-title">
                                                        E-Mail
                                                    </div>
                                                    <div class="form__block-email-input form__block-input">
                                                        <?= $form->field($modelOrderTourist, "[$key]email", [
                                                            'template' => "{input}\n<div class='error-text'>{error}</div>\n",
                                                        ])->textInput([
                                                            'placeholder' => 'E-Mail',
                                                            'autocomplete' => 'off',
                                                        ])->label(false) ?>
                                                    </div>
                                                </div>
                                                <div class="basket__form-tourist">
                                                    <div class="form__block-field-title">
                                                        <?= Yii::t('app', 'Мобильный телефон') ?>
                                                    </div>
                                                    <div class="form__block-phone-input form__block-input">
                                                        <?= $form->field($modelOrderTourist, "[$key]phone", [
                                                            'template' => "{input}\n<div class='error-text'>{error}</div>\n",
                                                        ])->widget(CustomPhoneInput::className(), [
                                                            'jsOptions' => [
                                                                'initialCountry' => 'KG',
                                                                'preferredCountries' => [],
                                                                'separateDialCode' => true,
                                                            ],
                                                            'options' => [
                                                                'style' => 'padding-left: 52px;',
                                                                'value' => Yii::$app->user->identity->userDetail->phone,
                                                            ],
                                                        ])->label(false) ?>
                                                    </div>
                                                </div>
                                                <?php if ($key == 0 && count($modelOrderTourists) > 1) { ?>
                                                    <div class="basket__form-checkbox-in-mail-all-contacts">
                                                        <input type="checkbox" id="mail-all_contacts-<?= $key ?>" name="mail-all_contacts" class="form__custom-checkbox">
                                                        <label for="mail-all_contacts-<?= $key ?>" class="form__custom-label">
                                                            <span></span>
                                                            <?= Yii::t('app', 'Использовать почту и контакты на всех туристов') ?>
                                                        </label>
                                                    </div>
                                                <?php } ?>
                                            </div>
                                            <div class="basket__form-right">
                                                <div class="basket__form-tourist">
                                                    <div class="form__block-field-title">
                                                        <?= Yii::t('app', 'Гражданство') ?>
                                                    </div>
                                                    <div class="form__block-nationality-select form__block-input">
                                                        <?= $form->field($modelOrderTourist, "[$key]nationality", [
                                                            'template' => "{input}\n<div class='error-text'>{error}</div>\n",
                                                        ])->widget(Select2::class, [
                                                            'theme' => Select2::THEME_KRAJEE_BS5,
                                                            'data' => $sortedCountries,
                                                            'options' => [
                                                                'placeholder' =>  Yii::t('app', 'Указать гражданство'),
                                                                'class' => 'js-example-basic-single',
                                                            ],
                                                            'pluginOptions' => [
                                                                'tags' => true,
                                                            ],
                                                        ])->label(false) ?>
                                                    </div>
                                                </div>
                                                <div class="basket__form-tourist">
                                                    <div class="form__block-field-title">
                                                        <?= Yii::t('app', 'Тип документа') ?>
                                                    </div>
                                                    <div class="form__block-type-document-select form__block-input">
                                                        <div class="hidden__type-document" style="display: none">
                                                            <?= Select2::widget([
                                                                'theme' => Select2::THEME_KRAJEE_BS5,
                                                                'name' => 'type',
                                                                'data' => [
                                                                    '0' =>  Yii::t('app', 'Тип документа'),
                                                                    '1' =>  Yii::t('app', 'Паспорт'),
                                                                ],
                                                                'options' => ['placeholder' => Yii::t('app', 'Тип документа')],
                                                                'pluginOptions' => [
                                                                    'allowClear' => true,
                                                                    'disabled' => true,
                                                                ],
                                                            ]); ?>
                                                        </div>
                                                        <?= $form->field($modelOrderTourist, "[$key]type_of_document", [
                                                            'template' => "{input}\n<div class='error-text'>{error}</div>\n",
                                                        ])->widget(Select2::class, [
                                                            'theme' => Select2::THEME_KRAJEE_BS5,
                                                            'data' => [1 =>  Yii::t('app', 'Паспорт')],
                                                            'options' => [
                                                                'placeholder' =>  Yii::t('app', 'Тип документа'),
                                                                'class' => 'js-example-basic-single',
                                                            ],
                                                            'pluginOptions' => [
                                                                'tags' => true,
                                                            ],
                                                        ])->label(false) ?>
                                                    </div>
                                                </div>
                                                <div class="basket__form-tourist">
                                                    <div class="form__block-field-title">
                                                        <?= Yii::t('app', 'Серия и номер паспорта') ?>
                                                    </div>
                                                    <div class="form__block-number-document-input form__block-input">
                                                        <?= $form->field($modelOrderTourist, "[$key]passport_number", [
                                                            'template' => "{input}\n<div class='error-text'>{error}</div>\n",
                                                        ])->textInput([
                                                            'placeholder' =>  Yii::t('app', 'Серия и номер паспорта'),
                                                            'autocomplete' => 'off',
                                                        ])->label(false) ?>
                                                        <input type="text" class="hidden__number-passport" disabled style="display: none" placeholder="<?= Yii::t('app', 'Серия и номер паспорта') ?>">
                                                    </div>
                                                </div>
                                                <div class="basket__form-tourist">
                                                    <div class="form__block-field-title">
                                                        <?= Yii::t('app', 'Действителен до') ?>
                                                    </div>
                                                    <div class="form__block-valid-passport-input form__block-input form__block-input-date">
                                                        <?= $form->field($modelOrderTourist, "[$key]passport_validity_period", [
                                                            'template' => "{input}\n<div class='error-text'>{error}</div>\n",
                                                        ])->textInput([
                                                            'placeholder' =>  Yii::t('app', 'ДД.ММ.ГГГГ'),
                                                            'class' => 'basket__passport-validity-period date-input',
                                                            'autocomplete' => 'off',
                                                        ])->label(false) ?>
                                                        <input type="text" placeholder="<?= Yii::t('app', 'ДД.ММ.ГГГГ') ?>" class="hidden__valid-passport" disabled style="display: none">
                                                        <svg width="16" height="16" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                            <g clip-path="url(#clip0_71_244)">
                                                                <path fill-rule="evenodd" clip-rule="evenodd" d="M2.18619 2.17406H4.37753V0.96875C4.37753 0.796625 4.51791 0.65625 4.69003 0.65625H5.39441C5.56653 0.65625 5.70691 0.796625 5.70691 0.96875V2.17406H10.2931V0.96875C10.2931 0.796625 10.4335 0.65625 10.6056 0.65625H11.31C11.4821 0.65625 11.6225 0.796625 11.6225 0.96875V2.17406H13.8138C14.6565 2.17406 15.3438 2.86134 15.3438 3.704V4.68428H0.65625V3.704C0.65625 2.86134 1.34353 2.17406 2.18619 2.17406ZM15.3438 5.43431V13.8138C15.3438 14.6565 14.6565 15.3438 13.8138 15.3438H2.18619C1.34353 15.3438 0.65625 14.6565 0.65625 13.8138V5.43431H15.3438ZM3.10241 7.26297V9.16081H5.00022V7.26297H3.10241ZM3.10241 11.2423V13.1401H5.00022V11.2423H3.10241ZM10.9998 11.2423V13.1401H12.8976V11.2423H10.9998ZM7.05109 11.2423V13.1401H8.94891V11.2423H7.05109ZM10.9998 7.26297V9.16081H12.8976V7.26297H10.9998ZM7.05109 7.26297V9.16081H8.94891V7.26297H7.05109Z" fill="var(--svg-color)"/>
                                                            </g>
                                                            <defs>
                                                                <clipPath id="clip0_71_244">
                                                                    <rect width="16" height="16" fill="white"/>
                                                                </clipPath>
                                                            </defs>
                                                        </svg>
                                                    </div>
                                                </div>
                                                <div class="basket__form-tourist">
                                                    <div class="form__block-field-title">
                                                        <?= Yii::t('app', 'Скан паспорта') ?>
                                                    </div>
                                                    <div class="form__block-scan-passport-input form__block-file-input form__block-input">
                                                        <?= $form->field($modelOrderTourist, "[$key]passportFile", [
                                                            'template' => '
                                                            <div class="input-file-type">
                                                                {input}
                                                                <label for="ordertourist-'.$key.'-passportfile" class="btn-tertiary js-labelFile scan-passport__input-label">
                                                                    <i class="fas fa-paperclip"></i>
                                                                    <span class="js-fileName">'.  Yii::t('app', 'Выбрать файл') .'</span>
                                                                </label>
                                                            </div>
                                                            <div class="error__file-input">{error}</div>
                                                            <div class="success__file-input"></div>
                                                           
                                                        ',
                                                        ])->fileInput([
                                                            'class' => 'input-file basket-input-file'
                                                        ])->label(false) ?>
                                                    </div>
                                                </div>
                                                <div class="basket__form-checkbox-not-passport hidden">
                                                    <?= $form->field($modelOrderTourist, "[$key]not_document", ['template' => "{input}\n{label}\n{error}\n{hint}"])
                                                        ->checkbox(['class' => 'form__custom-checkbox'], false)
                                                        ->label(Yii::t('app', '<span></span>Паспорт еще не выдан'), ['class' => 'form__custom-label']) ?>

                                                </div>
                                            </div>
                                        </div>
                                        <?= $form->field($modelOrderTourist, "[$key]passport_series")->hiddenInput(['value' => '-'])->label(false) ?>
                                        <?= $form->field($modelOrderTourist, "[$key]comment")->hiddenInput()->label(false) ?>
                                        <?= $form->field($modelOrderTourist, "[$key]order_id")->hiddenInput(['value' => '1'])->label(false) ?>
                                        <?= $form->field($modelOrderTourist, "[$key]passport_scan")->hiddenInput(['value' => '-'])->label(false) ?>
                                        <?= $form->field($modelOrderTourist, "[$key]photo")->hiddenInput(['value' => '-'])->label(false) ?>
                                        <?= $form->field($modelOrderTourist, "[$key]tourist_count")->hiddenInput(['value' => '0', 'class' => 'field__tourist-count'])->label(false) ?>
                                    </div>
                                <?php } ?>

                                <?php
                                    $isAgent = Yii::$app->user->identity && (Yii::$app->user->identity->isAgent() || Yii::$app->user->identity->isSubAgent());
                                ?>
                                <?= $this->render('payment-option-form', [
                                    'price' => $tourPriceHelper->calculateSalePrice()->getPrice(),
                                    'priceAgent' => $isAgent ? $tourPriceHelper->calculatePriceForAgent()->getPrice() : false,
                                    'form' => $form,
                                    'model' => $model,
                                    'timeDeparture' => !empty(current($basket)->data->tourModel->tourAirline) && current(Yii::$app->basket->getFromAny())->data->tourModel->tourCore->is_flight == 1
                                        ? current($basket)->data->tourModel->tourAirline[0]->time_departure
                                        : '',
                                ]) ?>
                            <?php } else { ?>
                                <?php foreach ($modelOrderTourists as $key => $modelOrderTourist) { ?>
                                    <?php if ($key == 0) { ?>
                                        <div class="basket__form-container <?php if (count($modelOrderTourists) > 1) { echo 'first__tourist'; } ?>">
                                            <div class="basket__form-tourist-title">
                                                <?= Yii::t('app', 'Турист') ?> <?= $key + 1 ?>
                                            </div>
                                            <div class="basket__form-tourist-body">
                                                <div class="basket__form-left">
                                                    <div class="basket__form-tourist">
                                                        <div class="form__block-field-title">
                                                            MR/MRS/CHD/INF
                                                        </div>
                                                        <div class="form__block-person-select form__block-input">
                                                            <?= $form->field($modelOrderTourist, "[$key]person_category", [
                                                                'template' => "{input}\n<div class='error-text'>{error}</div>\n",
                                                            ])->widget(Select2::class, [
                                                                'theme' => Select2::THEME_KRAJEE_BS5,
                                                                'data' => ['MR' => 'MR', 'MRS' => 'MRS', 'CHD' => 'CHD', 'INF' => 'INF'],
                                                                'options' => [
                                                                    'placeholder' =>  Yii::t('app', 'Указать'),
                                                                    'class' => 'js-example-basic-single',
                                                                ],
                                                                'pluginOptions' => [
                                                                    'tags' => true,
                                                                ],
                                                            ])->label(false) ?>
                                                        </div>
                                                    </div>
                                                    <div class="basket__form-tourist">
                                                        <div class="form__block-field-title">
                                                            <?= Yii::t('app', 'Пол') ?>
                                                        </div>
                                                        <div class="form__block-gender-checkboxs form__block-input">
                                                            <div class="form__block-gender-checkbox form-group">
                                                                <input type="radio" name="OrderTourist[<?= $key ?>][gender]" id="gender-man-<?= $key ?>" value="1" class="gender__custom-checkbox gender__man-checkbox" />
                                                                <label for="gender-man-<?= $key ?>" class="gender__custom-label">
                                                                    <span></span><?= Yii::t('app', 'Муж') ?>
                                                                </label>
                                                            </div>
                                                            <div class="form__block-gender-checkbox form-group">
                                                                <input type="radio" name="OrderTourist[<?= $key ?>][gender]" id="gender-woman-<?= $key ?>" value="2" class="gender__custom-checkbox gender__woman-checkbox" />
                                                                <label for="gender-woman-<?= $key ?>" class="gender__custom-label">
                                                                    <span></span><?= Yii::t('app', 'Жен') ?>
                                                                </label>
                                                            </div>
                                                            <div class="gender-checkbox__error"></div>
                                                        </div>
                                                    </div>
                                                    <div class="basket__form-tourist">
                                                        <div class="form__block-field-title">
                                                            <?= Yii::t('app', 'Фамилия по-латински') ?>
                                                        </div>
                                                        <div class="form__block-surname-input form__block-input">
                                                            <?= $form->field($modelOrderTourist, "[$key]last_name", [
                                                                'template' => "{input}\n<div class='error-text'>{error}</div>\n",
                                                            ])->textInput([
                                                                'placeholder' =>  Yii::t('app', 'Фамилия по-латински'),
                                                                'autocomplete' => 'off',
                                                                'value' => Yii::$app->user->identity->userDetail->last_name,
                                                            ])->label(false) ?>
                                                        </div>
                                                    </div>
                                                    <div class="basket__form-tourist">
                                                        <div class="form__block-field-title">
                                                            <?= Yii::t('app', 'Имя по-латински') ?>
                                                        </div>
                                                        <div class="form__block-name-input form__block-input">
                                                            <?= $form->field($modelOrderTourist, "[$key]first_name", [
                                                                'template' => "{input}\n<div class='error-text'>{error}</div>\n",
                                                            ])->textInput([
                                                                'placeholder' =>  Yii::t('app', 'Имя по-латински'),
                                                                'autocomplete' => 'off',
                                                                'value' => Yii::$app->user->identity->userDetail->first_name,
                                                            ])->label(false) ?>
                                                        </div>
                                                    </div>
                                                    <div class="basket__form-tourist">
                                                        <div class="form__block-field-title">
                                                            <?= Yii::t('app', 'Дата рождения') ?>
                                                        </div>
                                                        <div class="form__block-birthday-input form__block-input form__block-input-date">
                                                            <?= $form->field($modelOrderTourist, "[$key]date_of_birth", [
                                                                'template' => "{input}\n<div class='error-text'>{error}</div>\n",
                                                            ])->textInput([
                                                                'placeholder' =>  Yii::t('app', 'ДД.ММ.ГГГГ'),
                                                                'class' => 'date-input',
                                                                'autocomplete' => 'off',
                                                                'value' => Yii::$app->formatter->asDate(Yii::$app->user->identity->userDetail->date_of_birth, 'php:d.m.Y'),
                                                            ])->label(false) ?>
                                                            <svg width="16" height="16" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                                <g clip-path="url(#clip0_71_244)">
                                                                    <path fill-rule="evenodd" clip-rule="evenodd" d="M2.18619 2.17406H4.37753V0.96875C4.37753 0.796625 4.51791 0.65625 4.69003 0.65625H5.39441C5.56653 0.65625 5.70691 0.796625 5.70691 0.96875V2.17406H10.2931V0.96875C10.2931 0.796625 10.4335 0.65625 10.6056 0.65625H11.31C11.4821 0.65625 11.6225 0.796625 11.6225 0.96875V2.17406H13.8138C14.6565 2.17406 15.3438 2.86134 15.3438 3.704V4.68428H0.65625V3.704C0.65625 2.86134 1.34353 2.17406 2.18619 2.17406ZM15.3438 5.43431V13.8138C15.3438 14.6565 14.6565 15.3438 13.8138 15.3438H2.18619C1.34353 15.3438 0.65625 14.6565 0.65625 13.8138V5.43431H15.3438ZM3.10241 7.26297V9.16081H5.00022V7.26297H3.10241ZM3.10241 11.2423V13.1401H5.00022V11.2423H3.10241ZM10.9998 11.2423V13.1401H12.8976V11.2423H10.9998ZM7.05109 11.2423V13.1401H8.94891V11.2423H7.05109ZM10.9998 7.26297V9.16081H12.8976V7.26297H10.9998ZM7.05109 7.26297V9.16081H8.94891V7.26297H7.05109Z" fill="var(--svg-color)"/>
                                                                </g>
                                                                <defs>
                                                                    <clipPath id="clip0_71_244">
                                                                        <rect width="16" height="16" fill="white"/>
                                                                    </clipPath>
                                                                </defs>
                                                            </svg>
                                                        </div>
                                                    </div>
                                                    <div class="basket__form-tourist">
                                                        <div class="form__block-field-title">
                                                            E-Mail
                                                        </div>
                                                        <div class="form__block-email-input form__block-input">
                                                            <?= $form->field($modelOrderTourist, "[$key]email", [
                                                                'template' => "{input}\n<div class='error-text'>{error}</div>\n",
                                                            ])->textInput([
                                                                'placeholder' => 'E-Mail',
                                                                'autocomplete' => 'off',
                                                                'value' => Yii::$app->user->identity->email,
                                                            ])->label(false) ?>
                                                        </div>
                                                    </div>
                                                    <div class="basket__form-tourist">
                                                        <div class="form__block-field-title">
                                                            <?= Yii::t('app', 'Мобильный телефон') ?>
                                                        </div>
                                                        <div class="form__block-phone-input form__block-input">
                                                            <?= $form->field($modelOrderTourist, "[$key]phone", [
                                                                'template' => "{input}\n<div class='error-text'>{error}</div>\n",
                                                            ])->widget(CustomPhoneInput::className(), [
                                                                'jsOptions' => [
                                                                    'initialCountry' => 'KG',
                                                                    'preferredCountries' => [],
                                                                    'separateDialCode' => true,
                                                                ],
                                                                'options' => [
                                                                    'style' => 'padding-left: 52px;',
                                                                    'value' => Yii::$app->user->identity->userDetail->phone,
                                                                ],
                                                            ])->label(false) ?>
                                                        </div>
                                                    </div>
                                                    <?php if ($key == 0 && count($modelOrderTourists) > 1) { ?>
                                                        <div class="basket__form-checkbox-in-mail-all-contacts">
                                                            <input type="checkbox" id="mail-all_contacts-<?= $key ?>" name="mail-all_contacts" class="form__custom-checkbox">
                                                            <label for="mail-all_contacts-<?= $key ?>" class="form__custom-label">
                                                                <span></span>
                                                                <?= Yii::t('app', 'Использовать почту и контакты на всех туристов') ?>
                                                            </label>
                                                        </div>
                                                    <?php } ?>
                                                </div>
                                                <div class="basket__form-right">
                                                    <div class="basket__form-tourist">
                                                        <div class="form__block-field-title">
                                                            <?= Yii::t('app', 'Гражданство') ?>
                                                        </div>
                                                        <div class="form__block-nationality-select form__block-input">
                                                            <?= $form->field($modelOrderTourist, "[$key]nationality", [
                                                                'template' => "{input}\n<div class='error-text'>{error}</div>\n",
                                                            ])->widget(Select2::class, [
                                                                'theme' => Select2::THEME_KRAJEE_BS5,
                                                                'data' => $sortedCountries,
                                                                'options' => [
                                                                    'placeholder' =>  Yii::t('app', 'Указать гражданство'),
                                                                    'class' => 'js-example-basic-single',
                                                                ],
                                                                'pluginOptions' => [
                                                                    'tags' => true,
                                                                ],
                                                            ])->label(false) ?>
                                                        </div>
                                                    </div>
                                                    <div class="basket__form-tourist">
                                                        <div class="form__block-field-title">
                                                            <?= Yii::t('app', 'Тип документа') ?>
                                                        </div>
                                                        <div class="form__block-type-document-select form__block-input">
                                                            <div class="hidden__type-document" style="display: none">
                                                                <?= Select2::widget([
                                                                    'theme' => Select2::THEME_KRAJEE_BS5,
                                                                    'name' => 'type',
                                                                    'data' => [
                                                                        '0' =>  Yii::t('app', 'Тип документа'),
                                                                        '1' =>  Yii::t('app', 'Паспорт'),
                                                                    ],
                                                                    'options' => ['placeholder' =>  Yii::t('app', 'Тип документа')],
                                                                    'pluginOptions' => [
                                                                        'allowClear' => true,
                                                                        'disabled' => true,
                                                                    ],
                                                                ]); ?>
                                                            </div>
                                                            <?= $form->field($modelOrderTourist, "[$key]type_of_document", [
                                                                'template' => "{input}\n<div class='error-text'>{error}</div>\n",
                                                            ])->widget(Select2::class, [
                                                                'theme' => Select2::THEME_KRAJEE_BS5,
                                                                'data' => [1 =>  Yii::t('app', 'Паспорт')],
                                                                'options' => [
                                                                    'placeholder' =>  Yii::t('app', 'Тип документа'),
                                                                    'class' => 'js-example-basic-single',
                                                                ],
                                                                'pluginOptions' => [
                                                                    'tags' => true,
                                                                ],
                                                            ])->label(false) ?>
                                                        </div>
                                                    </div>
                                                    <div class="basket__form-tourist">
                                                        <div class="form__block-field-title">
                                                            <?= Yii::t('app', 'Серия и номер паспорта') ?>
                                                        </div>
                                                        <div class="form__block-number-document-input form__block-input">
                                                            <?= $form->field($modelOrderTourist, "[$key]passport_number", [
                                                                'template' => "{input}\n<div class='error-text'>{error}</div>\n",
                                                            ])->textInput([
                                                                'placeholder' =>  Yii::t('app', 'Серия и номер паспорта'),
                                                                'autocomplete' => 'off',
                                                            ])->label(false) ?>
                                                            <input type="text" class="hidden__number-passport" disabled style="display: none" placeholder="<?= Yii::t('app', 'Серия и номер паспорта') ?>">
                                                        </div>
                                                    </div>
                                                    <div class="basket__form-tourist">
                                                        <div class="form__block-field-title">
                                                            <?= Yii::t('app', 'Действителен до') ?>
                                                        </div>
                                                        <div class="form__block-valid-passport-input form__block-input form__block-input-date">
                                                            <?= $form->field($modelOrderTourist, "[$key]passport_validity_period", [
                                                                'template' => "{input}\n<div class='error-text'>{error}</div>\n",
                                                            ])->textInput([
                                                                'placeholder' =>  Yii::t('app', 'ДД.ММ.ГГГГ'),
                                                                'class' => 'basket__passport-validity-period date-input',
                                                                'autocomplete' => 'off',
                                                            ])->label(false) ?>
                                                            <input type="text" placeholder="<?= Yii::t('app', 'ДД.ММ.ГГГГ') ?>" class="hidden__valid-passport" disabled style="display: none">
                                                            <svg width="16" height="16" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                                <g clip-path="url(#clip0_71_244)">
                                                                    <path fill-rule="evenodd" clip-rule="evenodd" d="M2.18619 2.17406H4.37753V0.96875C4.37753 0.796625 4.51791 0.65625 4.69003 0.65625H5.39441C5.56653 0.65625 5.70691 0.796625 5.70691 0.96875V2.17406H10.2931V0.96875C10.2931 0.796625 10.4335 0.65625 10.6056 0.65625H11.31C11.4821 0.65625 11.6225 0.796625 11.6225 0.96875V2.17406H13.8138C14.6565 2.17406 15.3438 2.86134 15.3438 3.704V4.68428H0.65625V3.704C0.65625 2.86134 1.34353 2.17406 2.18619 2.17406ZM15.3438 5.43431V13.8138C15.3438 14.6565 14.6565 15.3438 13.8138 15.3438H2.18619C1.34353 15.3438 0.65625 14.6565 0.65625 13.8138V5.43431H15.3438ZM3.10241 7.26297V9.16081H5.00022V7.26297H3.10241ZM3.10241 11.2423V13.1401H5.00022V11.2423H3.10241ZM10.9998 11.2423V13.1401H12.8976V11.2423H10.9998ZM7.05109 11.2423V13.1401H8.94891V11.2423H7.05109ZM10.9998 7.26297V9.16081H12.8976V7.26297H10.9998ZM7.05109 7.26297V9.16081H8.94891V7.26297H7.05109Z" fill="var(--svg-color)"/>
                                                                </g>
                                                                <defs>
                                                                    <clipPath id="clip0_71_244">
                                                                        <rect width="16" height="16" fill="white"/>
                                                                    </clipPath>
                                                                </defs>
                                                            </svg>
                                                        </div>
                                                    </div>
                                                    <div class="basket__form-tourist">
                                                        <div class="form__block-field-title">
                                                            <?= Yii::t('app', 'Скан паспорта') ?>
                                                        </div>
                                                        <div class="form__block-scan-passport-input form__block-file-input form__block-input">
                                                            <?= $form->field($modelOrderTourist, "[$key]passportFile", [
                                                                'template' => '
                                                                    <div class="input-file-type">
                                                                        {input}
                                                                        <label for="ordertourist-'.$key.'-passportfile" class="btn-tertiary js-labelFile scan-passport__input-label">
                                                                            <i class="fas fa-paperclip"></i>
                                                                            <span class="js-fileName">' .  Yii::t('app', 'Выбрать файл') . '</span>
                                                                        </label>
                                                                    </div>
                                                                    <div class="error__file-input">{error}</div>
                                                                    <div class="success__file-input"></div>
                                                                ',
                                                            ])->fileInput([
                                                                'class' => 'input-file basket-input-file'
                                                            ])->label(false) ?>
                                                        </div>
                                                    </div>
                                                    <div class="basket__form-checkbox-not-passport">
                                                        <?= $form->field($modelOrderTourist, "[$key]not_document", ['template' => "{input}\n{label}\n{error}\n{hint}"])
                                                            ->checkbox(['class' => 'form__custom-checkbox'], false)
                                                            ->label(Yii::t('app', '<span></span>Паспорт еще не выдан'), ['class' => 'form__custom-label']) ?>

                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    <?php } else { ?>
                                        <div class="basket__form-container other__tourist">
                                            <div class="basket__form-tourist-title">
                                                <?= Yii::t('app', 'Турист') ?> <?= $key + 1 ?>
                                            </div>
                                            <div class="basket__form-tourist-body">
                                                <div class="basket__form-left">
                                                    <div class="basket__form-tourist">
                                                        <div class="form__block-field-title">
                                                            MR/MRS/CHD/INF
                                                        </div>
                                                        <div class="form__block-person-select form__block-input">
                                                            <?= $form->field($modelOrderTourist, "[$key]person_category", [
                                                                'template' => "{input}\n<div class='error-text'>{error}</div>\n",
                                                            ])->widget(Select2::class, [
                                                                'theme' => Select2::THEME_KRAJEE_BS5,
                                                                'data' => ['MR' => 'MR', 'MRS' => 'MRS', 'CHD' => 'CHD', 'INF' => 'INF'],
                                                                'options' => [
                                                                    'placeholder' =>  Yii::t('app', 'Указать'),
                                                                    'class' => 'js-example-basic-single',
                                                                ],
                                                                'pluginOptions' => [
                                                                    'tags' => true,
                                                                ],
                                                            ])->label(false) ?>
                                                        </div>
                                                    </div>
                                                    <div class="basket__form-tourist">
                                                        <div class="form__block-field-title">
                                                            <?= Yii::t('app', 'Пол') ?>
                                                        </div>
                                                        <div class="form__block-gender-checkboxs form__block-input">
                                                            <div class="form__block-gender-checkbox form-group">
                                                                <input type="radio" name="OrderTourist[<?= $key ?>][gender]" id="gender-man-<?= $key ?>" value="1" class="gender__custom-checkbox gender__man-checkbox" />
                                                                <label for="gender-man-<?= $key ?>" class="gender__custom-label">
                                                                    <span></span><?= Yii::t('app', 'Муж') ?>
                                                                </label>
                                                            </div>
                                                            <div class="form__block-gender-checkbox form-group">
                                                                <input type="radio" name="OrderTourist[<?= $key ?>][gender]" id="gender-woman-<?= $key ?>" value="2" class="gender__custom-checkbox gender__woman-checkbox" />
                                                                <label for="gender-woman-<?= $key ?>" class="gender__custom-label">
                                                                    <span></span><?= Yii::t('app', 'Жен') ?>
                                                                </label>
                                                            </div>
                                                            <div class="gender-checkbox__error"></div>
                                                        </div>
                                                    </div>
                                                    <div class="basket__form-tourist">
                                                        <div class="form__block-field-title">
                                                            <?= Yii::t('app', 'Фамилия по-латински') ?>
                                                        </div>
                                                        <div class="form__block-surname-input form__block-input">
                                                            <?= $form->field($modelOrderTourist, "[$key]last_name", [
                                                                'template' => "{input}\n<div class='error-text'>{error}</div>\n",
                                                            ])->textInput([
                                                                'placeholder' =>  Yii::t('app', 'Фамилия по-латински'),
                                                                'autocomplete' => 'off',
                                                            ])->label(false) ?>
                                                        </div>
                                                    </div>
                                                    <div class="basket__form-tourist">
                                                        <div class="form__block-field-title">
                                                            <?= Yii::t('app', 'Имя по-латински') ?>
                                                        </div>
                                                        <div class="form__block-name-input form__block-input">
                                                            <?= $form->field($modelOrderTourist, "[$key]first_name", [
                                                                'template' => "{input}\n<div class='error-text'>{error}</div>\n",
                                                            ])->textInput([
                                                                'placeholder' =>  Yii::t('app', 'Имя по-латински'),
                                                                'autocomplete' => 'off',
                                                            ])->label(false) ?>
                                                        </div>
                                                    </div>
                                                    <div class="basket__form-tourist">
                                                        <div class="form__block-field-title">
                                                            <?= Yii::t('app', 'Дата рождения') ?>
                                                        </div>
                                                        <div class="form__block-birthday-input form__block-input form__block-input-date">
                                                            <?= $form->field($modelOrderTourist, "[$key]date_of_birth", [
                                                                'template' => "{input}\n<div class='error-text'>{error}</div>\n",
                                                            ])->textInput([
                                                                'placeholder' =>  Yii::t('app', 'ДД.ММ.ГГГГ'),
                                                                'class' => 'date-input',
                                                                'autocomplete' => 'off',
                                                            ])->label(false) ?>
                                                            <svg width="16" height="16" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                                <g clip-path="url(#clip0_71_244)">
                                                                    <path fill-rule="evenodd" clip-rule="evenodd" d="M2.18619 2.17406H4.37753V0.96875C4.37753 0.796625 4.51791 0.65625 4.69003 0.65625H5.39441C5.56653 0.65625 5.70691 0.796625 5.70691 0.96875V2.17406H10.2931V0.96875C10.2931 0.796625 10.4335 0.65625 10.6056 0.65625H11.31C11.4821 0.65625 11.6225 0.796625 11.6225 0.96875V2.17406H13.8138C14.6565 2.17406 15.3438 2.86134 15.3438 3.704V4.68428H0.65625V3.704C0.65625 2.86134 1.34353 2.17406 2.18619 2.17406ZM15.3438 5.43431V13.8138C15.3438 14.6565 14.6565 15.3438 13.8138 15.3438H2.18619C1.34353 15.3438 0.65625 14.6565 0.65625 13.8138V5.43431H15.3438ZM3.10241 7.26297V9.16081H5.00022V7.26297H3.10241ZM3.10241 11.2423V13.1401H5.00022V11.2423H3.10241ZM10.9998 11.2423V13.1401H12.8976V11.2423H10.9998ZM7.05109 11.2423V13.1401H8.94891V11.2423H7.05109ZM10.9998 7.26297V9.16081H12.8976V7.26297H10.9998ZM7.05109 7.26297V9.16081H8.94891V7.26297H7.05109Z" fill="var(--svg-color)"/>
                                                                </g>
                                                                <defs>
                                                                    <clipPath id="clip0_71_244">
                                                                        <rect width="16" height="16" fill="white"/>
                                                                    </clipPath>
                                                                </defs>
                                                            </svg>
                                                        </div>
                                                    </div>
                                                    <div class="basket__form-tourist">
                                                        <div class="form__block-field-title">
                                                            E-Mail
                                                        </div>
                                                        <div class="form__block-email-input form__block-input">
                                                            <?= $form->field($modelOrderTourist, "[$key]email", [
                                                                'template' => "{input}\n<div class='error-text'>{error}</div>\n",
                                                            ])->textInput([
                                                                'placeholder' => 'E-Mail',
                                                                'autocomplete' => 'off',
                                                            ])->label(false) ?>
                                                        </div>
                                                    </div>
                                                    <div class="basket__form-tourist">
                                                        <div class="form__block-field-title">
                                                            <?= Yii::t('app', 'Мобильный телефон') ?>
                                                        </div>
                                                        <div class="form__block-phone-input form__block-input">
                                                            <?= $form->field($modelOrderTourist, "[$key]phone", [
                                                                'template' => "{input}\n<div class='error-text'>{error}</div>\n",
                                                            ])->widget(CustomPhoneInput::className(), [
                                                                'jsOptions' => [
                                                                    'initialCountry' => 'KG',
                                                                    'preferredCountries' => [],
                                                                    'separateDialCode' => true,
                                                                ],
                                                                'options' => [
                                                                    'style' => 'padding-left: 52px;',
                                                                ],
                                                            ])->label(false) ?>
                                                        </div>
                                                    </div>
                                                    <?php if ($key == 0 && count($modelOrderTourists) > 1) { ?>
                                                        <div class="basket__form-checkbox-in-mail-all-contacts">
                                                            <input type="checkbox" id="mail-all_contacts-<?= $key ?>" name="mail-all_contacts" class="form__custom-checkbox">
                                                            <label for="mail-all_contacts-<?= $key ?>" class="form__custom-label">
                                                                <span></span>
                                                                <?= Yii::t('app', 'Использовать почту и контакты на всех туристов') ?>
                                                            </label>
                                                        </div>
                                                    <?php } ?>
                                                </div>
                                                <div class="basket__form-right">
                                                    <div class="basket__form-tourist">
                                                        <div class="form__block-field-title">
                                                            <?= Yii::t('app', 'Гражданство') ?>
                                                        </div>
                                                        <div class="form__block-nationality-select form__block-input">
                                                            <?= $form->field($modelOrderTourist, "[$key]nationality", [
                                                                'template' => "{input}\n<div class='error-text'>{error}</div>\n",
                                                            ])->widget(Select2::class, [
                                                                'theme' => Select2::THEME_KRAJEE_BS5,
                                                                'data' => $sortedCountries  ,
                                                                'options' => [
                                                                    'placeholder' =>  Yii::t('app', 'Указать гражданство'),
                                                                    'class' => 'js-example-basic-single',
                                                                ],
                                                                'pluginOptions' => [
                                                                    'tags' => true,
                                                                ],
                                                            ])->label(false) ?>
                                                        </div>
                                                    </div>
                                                    <div class="basket__form-tourist">
                                                        <div class="form__block-field-title">
                                                            <?= Yii::t('app', 'Тип документа') ?>
                                                        </div>
                                                        <div class="form__block-type-document-select form__block-input">
                                                            <div class="hidden__type-document" style="display: none">
                                                                <?= Select2::widget([
                                                                    'theme' => Select2::THEME_KRAJEE_BS5,
                                                                    'name' => 'type',
                                                                    'data' => [
                                                                        '0' =>  Yii::t('app', 'Тип документа'),
                                                                        '1' =>  Yii::t('app', 'Паспорт'),
                                                                    ],
                                                                    'options' => ['placeholder' =>  Yii::t('app', 'Тип документа')],
                                                                    'pluginOptions' => [
                                                                        'allowClear' => true,
                                                                        'disabled' => true,
                                                                    ],
                                                                ]); ?>
                                                            </div>
                                                            <?= $form->field($modelOrderTourist, "[$key]type_of_document", [
                                                                'template' => "{input}\n<div class='error-text'>{error}</div>\n",
                                                            ])->widget(Select2::class, [
                                                                'theme' => Select2::THEME_KRAJEE_BS5,
                                                                'data' => [1 =>  Yii::t('app', 'Паспорт')],
                                                                'options' => [
                                                                    'placeholder' =>  Yii::t('app', 'Тип документа'),
                                                                    'class' => 'js-example-basic-single',
                                                                ],
                                                                'pluginOptions' => [
                                                                    'tags' => true,
                                                                ],
                                                            ])->label(false) ?>
                                                        </div>
                                                    </div>
                                                    <div class="basket__form-tourist">
                                                        <div class="form__block-field-title">
                                                            <?= Yii::t('app', 'Серия и номер паспорта') ?>
                                                        </div>
                                                        <div class="form__block-number-document-input form__block-input">
                                                            <?= $form->field($modelOrderTourist, "[$key]passport_number", [
                                                                'template' => "{input}\n<div class='error-text'>{error}</div>\n",
                                                            ])->textInput([
                                                                'placeholder' =>  Yii::t('app', 'Серия и номер паспорта'),
                                                                'autocomplete' => 'off',
                                                            ])->label(false) ?>
                                                            <input type="text" class="hidden__number-passport" disabled style="display: none" placeholder="<?= Yii::t('app', 'Серия и номер паспорта') ?>">
                                                        </div>
                                                    </div>
                                                    <div class="basket__form-tourist">
                                                        <div class="form__block-field-title">
                                                            <?= Yii::t('app', 'Действителен до') ?>
                                                        </div>
                                                        <div class="form__block-valid-passport-input form__block-input form__block-input-date">
                                                            <?= $form->field($modelOrderTourist, "[$key]passport_validity_period", [
                                                                'template' => "{input}\n<div class='error-text'>{error}</div>\n",
                                                            ])->textInput([
                                                                'placeholder' =>  Yii::t('app', 'ДД.ММ.ГГГГ'),
                                                                'class' => 'basket__passport-validity-period date-input',
                                                                'autocomplete' => 'off',
                                                            ])->label(false) ?>
                                                            <input type="text" placeholder="<?= Yii::t('app', 'ДД.ММ.ГГГГ') ?>" class="hidden__valid-passport" disabled style="display: none">
                                                            <svg width="16" height="16" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                                <g clip-path="url(#clip0_71_244)">
                                                                    <path fill-rule="evenodd" clip-rule="evenodd" d="M2.18619 2.17406H4.37753V0.96875C4.37753 0.796625 4.51791 0.65625 4.69003 0.65625H5.39441C5.56653 0.65625 5.70691 0.796625 5.70691 0.96875V2.17406H10.2931V0.96875C10.2931 0.796625 10.4335 0.65625 10.6056 0.65625H11.31C11.4821 0.65625 11.6225 0.796625 11.6225 0.96875V2.17406H13.8138C14.6565 2.17406 15.3438 2.86134 15.3438 3.704V4.68428H0.65625V3.704C0.65625 2.86134 1.34353 2.17406 2.18619 2.17406ZM15.3438 5.43431V13.8138C15.3438 14.6565 14.6565 15.3438 13.8138 15.3438H2.18619C1.34353 15.3438 0.65625 14.6565 0.65625 13.8138V5.43431H15.3438ZM3.10241 7.26297V9.16081H5.00022V7.26297H3.10241ZM3.10241 11.2423V13.1401H5.00022V11.2423H3.10241ZM10.9998 11.2423V13.1401H12.8976V11.2423H10.9998ZM7.05109 11.2423V13.1401H8.94891V11.2423H7.05109ZM10.9998 7.26297V9.16081H12.8976V7.26297H10.9998ZM7.05109 7.26297V9.16081H8.94891V7.26297H7.05109Z" fill="var(--svg-color)"/>
                                                                </g>
                                                                <defs>
                                                                    <clipPath id="clip0_71_244">
                                                                        <rect width="16" height="16" fill="white"/>
                                                                    </clipPath>
                                                                </defs>
                                                            </svg>
                                                        </div>
                                                    </div>
                                                    <div class="basket__form-tourist">
                                                        <div class="form__block-field-title">
                                                            <?= Yii::t('app', 'Скан паспорта') ?>
                                                        </div>
                                                        <div class="form__block-scan-passport-input form__block-file-input form__block-input">
                                                            <?= $form->field($modelOrderTourist, "[$key]passportFile", [
                                                                'template' => '
                                                            <div class="input-file-type">
                                                                {input}
                                                                <label for="ordertourist-'.$key.'-passportfile" class="btn-tertiary js-labelFile scan-passport__input-label">
                                                                    <i class="fas fa-paperclip"></i>
                                                                    <span class="js-fileName">' .  Yii::t('app', 'Выбрать файл')  .'</span>
                                                                </label>
                                                            </div>
                                                            <div class="error__file-input">{error}</div>
                                                            <div class="success__file-input"></div>
                                                        ',
                                                            ])->fileInput([
                                                                'class' => 'input-file basket-input-file'
                                                            ])->label(false) ?>
                                                        </div>
                                                    </div>
                                                    <div class="basket__form-checkbox-not-passport">
                                                        <?= $form->field($modelOrderTourist, "[$key]not_document", ['template' => "{input}\n{label}\n{error}\n{hint}"])
                                                            ->checkbox(['class' => 'form__custom-checkbox'], false)
                                                            ->label(Yii::t('app', '<span></span>Паспорт еще не выдан'), ['class' => 'form__custom-label']) ?>

                                                    </div>
                                                </div>
                                            </div>
                                        </div>

                                    <?php } ?>

                                    <?= $form->field($modelOrderTourist, "[$key]passport_series")->hiddenInput(['value' => '-'])->label(false) ?>
                                    <?= $form->field($modelOrderTourist, "[$key]comment")->hiddenInput()->label(false) ?>
                                    <?= $form->field($modelOrderTourist, "[$key]order_id")->hiddenInput(['value' => '1'])->label(false) ?>
                                    <?= $form->field($modelOrderTourist, "[$key]passport_scan")->hiddenInput(['value' => '-'])->label(false) ?>
                                    <?= $form->field($modelOrderTourist, "[$key]photo")->hiddenInput(['value' => '-'])->label(false) ?>
                                    <?= $form->field($modelOrderTourist, "[$key]tourist_count")->hiddenInput(['value' => '0', 'class' => 'field__tourist-count'])->label(false) ?>

                                <?php } ?>

                                <?php
                                    $isAgent = Yii::$app->user->identity && (Yii::$app->user->identity->isAgent() || Yii::$app->user->identity->isSubAgent());
                                ?>
                                <?= $this->render('payment-option-form', [
                                    'price' => $tourPriceHelper->calculateSalePrice()->getPrice(),
                                    'priceAgent' => $isAgent ? $tourPriceHelper->calculatePriceForAgent()->getPrice() : false,
                                    'form' => $form,
                                    'model' => $model,
                                    'timeDeparture' => current($basket)->data->tourModel->tourAirline[0]->time_departure,
                                ]) ?>
                            <?php } ?>
                        </div>
                        <?php if (Yii::$app->user->isGuest) { ?>
                            <div class="order__customer">
                                <div class="basket__form-note-body">
                                    <?php $tourCoreOptionalServices = TourCoreServices::find()->where(['tour_core_id' => current($basket)->data->tourModel->tour_core_id])->all(); ?>
                                    <?php if (!empty($tourCoreOptionalServices)) { ?>
                                        <div class="basket__form-note-checkboxs">
                                            <div class="basket__form-note-checkboxs-title">
                                                <?= Yii::t('app', 'Примечание к заявке: услуги под запрос, не гарантировано') ?>
                                            </div>
                                            <div class="basket__form-note-checkboxs-items">
                                                <?php foreach ($tourCoreOptionalServices as $key => $tourCoreOptionalService) { ?>
                                                    <div class="note__checkbox-item">
                                                        <input type="checkbox" id="note-<?= $key ?>" name="OrderNote[<?= $key ?>][note]" value="<?= $tourCoreOptionalService->title ?>" class="form__custom-checkbox">
                                                        <label for="note-<?= $key ?>" class="form__custom-label">
                                                            <span></span>
                                                            <?= $tourCoreOptionalService->title ?>
                                                        </label>
                                                    </div>
                                                <?php } ?>
                                            </div>
                                        </div>
                                    <?php } ?>
                                    <div class="basket__form-note-textarea <?= $tourCoreOptionalServices ? 'optional_services_true' : 'optional_services_false' ?>">
                                        <div class="basket__form-note-textarea-title">
                                            <?= Yii::t('app', 'Примечание к заявке') ?>
                                        </div>
                                        <div class="note__textarea">
                                            <?= $form->field($model, 'comment')->textarea()->label(false) ?>
                                        </div>
                                    </div>
                                </div>
                                <div class="order__ttitle hidden">
                                    <?= Yii::t('app', 'Заказчик') ?>:
                                </div>
                                <div class="customer__box">
                                    <div class="customer__block">
                                        <div class="customer__block_input_box" style="display: none !important;">
                                            <div class="customer__block_input">
                                                <?= $form->field($modelOrderCustomer, "full_name", [
                                                    'template' => '{input}<div class="error-text">{error}</div>',
                                                ])->textInput([
                                                    'placeholder' =>  Yii::t('app', 'ФИО'),
                                                ])->label(false) ?>
                                            </div>
                                            <div class="customer__block_input">
                                                <?= $form->field($modelOrderCustomer, "phone", [
                                                    'template' => "{input}\n<div class='error-text'>{error}</div>\n",
                                                ])->widget(CustomPhoneInput::className(), [
                                                    'jsOptions' => [
                                                        'initialCountry' => 'KG',
                                                        'preferredCountries' => [],
                                                        'separateDialCode' => true,
                                                    ],
                                                    'options' => [
                                                        'style' => 'padding-left: 52px;',
                                                    ],
                                                ])->label(false) ?>
                                            </div>
                                            <div class="customer__block_input">
                                                <?= $form->field($modelOrderCustomer, "email", [
                                                    'template' => '{input}<div class="error-text">{error}</div>',
                                                ])->textInput([
                                                    'placeholder' =>  Yii::t('app', 'Почта'),
                                                ])->label(false) ?>
                                            </div>
                                            <div class="customer__block_input">
                                                <input type="text" placeholder="<?= Yii::t('app', 'Номер заказа') ?>" class="good" value="<?= random_int(100000, 999999) ?>"
                                                       readonly>
                                            </div>
                                        </div>
<!--                                        <div class="block__personal-data">-->
<!--                                            <div class="block__personal-main">-->
<!--                                                <input type="checkbox" name="personal-data" id="checkbox__personal-data">-->
<!--                                                <label for="personal-data">Согласен на <a href="#" class="btn-privacy-polucy btn__for-personal-data">обработку персональных данных</a></label>-->
<!--                                            </div>-->
<!--                                            <div class="block__personal-error"></div>-->
<!--                                        </div>-->
                                        <div class="basket__form-block-accept">
                                            <div class="block__accept-checkbox-personal-data">
                                                <input type="checkbox" id="block-accept__personal-data" name="personal_data" class="form__custom-checkbox">
                                                <label for="block-accept__personal-data" class="form__custom-label">
                                                    <span></span>
                                                    <?= Yii::t('app', 'Согласен на <a href="#" class="btn-privacy-polucy btn-basket-personal">обработку персональных данных</a>') ?>
                                                </label>
                                                <div class="error__personal-data"></div>
                                            </div>
                                            <div class="block__accept-checkbox-conditions">
                                                <input type="checkbox" id="block-accept__conditions" name="conditions" class="form__custom-checkbox">
                                                <label for="block-accept__conditions" class="form__custom-label">
                                                    <span></span>
                                                    <?= Yii::t('app', 'Ознакомлен с <a href="#" class="btn-offerta btn-basket-offerta">условиями оформление тура</a>') ?>
                                                </label>
                                                <div class="error__conditions"></div>
                                            </div>
                                        </div>

                                        <?php if (!Yii::$app->user->isGuest && \common\models\User::checkDetails() === true) { ?>
                                            <button class="btn btn-order-tour unique-hover-btn" type="submit"><?= Yii::t('app', 'Заказать') ?></button>
                                            <div class="btn btn-order-tour-show-modal active unique-hover-btn"><?= Yii::t('app', 'Заказать') ?></div>
                                        <?php } ?>

                                        <?php if (Yii::$app->user->isGuest) { ?>
                                            <?= $this->render('/common/notifications/order/need_auth') ?>
                                        <?php } else if (\common\models\User::checkDetails() === false) { ?>
                                            <?= $this->render('/common/notifications/order/check_details') ?>
                                        <?php } ?>

                                        <div class="info-ourclient" style="display:none; width: 100%; margin-top: 40px; background: #e581817a;padding: 10px 15px;color: #000;border-left: 4px solid #ee1d23;"><?= Yii::t('app', 'Здравствуйте, Вы наш клиент пожалуйста войдите в свой аккаунт и продолжите делать Ваш заказ.') ?></div>
                                        <div class="btn btn-order-tour-show-modal-login btn-open-popup-login" style="display: none"><?= Yii::t('app', 'Войти') ?></div>
                                    </div>
                                </div>
                            </div>
                        <?php } else { ?>
                            <div class="order__customer">
                                <div class="basket__form-note-body">
                                    <?php $tourCoreOptionalServices = TourCoreServices::find()->where(['tour_core_id' => current($basket)->data->tourModel->tour_core_id])->all(); ?>
                                    <?php if (!empty($tourCoreOptionalServices)) { ?>
                                        <div class="basket__form-note-checkboxs">
                                            <div class="basket__form-note-checkboxs-title">
                                                <?= Yii::t('app', 'Примечание к заявке: услуги под запрос, не гарантировано') ?>
                                            </div>
                                            <div class="basket__form-note-checkboxs-items">
                                                <?php foreach ($tourCoreOptionalServices as $key => $tourCoreOptionalService) { ?>
                                                    <div class="note__checkbox-item">
                                                        <input type="checkbox" id="note-<?= $key ?>" name="OrderNote[<?= $key ?>][note]" value="<?= $tourCoreOptionalService->title ?>" class="form__custom-checkbox">
                                                        <label for="note-<?= $key ?>" class="form__custom-label">
                                                            <span></span>
                                                            <?= $tourCoreOptionalService->title ?>
                                                        </label>
                                                    </div>
                                                <?php } ?>
                                            </div>
                                        </div>
                                    <?php } ?>
                                    <div class="basket__form-note-textarea <?= $tourCoreOptionalServices ? 'optional_services_true' : 'optional_services_false' ?>">
                                        <div class="basket__form-note-textarea-title">
                                            <?= Yii::t('app', 'Примечание к заявке') ?>
                                        </div>
                                        <div class="note__textarea">
                                            <?= $form->field($model, 'comment')->textarea()->label(false) ?>
                                        </div>
                                    </div>
                                </div>
                                <div class="customer__box">
                                    <div class="customer__block">
                                        <div class="basket__form-block-accept">
                                            <div class="block__accept-checkbox-personal-data">
                                                <input type="checkbox" id="block-accept__personal-data" name="personal_data" class="form__custom-checkbox">
                                                <label for="block-accept__personal-data" class="form__custom-label">
                                                    <span></span>
                                                    <?= Yii::t('app', 'Согласен на <a href="#" class="btn-privacy-polucy btn-basket-personal">обработку персональных данных</a>') ?>
                                                </label>
                                                <div class="error__personal-data"></div>
                                            </div>
                                            <div class="block__accept-checkbox-conditions">
                                                <input type="checkbox" id="block-accept__conditions" name="conditions" class="form__custom-checkbox">
                                                <label for="block-accept__conditions" class="form__custom-label">
                                                    <span></span>
                                                    <?= Yii::t('app', 'Ознакомлен с <a href="#" class="btn-offerta btn-basket-offerta">условиями оформление тура</a>') ?>
                                                </label>
                                                <div class="error__conditions"></div>
                                            </div>
                                        </div>

                                        <?php if (!Yii::$app->user->isGuest && \common\models\User::checkDetails() === true) { ?>
                                            <button class="btn btn-order-tour unique-hover-btn" type="submit"><?= Yii::t('app', 'Заказать') ?></button>
                                            <div class="btn btn-order-tour-show-modal active unique-hover-btn"><?= Yii::t('app', 'Заказать') ?></div>
                                        <?php } ?>

                                        <?php if (Yii::$app->user->isGuest) { ?>
                                            <?= $this->render('/common/notifications/order/need_auth') ?>
                                        <?php } else if (\common\models\User::checkDetails() === false) { ?>
                                            <?= $this->render('/common/notifications/order/check_details') ?>
                                        <?php } ?>
                                    </div>
                                </div>
                            </div>
                        <?php } ?>

                        <!--?= $form->field($model, 'comment')->hiddenInput()->label(false) ?-->
                        <?= $form->field($model, 'tour_core_id')->hiddenInput([
                            'value' => current($basket)->data->tourModel->tour_core_id
                        ])->label(false) ?>

                    </div>
                </div>
            <?php ActiveForm::end() ?>
        </div>
    </div>
</div>
<?php endif; ?>


<div id="alert-wrapper" class="position-absolute text-center order-confirmation-modal-window">
    <div class="container text-left">
        <div class="popupBack">
            <div class="popup popup-error">
                <div class="popup__close">
                    <svg width="16" height="16" viewBox="0 0 16 16" fill="currentColor" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" class="icon_2e34a4d">
                        <path d="M11.9 2.913A.84.84 0 0113.086 4.1L9.187 8l3.9 3.9a.84.84 0 11-1.188 1.187L8 9.187l-3.899 3.9A.84.84 0 112.912 11.9l3.9-3.9-3.9-3.9A.84.84 0 114.1 2.913l3.9 3.9 3.9-3.9z">
                        </path>
                    </svg>
                </div>
                <div class="popup__ico">
                    <svg width="24" height="24" viewBox="0 0 24 24" fill="currentColor" xmlns="http://www.w3.org/2000/svg" data-test-id="icon" class="icon_0ce8f7f icon_218ee70" aria-hidden="true">
                        <path d="M9.414 7H16V5H8l1.414 2zM9.333 8L8 9.667h1.778c0 1.748 1.22 3.333 3 3.333S16 11.582 16 9.834V8H9.333zM9.272 19.51a5.54 5.54 0 002.287.49h.882A5.56 5.56 0 0018 14.44a.44.44 0 00-.44-.44h-.417l-7.87 5.51zM15.061 14h-8.62a.44.44 0 00-.441.44 5.55 5.55 0 002.154 4.395L15.06 14z">
                        </path>
                    </svg>
                </div>
                <div class="popup__title text-center"><?= Yii::t('app', 'Внимание') ?></div>
                <div class="popup__description">
                    <?= Yii::t('app', 'Просим проверить корректность данных туристов') ?>
                    <br>
                    <br>
                    <button class="btn btn-continue unique-hover-btn"><?= Yii::t('app', 'Понятно') ?></button>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="modal-recommended">
    <?= $this->render('modals/recommended') ?>
</div>

<?php
    $this->registerJs('
        function initializeDatepicker(inputElement) {
          return new Datepicker(inputElement, {
            autohide: true,
            startView: 2,
            format: "dd.mm.yyyy",
            language: currentLang,
          });
        }
        const datepickerElements = document.querySelectorAll("input.date-input");

        datepickerElements.forEach(function (elem) {
          initializeDatepicker(elem);
        });
        
        const blockAdditionalServiceBody = document.querySelector(".additional-service-body");
        const blockAdditionalServiceItem = document.querySelector(".additional-service .additional-service-item");
        
        if (blockAdditionalServiceItem) {
            blockAdditionalServiceBody.style.display = "block";
        }
        
        document.querySelectorAll(".date-input").forEach(function(input) {
            input.addEventListener("input", function (e) {
                let value = input.value.replace(/\D/g, "");
                
                if (value.length > 8) {
                    value = value.slice(0, 8);
                }
        
                if (value.length === 8) {
                    let day = value.slice(0, 2);
                    let month = value.slice(2, 4);
                    let year = value.slice(4, 8);
                    input.value = `${day}.${month}.${year}`;
                }
            });
        });
        
        $(".form__block-person-select select").each(function () {
            let select = $(this);
            let name = select.attr("name");
            let match = name.match(/\[(\d+)\]/);
            if (!match) return;
    
            let key = match[1];
            let maleRadio = $("#gender-man-" + key);
            let femaleRadio = $("#gender-woman-" + key);

            select.on("change", function () {
                let value = select.val();
                if (value === "MR") {
                    maleRadio.prop("checked", true);
                } else if (value === "MRS") {
                    femaleRadio.prop("checked", true);
                } else {
                    maleRadio.prop("checked", false);
                    femaleRadio.prop("checked", false);
                }
            });

            maleRadio.on("change", function () {
                if ($(this).is(":checked")) {
                    let currentVal = select.val();
                    if (currentVal === "" || currentVal === "MR" || currentVal === "MRS") {
                        select.val("MR").trigger("change");
                    }
                }
            });

            femaleRadio.on("change", function () {
                if ($(this).is(":checked")) {
                    let currentVal = select.val();
                    if (currentVal === "" || currentVal === "MR" || currentVal === "MRS") {
                        select.val("MRS").trigger("change");
                    }
                }
            });
        });
        
   ', View::POS_READY);
?>

<style>
        .bascket .bascket__box .bascket__order .order .order__tourists .tourists__block .tourists__box {
            flex-flow: row wrap;
        }
        .bascket .bascket__box .bascket__order .order .order__tourists .tourists__block .tourists__box .tourists__block {
            flex: 0 1 29%;
        }
        .bascket .bascket__box .bascket__order .order .order__tourists .tourists__block .tourists__box .tourists__block input {
            width: 450px;
        }
        .bascket .bascket__box .bascket__order .order .order__tourists .tourists__block .tourists__box .tourists__block .select2-container--default .select2-selection--single .select2-selection__rendered {
            width: 450px !important;
        }
        .bascket .bascket__box .bascket__order .order .order__tourists .tourists__block .tourists__box .tourists__block .input-file-type {
            width: 450px;
        }
        @media (max-width: 1440px) {
            .bascket .bascket__box .bascket__order .order .order__tourists .tourists__block .tourists__box .tourists__block {
                flex: 0 1 28%;
            }
            .bascket .bascket__box .bascket__order .order .order__tourists .tourists__block .tourists__box .tourists__block input {
                width: 28vw;
            }
            .bascket .bascket__box .bascket__order .order .order__tourists .tourists__block .tourists__box .tourists__block .select2-container--default .select2-selection--single .select2-selection__rendered {
                width: 28vw !important;
            }
            .bascket .bascket__box .bascket__order .order .order__tourists .tourists__block .tourists__box .tourists__block .input-file-type {
                width: 28vw;
            }
        }
        @media (min-width: 1024px) and (max-width: 1300px) {
            .bascket .bascket__box {
                width: 100vw;
            }
            .bascket .bascket__box .bascket__order .order .order__tourists .tourists__block .tourists__box {
                width: 95vw;
            }
            .bascket .bascket__box .bascket__order .order .order__tourists .tourists__block .tourists__box .tourists__block {
                flex: 0 1 30%;
            }
            .bascket .bascket__box .bascket__order .order .order__tourists .tourists__block .tourists__box .tourists__block input {
                width: 31vw;
            }
            .bascket .bascket__box .bascket__order .order .order__tourists .tourists__block .tourists__box .tourists__block .select2-container--default .select2-selection--single .select2-selection__rendered {
                width: 31vw !important;
            }
            .bascket .bascket__box .bascket__order .order .order__tourists .tourists__block .tourists__box .tourists__block .input-file-type {
                width: 31vw;
            }
        }
        @media (min-width:675px) and (max-width:1024px) {
            .bascket .bascket__box .bascket__order .order .order__tourists .tourists__block .tourists__box .tourists__block {
                flex: 0 1 28%;
            }
            .bascket .bascket__box .bascket__order .order .order__tourists .tourists__block .tourists__box .tourists__block input {
                width: 28vw;
            }
            .bascket .bascket__box .bascket__order .order .order__tourists .tourists__block .tourists__box .tourists__block .select2-container--default .select2-selection--single .select2-selection__rendered {
                width: 28vw !important;
            }
            .bascket .bascket__box .bascket__order .order .order__tourists .tourists__block .tourists__box .tourists__block .input-file-type {
                width: 28vw;
            }
        }
        @media (max-width:675px) and (min-width:420px) {
            .bascket .bascket__box .bascket__order .order .order__tourists .tourists__block .tourists__box {
                flex-flow: row wrap;
            }
            .bascket .bascket__box .bascket__order .order .order__tourists .tourists__block .tourists__box .tourists__block {
                flex: 0 1 28%;
            }
            .bascket .bascket__box .bascket__order .order .order__tourists .tourists__block .tourists__box .tourists__block input {
                width: 90vw;
            }
            .bascket .bascket__box .bascket__order .order .order__tourists .tourists__block .tourists__box .tourists__block .select2-container--default .select2-selection--single .select2-selection__rendered {
                width: 90vw !important;
            }
            .bascket .bascket__box .bascket__order .order .order__tourists .tourists__block .tourists__box .tourists__block .input-file-type {
                width: 90vw;
            }
        }
        @media (max-width: 580px) {
            .select2-container--open .select2-dropdown,
            .select2-container {
                width: 170px !important;
            }
        }
        @media (max-width: 420px) {
            .bascket .bascket__box .bascket__order .order .order__tourists .tourists__block .tourists__box .tourists__block input {
                width: 90vw;
            }
            .bascket .bascket__box .bascket__order .order .order__tourists .tourists__block .tourists__box .tourists__block .select2-container--default .select2-selection--single .select2-selection__rendered {
                width: 90vw !important;
            }
            .bascket .bascket__box .bascket__order .order .order__tourists .tourists__block .tourists__box .tourists__block .input-file-type {
                width: 90vw;
            }
        }
        .additional-service-title {
            display: none;
        }
        .pulse-call__button {
            left: 3%;
        }
        #popupCall {
            left: 2%;
            right: inherit;
        }
</style>
