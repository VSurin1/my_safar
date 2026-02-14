<?php

use frontend\models\form\TourForm;
use kartik\form\ActiveForm;
use yii\web\View;
use yii\helpers\Url;
use yii\helpers\Html;
use yii\data\ArrayDataProvider;
use common\models\Tour;

/* @var $this View */
/* @var $modelTourForm TourForm */
/* @var $dataProvider ArrayDataProvider */
/* @var $tourNights common\models\tour\TourNight[] */

$tourBasket = [];
if ($dataProvider) {
    $tourBasket = $dataProvider->getModels();
}

$number_of_nights = Yii::$app->request->get('TourForm')['number_of_nights'] ?? null;
$all_number_of_nights = Yii::$app->request->get('TourForm')['all_number_of_nights'] ?? 0;
?>

<?php $form = ActiveForm::begin([
    'id' => 'sidebar-tour',
    'method' => 'GET',
    'action' => Url::to([$modelTourForm->scenario == TourForm::SCENARIO_LAST_MINUTE ? 'tour/last-minute/' : ($modelTourForm->scenario != TourForm::SCENARIO_WITHOUT_FLIGHTS ? 'tour/index/' : 'tour/without-flight/')]),
    'options' => [
        'class' => 'items-search-form',
    ],
    'fieldConfig' => [
        'options' => [
            'tag' => false,
        ],
    ],
]); ?>
    <input type="hidden" name="<?= 'page_size' ?>" value="<?= Yii::$app->request->get('page_size') ?? 10 ?>">
    <div class="search__sitebar">
        <?php
        $transferTime = $tourBasket[0]->tourCore->transfer_time;
        ?>
        <div class="sitebar__block">
            <div class="sitebar__block-filter container">
                <h1 class="sitebar__block-filter-title">
                    <span class="search-tour-h1--looking"><?= Yii::t('app', 'Подбираем туры по вашему запросу') ?></span>
                    <span class="search-tour-h1--result" style="display: none"><?= Yii::t('app', 'Найдено по вашему запросу:') ?></span>
                    <span class="skeleton-loader">
                       <svg width="65" height="20" viewBox="0 0 80 10" xmlns="http://www.w3.org/2000/svg" fill="#b5b5b5">
                            <circle cx="10" cy="10" r="3" fill-opacity="0.3">
                                <animate attributeName="r" from="5" to="5"
                                         begin="0s" dur="0.8s" values="3;4;5" calcMode="linear"
                                         repeatCount="indefinite" />
                                <animate attributeName="fill-opacity" from="0.5" to="0.5"
                                         begin="0s" dur="0.8s" values=".5;1;.5" calcMode="linear"
                                         repeatCount="indefinite" />
                            </circle>
                            <circle cx="30" cy="10" r="3"> <!-- Уменьшен отступ по оси X -->
                                <animate attributeName="r" from="5" to="5"
                                         begin="0s" dur="0.8s" values="3;4;5" calcMode="linear"
                                         repeatCount="indefinite" />
                                <animate attributeName="fill-opacity" from="1" to="1"
                                         begin="0s" dur="0.8s" values="1;.5;1" calcMode="linear"
                                         repeatCount="indefinite" />
                            </circle>
                            <circle cx="50" cy="10" r="3"> <!-- Уменьшен отступ по оси X -->
                                <animate attributeName="r" from="5" to="5"
                                         begin="0s" dur="0.8s" values="3;4;5" calcMode="linear"
                                         repeatCount="indefinite" />
                                <animate attributeName="fill-opacity" from="1" to="1"
                                         begin="0s" dur="0.8s" values="1;.5;1" calcMode="linear"
                                         repeatCount="indefinite" />
                            </circle>
                        </svg>
                    </span>
                </h1>

                <a href="#" class="sitebar__block-filter-btn"><?= Yii::t('app', 'Фильтр') ?></a>
            </div>
            <div class="loading-bar-container">
                <div class="loading-bar" id="loadingBar"></div>
            </div>
        </div>
        <div class="sitebar__block sitebar__block-slide fixed">
            <div class="sitebar__block-filter container">
                <h1 class="sitebar__block-filter-title"><?= Yii::t('app', 'Лучшие туры для вас') ?> </h1>
                <a href="#" class="sitebar__block-filter-btn"><?= Yii::t('app', 'Фильтр') ?></a>
            </div>
        </div>
        <div class="sitebar__block">
            <div class="block__filter-body block__filter-container">
                <div class="sitebar__block-close">
                    <a href="#" class="sitebar__block-close-btn">
                        <svg width="18px" height="18px" viewBox="-0.5 0 25 25" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path d="M3 21.32L21 3.32001" stroke="var(--red-color)" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                            <path d="M3 3.32001L21 21.32" stroke="var(--red-color)" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                        </svg>
                    </a>
                </div>
                <div class="filter form-filter">
                    <div class="filter__title">
                        <?= Yii::t('app', 'Виза') ?>
                    </div>
                    <div class="filter__block">
                        <div class="filter__radio_group">
                            <?php
                                $tourFormGet = Yii::$app->request->get('TourForm', []);
                                $hasVisaParam = is_array($tourFormGet) && array_key_exists('visa', $tourFormGet);
                            ?>
                            <?= $form->field($modelTourForm, 'visa', ['enableLabel' => false])
                                ->radioList(
                                    Tour::getVisaArrayForDropdown(),
                                    [
                                        'unselect' => null,
                                        'item' => function ($index, $label, $name, $checked, $value) use ($tourFormGet, $hasVisaParam) {
                                            if (!$hasVisaParam && (int)$value === 1) {
                                                $checked = true;
                                            } else if ($hasVisaParam && (string)($tourFormGet['visa'] ?? '') === (string)$value) {
                                                $checked = true;
                                            }

                                            return '
                                                <div class="radio tour-search-filter-by-has-visa">
                                                    <div class="badge">' . $label . '</div>
                                                    <label class="toggler-wrapper style-1">
                                                        ' . Html::radio($name, $checked, ['value' => $value, 'name' => $name]) . '
                                                        <div class="toggler-slider">
                                                            <div class="toggler-knob"></div>
                                                        </div>
                                                    </label>
                                                </div>
                                            ';
                                        },
                                    ]
                                );
                            ?>
                        </div>
                    </div>
                </div>
                <div class="filter form-filter">
                    <div class="filter__title">
                        <?= Yii::t('app', 'Питание') ?>
                    </div>
                    <div class="filter__block">
                        <div class="filter__radio_group">
                            <?php
                                $tourFormGet = Yii::$app->request->get('TourForm', []);
                                $hasFoodParam = is_array($tourFormGet) && array_key_exists('food', $tourFormGet);
                            ?>
                            <?= $form->field($modelTourForm, 'food', ['enableLabel' => false])
                                ->radioList(
                                    Tour::getFoodArrayForDropdown(),
                                    [
                                        'unselect' => null,
                                        'item' => function ($index, $label, $name, $checked, $value) use ($tourFormGet, $hasFoodParam) {
                                            if (!$hasFoodParam && (int)$value === 1) {
                                                $checked = true;
                                            } else if ($hasFoodParam && (string)($tourFormGet['food'] ?? '') === (string)$value) {
                                                $checked = true;
                                            }

                                            return '
                                                <div class="radio tour-search-filter-by-has-food">
                                                    <div class="badge">' . $label . '</div>
                                                    <label class="toggler-wrapper style-1">
                                                        ' . Html::radio($name, $checked, ['value' => $value, 'name' => $name]) . '
                                                        <div class="toggler-slider">
                                                            <div class="toggler-knob"></div>
                                                        </div>
                                                    </label>
                                                </div>
                                            ';
                                        },
                                    ]
                                );
                            ?>
                        </div>
                    </div>
                </div>
                <div class="filter form-filter">
                    <div class="filter__title">
                        <?= Yii::t('app', 'Тип размещения') ?>
                    </div>
                    <div class="filter__block">
                        <div class="filter__radio_group">
                            <?php
                                $typeTourRoom = Yii::$app->request->get('TourForm')['form_tour_id'] ?? null;
                                if (
                                    empty(Yii::$app->request->get('TourForm')['form_tour_id'])
                                    && Yii::$app->request->get('TourForm')['form_tour_id'] == 'all-tours'
                                ){
                                    $typeTourRoom = null;
                                }

                                $roomTypePlacement = Tour::getTourRooms(null);
                                $tourFormGet = Yii::$app->request->get('TourForm', []);
                                $hasTypesRoomParam = is_array($tourFormGet) && array_key_exists('types_room', $tourFormGet);

                                $selectedPlacementIds = method_exists($modelTourForm, 'getSelectedTypesRoomIds')
                                    ? $modelTourForm->getSelectedTypesRoomIds()
                                    : [(int)($modelTourForm->types_room ?? 1)];

                                if (empty($selectedPlacementIds)) {
                                    $selectedPlacementIds = [0];
                                }
                            ?>
                            <?= $form->field($modelTourForm, 'types_room', ['enableLabel' => false])
                                ->radioList($roomTypePlacement, [
                                    'id' => 'tourform-types_room__desc',
                                    'unselect' => null,
                                    'item' => function ($index, $label, $name, $checked, $value) use ($tourPlacement, $hasTypesRoomParam, $selectedPlacementIds) {
                                        $isChecked = in_array((int)$value, $selectedPlacementIds, true);
                                        return '
                                            <div class="radio">
                                                <div class="badge">' . $label . '</div>
                                                <label class="toggler-wrapper style-1">
                                                    ' . Html::checkbox($name, $isChecked, ['value' => $value, 'class' => 'js-types-room',]) . '
                                                    <div class="toggler-slider">
                                                        <div class="toggler-knob"></div>
                                                    </div>
                                                </label>
                                            </div>
                                        ';
                                    },
                                ]);
                            ?>
                        </div>
                        <div class="filter_block-type-rooms_notification">
                            <span>*</span> Можно выбрать несколько размещений.
                        </div>
                    </div>
                </div>
                <div class="filter">
                    <div>
                        <div class="filter__title sort">
                            <?= Yii::t('app', 'Сортировка') ?>
                        </div>
                        <div class="filter__block">
                            <?php
                                $requestedSort = (string)Yii::$app->request->get('search_tour_sort', '');
                                if (!in_array($requestedSort, ['popular', 'low_price'], true)) {
                                    $requestedSort = '';
                                }
                                $isSortPrice = filter_var(Yii::$app->request->get('is_sort_price', false), FILTER_VALIDATE_BOOLEAN);
                                $currentSort = $requestedSort ?: ($isSortPrice ? 'low_price' : 'popular');
                            ?>
                            <label class="search_tour_sort  popular">
                                <input type="radio" name="search_tour_sort" value="popular" <?= $currentSort === 'popular' ? 'checked' : '' ?>/>
                                <span><?= Yii::t('app', 'Сначала рекомендуемые') ?></span>
                            </label>
                            <label class="search_tour_sort low_price">
                                <input type="radio" name="search_tour_sort" value="low_price" <?= $currentSort === 'low_price' ? 'checked' : '' ?>/>
                                <span><?= Yii::t('app', 'Сначала дешёвые') ?></span>
                            </label>
                        </div>
                    </div>
                    <div class="footer__block" style="margin-top: 54px;">
                        <a href="#" id="btn-filter-sidebar-search-tours" class="sitebar__block-filter-btn mt-3" style="max-width: 210px; display: flex; align-items: center; justify-content: center;">
                            <?= Yii::t('app', 'Найти') ?>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
<?php ActiveForm::end(); ?>
