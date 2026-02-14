<?php

use common\models\Nutrition;
use kartik\select2\Select2;
use yii\helpers\Html;
use yii\widgets\ActiveForm;

/* @var $this yii\web\View */
/* @var $model common\models\HotelRoom */
/* @var $form yii\widgets\ActiveForm */
?>

<div class="hotel-room-form">

    <?php $form = ActiveForm::begin(); ?>

    <?= $form->field($model, 'title')->textInput(['maxlength' => true]) ?>

    <?= $form->field($model, 'room_count')->textInput(['type' => 'number']) ?>

    <?= $form->field($model, 'place_count')->textInput(['type' => 'number']) ?>

    <?= $form->field($model, 'child_place_count')->textInput(['type' => 'number']) ?>

    <?= $form->field($model, 'nutrition_id')->widget(Select2::class, [
        'theme' => Select2::THEME_DEFAULT,
        'data' => Nutrition::getArrayForDropdown(),
        'options' => ['placeholder' => 'Выберите тип питания...'],
    ]); ?>

    <?= $form->field($model, 'price')->textInput(['type' => 'number', 'step' => '0.01', 'maxlength' => true]) ?>

    <div class="form-group">
        <?= Html::submitButton(($model->id ? 'Сохранить' : 'Добавить'), ['class' => 'btn btn-success']) ?>
    </div>

    <?php ActiveForm::end(); ?>

</div>
