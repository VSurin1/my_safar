<?php

use common\widgets\RepeatTextField;
use common\models\tour\TourBasketInfoAdditionally;

/* @var $form yii\widgets\ActiveForm */
/* @var $model common\models\Tour */
/* @var $tourBasketInfoAdditionally TourBasketInfoAdditionally[] */
?>

<div class="tab-pane fade" id="dop" role="tabpanel">
    <?= RepeatTextField::widget([
        'form' => $form,
        'models' => $tourBasketInfoAdditionally,
        'labelField' => 'title',
        'fieldsHidden' => ['title', 'id'],
        'btnClass' => 'btn btn-light form-repeat-text-field-btn_2',
        'inputClass' => 'form-control form-repeat-text-field_2',
        'ulClass' => 'form-repeat-text-field-ul_2',
    ]) ?>
</div>