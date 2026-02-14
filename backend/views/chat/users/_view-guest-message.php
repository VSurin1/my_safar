<?php

/* @var $right bool */
/* @var $chatMessage common\models\chat\ChatGuestMessage */
?>

<div class="manager-chat__item <?= $right ? 'manager-chat__item__ltr' : '' ?>">
    <div class="manager-chat__item-header">
        <div><?= $right ? $chatMessage->chatGuest->chatDepartment->manager->userDetail->full_name : $chatMessage->chatGuest->guest_name ?></div>
        <div><?= $chatMessage->timeAdd ?></div>
    </div>
    <div class="manager-chat__item-message">
        <div class="manager-chat__item-message-img"></div>
        <span><?= $chatMessage->message ?></span>
    </div>
</div>