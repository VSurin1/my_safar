<?php

use kartik\form\ActiveForm;
use yii\web\View;
use yii\data\ArrayDataProvider;

/* @var $this View */
/* @var $dataProvider ArrayDataProvider */
/* @var $modelAviaTicketSearch common\models\avia\search\AviaTicketForUserSearch */
?>

<?php $form = ActiveForm::begin([
    'id' => 'sidebar-avia',
    'method' => 'GET',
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
        <div class="sitebar__block">
            <div class="sitebar__block-filter container">
                <h1 class="sitebar__block-filter-title"><?= Yii::t('app', 'Вы искали') ?>: </h1>
                <a href="#" class="sitebar__block-filter-btn"><?= Yii::t('app', 'Фильтр') ?></a>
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
                        <?= Yii::t('app', 'Тип') ?>
                    </div>
                    <div class="filter__block">
                        <div class="filter__radio_group">
                            <div class="radio">
                                <div class="badge"><?= Yii::t('app', 'Прямой') ?></div>
                                <label class="toggler-wrapper style-1">
                                    <input type="radio" name="SearchAviaForm[type]" value="1">
                                    <div class="toggler-slider">
                                        <div class="toggler-knob"></div>
                                    </div>
                                </label>
                            </div>
                            <div class="radio">
                                <div class="badge"><?= Yii::t('app', 'С пересадкой') ?></div>
                                <label class="toggler-wrapper style-1">
                                    <input type="radio" name="SearchAviaForm[type]" value="2">
                                    <div class="toggler-slider">
                                        <div class="toggler-knob"></div>
                                    </div>
                                </label>
                            </div>
                            <div class="radio">
                                <div class="badge"><?= Yii::t('app', 'Показать все типы') ?></div>
                                <label class="toggler-wrapper style-1">
                                    <input type="radio" name="SearchAviaForm[type]" value="" checked>
                                    <div class="toggler-slider">
                                        <div class="toggler-knob"></div>
                                    </div>
                                </label>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="filter form-filter">
                    <div class="filter__title">
                        <?= Yii::t('app', 'Период') ?>
                    </div>
                    <div class="filter__block">
                        <div class="filter__radio_group">
                            <div class="radio">
                                <div class="badge"><?= Yii::t('app', 'Утром') ?></div>
                                <label class="toggler-wrapper style-1">
                                    <input type="radio" name="SearchAviaForm[period]" value="1">
                                    <div class="toggler-slider">
                                        <div class="toggler-knob"></div>
                                    </div>
                                </label>
                            </div>
                            <div class="radio">
                                <div class="badge"><?= Yii::t('app', 'Днем') ?></div>
                                <label class="toggler-wrapper style-1">
                                    <input type="radio" name="SearchAviaForm[period]" value="2">
                                    <div class="toggler-slider">
                                        <div class="toggler-knob"></div>
                                    </div>
                                </label>
                            </div>
                            <div class="radio">
                                <div class="badge"><?= Yii::t('app', 'Вечер') ?></div>
                                <label class="toggler-wrapper style-1">
                                    <input type="radio" name="SearchAviaForm[period]" value="3">
                                    <div class="toggler-slider">
                                        <div class="toggler-knob"></div>
                                    </div>
                                </label>
                            </div>
                            <div class="radio">
                                <div class="badge"><?= Yii::t('app', 'Ночью') ?></div>
                                <label class="toggler-wrapper style-1">
                                    <input type="radio" name="SearchAviaForm[period]" value="4">
                                    <div class="toggler-slider">
                                        <div class="toggler-knob"></div>
                                    </div>
                                </label>
                            </div>
                            <div class="radio">
                                <div class="badge"><?= Yii::t('app', 'Показать все периоды') ?></div>
                                <label class="toggler-wrapper style-1">
                                    <input type="radio" name="SearchAviaForm[period]" value="" checked>
                                    <div class="toggler-slider">
                                        <div class="toggler-knob"></div>
                                    </div>
                                </label>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="filter form-filter">
                    <div class="filter__title">
                        <?= Yii::t('app', 'Класс') ?>
                    </div>
                    <div class="filter__block">
                        <div class="filter__radio_group">
                            <?php $isCheckedBusiness = !empty($_GET['SearchAviaForm']['class']) && $_GET['SearchAviaForm']['class'] == 'business' ? 'checked' : '' ?>
                            <?php $isCheckedEconomy = !empty($_GET['SearchAviaForm']['class']) && $_GET['SearchAviaForm']['class'] == 'economy' ? 'checked' : '' ?>
                            <div class="radio">
                                <div class="badge"><?= Yii::t('app', 'Бизнес') ?></div>
                                <label class="toggler-wrapper style-1">
                                    <input type="radio" name="SearchAviaForm[class_service]" value="business" <?= $isCheckedBusiness ?> >
                                    <div class="toggler-slider">
                                        <div class="toggler-knob"></div>
                                    </div>
                                </label>
                            </div>
                            <div class="radio">
                                <div class="badge"><?= Yii::t('app', 'Эконом') ?></div>
                                <label class="toggler-wrapper style-1">
                                    <input type="radio" name="SearchAviaForm[class_service]" value="economy" <?= $isCheckedEconomy ?> >
                                    <div class="toggler-slider">
                                        <div class="toggler-knob"></div>
                                    </div>
                                </label>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="filter form-filter">
                    <div class="filter__title">
                        <?= Yii::t('app', 'Багаж') ?>
                    </div>
                    <div class="filter__block">
                        <div class="filter__radio_group">
                            <div class="radio">
                                <div class="badge"><?= Yii::t('app', 'Ручная кладь') ?></div>
                                <label class="toggler-wrapper style-1">
                                    <input type="radio" name="SearchAviaForm[luggage]" value="hand">
                                    <div class="toggler-slider">
                                        <div class="toggler-knob"></div>
                                    </div>
                                </label>
                            </div>
                            <div class="radio">
                                <div class="badge"><?= Yii::t('app', 'Багаж') ?></div>
                                <label class="toggler-wrapper style-1">
                                    <input type="radio" name="SearchAviaForm[luggage]" value="luggage">
                                    <div class="toggler-slider">
                                        <div class="toggler-knob"></div>
                                    </div>
                                </label>
                            </div>
                            <div class="radio">
                                <div class="badge"><?= Yii::t('app', 'Негабаритный багаж') ?></div>
                                <label class="toggler-wrapper style-1">
                                    <input type="radio" name="SearchAviaForm[luggage]" value="oversize">
                                    <div class="toggler-slider">
                                        <div class="toggler-knob"></div>
                                    </div>
                                </label>
                            </div>
                            <div class="radio">
                                <div class="badge"><?= Yii::t('app', 'Показать все типы багажа') ?></div>
                                <label class="toggler-wrapper style-1">
                                    <input type="radio" name="SearchAviaForm[luggage]" value="" checked>
                                    <div class="toggler-slider">
                                        <div class="toggler-knob"></div>
                                    </div>
                                </label>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="filter form-filter">
                    <div class="filter__title">
                        <?= Yii::t('app', 'Авиакомпании') ?>
                    </div>
                    <div class="filter__block">
                        <div class="filter__radio_group">
                            <?php  $aviaAirlines = \common\models\avia\AviaAirline::getArrayAviaAirlineForDropdown(); ?>
                            <?php foreach ($aviaAirlines as $key => $aviaAirline) { ?>
                                <div class="radio">
                                    <div class="badge"><?= $aviaAirline ?></div>
                                    <label class="toggler-wrapper style-1">
                                        <input type="radio" name="SearchAviaForm[airline]" value="<?= $key ?>">
                                        <div class="toggler-slider">
                                            <div class="toggler-knob"></div>
                                        </div>
                                    </label>
                                </div>
                            <?php } ?>
                            <div class="radio">
                                <div class="badge"><?= Yii::t('app', 'Показать все авиакомпании') ?></div>
                                <label class="toggler-wrapper style-1">
                                    <input type="radio" name="SearchAviaForm[airline]" value="" checked>
                                    <div class="toggler-slider">
                                        <div class="toggler-knob"></div>
                                    </div>
                                </label>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
<?php ActiveForm::end(); ?>