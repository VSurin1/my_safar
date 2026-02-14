<?php

use yii\helpers\Url;
use partners\frontend\models\rbac\RBAC;
?>

<div class="sidebar-wrapper" data-simplebar="true">
    <div class="sidebar-header">
        <div>
            <img src="/images/site/logo.svg" class="logo-icon" alt="logo icon" style="height: 50px; width: auto;">
        </div>
    </div>
    <ul class="metismenu" id="menu">
        <li class="menu-label">Полезно</li>
        <li>
            <a href="<?= Url::to(['recommendation/index']) ?>">
                <div class="parent-icon">
                    <i class="fadeIn animated bx bx-info-circle"></i>
                </div>
                <div class="menu-title">Рекомендации</div>
            </a>
        </li>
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
                <div class="menu-title">Баланс</div>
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
        <li class="menu-label">Туры</li>
        <li>
            <a class="has-arrow" href="javascript:;" aria-expanded="false">
                <div class="parent-icon">
                    <i class="fadeIn animated bx bx-collection"></i>
                </div>
                <div class="menu-title">Мои туры</div>
            </a>
            <ul class="mm-collapse" style="height: 2px;">
                <li>
                    <a href="<?= Url::to(['tour-core/index']) ?>"><i class="bx bx-right-arrow-alt"></i>Все туры</a>
                </li>
                <li>
                    <a href="<?= Url::to(['tour-core/create']) ?>"><i class="bx bx-right-arrow-alt"></i>Добавить тур</a>
                </li>
                <li>
                    <a href="<?= Url::to(['package/index']) ?>"><i class="bx bx-right-arrow-alt"></i>Пакеты</a>
                </li>
                <li>
                    <a href="<?= Url::to(['placement/index']) ?>"><i class="bx bx-right-arrow-alt"></i>Размещение</a>
                </li>
                <li>
                    <a href="<?= Url::to(['transfer/index']) ?>"><i class="bx bx-right-arrow-alt"></i>Трансферы</a>
                </li>
            </ul>
        </li>
        <li class="menu-label">Каналы продаж</li>
        <li>
            <a href="<?= Url::to(['/widget/admin']) ?>">
                <div class="parent-icon">
                    <i class="fadeIn animated bx bx-shape-polygon"></i>
                </div>
                <div class="menu-title">Виджеты</div>
            </a>
        </li>
        <li>
            <a href="<?= Url::to(['/site']) ?>">
                <div class="parent-icon">
                    <i class="fadeIn animated bx bx-planet"></i>
                </div>
                <div class="menu-title">Готовые сайты</div>
            </a>
        </li>
        <li class="menu-label">Мой профиль</li>
        <li>
            <a href="<?= Url::to(['profile/index']) ?>">
                <div class="parent-icon"><i class="bx bx-user-circle"></i>
                </div>
                <div class="menu-title">Профиль</div>
            </a>
        </li>
        <li>
            <a href="<?= Url::to(['terms/index']) ?>">
                <div class="parent-icon">
                    <i class="bx bx-diamond"></i>
                </div>
                <div class="menu-title">Условия сотрудничества</div>
            </a>
        </li>
        <li class="menu-label">Функции</li>
        <li>
            <a href="<?= Url::to(['/manager']) ?>">
                <div class="parent-icon">
                    <i class="fadeIn animated bx bx-user"></i>
                </div>
                <div class="menu-title">Мои менеджеры</div>
            </a>
        </li>
        <li>
            <a href="<?= Url::to(['/sub-agent']) ?>">
                <div class="parent-icon">
                    <i class="fadeIn animated bx bx-user"></i>
                </div>
                <div class="menu-title">Мои субагенты</div>
            </a>
        </li>
    </ul>
</div>