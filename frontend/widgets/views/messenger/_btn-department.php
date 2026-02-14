<?php

/* @var $modelChatDepartment common\models\chat\ChatDepartment */
/* @var $modelChatGuest common\models\chat\ChatGuest */
?>

<div class="modal-window__messenger-buttons <?= (Yii::$app->user->isGuest && !$modelChatGuest->getGuest()) ? '' : 'active' ?>">
    <?php foreach ($modelChatDepartment as $item) { ?>
        <div class="modal-window__messenger-btn" data-department_id="<?= $item->id ?>">
            <span>
                <?= $item->name ?>
                <?= $this->render('_sk_chase_dot'); ?>
            </span>
        </div>
    <?php } ?>
</div>