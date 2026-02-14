<?php

use common\models\Country;
use common\models\Hotel;
use common\models\Package;
use common\models\TourCore;
use common\models\TransferType;
use kartik\select2\Select2;
use mihaildev\ckeditor\CKEditor;
use yii\helpers\ArrayHelper;
use kartik\depdrop\DepDrop;
use yii\helpers\Url;
use common\models\City;
use yii\helpers\Html;

/* @var $this yii\web\View */
/* @var $model common\models\TourCore */
/* @var $modelTourHotels common\models\TourHotel[] */
/* @var $form kartik\form\ActiveForm */
/* @var $tourCoreCountryFrom common\models\tour\TourCoreCountryFrom[] */
/* @var $tourCoreCountryTo common\models\tour\TourCoreCountryTo[] */
/* @var $tourCoreCityFrom common\models\tour\TourCoreCityFrom[] */
/* @var $tourCoreCityTo common\models\tour\TourCoreCityTo[] */
/* @var $tourNight common\models\tour\TourNight[] */
/* @var $tourCoreTypeRooms common\models\TourCoreTypeRooms[] */
?>

    <div class="row">
        <div class="col-lg-12">
            <div class="panel panel-default">
                <div class="panel-body">
                    <?= $form->field($model, 'status')->widget(Select2::class, [
                        'data' => TourCore::getBasicStatuses(),
                        'theme' => Select2::THEME_DEFAULT,
                        'hideSearch' => true,
                    ]) ?>

                    <?= $form->field($model, 'is_flight')->hiddenInput(['value'=> 1])->label(false) ?>

                    <?= $form->field($model, 'title')->textInput(['maxlength' => true]) ?>

                    <?= $form->field($tourCoreCountryFrom[0], 'country_id')->widget(Select2::class, [
                        'data' => Country::getArrayForDropdown([], false),
                        'theme' => Select2::THEME_DEFAULT,
                        'options' => [
                            'value' => ArrayHelper::getColumn($tourCoreCountryFrom, 'country_id'),
                            'multiple' => true,
                        ],
                    ])->label('Страна отправления') ?>

                    <?php
                    $depTourCoreCountryFrom = [
                        'tourcorecountryfrom-country_id',
                    ];
                    if (Yii::$app->controller->action->id === 'update') {
                        $depTourCoreCountryFrom = array_merge($depTourCoreCountryFrom, ['tourcore-id']);
                    }
                    ?>
                    <?= $form->field($tourCoreCityFrom[0], "city_id")->widget(DepDrop::class, [
                        'type' => DepDrop::TYPE_SELECT2,
                        'data' => ArrayHelper::getColumn(City::getArrayForDropdownForCountries(ArrayHelper::map($tourCoreCountryFrom, 'id', 'country_id')), 'name'),
                        'options' => [
                            'multiple' => true,
                        ],
                        'select2Options' => [
                            'theme' => Select2::THEME_DEFAULT,
                        ],
                        'pluginOptions' => [
                            'skipDep' => true,
                            'depends' => $depTourCoreCountryFrom,
                            'url' => Url::to(['/tour-core/sub-city-from']),
                            'initialize' => true,
                        ]
                    ])->label('Город отправления') ?>

                    <?= $form->field($tourCoreCountryTo[0], 'country_id')->widget(Select2::class, [
                        'data' => Country::getArrayForDropdown([], false),
                        'theme' => Select2::THEME_DEFAULT,
                        'options' => [
                            'value' => ArrayHelper::getColumn($tourCoreCountryTo, 'country_id'),
                            'multiple' => true,
                        ],
                    ])->label('Страна (где будет тур)') ?>

                    <?php
                    $depTourCoreCityTo = [
                        'tourcorecountryto-country_id',
                    ];
                    if (Yii::$app->controller->action->id === 'update') {
                        $depTourCoreCityTo = array_merge($depTourCoreCityTo, ['tourcore-id']);
                    }
                    ?>
                    <?= $form->field($tourCoreCityTo[0], "city_id")->widget(DepDrop::class, [
                        'type' => DepDrop::TYPE_SELECT2,
                        'data' => ArrayHelper::getColumn(City::getArrayForDropdownForCountries(ArrayHelper::map($tourCoreCountryTo, 'id', 'country_id')), 'name'),
                        'options' => [
                            'multiple' => true,
                        ],
                        'select2Options' => [
                            'theme' => Select2::THEME_DEFAULT,
                        ],
                        'pluginOptions' => [
                            'skipDep' => true,
                            'depends' => $depTourCoreCityTo,
                            'url' => Url::to(['/tour-core/sub-city-to']),
                            'initialize' => true,
                        ]
                    ])->label('Город (где будет тур)') ?>

                    <?= $form->field($model, 'number_of_nights')->textInput(['type' => 'number', 'maxlength' => true]) ?>

                    <?= $form->field($model, 'company_name')->textInput(['maxlength' => true]) ?>

                    <div id="fieldHotelContainer">
                        <?= $form->field($modelTourHotels[0], 'hotel_id')->widget(Select2::class, [
                            'data' => Hotel::getArrayForDropdown(false),
                            'theme' => Select2::THEME_DEFAULT,
                            'options' => [
                                'value' => ArrayHelper::getColumn($modelTourHotels, 'hotel_id'),
                                'placeholder' => 'Выбирите отели...',
                                'multiple' => true,
                            ],
                        ]) ?>
                    </div>

                    <?= $form->field($model, 'type_tour')->hiddenInput(['value' => $model::TYPE_TOUR_PILGRIMAGE])->label(false) ?>

                    <?= $form->field($model, 'transfer_id')->widget(Select2::class, [
                        'data' => TransferType::getArrayForDropdown(false),
                        'theme' => Select2::THEME_DEFAULT,
                        'hideSearch' => true,
                        'options' => [
                            'placeholder' => 'Выбирите трансфер...',
                        ]
                    ]) ?>

                    <?= $form->field($model, 'package_id')->widget(Select2::class, [
                        'data' => Package::getArrayForDropdown(false),
                        'theme' => Select2::THEME_DEFAULT,
                        'hideSearch' => true,
                        'options' => [
                            'placeholder' => 'Выбирите пакет...',
                        ]
                    ]) ?>

                    <div style="display: none;">
                        <?= $form->field($model, 'tour_with_free_placement')->radioList(
                            [
                                $model::NOT_FREE_PLACEMENT => 'Нет',
                                $model::FREE_PLACEMENT => 'Да',
                            ],
                            [
                                'item' => function ($index, $label, $name, $checked, $value) use ($model) {
                                    if ($model->isNewRecord && $model->tour_with_free_placement === null) {
                                        $checked = ($value == $model::NOT_FREE_PLACEMENT);
                                    }
                                    return
                                        '<div class="radio"><label>' . Html::radio($name, $checked, ['value' => $value]) . $label . '</label></div>';
                                },
                            ]
                        )->label('Тур с бесплатным размещением?');
                        ?>
                    </div>

                    <?= $form->field($model, 'types_room')->hiddenInput(['value'=> 1])->label(false) ?>

                    <?= $this->render('_form-type-rooms', compact('model', 'form', 'tourCoreTypeRooms')) ?>

                    <ul class="nav nav-tabs">
                        <li class="active"><a data-toggle="tab" href="#photo-ru">Фото тура (ru)</a></li>
                        <li><a data-toggle="tab" href="#photo-en">Фото тура (en)</a></li>
                    </ul>
                    <div class="tab-content">
                        <div id="photo-ru" class="tab-pane fade in active">
                            <div class="panel panel-default">
                                <div class="panel-body">
                                    <?= $form->field($model, 'tourLogo')->fileInput(['id' => 'tour-logo-input'])->label('Фото тура (на странице выдачи)') ?>

                                    <?php if ($model->logo) { ?>
                                        <img src="<?= $model->getTourLogoLink() ?>" style="height: 50px" id="tour-logo-image-tag">
                                    <?php } ?>
                                </div>
                            </div>
                        </div>
                        <div id="photo-en" class="tab-pane fade">
                            <div class="panel panel-default">
                                <div class="panel-body">
                                    <?= $form->field($model, 'tourEnLogo')->fileInput(['id' => 'english-tour-logo-input'])->label('Фото тура (на странице выдачи)') ?>

                                    <?php if ($model->en_logo) { ?>
                                        <img src="<?= $model->getTourEnLogoLink() ?>" style="height: 50px" id="english-tour-logo-image-tag">
                                    <?php } ?>
                                </div>
                            </div>
                        </div>
                    </div>

                    <?= $form->field($model, 'id')->hiddenInput()->label(false); ?>
                </div>
            </div>
        </div>
    </div>

    <style>
        .s2-togall-button.s2-togall-select,
        .s2-togall-button.s2-togall-unselect,
        #select2-tourcorecityfrom-city_id-results li:first-child,
        #select2-tourcorecityto-city_id-results li:first-child {
            display: none;
        }
    </style>

