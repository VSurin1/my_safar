<?php

use common\models\Nutrition;
use kartik\date\DatePicker;
use kartik\select2\Select2;
use kidzen\dynamicform\DynamicFormWidget;
use mihaildev\ckeditor\CKEditor;
use mihaildev\elfinder\ElFinder;
use yii\helpers\Html;
use yii\widgets\ActiveForm;

/* @var $this yii\web\View */
/* @var $model common\models\HotelRoom */
/* @var $form yii\widgets\ActiveForm */
?>

<div class="hotel-room-form">

    <div class="panel panel-default">
        <div class="panel-heading">
            Отзывы
        </div>
        <div class="panel-body">
            <?= $form->field($model, 'reviews_title')->textInput(['maxlength' => true]) ?>

            <?= $form->field($model, 'reviews_description')->widget(CKEditor::class, [
                'editorOptions' => ElFinder::ckeditorOptions('elfinder', [
                    'toolbar' => [
                        ['Italic', 'Bold', 'Underline'],
                    ],
                    'preset' => 'base',
                ]),
                'options' => [
                    'id' => 'reviews-description-editor', // Add the desired ID here
                ],
            ]) ?>

        </div>
    </div>


</div>
