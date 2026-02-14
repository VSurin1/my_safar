<?php

use backend\assets\ManagerAsset;

/* @var $type int */

ManagerAsset::register($this);
$this->title = 'Чат';
?>

<h1 class="manager_h1">Страница менеджера</h1>

<div class="manager">
    <div>
        <div class="manager-sidebar manager__border manager-bg--white">
            <div class="manager-sidebar__image">
                <img src="/img/user-image-2.png">
            </div>
            <div class="title">Джо Джексон</div>
            <div class="users-type">
                Агент
            </div>
            <div class="manager-sidebar__attributes">
                <div>
                    <div>Заказов</div>
                    <div>15</div>
                </div>
                <div>
                    <div>Баланс</div>
                    <div>$ 5000</div>
                </div>
                <div>
                    <div>Обращений</div>
                    <div>5</div>
                </div>
            </div>
        </div>
        <div class="manager-sidebar__buttons">
            <a href="" class="manager-sidebar-btn manager-sidebar-btn--green">Пополнить баланс</a>
            <a href="" class="manager-sidebar-btn manager-sidebar-btn--blue">Перейти к заказам</a>
            <a href="" class="manager-sidebar-btn manager-sidebar-btn--dark-blue">Завершить чат</a>
            <a href="" class="manager-sidebar-btn manager-sidebar-btn__lock manager-sidebar-btn--red">Заблокировать пользователя</a>
        </div>
    </div>
    <div>
        <div class="manager-chat manager__border manager-bg--white">
            <div class="manager-chat__title manager-chat__content">
                <span>Диалог с Алекс Калверт</span>
                <div class="manager-chat__count">4</div>
            </div>
            <div class="manager-chat__content">
                <?= $this->render('_message') ?>
                <?= $this->render('_message', ['right' => true]) ?>
                <?= $this->render('_message') ?>
                <?= $this->render('_message') ?>
                <?= $this->render('_message') ?>
                <?= $this->render('_message') ?>
                <?= $this->render('_message') ?>
                <?= $this->render('_message') ?>
            </div>
            <div class="manager-chat__footer">
                <div class="manager-chat__field-text" contenteditable="true"></div>
                <div class="manager-chat__field-btn">
                    <img src="/img/icons/btn-file-upload.png">
                    <img src="/img/icons/btn-message-send.png">
                </div>
            </div>
        </div>
    </div>
</div>