<?php

use kartik\date\DatePicker;
use kartik\select2\Select2;
use mihaildev\ckeditor\CKEditor;
use mihaildev\elfinder\ElFinder;
use yii\helpers\Html;
use yii\widgets\ActiveForm;

/* @var $this yii\web\View */
/* @var $model common\models\DiscountPage */
/* @var $form yii\widgets\ActiveForm */
?>

<div class="discount-page-form">

    <?php $form = ActiveForm::begin(); ?>

    <div class="row">
        <div class="col-lg-3">
            <?= $form->field($model, 'title')->textInput(['maxlength' => true]) ?>
        </div>
        <div class="col-lg-3">
            <?= $form->field($model, 'date')->widget(DatePicker::class, [
                'type' => DatePicker::TYPE_INPUT,
                'convertFormat' => true,
                'pluginOptions' => [
                    'autoclose' => true,
                    'format' => 'php:Y-m-d',
                ],
                'options' => [
                    'autocomplete' => 'off',
                ],
            ]) ?>
        </div>
        <div class="col-lg-3">
            <?= $form->field($model, 'enable')->widget(Select2::class, [
                'theme' => Select2::THEME_DEFAULT,
                'hideSearch' => true,
                'data' => ['1' => 'Да', '0' => 'Нет'],
            ]) ?>
        </div>
        <div class="col-lg-3">
            <?= $form->field($model, 'imageFile')->fileInput(['maxlength' => true]) ?>
        </div>
    </div>

    <?= $form->field($model, 'content')->widget(CKEditor::class, [
        'editorOptions' => ElFinder::ckeditorOptions('elfinder', [
            'preset' => 'full',
        ]),
    ]) ?>

    <div class="form-group">
        <?= Html::submitButton('Save', ['class' => 'btn btn-success']) ?>
    </div>

    <?php ActiveForm::end(); ?>

</div>
