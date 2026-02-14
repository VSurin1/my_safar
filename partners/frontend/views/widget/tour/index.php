<?php

use partners\frontend\assets\widget\CommonAssets;
use partners\frontend\assets\widget\pages\tour\IndexAssets;
use common\models\RoomTypePlacement;
use partners\frontend\models\search\TourSearch;
use frontend\helpers\Words;
use yii\web\View;
use yii\helpers\Html;

/* @var $dataProvider yii\data\ActiveDataProvider */
/* @var $searchModel TourSearch */
/* @var $linkImageDir string */
/* @var $days array */
/* @var $hotels array */
/* @var $this View */
/* @var $allTemperatureMekka array */
/* @var $allTemperatureMedina array */

CommonAssets::register($this);
IndexAssets::register($this);
?>

<div class="section-space--sm">
    <div class="container-xl container">
        <div class="row g-4">
            <div class="col-lg-4 order-2 order-lg-1 d-none">
                <div class="py-6 px-8 bg-neutral-0 rounded-4 box-shadow">
                    <h4 class="mb-0">Фильтр</h4>
                    <div class="hr-dashed my-6 opacity-50"></div>
                    <p class="mb-4 clr-neutral-700 fs-20 fw-medium">Дней</p>
                    <ul class="list gap-2">
                        <?php foreach ($days as $key => $item) { ?>
                            <li>
                                <div class="d-flex align-items-center gap-3">
                                    <?=
                                        Html::radio(
                                            'count_night',
                                            ($item['days'] == $searchModel->number_of_nights),
                                            [
                                                'class' => 'custom-checkbox widget-page-tour-index-filter-night custom-checkbox--rounded flex-shrink-0',
                                                'id' => 'count_night_' . $item['id'],
                                                'value' => $item['days']
                                            ]
                                        )
                                    ?>
                                    <label class="clr-neutral-500" for="count_night_<?= $item['id'] ?>">
                                        <?= Words::trueWordForm($item['days'], 'ночь', 'ночи', 'ночей') ?>
                                    </label>
                                </div>
                            </li>
                        <?php } ?>
                    </ul>
                    <div class="hr-dashed my-6 opacity-50"></div>
                    <p class="mb-4 clr-neutral-700 fs-20 fw-medium">Тип размещения</p>
                    <ul class="list gap-3">
                        <?php foreach (RoomTypePlacement::getPackagesForDropdown() as $key => $item) { ?>
                            <li>
                                <div class="d-flex align-items-center gap-3">
                                    <?=
                                        Html::radio(
                                            'type_room',
                                            ($key == $searchModel->types_room),
                                            [
                                                'class' => 'custom-checkbox widget-page-tour-index-filter-type-room custom-checkbox--rounded flex-shrink-0',
                                                'id' => 'type_room_' . $key,
                                                'value' => $key,
                                                'data-title' => $item,
                                            ]
                                        )
                                    ?>
                                    <label class="clr-neutral-500 flex-grow-1 d-flex align-items-center justify-content-between"
                                           for="type_place_<?= $key ?>">
                                        <span class="d-inline-block">
                                            <?= $item ?>
                                        </span>
                                    </label>
                                </div>
                            </li>
                        <?php } ?>
                    </ul>
                    <div class="hr-dashed my-6 opacity-50"></div>
                    <p class="mb-4 clr-neutral-700 fs-20 fw-medium"> Сортировка </p>
                    <ul class="list gap-3">
                        <li>
                            <div class="d-flex align-items-center gap-3">
                                <input class="custom-checkbox custom-checkbox--rounded flex-shrink-0" name="sort" type="radio"
                                       id="sort_asc" checked>
                                <label class="clr-neutral-500 flex-grow-1 d-flex align-items-center justify-content-between"
                                       for="sort_asc">
                                    <span class="d-inline-block"> Сначала рекомендуемые</span>
                                </label>
                            </div>
                        </li>
                        <li>
                            <div class="d-flex align-items-center gap-3">
                                <input class="custom-checkbox custom-checkbox--rounded flex-shrink-0" name="sort" type="radio"
                                       id="sort_desc" disabled >
                                <label class="clr-neutral-500 flex-grow-1 d-flex align-items-center justify-content-between"
                                       for="sort_desc">
                                    <span class="d-inline-block">Сначала дешёвые</span>
                                </label>
                            </div>
                        </li>
                    </ul>
                </div>
            </div>
            <div class="col-lg-12 order-1 order-lg-2">
                <div class="row g-4">
                    <div class="widget-page-tour-index-content">
                        <?= $this->render('_list_tour', [
                                'dataProvider' => $dataProvider,
                                'linkImageDir' => $linkImageDir,
                                'searchModel' => $searchModel,
                                'allTemperatureMekka' => $allTemperatureMekka,
                                'allTemperatureMedina' => $allTemperatureMedina,
                        ]); ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div id="widget-container-5ef9b197c865f-view">

</div>