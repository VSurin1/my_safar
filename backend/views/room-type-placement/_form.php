<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;

/* @var $this yii\web\View */
/* @var $model common\models\RoomTypePlacement */
/* @var $form yii\widgets\ActiveForm */
?>

<div class="room-type-placement-form">

    <?php $form = ActiveForm::begin(); ?>

    <?= $form->field($model, 'name')
        ->textInput(['maxlength' => true, 'pattern' => '[0-9].*',])
        ->hint('Примеры: 3x местное, 3x местное (VIP), 1-но местное')
    ?>

    <?= $form->field($model, 'count')->textInput(['type' => 'number', 'min' => 1]) ?>

    <div class="form-group">
        <?= Html::submitButton('Добавить', ['class' => 'btn btn-success']) ?>
    </div>

    <?php ActiveForm::end(); ?>

</div>
