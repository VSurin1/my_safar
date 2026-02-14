<?php

/* @var $right bool */
/* @var $chatMessage common\models\chat\ChatMessage */
?>

<div class="manager-chat__item <?= $right ? 'manager-chat__item__ltr' : '' ?>">
    <div class="manager-chat__item-header">
        <div><?= $right ? $chatMessage->chat->chatDepartment->manager->userDetail->full_name : $chatMessage->chat->user->userDetail->full_name ?></div>
        <div><?= $chatMessage->timeAdd ?></div>
    </div>
    <div class="manager-chat__item-message">
        <?php if ($right) { ?>
            <?php if (!empty($chatMessage->chat->chatDepartment->manager->userDetail->img)) { ?>
                <div class="manager-chat__item-message-img">
                    <img src="<?= Yii::$app->params['frontSite'] ?>/uploads/users/<?= $chatMessage->chat->chatDepartment->manager->userDetail->img ?>" />
                </div>
            <?php } ?>
        <?php } else { ?>
            <?php if (!empty($chatMessage->chat->user->userDetail->img)) { ?>
                <div class="manager-chat__item-message-img">
                    <img src="<?= Yii::$app->params['frontSite'] ?>/uploads/users/<?= $chatMessage->chat->user->userDetail->img ?>" />
                </div>
            <?php } ?>
        <?php } ?>
        <span><?= $chatMessage->message ?></span>
    </div>
</div>