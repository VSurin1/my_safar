<?php

use yii\widgets\ActiveForm;

/* @var $form ActiveForm */
/* @var $tourCoreModel common\models\TourCore */
?>

<h6 class="mb-0 text-uppercase">Описание тура</h6>
<hr />

<div class="mb-3">
    <?= $form->field($tourCoreModel, "desc", [
        'labelOptions' => ['class' => 'form-label'],
    ])->textarea(['rows' => 5, 'id' => 'mytextarea']) ?>
</div>

<h6 class="mb-0 text-uppercase">Условия тура</h6>
<hr />

<div class="mb-3">
    <?= $form->field($tourCoreModel, "condition", [
        'labelOptions' => ['class' => 'form-label'],
    ])->textarea(['rows' => 5, 'id' => 'mytextarea1']) ?>
</div>