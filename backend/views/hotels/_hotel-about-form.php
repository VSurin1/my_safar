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
            О нас
        </div>

        <div class="panel-body">

            <?= $form->field($model, 'about_small_desc')->widget(CKEditor::class, [
                'editorOptions' => ElFinder::ckeditorOptions('elfinder', [
                    'toolbar' => [
                        ['Italic', 'Bold', 'Underline'],
                    ],
                    'preset' => 'base',
                ]),
            ]) ?>

            <?= $form->field($model, 'about_big_desc')->widget(CKEditor::class, [
                'editorOptions' => ElFinder::ckeditorOptions('elfinder', [
                    'toolbar' => [
                        ['Italic', 'Bold', 'Underline'],
                    ],
                    'preset' => 'base',
                    'autoParagraph' => false,
                ]),
            ]) ?>

            <?= $form->field($model, "about_big_image")->widget(FileInput::classname(), [
                'options' => ['accept' => 'image/*', 'multiple' => false],
                'pluginOptions' => [
                    'initialPreview' =>  $model->getAboutBigImage() ?? '',
                    'initialPreviewAsData' => true,
                    'showCaption' => false,
                    'showRemove' => false,
                    'showUpload' => false,
                    'allowedFileExtensions' => ['jpg', 'png', 'jpeg'],
                    'browseLabel' =>  'Загрузить большое фото',
                    'browseClass' => 'btn btn-primary btn-block',
                    'browseIcon' => '<i class="glyphicon glyphicon-camera"></i> ',
                    'overwriteInitial' => false
                ]
            ]); ?>

            <?= $form->field($model, "about_small_image")->widget(FileInput::classname(), [
                'options' => ['accept' => 'image/*', 'multiple' => false],
                'pluginOptions' => [
                    'initialPreview' =>  $model->getAboutSmallImage() ?? '',
                    'initialPreviewAsData' => true,
                    'showCaption' => false,
                    'showRemove' => false,
                    'showUpload' => false,
                    'allowedFileExtensions' => ['jpg', 'png', 'jpeg'],
                    'browseLabel' =>  'Загрузить маленькое фото',
                    'browseClass' => 'btn btn-primary btn-block',
                    'browseIcon' => '<i class="glyphicon glyphicon-camera"></i> ',
                    'overwriteInitial' => false
                ]
            ]); ?>








        </div>
    </div>

</div>


