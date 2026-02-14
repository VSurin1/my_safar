<?php

use common\models\Country;
use common\models\Excursion;
use common\models\Hotel;
use common\models\Package;
use common\models\TourCore;
use common\models\TransferType;
use kartik\select2\Select2;
use yii\helpers\ArrayHelper;
use kartik\depdrop\DepDrop;
use yii\helpers\Url;
use common\models\City;
use kidzen\dynamicform\DynamicFormWidget;
use mihaildev\ckeditor\CKEditor;
use yii\helpers\Html;

/* @var $this yii\web\View */
/* @var $model common\models\TourCore */
/* @var $modelTourHotels common\models\TourHotel[] */
/* @var $form kartik\form\ActiveForm */
/* @var $tourCoreCountryFrom common\models\tour\TourCoreCountryFrom[] */
/* @var $tourCoreCountryTo common\models\tour\TourCoreCountryTo[] */
/* @var $tourCoreCityFrom common\models\tour\TourCoreCityFrom[] */
/* @var $tourCoreCityTo common\models\tour\TourCoreCityTo[] */
?>

    <div class="row">
        <div class="col-lg-12">
            <div class="panel panel-default">
                <div class="panel-body">
                    <?= $form->field($model, 'setting_title')->textInput(['maxlength' => true]) ?>
                    <?= $form->field($model, 'setting_sub_title')->textInput(['maxlength' => true]) ?>
                    <?= $form->field($model, 'time')->textInput(['maxlength' => true]) ?>
                    <?= $form->field($model, 'child')->textInput(['maxlength' => true]) ?>
                    <?= $form->field($model, 'action')->textInput(['maxlength' => true]) ?>
                    <?= $form->field($model, 'price')->textInput(['maxlength' => true]) ?>
                    <?= $form->field($model, 'discount')->textInput(['maxlength' => true])->label('Скидка (в процентах)') ?>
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
JS;

$this->registerJs($js);