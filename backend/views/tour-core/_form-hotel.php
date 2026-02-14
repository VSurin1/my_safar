<?php
/* @var $this yii\web\View */
/* @var $hotelModels common\models\TourCoreHotel[] */
/* @var $form kartik\form\ActiveForm */

use common\models\Resort;
use common\models\Country;
use common\models\Hotel;
use common\models\HotelRoom;
use kartik\depdrop\DepDrop;
use kartik\select2\Select2;
use kidzen\dynamicform\DynamicFormWidget;
use yii\bootstrap\Html;
use yii\helpers\Url;

?>
<div class="col-lg-12">
    <?php DynamicFormWidget::begin([
        'widgetContainer' => 'dynamicform_wrapper2', // required: only alphanumeric characters plus "_" [A-Za-z0-9_]
        'widgetBody' => '.hotel-body', // required: css class selector
        'widgetItem' => '.hotel-item', // required: css class
        'min' => 0, // 0 or 1 (default 1)
        'insertButton' => '.add-hotel-item', // css class
        'deleteButton' => '.remove-hotel-item', // css class
        'model' => $hotelModels[0],
        'formId' => 'tour-form',
        'formFields' => [
            'hotel_room_id',
            'number_of_rooms',
            'relative_check_in_date_in_day',
            'relative_check_out_date_in_day',
            'country',
            'resort',
            'hotel',
        ],
    ]); ?>
    <div class="panel panel-default">
        <div class="panel-heading">
            Отели
            <div class="pull-right">
                <div class="btn btn-xs btn-success add-hotel-item">+</div>
            </div>
        </div>
        <div class="panel-body hotel-body">
            <?php foreach ($hotelModels as $i => $hotelModel): ?>
                <div class="hotel-item row">
                    <?php
                    if (!$hotelModel->isNewRecord) {
                        echo Html::activeHiddenInput($hotelModel, "[{$i}]id");
                    }
                    ?>
                    <div class="col-lg-6">
                        <?= $form->field($hotelModel, "[{$i}]country")->widget(Select2::class, [
                            'data' => Country::getArrayForDropdown(),
                            'theme' => Select2::THEME_DEFAULT,
                            'options' => ['placeholder' => '', 'id' => 'tourcorehotel-' . $i . '-country'],
                        ]) ?>
                    </div>
                    <div class="col-lg-6">
                        <?= $form->field($hotelModel, "[{$i}]resort")->widget(DepDrop::class, [
                            'type' => DepDrop::TYPE_SELECT2,
                            'options' => [
                                'id' => 'tourcorehotel-' . $i . '-resort',
                                'placeholder' => 'Выберите курорт ...'
                            ],
                            'data' => ($hotelModel->country ? Resort::getArrayForDropdown($hotelModel->country) : []),
                            'select2Options' => [
                                'theme' => Select2::THEME_DEFAULT,
                            ],
                            'pluginOptions' => [
                                'depends' => ['tourcorehotel-' . $i . '-country'],
                                'url' => Url::to(['/tour-core/sub']),
                                'placeholder' => 'Выберите город ...'
                            ]
                        ]) ?>
                    </div>
                    <div class="col-lg-6">
                        <?= $form->field($hotelModel, "[{$i}]hotel")->widget(DepDrop::class, [
                            'type' => DepDrop::TYPE_SELECT2,
                            'options' => [
                                'id' => 'tourcorehotel-' . $i . '-hotel',
                                'class' => 'remove-disabled',
                                'placeholder' => 'Выберите отель ...',
                            ],
                            'data' => ($hotelModel->resort ? Hotel::getArrayForDropdownForResort($hotelModel->resort) : []),
                            'select2Options' => [
                                'theme' => Select2::THEME_DEFAULT,
                            ],
                            'pluginOptions' => [
                                'depends' => [
                                    'tourcorehotel-' . $i . '-country',
                                    'tourcorehotel-' . $i . '-resort',
                                ],
                                'url' => Url::to(['/tour-core/sub']),
                                'skipDep' => true,
                                'placeholder' => 'Выберите отель ...',
                            ]
                        ]) ?>
                    </div>

                    <div class="col-lg-6">
                        <?= $form->field($hotelModel, "[{$i}]hotel_room_id")->widget(DepDrop::class, [
                            'type' => DepDrop::TYPE_SELECT2,
                            'options' => [
                                'class' => 'remove-disabled',
                                'placeholder' => 'Выберите номер ...',
                            ],
                            'data' => ($hotelModel->hotel ? HotelRoom::getArrayForDropdownForHotel($hotelModel->hotel) : []),
                            'select2Options' => [
                                'theme' => Select2::THEME_DEFAULT,
                            ],
                            'pluginOptions' => [
                                'depends' => [
                                    'tourcorehotel-' . $i . '-country',
                                    'tourcorehotel-' . $i . '-resort',
                                    'tourcorehotel-' . $i . '-hotel'
                                ],
                                'url' => Url::to(['/tour-core/sub']),
                                'skipDep' => true,
                                'placeholder' => 'Выберите номер ...',
                            ]
                        ]) ?>
                    </div>
                    <div class="col-lg-6">
                        <?= $form->field($hotelModel, "[{$i}]number_of_rooms")->textInput(['type' => 'number', 'maxlength' => true]) ?>
                    </div>
                    <div class="col-lg-6">
                        <?= $form->field($hotelModel, "[{$i}]relative_check_in_date_in_day", [
                            'labelOptions' => [
                                'title' => 'Через сколько дней после начала тура',
                                'class' => 'link'
                            ]
                        ])->textInput(['type' => 'number', 'maxlength' => true]) ?>
                    </div>
                    <div class="col-lg-6">
                        <?= $form->field($hotelModel, "[{$i}]number_of_nights", [
                            'addon' => [
                                'append' => [
                                    'content' => Html::button('-', ['class' => 'btn btn-danger remove-hotel-item']),
                                    'asButton' => true,
                                ],
                            ],
                        ])->textInput(['type' => 'number', 'maxlength' => true]) ?>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
    <?php DynamicFormWidget::end() ?>
</div>
