<?php

use common\models\hotel\Param;
use common\models\Nutrition;
use kartik\date\DatePicker;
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
            Об этом номере
        </div>

        <div class="panel-body">

            <?= $form->field($model, 'about_title')->textInput(['maxlength' => true])->label('Заголовок') ?>

            <?= $form->field($model, 'about_description')->widget(CKEditor::class, [
                'editorOptions' => ElFinder::ckeditorOptions('elfinder', [
                    'toolbar' => [
                        ['Italic', 'Bold', 'Underline'],
                    ],
                    'preset' => 'base',
                ]),
            ])->label('Описание') ?>



            <?= $form->field($aboutParams[0], 'id')->widget(Select2::class, [
                'data' => Param::getArrayForDropdown(Param::ROOM_PARAM),
                'theme' => Select2::THEME_DEFAULT,
                'options' => [
                    'value' => ArrayHelper::getColumn($aboutParams, 'param_id'),
                    'multiple' => true,
                    'id' => 'room-about-select',
                ],
            ])->label('Параметр номера') ?>


        </div>
    </div>

</div>
