<?php

use backend\assets\ManagerAsset;
use common\models\chat\ChatGuest;
use common\models\chat\ChatGuestMessage;
use yii\helpers\Html;
use yii\widgets\ActiveForm;

/* @var $type int */
/* @var $modelChat ChatGuest|bool */
/* @var $modelChatMessage ChatGuestMessage */

ManagerAsset::register($this);
$this->title = 'Чат';
?>

<h1 class="manager_h1">Страница менеджера</h1>

<div class="manager">
    <div>
        <div>
            <div class="manager-sidebar manager__border manager-bg--white">
                <div class="title"><?= $modelChat->guest_name ?></div>
                <div class="users-type">
                    Юзер не авторизированный
                </div>
            </div>
            <div class="manager-sidebar__buttons"></div>
        </div>
        <div class="manager-sidebar__buttons">
            <?= Html::a(
                'Завершить чат',
                ['chat/users/chat-guest-close', 'id' => $modelChat->id],
                [
                    'data-method' => 'post',
                    'data-confirm' => 'Вы уверены что хотите завершить чат?',
                    'class' => 'manager-sidebar-btn manager-sidebar-btn--dark-blue'
                ]
            ) ?>
        </div>
    </div>
    <div>
        <div class="manager-chat manager__border manager-bg--white">
            <div class="manager-chat__title manager-chat__content">
                <span>Диалог с <?= $modelChat->guest_name ?></span>
                <div class="manager-chat__count"><?= count($modelChat->chatMessages) ?></div>
            </div>
            <div class="manager-chat__content manager-chat__content-message manager-chat-guest">
                <?php foreach ($modelChat->chatMessages as $chatMessage) { ?>
                    <?= $this->render('_view-guest-message', [
                        'chatMessage' => $chatMessage,
                        'right' => $chatMessage->is_guest !== $chatMessage::TYPE_USER_GUEST,
                    ]) ?>
                <?php } ?>
            </div>
            <div class="manager-chat__footer">
                <div class="manager-chat__field-text" contenteditable="true"></div>
                <div class="manager-chat__field-btn">
                    <img src="/img/icons/btn-message-send.png" class="manager-chat-guest__field-btn-send">
                </div>
            </div>
        </div>
    </div>
</div>

<?php $form = ActiveForm::begin(['options' => ['class' => 'form-manager-message']]); ?>
    <?= $form->field($modelChatMessage, 'chat_guest_id')->textInput(['maxlength' => true]) ?>
    <?= $form->field($modelChatMessage, 'message')->textInput(['id' => 'chat-message__message', 'maxlength' => true]) ?>
<?php ActiveForm::end(); ?>
