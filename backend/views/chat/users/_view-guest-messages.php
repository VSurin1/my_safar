<?php

/* @var $modelChat common\models\chat\ChatGuest */
?>

<?php foreach ($modelChat->chatMessages as $item) { ?>
    <?php $right = ($item->is_guest !== $item::TYPE_USER_GUEST) ?>
    <div class="manager-chat__item <?= $right ? 'manager-chat__item__ltr' : '' ?>">
        <div class="manager-chat__item-header">
            <div><?= $right ? $item->chatGuest->chatDepartment->manager->userDetail->full_name : $modelChat->guest_name ?></div>
            <div><?= $item->timeAdd ?></div>
        </div>
        <div class="manager-chat__item-message">
            <div class="manager-chat__item-message-img"></div>
            <span><?= $item->message ?></span>
        </div>
    </div>
<?php } ?>
