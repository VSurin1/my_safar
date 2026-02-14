<?php

use backend\assets\ChatAsset;

/* @var $type int */
/* @var $chatDepartmentId int|bool */
/* @var $chatDepartmentDataProvider backend\models\search\chat\ChatDepartmentSearch */

ChatAsset::register($this);
$this->title = 'Чат';
?>

<h1>Чат</h1>

<div class="chat">
    <?= $this->render('_page_404', compact('chatDepartmentDataProvider', 'chatDepartmentId')) ?>
</div>