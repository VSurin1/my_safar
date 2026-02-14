<?php

use common\models\hotel\Param;
use common\models\Nutrition;
use kartik\date\DatePicker;
use kartik\file\FileInput;
use kartik\select2\Select2;
use kidzen\dynamicform\DynamicFormWidget;
use mihaildev\ckeditor\CKEditor;
use mihaildev\elfinder\ElFinder;
use yii\helpers\ArrayHelper;
use yii\helpers\Html;
use yii\widgets\ActiveForm;

/* @var $this yii\web\View */
/* @var $model common\models\HotelRoom */
/* @var $form yii\widgets\ActiveForm */
?>

<div class="hotel-room-form">





    <div class="panel panel-default">
        <div class="panel-heading">
            Ресторан
        </div>

        <div class="panel-body">
            <?= $form->field($modelHotelRestaurant, 'title')->textInput(['maxlength' => true])->label('Заголовок') ?>
            <?= $form->field($modelHotelRestaurant, 'description')->textInput(['maxlength' => true])->label('Описание') ?>

            <?= $form->field($modelHotelRestaurant, "image")->widget(FileInput::classname(), [
                'options' => ['accept' => 'image/*', 'multiple' => false],
                'pluginOptions' => [
                    'initialPreview' =>  $modelHotelRestaurant->getImage() ?? '',
                    'initialPreviewAsData' => true,
                    'showCaption' => false,
                    'showRemove' => false,
                    'showUpload' => false,
                    'allowedFileExtensions' => ['jpg', 'png', 'jpeg'],
                    'browseLabel' =>  'Загрузить фото отеля',
                    'browseClass' => 'btn btn-primary btn-block',
                    'browseIcon' => '<i class="glyphicon glyphicon-camera"></i> ',
                    'overwriteInitial' => false
                ]
            ]); ?>



        </div>
    </div>

</div>
