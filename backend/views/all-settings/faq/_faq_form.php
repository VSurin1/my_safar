<?php

use common\models\Faq;
use kartik\select2\Select2;
use yii\helpers\Html;
use yii\widgets\ActiveForm;
use mihaildev\ckeditor\CKEditor;
use mihaildev\elfinder\ElFinder;
use yii\helpers\Url;

/* @var $this yii\web\View */
/* @var $model common\models\Faq */
/* @var $form yii\widgets\ActiveForm */
?>

<div class="faq-form">

    <?php $form = ActiveForm::begin([
        'id' => 'faq-form',
        'action' => $model->isNewRecord ? Url::to(['/all-settings/create-faq', 'type' => 1]) : Url::to(['/all-settings/update-faq', 'id' => $model->id]),
    ]); ?>

    <?= $form->field($model, 'title')->textInput(['maxlength' => true]) ?>

    <?= $form->field($model, 'desc')->widget(CKEditor::class, [
        'editorOptions' => ElFinder::ckeditorOptions('elfinder', [
            'preset' => 'base',
            'toolbar' => [
                ['Italic', 'Bold', 'Underline'],
            ],
        ]),
    ]) ?>

    <?php if ($type == 1) { ?>
        <?= $form->field($model, 'category')->widget(Select2::class, [
            'data' => Faq::getCategoriesForDropdown(),
            'theme' => Select2::THEME_KRAJEE_BS3,
            'hideSearch' => true,
            'options' => ['placeholder' => 'выберите категорию ...'],
        ]) ?>
    <?php } else if ($type == 2) { ?>
        <?= $form->field($model, 'category')->widget(Select2::class, [
            'data' => Faq::getCategoriesForAppDropdown(),
            'theme' => Select2::THEME_KRAJEE_BS3,
            'hideSearch' => true,
            'options' => ['placeholder' => 'выберите категорию ...'],
        ]) ?>
    <?php } ?>

    <?php if(isset($type)) {
        echo $form->field($model, 'type')->hiddenInput(['value' => $type])->label(false);
    } ?>

    <div class="form-group">
        <?= Html::submitButton('Сохранить', ['class' => 'btn btn-success']) ?>
    </div>

    <?php ActiveForm::end(); ?>

</div>
