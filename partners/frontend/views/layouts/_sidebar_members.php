<?php

use yii\helpers\Url;
?>

<div class="sidebar-wrapper" data-simplebar="true">
    <div class="sidebar-header">
        <div class="company_name">
            <?= Yii::$app->user->identity->partnerTeamMember->partner->fullname ?? '' ?>
        </div>
    </div>
    <ul class="metismenu" id="menu">
        <li class="menu-label">Отчеты</li>
        <li>
            <a href="<?= Url::to(['statistic/index']) ?>">
                <div class="parent-icon">
                    <i class='bx bx-home-circle'></i>
                </div>
                <div class="menu-title">Статистика</div>
            </a>
        </li>
        <li>
            <a href="<?= Url::to(['balance/index']) ?>">
                <div class="parent-icon">
                    <i class="fadeIn animated bx bx-money"></i>
                </div>
                <div class="menu-title">Транзакции</div>
            </a>
        </li>
        <li class="menu-label">Продажи</li>
        <li>
            <a href="<?= Url::to(['order/index']) ?>">
                <div class="parent-icon">
                    <i class="fadeIn animated bx bx-store-alt"></i>
                </div>
                <div class="menu-title">Заказы</div>
            </a>
        </li>
        <li class="menu-label">Функции</li>
        <li>
            <a href="<?= Url::to(['profile/index']) ?>">
                <div class="parent-icon"><i class="bx bx-user-circle"></i>
                </div>
                <div class="menu-title">Профиль</div>
            </a>
        </li>
    </ul>
</div>