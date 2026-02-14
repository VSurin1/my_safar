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




            <?= $form->field($model, "main_features_title")->textInput() ?>
            <?= $form->field($model, "main_features_desc")->widget(CKEditor::class, [
                'editorOptions' => ElFinder::ckeditorOptions('elfinder', [
                    'toolbar' => [
                        ['Italic', 'Bold', 'Underline'],
                    ],
                    'preset' => 'base',
                ]),
            ]) ?>

            <?= $form->field($hotelTopParams[0], 'id')->widget(Select2::class, [
                'data' => Param::getArrayForDropdown(Param::HOTEL_PARAM),
                'theme' => Select2::THEME_DEFAULT,
                'options' => [
                    'value' => ArrayHelper::getColumn($hotelTopParams, 'param_id'),
                    'multiple' => true,
                ],
            ])->label('10 топ возможностей') ?>

        </div>
    </div>

</div>

