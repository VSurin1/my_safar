<?php

/* @var $chatDepartmentDataProvider backend\models\search\chat\ChatDepartmentSearch */
/* @var $chatDataProvider backend\models\search\chat\ChatSearch */
/* @var $chatDepartment common\models\chat\ChatDepartment */
?>

<?= $this->render('_menu', compact('chatDepartmentDataProvider', 'chatDepartment')) ?>

<div class="chat-users chat__border">
    <?php foreach ($chatDataProvider->getModels() as $modelChat) { ?>
        <?= $this->render('_user-card', ['modelChat' => $modelChat]) ?>
    <?php } ?>
</div>