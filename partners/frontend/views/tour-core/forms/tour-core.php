<?php

use common\models\Country;
use common\models\City;
use common\models\Hotel;
use common\models\Package;
use common\models\TransferType;
use yii\widgets\ActiveForm;
use kartik\select2\Select2;
use yii\helpers\ArrayHelper;
use kartik\depdrop\DepDrop;
use yii\helpers\Url;
use common\models\TourCore;
use yii\helpers\Html;
use mihaildev\ckeditor\CKEditor;

/* @var $form ActiveForm */
/* @var $tourCoreModel common\models\TourCore */
/* @var $tourCoreCountryFrom common\models\tour\TourCoreCountryFrom[] */
/* @var $tourCoreCityFrom common\models\tour\TourCoreCityFrom[] */
/* @var $tourCoreCountryTo common\models\tour\TourCoreCountryTo[] */
/* @var $tourCoreCityTo common\models\tour\TourCoreCityTo[] */
/* @var $modelTourHotels common\models\TourHotel[] */
/* @var $tourCoreTypeRooms common\models\TourCoreTypeRooms[] */
?>

<div class="row">
    <div class="col-lg-12">
        <div class="border border-3 p-4 rounded">
            <?= $form->field($tourCoreModel, 'is_flight')->checkboxList([TourCore::IS_FLIGHT => 'С перелетом', TourCore::NOT_FLIGHT => 'Без перелета'], ['id' => 'is_flight']) ?>

            <div class="mb-3">
                <?= $form->field($tourCoreModel, 'title', [
                    'labelOptions' => ['class' => 'form-label'],
                ])->textInput([
                    'autofocus' => true,
                    'placeholder' => 'Укажите название',
                ]) ?>
            </div>
            <div class="mb-3">
                <div>
                    <?= $form->field($tourCoreCountryFrom[0], 'country_id')->widget(Select2::class, [
                        'data' => Country::getArrayForDropdown([], false),
                        'theme' => Select2::THEME_DEFAULT,
                        'options' => [
                            'value' => ArrayHelper::getColumn($tourCoreCountryFrom, 'country_id'),
                            'multiple' => true,
                        ],
                        'pluginOptions' => [
                            'allowClear' => true
                        ],
                    ])->label('Страна отправления') ?>
                </div>
            </div>
            <div class="mb-3">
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
                    'data' => ArrayHelper::getColumn(
                        City::getArrayForDropdownForCountries(
                            ArrayHelper::map($tourCoreCountryFrom, 'id', 'country_id'),
                            false
                        ),
                        'name'
                    ),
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
                        'loadingText' => 'Загрузка ...',
                        'placeholder' => false,
                    ]
                ])->label('Город отправления') ?>
            </div>
            <div class="mb-3">
                <?= $form->field($tourCoreCountryTo[0], 'country_id')->widget(Select2::class, [
                    'data' => Country::getArrayForDropdown([], false),
                    'theme' => Select2::THEME_DEFAULT,
                    'options' => [
                        'value' => ArrayHelper::getColumn($tourCoreCountryTo, 'country_id'),
                        'multiple' => true,
                    ],
                ])->label('Страна (где будет тур)') ?>
            </div>
            <div class="mb-3">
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
                    'data' => ArrayHelper::getColumn(
                        City::getArrayForDropdownForCountries(
                            ArrayHelper::map($tourCoreCountryTo, 'id', 'country_id'),
                            false
                        ),
                        'name'
                    ),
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
                        'placeholder' => false,
                    ]
                ])->label('Город (где будет тур)') ?>
            </div>

            <div class="mb-3">
                <?= $form->field($tourCoreModel, 'number_of_nights')->textInput(['type' => 'number', 'maxlength' => true]) ?>
            </div>

            <?= $form->field($tourCoreModel, 'visa')->widget(Select2::class, [
                'data' =>$tourCoreModel->getVisa(),
                'theme' => Select2::THEME_DEFAULT,
                'hideSearch' => true,
            ]) ?>

            <?= $form->field($tourCoreModel, 'price_visa')->textInput(['type' => 'number', 'maxlength' => true]) ?>

            <div id="fieldHotelContainer">
                <div class="mb-3">
                    <?= $form->field($modelTourHotels[0], 'hotel_id')->widget(Select2::class, [
                        'data' => Hotel::getArrayForDropdown(false),
                        'theme' => Select2::THEME_DEFAULT,
                        'options' => [
                            'value' => ArrayHelper::getColumn($modelTourHotels, 'hotel_id'),
                            'placeholder' => 'Выбирите отели...',
                            'multiple' => true,
                        ],
                    ])->label('Отели') ?>
                </div>
            </div>

            <?php Html::checkbox('toggleHotelWithDescriptionCheckbox', false, [
                'id' => 'toggleHotelWithDescriptionCheckbox',
                'label' => 'Добавить отельное описание',
                'style' => 'margin: 0 0 10px 0;',
            ]) ?>

            <div id="fieldDescriptionTourContainer" style="display: none;">
                <?= $form->field($tourCoreModel, 'main_tour_text')->widget(CKEditor::class, [
                    'editorOptions' => [
                        'preset' => 'custom',
                        'toolbarGroups' => [
                            ['name' => 'clipboard', 'groups' => ['mode','undo']],
                            ['name' => 'paragraph', 'groups' => ['templates', 'list', 'indent', 'align']],
                            ['name' => 'basicstyles', 'groups' => ['basicstyles', 'cleanup']],
                            ['name' => 'links'],
                            ['name' => 'others'],
                        ],
                        'removeButtons' => 'Source,Copy,Cut,Paste,PasteText,PasteFromWord,Smiley,Iframe,Anchor'
                    ]
                ]) ?>
            </div>

            <div class="mb-3">
                <?= $form->field($tourCoreModel, 'transfer_id')->widget(Select2::class, [
                    'data' => TransferType::getArrayForDropdownForPartner(false),
                    'theme' => Select2::THEME_DEFAULT,
                    'hideSearch' => true,
                    'options' => [
                        'placeholder' => 'Выбирите трансфер...',
                    ]
                ]) ?>
            </div>

            <div class="mb-3">
                <?= $form->field($tourCoreModel, 'package_id')->widget(Select2::class, [
                    'data' => Package::getArrayForDropdownForPartner(false),
                    'theme' => Select2::THEME_DEFAULT,
                    'hideSearch' => true,
                    'options' => [
                        'placeholder' => 'Выбирите пакет...',
                    ]
                ]) ?>
            </div>

            <div class="mb-3">
                <?= $form->field($tourCoreModel, 'tour_with_free_placement')->radioList(
                    [
                        $tourCoreModel::NOT_FREE_PLACEMENT => 'Нет',
                        $tourCoreModel::FREE_PLACEMENT => 'Да',
                    ],
                    [
                        'item' => function ($index, $label, $name, $checked, $value) {
                            return
                                '<div class="radio"><label>' . Html::radio($name, $checked, ['value' => $value]) . $label . '</label></div>';
                        },
                    ]
                )->label('Тур с бесплатным размещением?');
                ?>
            </div>

            <div class="mb-3">
                <?= $form->field($tourCoreModel, 'types_room')->widget(Select2::class, [
                    'data' => \common\models\TourCoreTypeRooms::getArrayForDropdown(),
                    'theme' => Select2::THEME_DEFAULT,
                    'options' => [
                        'value' => ArrayHelper::getColumn($tourCoreTypeRooms, 'room_id'),
                        'multiple' => true,
                    ],
                ])->label('Тип размещения') ?>
            </div>

            <?= $form->field($tourCoreModel, 'food')->widget(Select2::class, [
                'data' => [
                    'Без питания' => 'Без питания',
                    'RO' => 'RO',
                    'BB' => 'BB',
                    'HB' => 'HB',
                ],
                'theme' => Select2::THEME_DEFAULT,
                'hideSearch' => true,
            ]) ?>

            <?= $form->field($tourCoreModel, 'price_food')->textInput(['type' => 'number', 'step' => '0.01', 'maxlength' => true]) ?>

            <?= $form->field($tourCoreModel, 'tourLogo')->fileInput(['id' => 'tour-logo-input'])->label("Фото тура (на странице выдачи)<br>") ?>

            <?php if ($tourCoreModel->logo) { ?>
                <img src="<?= $tourCoreModel->getTourLogoLink() ?>" style="height: 50px" id="tour-logo-image-tag">
            <?php } ?>

            <?= $form->field($tourCoreModel, 'id')->hiddenInput()->label(false); ?>
        </div>
    </div>
</div>

<?php
$js = <<<JS
    // is_flight 
    $('#is_flight input[type="checkbox"]').on('change', function() {
        var checkboxes = $('#is_flight input[type="checkbox"]');
        var checked = checkboxes.filter(':checked');
        
        if (checked.length > 1) {
          checkboxes.prop('checked', false);
          $(this).prop('checked', true);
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
?>

<style>
    input[type="file"] {
        display: block;
    }
    #is_flight {
        display: flex;
        flex-direction: column;
    }
</style>
