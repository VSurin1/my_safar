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

        </div>

        <div class="panel-body">

            <?= $form->field($model, 'advice_title')->textInput(['maxlength' => true]) ?>

            <?= $form->field($model, 'advice_description')->widget(CKEditor::class, [
                'editorOptions' => ElFinder::ckeditorOptions('elfinder', [
                    'toolbar' => [
                        ['Italic', 'Bold', 'Underline'],
                    ],
                    'preset' => 'base',
                ]),
            ]) ?>




            <?php DynamicFormWidget::begin([
                'widgetContainer' => 'form_wrapper_advice4', // required: only alphanumeric characters plus "_" [A-Za-z0-9_]
                'widgetBody' => '.advice-item-body', // required: css class selector
                'widgetItem' => '.advice-item', // required: css class
                'min' => 1, // 0 or 1 (default 1)
                'insertButton' => '.add-advice-item', // css class
                'deleteButton' => '.remove-advice-item', // css class
                'model' => $advice[0],
                'formId' => 'room-form',
                'formFields' => [
                    'title',
                    'answer',
                ],
            ]); ?>

            <div class="panel-default">
                <div class="panel-heading">
                    Список советов
                    <div class="pull-right">
                        <div class="btn btn-xs btn-success add-advice-item">+</div>
                    </div>
                </div>
                <div class="panel-body advice-item-body">
                    <?php foreach ($advice as $i => $item){ ?>

                        <div class="col-lg-2 advice-item">
                            <?= $form->field($item, "[{$i}]title")->widget(CKEditor::class, [
                                'editorOptions' => ElFinder::ckeditorOptions('elfinder', [
                                    'toolbar' => [
                                        ['Italic', 'Bold', 'Underline'],
                                    ],
                                    'preset' => 'base',
                                ]),
                            ]); ?>

                            <?= $form->field($item, "[{$i}]id")->hiddenInput()->label(false) ?>


                            <div class="pull-right">
                                <?= Html::button('-', ['class' => 'btn btn-danger remove-advice-item']) ?>
                            </div>
                        </div>
                    <?php } ?>
                </div>
            </div>
            <?php DynamicFormWidget::end() ?>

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