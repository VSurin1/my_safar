<?php

use common\models\Country;
use common\models\CountryType;
use kidzen\dynamicform\DynamicFormWidget;
use yii\helpers\Html;

/* @var $packageCountry common\models\PackageCountry */
/* @var $form yii\widgets\ActiveForm */
?>

<div class="row">
    <div class="col-lg-12">
        <?php DynamicFormWidget::begin([
            'widgetContainer' => 'form_wrapper_package_country',
            'widgetBody' => '.package_country-body',
            'widgetItem' => '.package_country',
            'min' => 0,
            'insertButton' => '.add-package_country',
            'deleteButton' => '.remove-package_country-item',
            'model' => $packageCountry[0],
            'formId' => 'package-form',
            'formFields' => [
                'country_id',
                'price',
            ],
        ]); ?>

        <div class="mb-3">
            <div style="display: flex;align-items: center;justify-content: space-between;">
                <div style="margin-top: 30px; margin-bottom: 30px;">Наценка для стран</div>
                <button type="button"
                        class="add-package_country btn btn-success px-5"
                        style="padding-right: 5px!important; padding: 5px; color: #fff; width: 132px; padding-left: 5px!important;"
                >Добавить</button>
            </div>
            <div class="package_country-body">
                <?php foreach ($packageCountry as $i => $item): ?>
                    <div class="package_country mb-3" style="display: flex; justify-content: space-between; width: 100%; align-items:center;">
                        <div style="width: 41%;">
                            <label class="form-label">Страна</label>
                            <?= $form->field($item, "[{$i}]country_id", ['labelOptions' => ['class' => 'form-label']])->dropDownList(Country::getArrayForDropdown([CountryType::TYPE_TOUR]), ['prompt' => 'Выберите срану...', 'class' => 'form-control dropdown-select2-container'])->label(false); ?>
                        </div>
                        <div style="width: 41%;">
                            <?= $form->field($item, "[{$i}]price", ['labelOptions' => ['class' => 'form-label']])->textInput(['autofocus' => true, 'placeholder' => 'Цена']) ?>
                        </div>

                        <?php if (! $item->isNewRecord) {
                            echo Html::activeHiddenInput($item, "[{$i}]id");
                        } ?>

                        <button type="button" class="remove-package_country-item btn btn-outline-danger px-5" style="padding-right: 5px!important; padding: 5px; color: #fff; width: 132px; padding-left: 5px!important;">Удалить</button>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>

        <?php DynamicFormWidget::end() ?>
    </div>
</div>

<?php
$js = '
    $(".form_wrapper_package_country").on("afterInsert", function(e, item) {
        $(item).find("input").val("");
        $(item).find("select").val("");
    });
';
$this->registerJs($js);
?>