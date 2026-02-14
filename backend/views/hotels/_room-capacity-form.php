<?php

use common\models\hotel\room\Bed;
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

        </div>

        <div class="panel-body">

                <?= $form->field($model, 'room_count')->textInput(['type' => 'number', 'step' => '1', 'min' => 1, 'maxlength' => true]) ?>

                <?= $form->field($model, 'place_count')->textInput(['type' => 'number', 'step' => '1', 'min' => 1, 'maxlength' => true]) ?>

                <?= $form->field($modelBeds[0], 'id')->widget(Select2::class, [
                    'data' => Bed::getArrayForDropdown(),
                    'theme' => Select2::THEME_DEFAULT,
                    'options' => [
                        'value' => ArrayHelper::getColumn($modelBeds, 'bed_id'),
                        'multiple' => true,
                        'id' => 'room-bed-select',
                    ],
                ])->label('Кровати') ?>

            <?= $form->field($model, 'room_size')->textInput(['maxlength' => true]) ?>




        </div>
    </div>

</div>

<style>
    .advice-item-body textarea {
        height: 100px;
        width: 310px;
    }
    .advice-item {
        width: 330px;
    }
</style>