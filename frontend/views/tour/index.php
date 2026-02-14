<?php

use common\models\Tour;
use frontend\models\form\TourForm;
use common\models\ExchangeRate;
use yii\data\ActiveDataProvider;
use yii\data\Pagination;
use yii\web\View;
use yii\widgets\LinkPager;

/* @var $modelTourForm TourForm */
/* @var $dataProvider ActiveDataProvider */
/* @var $nearestDate array */
/* @var $guideByNearestDate array */
/* @var $graphicDate array */
/* @var $tourNights common\models\tour\TourNight[] */
/* @var $roomTypePlacement array */
/* @var $tourPlacement */
/* @var $modelCurrency ExchangeRate */

$this->title = Yii::t('app', 'Результаты поиска - Туры онлайн');
?>

<div class="functionBox page-search-tours">

    <?= $this->render('_filter_form', ['nearestDate' => $nearestDate, 'modelTourForm' => $modelTourForm]); ?>

    <div class="wrapper-graphics">
        <?= $this->render('_graphics', ['graphicDate' => $graphicDate, 'loadJs' => false]); ?>
    </div>

    <div class="search">
        <div class="search__union">
            <div class="wrapper-sidebar">
                <?= $this->render('_search-sidebar',  compact('modelTourForm', 'dataProvider', 'tourNights', 'tourPlacement')); ?>
            </div>
            <div class="container">
                <div class="search__block">
                    <div class="pre_loader_search_tour" style="display: none; justify-content: center; position: fixed; z-index: 4444; left: 50%; top: 50vh;">
                        <div style="display:flex;-webkit-flex:0 1 auto;flex:0 1 auto;-webkit-flex-direction:column;flex-direction:column;-webkit-flex-grow:1;flex-grow:1;-webkit-flex-shrink:0;flex-shrink:0;-webkit-flex-basis:25%;flex-basis:25%;max-width:25%;-webkit-align-items:center;align-items:center;-webkit-justify-content:center;justify-content:center;" data-reactid=".1.d">
                            <div data-reactid=".1.d.0">
                                <div style="width:60px;height:60px;position:relative;" data-reactid=".1.d.0.0">
                                    <div style="width:60px;height:60px;border:6px solid var(--red-color);opacity:0.4;border-radius:100%;perspective:800px;animation:anim_131668991286059 2s 0s infinite linear;animation-fill-mode:forwards;position:absolute;top:0;left:0;" data-reactid=".1.d.0.0.0"></div>
                                    <div style="width:60px;height:60px;border:6px solid var(--red-color);opacity:0.4;border-radius:100%;perspective:800px;animation:anim_141668991286059 2s 0s infinite linear;animation-fill-mode:forwards;position:absolute;top:0;left:0;" data-reactid=".1.d.0.0.1"></div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="search__items" id="search-tour-list">
                        <?= $this->render('_items-skeleton', ['style' => true]); ?>
                        <?= $this->render('_items-skeleton'); ?>
                        <?= $this->render('_items-skeleton'); ?>
                    </div>

                    <div class="search-tour-list--skeleton-views" style="display: none">
                        <?= $this->render('_items-skeleton', ['style' => true]); ?>
                        <?= $this->render('_items-skeleton'); ?>
                        <?= $this->render('_items-skeleton'); ?>
                    </div>

                    <div class="div__current-currency" style="display:none;">
                        <?php foreach ($modelCurrency as $currencyItem) {
                            echo '<div class=current__currency-' . $currencyItem->slug . '>' . $currencyItem->rate . '</div>';
                        } ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="search-filter">
        <span style="
        font-weight: 700;
        font-size: 15px;
        margin-top: -2px;
    "><?= Yii::t('app', 'Фильтры:') ?></span>
        <span style="margin: 0px 3px;margin-left: 5px;">
                <?= Yii::t('app', 'Виза:') ?>
               <a href="#" class="selected-filter-label" data-type="visa" style="
        color: #01a165;
        font-weight: 600;
    "><?= Tour::getVisaArrayForDropdown((int)($modelTourForm->visa ?? 1)) ?></a>,
        </span>
        <span style="margin: 0px 3px;">
            <?= Yii::t('app', 'Питание:') ?>
            <a href="#" class="selected-filter-label" data-type="food" style="color: #01a165;font-weight: 600;">
                <?= Tour::getFoodArrayForDropdown((int)($modelTourForm->food ?? 1)) ?>
            </a>,
        </span>
        
        <span style="margin: 0px 3px;">
            <?= Yii::t('app', 'Размещение:') ?>
            <a href="#" class="selected-filter-label" data-type="placement" style="color: #01a165;font-weight: 600;">
                <?php
                    $selectedPlacementIds = method_exists($modelTourForm, 'getSelectedTypesRoomIds')
                        ? $modelTourForm->getSelectedTypesRoomIds()
                        : [(int)($modelTourForm->types_room ?? 1)];

                    if ($selectedPlacementIds) {
                        $selectedPlacementIds = array_map('intval', (array)$selectedPlacementIds);
                        if (in_array(0, $selectedPlacementIds, true)) {
                            echo Yii::t('app', 'Все размещения');
                        } else {
                            echo implode(', ', $selectedPlacementIds);
                        }
                    } else {
                        echo Tour::getTourRooms()[(int)($modelTourForm->types_room ?? 1)] ?? '1-местное';
                    }
                ?>
            </a>
        </span>
        <a href="#" class="change-parameters"><?= Yii::t('app', 'Изменить') ?></a>
    </div>
</div>

<?php
$this->registerJs('
        $("#tour_from_btn").click();
   ', View::POS_READY);
?>

<style>
    .tour-search-pagination .page-link {
        color: var(--red-color) !important;
        outline: none !important;
        border: 0 !important;
        padding: 10px 18px;
    }
    .tour-search-pagination .active>.page-link {
        background: var(--red-color);
        border: 1px solid var(--red-color) !important;
        color: white !important;
    }
    .tour-search-pagination .page-link.active {
        background: #fff;
    }
    .page-item:first-child .page-link {
        border: 0 !important;
        background: #ffffff;
    }
    .tour-search-pagination .page-link:focus {
        box-shadow: none !important;
    }
</style>
