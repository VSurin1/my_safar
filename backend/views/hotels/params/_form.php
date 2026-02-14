<?php

use common\models\hotel\ParamCategory;
use common\models\HotelImage;
use kartik\date\DatePicker;
use kartik\rating\StarRating;
use kartik\select2\Select2;
use kidzen\dynamicform\DynamicFormWidget;
use yii\helpers\ArrayHelper;
use yii\helpers\Html;
use yii\widgets\ActiveForm;
use common\models\City;
use common\models\Country;
use mihaildev\ckeditor\CKEditor;
use mihaildev\elfinder\ElFinder;
use kartik\depdrop\DepDrop;
use yii\helpers\Url;
use kartik\file\FileInput;

/* @var $this yii\web\View */
/* @var $model common\models\Hotel */
/* @var $form yii\widgets\ActiveForm */
/* @var $modelHotelImage HotelImage[] */
/* @var $imageLinks string[] */
?>

<div class="hotel-form">


    <?php $form = ActiveForm::begin(); ?>




    <div class="row">
        <div class="col-lg-12">
            <div class="panel panel-default">
                <div class="panel-heading">
                   Инфо
                </div>



                <div class="panel-body">
                    <?= $form->field($model, 'title')->textInput(['maxlength' => true]) ?>


                    <?= $form->field($model, 'param_category_id')->widget(Select2::class, [
                        'data' => ParamCategory::getArrayForDropdown(ParamCategory::HOTEL_PARAM),
                        'theme' => Select2::THEME_DEFAULT,
                        'hideSearch' => true,
                        'options' => [
                            'placeholder' => 'Выбирите категорию параметра',
                            'value' => $model->param_category_id,

                        ]
                    ]) ?>

                    <?= $form->field($model, 'icon')->textInput(['maxlength' => true]) ?>

                    <?= $form->field($model, 'key')->textInput(['maxlength' => true]) ?>
                </div>
            </div>
        </div>
    </div>


    <div class="form-group">
        <?= Html::submitButton(($model->id ? 'Сохранить' : 'Добавить'), ['class' => 'btn btn-success']) ?>
    </div>

    <?php ActiveForm::end(); ?>

</div>


<style>
    .file-thumbnail-footer, .fileinput-remove-button, .fileinput-upload-button{
        display: none;
    }
</style>