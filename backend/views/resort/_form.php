<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;
use kartik\select2\Select2;

/* @var $this yii\web\View */
/* @var $model common\models\Resort */
/* @var $form yii\widgets\ActiveForm */
/* @var $countries array */
?>

<div class="resort-form">

    <?php $form = ActiveForm::begin(); ?>

    <?= $form->field($model, 'country_id')->widget(Select2::class, [
        'theme' => Select2::THEME_DEFAULT,
        'data' => $countries,
        'options' => ['placeholder' => 'Выберите страну...'],
    ]); ?>

    <?= $form->field($model, 'sletat_id')->textInput() ?>

    <?= $form->field($model, 'name')->textInput(['maxlength' => true]) ?>

    <div class="form-group">
        <?= Html::submitButton('Save', ['class' => 'btn btn-success']) ?>
    </div>

    <?php ActiveForm::end(); ?>

</div>
