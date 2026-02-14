<?php

use common\models\Country;
use common\models\CountryType;
use kidzen\dynamicform\DynamicFormWidget;
use kartik\select2\Select2;
use yii\bootstrap\Html;

/* @var $packageCountry common\models\PackageCountry */
/* @var $form yii\widgets\ActiveForm */
?>

<div class="row">
    <div class="col-lg-12">
        <?php DynamicFormWidget::begin([
            'widgetContainer' => 'form_wrapper_package_country', // required: only alphanumeric characters plus "_" [A-Za-z0-9_]
            'widgetBody' => '.package_country-body', // required: css class selector
            'widgetItem' => '.package_country', // required: css class
            'min' => 0, // 0 or 1 (default 1)
            'insertButton' => '.add-package_country', // css class
            'deleteButton' => '.remove-package_country-item', // css class
            'model' => $packageCountry[0],
            'formId' => 'package-form',
            'formFields' => [
                'country_id',
                'price',
            ],
        ]); ?>
        <div class="panel panel-default">
            <div class="panel-heading">
                Страны
                <div class="pull-right">
                    <div class="btn btn-xs btn-success add-package_country">+</div>
                </div>
            </div>
            <div class="panel-body package_country-body">
                <?php foreach ($packageCountry as $i => $item): ?>
                    <div class="col-lg-12 package_country">
                        <div class="row">
                            <div class="col-lg-6">
                                <?= $form->field($item, "[{$i}]country_id")->dropDownList(
                                        Country::getArrayForDropdown([CountryType::TYPE_TOUR]),
                                        ['prompt'=>'']
                                ); ?>
                            </div>
                            <div class="col-lg-6">
                                <?= $form->field($item, "[{$i}]price")->textInput(['type' => 'number', 'maxlength' => true]) ?>
                            </div>
                            <div class="pull-right">
                                <?= Html::button('-', ['class' => 'btn btn-danger remove-package_country-item']) ?>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
        <?php DynamicFormWidget::end() ?>
    </div>
</div>