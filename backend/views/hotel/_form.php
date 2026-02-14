<?php

use common\models\HotelImage;
use kartik\rating\StarRating;
use kartik\select2\Select2;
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

    <?= $form->field($model, 'title')->textInput(['maxlength' => true]) ?>

    <?= $form->field($model, 'country_id')->widget(Select2::class, [
        'theme' => Select2::THEME_DEFAULT,
        'data' => Country::getArrayForDropdown(),
        'options' => ['placeholder' => 'Выберете страну...', 'id' => 'country_id'],
    ]); ?>

    <?= $form->field($model, "city_id")->widget(DepDrop::class, [
        'type' => DepDrop::TYPE_SELECT2,
        'options' => [
            'id' => 'city_id',
            'placeholder' => 'Выберите город...'
        ],
        'data' => ($model->country_id ? City::getArrayForDropdownForCountry($model->country_id) : []),
        'select2Options' => [
            'theme' => Select2::THEME_DEFAULT,
        ],
        'pluginOptions' => [
            'depends' => ['country_id'],
            'url' => Url::to(['city/sub']),
            'placeholder' => 'Выберите город ...'
        ]
    ]) ?>

    <?= $form->field($model, 'link')->textInput(['maxlength' => true]) ?>

    <?= $form->field($model, 'phone')->textInput(['maxlength' => true]) ?>

    <?= $form->field($model, 'desc')->widget(CKEditor::class, [
        'editorOptions' => ElFinder::ckeditorOptions('elfinder', [
            'preset' => 'base',
        ]),
    ]) ?>

    <?= $form->field($modelHotelImage, "imageFiles[]")->widget(FileInput::classname(), [
        'options' => ['accept' => 'image/*', 'multiple' => true],
        'pluginOptions' => [
            'initialPreview' => $imageLinks,
            'initialPreviewAsData'=>true,
            'allowedFileExtensions' =>  ['jpg', 'png','jpeg'],
        ]
    ]); ?>

    <?= $form->field($model, 'rate')->widget(StarRating::class, [
        'pluginOptions' => [
            'theme' => 'krajee-svg',
            'step' => 1,
            'showClear' => false,
        ]
    ]); ?>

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