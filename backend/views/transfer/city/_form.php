<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;
use kartik\select2\Select2;

/* @var $this yii\web\View */
/* @var $model common\models\transfer\TransferCity */
/* @var $form yii\widgets\ActiveForm */
/* @var $countries array */
?>

<div class="transfer-city-form">
    <?php $form = ActiveForm::begin(); ?>

    <?= $form->field($model, 'country_id')->widget(Select2::class, [
        'theme' => Select2::THEME_DEFAULT,
        'data' => $countries,
        'options' => ['placeholder' => 'Выберите страну...'],
    ]); ?>

    <?= $form->field($model, 'title')->textInput(['maxlength' => true]) ?>

    <div class="form-group">
        <?= Html::submitButton('Сохранить', ['class' => 'btn btn-success']) ?>
    </div>

    <?php ActiveForm::end(); ?>

</div>
