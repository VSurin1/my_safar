<?php

/* @var $modelChatDepartment common\models\chat\ChatDepartment */
/* @var $modelChatGuest common\models\chat\ChatGuest */
?>

<div class="messenger-btn modal-open-btn" data-key="messenger">
    <img src="/img/icons/messenger.png" class="messenger__btn-open active"/>
    <img src="/img/icons/messenger-close.svg" class="messenger__btn-close"/>
    <div class="chat-count-new-message"></div>
</div>

<div class="popup-window__messenger modal-window__messenger">
    <div class="modal-window__messenger-buttons--blur active"></div>
    <div class="modal-window__messenger-header">
        <div class="modal-window__messenger-header-show-menu">
            <img src="/img/icons/arrow_left.png">
        </div>
        <div class="modal-window__messenger-header-title">
            Служба поддержки
        </div>
        <div class="modal-window__messenger-header-icon">
            <img src="/img/icons/messenger.png"/>
        </div>
    </div>

    <?php if (Yii::$app->user->isGuest && !$modelChatGuest->getGuest()) { ?>
        <?= $this->render('_guest-form-auth', ['modelChatGuest' => $modelChatGuest]); ?>
    <?php } ?>

    <?= $this->render('_btn-department', ['modelChatDepartment' => $modelChatDepartment, 'modelChatGuest' => $modelChatGuest]); ?>

    <div class="modal-window__messenger-content">
        <div class="modal-window__messenger-message-wrapper" data-is_guest="<?= Yii::$app->user->isGuest ? 1 : 0 ?>">
            <!-- Ajax Content -->
        </div>
    </div>
    <div class="modal-window__messenger-footer">
        <div class="modal-window__messenger-field" contenteditable="true" data-placeholder="Начать диалог">Начать диалог</div>
        <div class="modal-window__messenger-footer-buttons">
            <div class="modal-window__messenger-btn-send" data-department_id="">
                <img src="/img/icons/btn-message-send.png">
            </div>
        </div>
    </div>
</div>