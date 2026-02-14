<?php

use backend\assets\ChatAsset;

/* @var $type int */
/* @var $chatDepartmentDataProvider backend\models\search\chat\ChatDepartmentSearch */
/* @var $chatDataProvider backend\models\search\chat\ChatSearch */
/* @var $chatDepartment common\models\chat\ChatDepartment */

ChatAsset::register($this);
$this->title = 'Чат';
?>

<h1>Чаты <?= $chatDepartment ? 'отдела по ' . $chatDepartment->name : '' ?></h1>

<div class="chat">
    <?= $this->render('_page_chat', compact('chatDepartmentDataProvider', 'chatDepartment', 'chatDataProvider')) ?>
</div>