<?php

$js = <<<JS
    // fix bug
    $('body').on('depdrop:change', '.remove-disabled', function() {
        $(this).removeAttr('disabled');
    });
    
    // is_flight 
    $('#is_flight input[type="checkbox"]').on('change', function() {
        var checkboxes = $('#is_flight input[type="checkbox"]');
        var checked = checkboxes.filter(':checked');
        
        if (checked.length > 1) {
          checkboxes.prop('checked', false);
          $(this).prop('checked', true);
        }
    });
  
    $('#tour-form').submit(function(event) {
        var fileInput = $('#tour-logo-input');
        var errorMessage = fileInput.closest('.form-group').find('.help-block');
        var hasSuccessClass = fileInput.closest('.form-group').hasClass('has-success');
    
        if (fileInput[0].files.length === 0 && $.trim($('#tour-logo-image-tag').attr('src')) == '') {
            errorMessage.html('Поле обязательное');
            
            if (hasSuccessClass) {
                fileInput.closest('.form-group').removeClass('has-success').addClass('has-error');
            }
    
            event.preventDefault();
        } else {
            errorMessage.html('');
    
            if (!hasSuccessClass) {
                fileInput.closest('.form-group').removeClass('has-error').addClass('has-success');
            }
        }
    });
    
    $(document).ready(function () {
        toggleCheckboxBasedOnText($('#fieldDescriptionTourContainer textarea').val());

        function toggleCheckboxBasedOnText(text) {
            if (text.trim() !== '') {
                var checkbox = $('#toggleHotelWithDescriptionCheckbox');
                checkbox.prop('checked', text.trim() !== '');
               
                $('#fieldHotelContainer').hide();
                $('#fieldDescriptionTourContainer').show();
            }
        }
        
        $('#toggleHotelWithDescriptionCheckbox').change(function () {
            var fieldHotelContainer = $('#fieldHotelContainer');
            var fieldDescriptionTourContainer = $('#fieldDescriptionTourContainer');
    
            if ($(this).prop('checked')) {
                fieldHotelContainer.hide();
                fieldDescriptionTourContainer.show();
                fieldHotelContainer.find('select').val(null).trigger('change');
            } else {
                fieldHotelContainer.show();
                fieldDescriptionTourContainer.hide();
                CKEDITOR.instances['tourcore-main_tour_text'].setData('');
            }
        });
    });
JS;

$this->registerJs($js);