<?php

/* @var $modelChat common\models\chat\Chat */
?>

<?php foreach ($modelChat->chatMessages as $item) { ?>
    <?php $right = $item->chat->chatDepartment->manager_id === $item->creator_id ?>

    <div class="manager-chat__item <?= $right ? 'manager-chat__item__ltr' : '' ?>">
        <div class="manager-chat__item-header">
            <div><?= $right ? $item->chat->chatDepartment->manager->userDetail->full_name : $item->chat->user->userDetail->full_name ?></div>
            <div><?= $item->timeAdd ?></div>
        </div>
        <div class="manager-chat__item-message">
            <div class="manager-chat__item-message-img">
                <?php if ($right) { ?>
                    <?php if (!empty($item->chat->chatDepartment->manager->userDetail->img)) { ?>
                        <div class="manager-chat__item-message-img">
                            <img src="<?= Yii::$app->params['frontSite'] ?>/uploads/users/<?= $item->chat->chatDepartment->manager->userDetail->img ?>" />
                        </div>
                    <?php } ?>
                <?php } else { ?>
                    <?php if (!empty($item->chat->user->userDetail->img)) { ?>
                        <div class="manager-chat__item-message-img">
                            <img src="<?= Yii::$app->params['frontSite'] ?>/uploads/users/<?= $item->chat->user->userDetail->img ?>" />
                        </div>
                    <?php } ?>
                <?php } ?>
            </div>
            <span><?= $item->message ?></span>
        </div>
    </div>
<?php } ?>
