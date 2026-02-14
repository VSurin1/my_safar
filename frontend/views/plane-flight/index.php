<?php
/* @var $this yii\web\View */
/* @var $model frontend\models\form\CompositeFlightForm */
/* @var $flightModels frontend\models\form\FlightForm[] */

/* @var $dataProvider ArrayDataProvider */

use frontend\widgets\Loader;
use sjaakp\loadmore\LoadMorePager;
use yii\bootstrap4\Html;
use common\models\Airport;
use kartik\date\DatePicker;
use kartik\select2\Select2;
use kartik\form\ActiveForm;
use common\models\PlaceClass;
use yii\data\ArrayDataProvider;
use frontend\assets\FlightAsset;
use kidzen\dynamicform\DynamicFormWidget;
use yii\web\JsExpression;
use yii\widgets\ListView;
use yii2mod\slider\IonSlider;

FlightAsset::register($this);

$airports = Airport::getArrayForDropdown();
$placeClasses = PlaceClass::getArrayForDropdown();

$this->title = 'Групповые авиабилеты';
$this->params['breadcrumbs'][] = $this->title;
?>
<section class="inner-page-wrapper">
    <div class="container">
        <div class="inner-page-wrapper__inner">
            <div class="row">
                <?= $this->render('../layouts/_sidebar') ?>
                <div class="col-lg-9">
                    <?= $this->render('../layouts/_breadcrumbs') ?>

                    <?php $form = ActiveForm::begin(['id' => 'flight', 'options' => ['class' => 'items-search-form'], 'method' => 'GET', 'action' => ['plane-flight/index']]); ?>

                    <?php DynamicFormWidget::begin([
                        'widgetContainer' => 'dynamicform_wrapper', // required: only alphanumeric characters plus "_" [A-Za-z0-9_]
                        'widgetBody' => '.container-items', // required: css class selector
                        'widgetItem' => '.items-search-form__select-line', // required: css class
                        'min' => 1, // 0 or 1 (default 1)
                        'insertButton' => '.add-item', // css class
                        'deleteButton' => '.remove-item', // css class
                        'model' => $flightModels[0],
                        'formId' => 'flight',
                        'formFields' => [
                            'from',
                            'to',
                            'date',
                        ],
                    ]); ?>
                    <div class="container-items">
                        <?php foreach ($flightModels as $i => $flightModel): ?>
                            <div class="items-search-form__select-line mb-2">
                                <div class="items-search-form__select-line-inner">

                                    <?= $form->field($flightModel, "[{$i}]from")->widget(Select2::class, [
                                        'theme' => Select2::THEME_DEFAULT,
                                        'data' => $airports,
                                        'options' => [
                                            'placeholder' => 'Аэропорт отправления',
                                            'class' => 'from',
                                        ],
                                    ])->label(false); ?>

                                    <?= $form->field($flightModel, "[{$i}]to")->widget(Select2::class, [
                                        'theme' => Select2::THEME_DEFAULT,
                                        'data' => $airports,
                                        'options' => [
                                            'placeholder' => 'Аэропорт прибытия',
                                            'class' => 'to',
                                        ],
                                    ])->label(false); ?>

                                    <?= $form->field($flightModel, "[{$i}]date", [
                                    ])->widget(DatePicker::class, [
                                        'type' => DatePicker::TYPE_INPUT,
                                        'pluginOptions' => [
                                            'autoclose' => true,
                                            'startDate' => date('d.m.Y')
                                        ],
                                        'options' => [
                                            'placeholder' => 'Дата вылета',
                                            'autocomplete' => 'off',
                                            'class' => 'date-50',
                                        ],
                                    ])->label(false); ?>
                                </div>

                                <div class="ml-1 d-flex align-items-center">
                                    <?= Html::button('-', [
                                        'class' => [
                                            'btn',
                                            'btn-outline-danger',
                                            'remove-item'
                                        ],
                                        'style' => [
                                            'width' => '38px',
                                            'height' => '38px'
                                        ],
                                    ]) ?>
                                </div>
                                <div class="ml-5 d-flex align-items-center">
                                    <?= Html::button('+', [
                                        'class' => [
                                            'btn',
                                            'btn-outline-success',
                                            'add-item'
                                        ],
                                        'style' => [
                                            'width' => '38px',
                                            'height' => '38px'
                                        ],
                                    ]) ?>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                    <?php DynamicFormWidget::end(); ?>

                    <div class="items-search-form__numbers">
                        <span class="items-search-form__numbers-title">Пассажиры:</span>
                        <div class="items-search-form__numbers-spinner">
                            <span>Взрослых</span><?= $form->field($model, 'numberOfPassengers', [
                                'showHints' => false,
                            ])->textInput([
                                'type' => 'number',
                                'min' => 1,
                            ])->label(false) ?>
                        </div>
                    </div>

                    <div class="items-search-form__ranges items-search-form__ranges_2">
                        <div class="items-search-form__ranges-icon"><img src="/img/items-pages-icons/icon-1.png"
                                                                         alt="#"></div>
                        <span class="items-search-form__ranges-title">Перелет:</span>
                        <div class="items-search-form__ranges-list">
                            <div class="items-search-form__ranges-item">
                                <span class="items-search-form__ranges-item-title">Вылет</span>
                                <?= $form->field($model, "departureTimeRange")->widget(IonSlider::class, [
                                    'type' => IonSlider::TYPE_DOUBLE,
                                    'pluginOptions' => [
                                        'min' => 0,
                                        'max' => 86400,
                                        'step' => 60 * 30,
                                        'prettify' => new JsExpression('prettifyDepartureTime'),
                                    ]
                                ])->label(false); ?>
                            </div>
                            <div class="items-search-form__ranges-item">
                                <span class="items-search-form__ranges-item-title">В пути</span>
                                <?= $form->field($model, "travelTimeRange")->widget(IonSlider::class, [
                                    'type' => IonSlider::TYPE_DOUBLE,
                                    'pluginOptions' => [
                                        'min' => ($model->minTravelTimeInSecond ? $model->minTravelTimeInSecond : 0),
                                        'max' => ($model->maxTravelTimeInSecond ? $model->maxTravelTimeInSecond : 60 * 60 * 24 * 3),
                                        'step' => 60 * 30,
                                        'prettify' => new JsExpression('prettifyTravelTime'),

                                    ]
                                ])->label(false); ?>
                            </div>
                        </div>
                    </div>

                    <button type="submit" style="width: 100%">Найти</button>

                    <?php ActiveForm::end() ?>
                    <?php /* Form end */ ?>
                    <?php if ($dataProvider): ?>
                        <div class="results-wrapper">
                            <div class="results-wrapper__topline">
                                <div class="results-wrapper__count">
                                    Найдено:
                                    <span class="results-wrapper__count-number"><?= Yii::t('app', '{n, plural, =0{# результатов} one{# результат} few{# результата} many{# результатов} other{# результатов}}', ['n' => $dataProvider->totalCount]) ?></span>
                                </div>
                                <a href="#" class="results-wrapper__sort-bttn active d-none"></a>
                            </div>
                            <?php /* Start result */ ?>
                            <div class="results-wrapper__list">
                                <div class="results-wrapper__list-inner position-relative">
                                    <?= Loader::widget(['id' => 'flight-list-view-loader']); ?>
                                    <?= ListView::widget([
                                        'dataProvider' => $dataProvider,
                                        'itemView' => '_item',
                                        'pager' => [
                                            'id' => 'flight-load-more',
                                            'class' => LoadMorePager::class,
                                            'label' => 'Ещё' . Html::tag('br') . Html::img('/img/items-pages-icons/icon-2.png'),
                                            'indicator' => '#flight-list-view-loader',
                                            'options' => [
                                                'class' => 'results-wrapper__show-more',
                                            ]
                                        ],
                                        'sorter' => [
                                            'linkOptions' => [
                                                'class' => 'nav-link',
                                            ],
                                            'options' => [
                                                'itemOptions' => [
                                                    'class' => 'nav-item',
                                                ],
                                                'class' => 'nav'
                                            ],
                                        ],
                                        'summary' => '<div class="summary results-wrapper__count results-wrapper__count-number mb-1">Показано {begin, number}-<span class="summary-end">{end, number}</span>.</div>',
                                    ]); ?>
                                </div>
                            </div>
                            <?php /* End result*/ ?>
                        </div>
                    <?php endif; ?>

                </div>
            </div>
        </div>
    </div>
</section>
