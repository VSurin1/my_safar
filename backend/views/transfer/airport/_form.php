<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;
use kartik\select2\Select2;

/* @var $this yii\web\View */
/* @var $model common\models\transfer\TransferAirport */
/* @var $form yii\widgets\ActiveForm */
/* @var $cities array */
?>

<div class="airport-form">
    <?php $form = ActiveForm::begin(); ?>

    <?= $form->field($model, 'city_id')->widget(Select2::class, [
        'theme' => Select2::THEME_DEFAULT,
        'data' => $cities,
        'options' => ['placeholder' => 'Выберете город...'],
    ]); ?>

    <?= $form->field($model, 'title')->textInput(['maxlength' => true]) ?>

    <div class="form-group">
        <?= Html::submitButton(($model->id ? 'Сохранить' : 'Добавить'), ['class' => 'btn btn-success']) ?>
    </div>

    <?php ActiveForm::end(); ?>
</div>
