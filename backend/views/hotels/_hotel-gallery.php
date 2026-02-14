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

        </div>

        <div class="panel-body">


            <?= $form->field($modelHotelImage, "imageFiles[]")->widget(FileInput::classname(), [
                'options' => ['accept' => 'image/*', 'multiple' => true],
                'pluginOptions' => [
                    'initialPreview' => $imageLinks,
                    'initialPreviewAsData' => true,
                    'allowedFileExtensions' => ['jpg', 'png', 'jpeg'],
                ]
            ]); ?>
            <div id="imageFiles-error" class="help-block"></div>

        </div>
    </div>

</div>

