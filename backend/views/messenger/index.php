<?php

use backend\assets\ChatAsset;

/* @var $type int */

ChatAsset::register($this);
$this->title = 'Чат';
?>

<h1>Чаты отдела по бронированию</h1>

<div class="messenger">
    <?= $this->render('_menu', ['type' => $type]) ?>
    <div class="messenger-users messenger__border">
        <?= $this->render('_card') ?>
        <?= $this->render('_card') ?>
        <?= $this->render('_card') ?>
        <?= $this->render('_card') ?>
    </div>
</div>