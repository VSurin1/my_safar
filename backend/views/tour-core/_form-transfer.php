<?php
/* @var $this yii\web\View */
/* @var $form kartik\form\ActiveForm */

/* @var $transferModels common\models\TourCoreTransferRoute[] */

use common\models\City;
use common\models\Country;
use common\models\Transfer;
use common\models\TransferType;
use kartik\depdrop\DepDrop;
use kartik\select2\Select2;
use kartik\time\TimePicker;
use kidzen\dynamicform\DynamicFormWidget;
use yii\bootstrap\Html;
use yii\helpers\Url;

?>
<div class="col-lg-12">
    <?php DynamicFormWidget::begin([
        'widgetContainer' => 'dynamicform_wrapper3', // required: only alphanumeric characters plus "_" [A-Za-z0-9_]
        'widgetBody' => '.transfer-body', // required: css class selector
        'widgetItem' => '.transfer-item', // required: css class
        'min' => 0, // 0 or 1 (default 1)
        'insertButton' => '.add-transfer-item', // css class
        'deleteButton' => '.remove-transfer-item', // css class
        'model' => $transferModels[0],
        'formId' => 'tour-form',
        'formFields' => [
            'hotel_room_id',
            'number_of_rooms',
            'relative_check_in_date_in_day',
            'relative_check_out_date_in_day',
            'country',
            'city',
            'hotel',
        ],
    ]); ?>
    <div class="panel panel-default">
        <div class="panel-heading">
            Трансфер
            <div class="pull-right">
                <div class="btn btn-xs btn-success add-transfer-item">+</div>
            </div>
        </div>
        <div class="panel-body transfer-body">
            <?php foreach ($transferModels as $i => $transferModel): ?>
                <div class="transfer-item row">
                    <?php
                    if (!$transferModel->isNewRecord) {
                        echo Html::activeHiddenInput($transferModel, "[{$i}]id");
                    }
                    ?>
                    <div class="col-lg-6">
                        <?= $form->field($transferModel, "[{$i}]type")->widget(Select2::class, [
                            'data' => TransferType::getArrayForDropdown(),
                            'theme' => Select2::THEME_DEFAULT,
                            'options' => ['placeholder' => '', 'id' => 'tourcoretransferroute-' . $i . '-type'],
                        ]) ?>
                    </div>
                    <div class="col-lg-6">
                        <?= $form->field($transferModel, "[{$i}]country")->widget(Select2::class, [
                            'data' => Country::getArrayForDropdown(),
                            'theme' => Select2::THEME_DEFAULT,
                            'options' => ['placeholder' => '', 'id' => 'tourcoretransferroute-' . $i . '-country'],
                        ]) ?>
                    </div>
                    <div class="col-lg-6">
                        <?= $form->field($transferModel, "[{$i}]city")->widget(DepDrop::class, [
                            'type' => DepDrop::TYPE_DEFAULT,
                            'options' => [
                                'id' => 'tourcoretransferroute-' . $i . '-city',
                                'placeholder' => 'Выберите город ...'
                            ],
                            'data' => ($transferModel->country ? City::getArrayForDropdownForCountry($transferModel->country) : []),
                            'select2Options' => [
                                'theme' => Select2::THEME_DEFAULT,
                            ],
                            'pluginOptions' => [
                                'skipDep' => true,
                                'depends' => ['tourcoretransferroute-' . $i . '-country'],
                                'url' => Url::to(['/tour-core/sub']),
                                'placeholder' => 'Выберите город ...',
                            ]
                        ]) ?>
                    </div>
                    <div class="col-lg-6">
                        <?= $form->field($transferModel, "[{$i}]transfer_id")->widget(DepDrop::class, [
                            'type' => DepDrop::TYPE_SELECT2,
                            'options' => [
                                'placeholder' => 'Выберите трансфер ...'
                            ],
                            'data' => ($transferModel->country && $transferModel->type ? Transfer::getArrayForDropdownForCityAndType($transferModel->city, $transferModel->type) : []),
                            'select2Options' => [
                                'theme' => Select2::THEME_DEFAULT,
                            ],
                            'pluginOptions' => [
                                'skipDep' => true,
                                'depends' => [
                                    'tourcoretransferroute-' . $i . '-city',
                                    'tourcoretransferroute-' . $i . '-type',
                                ],
                                'url' => Url::to(['/tour-core/sub-transfer']),
                                'placeholder' => 'Выберите трансфер ...'
                            ]
                        ]) ?>
                    </div>

                    <div class="col-lg-6">
                        <?= $form->field($transferModel, "[{$i}]time")->widget(TimePicker::class, [
                            'pluginOptions' => [
                                'showMeridian' => false,
                                'defaultTime' => false,
                                'disableFocus' => true,
                            ],
                            'options' => [
                                'autocomplete' => 'off',
                                'class' => 'without-addon',
                            ],
                        ]) ?>
                    </div>

                    <div class="col-lg-6">
                        <?= $form->field($transferModel, "[{$i}]relative_date_in_day", [
                            'addon' => [
                                'append' => [
                                    'content' => Html::button('-', ['class' => 'btn btn-danger remove-transfer-item']),
                                    'asButton' => true,
                                ],
                            ],
                            'labelOptions' => [
                                'title' => 'Через сколько дней после начала тура',
                                'class' => 'link'
                            ]
                        ])->textInput(['type' => 'number', 'maxlength' => true]) ?>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
    <?php DynamicFormWidget::end() ?>
</div>
