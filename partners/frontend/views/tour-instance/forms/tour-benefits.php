<?php

use common\widgets\RepeatTextField;

/* @var $form yii\widgets\ActiveForm */
/* @var $model common\models\Tour */
/* @var $tourBasketInfoBenefit common\models\tour\TourBasketInfoFlight[] */

?>

<div class="tab-pane fade" id="prem" role="tabpanel">
    <?= RepeatTextField::widget([
        'form' => $form,
        'models' => $tourBasketInfoBenefit,
        'labelField' => 'title',
        'fieldsHidden' => ['title', 'id'],
    ]) ?>
</div>




