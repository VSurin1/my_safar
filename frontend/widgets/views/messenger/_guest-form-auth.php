<?php

use yii\widgets\ActiveForm;
use yii\helpers\Html;

/* @var $modelChatGuest common\models\chat\ChatGuest */
?>

<div class="modal-window__auth-form active">
    <?php $form = ActiveForm::begin([
        'action' => ['messenger/create-chat-guest'],
        'id' => 'form-create-chat-guest',
    ]); ?>
        <?= $form->field($modelChatGuest, 'guest_name')->textInput(['autocomplete' => 'off', 'placeholder' => 'Имя'])->label(false) ?>
        <?= $form->field($modelChatGuest, 'guest_phone')->textInput(['autocomplete' => 'off', 'placeholder' => 'Телефон'])->label(false) ?>

        <div class="form-group">
            <?= Html::submitButton('Начать чат', ['class' => 'btn']) ?>
        </div>
    <?php ActiveForm::end(); ?>
</div>