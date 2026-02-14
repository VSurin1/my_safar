<?php

use yii\helpers\Html;
use common\models\chat\ChatDepartment;

/* @var $modelChat common\models\chat\ChatGuest */
?>

<div class="chat-users-card">
    <div class="chat-users-card--content">
        <div class="chat-users-card__row">
            <div class="chat-users-type">
                Юзер не авторизированный
            </div>
            <?php if ($modelChat->countChatMessages) { ?>
                Сообщений: <?= $modelChat->countChatMessages?>
            <?php } ?>
        </div>
        <div class="d-flex justify-content-between">
            <div class="chat-users-card__col">
                <div class="chat-users-name"><?= $modelChat->guest_name ?></div>
                <div class="chat-users-attribute"><span>Телефон:</span> <?= $modelChat->guest_phone ?></div>
            </div>
        </div>
    </div>
    <div class="chat-users-card-footer">
        <?php if ($modelChat->chatDepartment->id !== ChatDepartment::FOLDER_TRASH_ID) { ?>
            <?= Html::a(
                '<img src="/img/icons/person.png" /><span>Удалить чат</span>',
                ['chat/users/chat-guest-delete', 'chatId' => $modelChat->id],
                [
                    'data-method' => 'post',
                    'data-confirm' => 'Вы уверены что хотите удалить чат?',
                    'class' => 'chat-users-card__bg-danger'
                ]
            ) ?>
        <?php } else {
            echo '<div></div>';
        } ?>

        <?= Html::a(
            '<img src="/img/icons/person.png" /><span>Перейти к чату</span>',
            ['chat/users/view-guest', 'chatId' => $modelChat->id]
        ) ?>
    </div>
</div>