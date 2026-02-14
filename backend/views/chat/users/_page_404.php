<?php

/* @var $chatDepartmentId int|bool */
/* @var $chatDepartmentDataProvider backend\models\search\chat\ChatDepartmentSearch */
?>

<?= $this->render('_menu', compact('chatDepartmentDataProvider', 'chatDepartmentId')) ?>

<div class="chat-notfound chat__border">
    <div class="chat-users__title">
        <img src="/img/icons/message_open.png">
        <span>Список чатов пуст</span>
    </div>
    <div class="chat-users__sub-title">
        Выберите отдел
    </div>
</div>