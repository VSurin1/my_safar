<?php

use yii\widgets\ActiveForm;

/* @var $form ActiveForm */
/* @var $tourCoreModel common\models\TourCore */
?>

<h3>Информация по ваучеру</h3>
<div class="mb-3">
    <?= $form->field($tourCoreModel, 'call_center', [
        'labelOptions' => ['class' => 'form-label'],
    ])->textInput([
        'autofocus' => true,
        'maxlength' => true,
        'placeholder' => 'Указать',
    ]) ?>
</div>
<div class="mb-3">
    <?= $form->field($tourCoreModel, 'baggage', [
        'labelOptions' => ['class' => 'form-label'],
    ])->textInput([
        'autofocus' => true,
        'maxlength' => true,
        'placeholder' => 'Указать',
    ]) ?>
</div>